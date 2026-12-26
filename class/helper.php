<?php

namespace XoopsModules\Userlog;

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

/**
 *  userlog module
 *
 * @copyright       XOOPS Project (https://xoops.org)
 * @license         GNU GPL 2 (http://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
 * @package         userlog class
 * @since           1
 * @author          irmtfan (irmtfan@yahoo.com)
 * @author          XOOPS Project <www.xoops.org> <www.xoops.ir>
 */

use Xmf\Request;

defined('XOOPS_ROOT_PATH') || die('Restricted access');
use XoopsModules\Userlog;

/**
 * Class Userlog
 */
class Helper extends \Xmf\Module\Helper
{
    public $logmodule;
    public $user;
    public $debugArray   = [];
    public $logext       = 'log';
    public $groupList;

    /**
     * @param $debug
     */
    public function __construct($debug)
    {
        $moduleDirName      = basename(dirname(__DIR__));
        $this->debug        = $debug;
        parent::__construct($moduleDirName);
    }

    /**
     * @param bool $debug
     *
     * @return \Xmf\Module\Helper
     */
    public static function getInstance($debug = false)
    {
        static $instance;
        if (null === $instance) {
            $instance = new static($debug);
        }

        return $instance;
    }

    /**
     * @return null|\XoopsModule
     */
    public function getLogModule()
    {
        if (null === $this->logmodule) {
            $this->initLogModule();
        }

        return $this->logmodule;
    }

    /**
     * @param array $dirnames
     * @param null  $otherCriteria
     * @param bool  $asObj
     *
     * @return mixed
     */
    public function getModules($dirnames = [], $otherCriteria = null, $asObj = false)
    {
        // get all dirnames
        /** @var \XoopsModuleHandler $moduleHandler */
        $moduleHandler = xoops_getHandler('module');
        $criteria      = new \CriteriaCompo();
        if (count($dirnames) > 0) {
            foreach ($dirnames as $mDir) {
                $criteria->add(new \Criteria('dirname', $mDir), 'OR');
            }
        }
        if (!empty($otherCriteria)) {
            $criteria->add($otherCriteria);
        }
        $criteria->add(new \Criteria('isactive', 1), 'AND');
        $modules = $moduleHandler->getObjects($criteria, true);
        if ($asObj) {
            return $modules;
        }
        $dirNames['system-root'] = _YOURHOME;
        foreach ($modules as $module) {
            $dirNames[$module->dirname()] = $module->name();
        }

        return $dirNames;
    }

    public function getUser()
    {
        if (null === $this->user) {
            $this->initUser();
        }

        return $this->user;
    }

    /**
     * @return null|array
     */
    public function getGroupList()
    {
        if (null === $this->groupList) {
            $this->initGroupList();
        }

        return $this->groupList;
    }

    /**
     * @param null $name
     * @param null $value
     *
     * @return mixed
     */
    public function setConfig($name = null, $value = null)
    {
        if (null === $this->configs) {
            $this->initConfig();
        }
        $this->configs[$name] = $value;
        $this->addLog("Setting config '{$name}' : " . $this->configs[$name]);

        return $this->configs[$name];
    }

    /**
     * @return array
     */
    public function getAllLogFiles()
    {
        $logPaths    = $this->object->getInfo('log_paths');
        $currentPath = $this->getConfig('logfilepath');
        $allFiles    = [];
        $totalFiles  = 0;
        foreach ($logPaths as $path) {
            // XoopsFolder::find() raises a deprecation for a folder that is not there
            if (!is_dir($path . '/' . USERLOG_DIRNAME)) {
                $allFiles[$path . '/' . USERLOG_DIRNAME] = [];
                continue;
            }
            $folderHandler                           = \XoopsFile::getHandler('folder', $path . '/' . USERLOG_DIRNAME);
            $allFiles[$path . '/' . USERLOG_DIRNAME] = $folderHandler->find('.*\.' . $this->logext . '(\.gz)?');
            $totalFiles                              += count($allFiles[$path . '/' . USERLOG_DIRNAME]);
        }
        if (empty($totalFiles)) {
            return [[], 0];
        }

        return [$allFiles, $totalFiles];
    }

    /**
     * Apply the age and count limits to the rotated log files of every log folder.
     */
    public function pruneLogFiles(): void
    {
        foreach ($this->object->getInfo('log_paths') as $path) {
            LogRetention::prune(
                $path . '/' . USERLOG_DIRNAME,
                (string)$this->getConfig('logfilename'),
                $this->logext,
                (int)($this->getConfig('maxlogfiles') ?? 10),
                (int)($this->getConfig('maxlogfilesperiod') ?? 30)
            );
        }
    }

    /**
     * @return list<string> rotated log files of every log folder that will be deleted soon
     */
    public function expiringLogFiles(): array
    {
        $soon = [];
        foreach ($this->object->getInfo('log_paths') as $path) {
            $soon = array_merge($soon, LogRetention::expiring(
                $path . '/' . USERLOG_DIRNAME,
                (string)$this->getConfig('logfilename'),
                $this->logext,
                (int)($this->getConfig('maxlogfiles') ?? 10),
                (int)($this->getConfig('maxlogfilesperiod') ?? 30)
            ));
        }

        return $soon;
    }

    /**
     * @param int      $max  newest entries to read; 0 = all
     * @param int|null $since period as in getSinceTime(); empty = all
     *
     * @return \Generator<int, array<string, mixed>> log file entries, newest first
     */
    public function fileRows(int $max = 0, $since = 0): \Generator
    {
        return FileReport::rows(
            $this->getConfig('logfilepath') . '/' . USERLOG_DIRNAME,
            (string)$this->getConfig('logfilename'),
            $this->logext,
            $max,
            empty($since) ? 0 : time() - $this->getSinceTime($since)
        );
    }

    public function failedLogins(): FailedLogins
    {
        return new FailedLogins(\XoopsDatabaseFactory::getDatabaseConnection());
    }

    public function dailyTotals(): DailyTotals
    {
        return new DailyTotals(\XoopsDatabaseFactory::getDatabaseConnection(), $this->visitorKey());
    }

    /**
     * Secret for the visitor codes, so nobody can work out an IP address from one.
     */
    private function visitorKey(): string
    {
        $file = $this->getConfig('logfilepath') . '/' . USERLOG_DIRNAME . '/visitor.key';
        if (!is_file($file)) {
            if (!is_dir(dirname($file)) && !mkdir(dirname($file), 0755, true) && !is_dir(dirname($file))) {
                return hash('sha256', XOOPS_ROOT_PATH . XOOPS_DB_PASS);
            }
            // mode x: when two visitors arrive together, the first one wins
            if ($handle = @fopen($file, 'x')) {
                fwrite($handle, bin2hex(random_bytes(32)));
                fclose($handle);
            }
        }

        return (string)@file_get_contents($file) ?: hash('sha256', XOOPS_ROOT_PATH . XOOPS_DB_PASS);
    }

    /**
     * True when an active setting records submitted forms, which the login history needs.
     */
    public function recordsForms(): bool
    {
        foreach ($this->getHandler('Setting')->getAll() as $setObj) {
            $options = Json::decodeList($setObj->getVar('options', 'n'));
            if (in_array('active', $options, true) && in_array('post', $options, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{today: int, week: int, month: int, all: int} log entries in the engine chosen in Preferences
     */
    public function logCounts(): array
    {
        $since = ['today' => strtotime('today'), 'week' => time() - 7 * 86400, 'month' => time() - 30 * 86400, 'all' => 0];
        if ($this->readsFiles()) {
            return FileReport::countSince($this->fileRows(), $since);
        }

        return array_map(fn (int $time): int => (int)$this->getHandler('Log')->getLogsCount($time ? new \Criteria('log_time', $time, '>=') : null), $since);
    }

    /**
     * Reports come from the engine chosen in Preferences, like the Logs page.
     */
    public function readsFiles(): bool
    {
        return 'db' !== $this->getConfig('engine');
    }

    /**
     * Reuse a block result for a few minutes, because blocks run on every page view.
     */
    public function cached(string $name, array $args, callable $build): array
    {
        $key  = USERLOG_DIRNAME . '_block_' . $name . '_' . md5(serialize($args));
        $data = \XoopsCache::read($key);
        if (!is_array($data)) {
            $data = $build();
            \XoopsCache::write($key, $data, FileReport::BLOCK_CACHE);
        }

        return $data;
    }

    /**
     * @return string
     */
    public function getWorkingFile()
    {
        $logFileName = $this->getConfig('logfilepath') . '/' . USERLOG_DIRNAME . '/' . $this->getConfig('logfilename');

        return $logFileName . '.' . $this->logext;
    }

    /**
     * @param      $array
     * @param null $keys
     *
     * @return array
     */
    public function getFromKeys($array, $keys = null)
    {
        if (empty($keys)) {
            return $array;
        } // all keys
        $keyarr = is_string($keys) ? Json::decodeList($keys) : $keys;
        if (empty($keyarr[0])) {
            return $array;
        } // all keys
        $keyarr = array_intersect(array_keys($array), $keyarr); // keys should be in array
        $ret    = [];
        foreach ($keyarr as $key) {
            $ret[$key] = $array[$key];
        }

        return $ret;
    }

    /**
     * @param int $since
     *
     * @return int
     */
    public function getSinceTime($since = 1) // one day
    {
        if ($since > 0) {
            return (int)$since * 24 * 3600;
        }

        return (int)abs($since) * 3600;
    }

    /**
     * @param null        $intTime
     * @param string      $dateFormat
     * @param null|string $timeoffset
     *
     * @return bool|string
     */
    public function formatTime($intTime = null, $dateFormat = 'c', $timeoffset = null)
    {
        if (empty($intTime)) {
            return false;
        }
        if ('custom' === $dateFormat || 'c' === $dateFormat) {
            $dateFormat = $this->getConfig('format_date');
        }
        xoops_load('XoopsLocal');
        // "0 seconds ago" is not handled: XOOPS then reads the word as a date format
        if (in_array($dateFormat, ['e', 'elapse'], true)) {
            $intTime = min((int)$intTime, time() - 1);
        }

        return class_exists('XoopsLocal') ? \XoopsLocal::formatTimestamp($intTime, $dateFormat, $timeoffset) : \XoopsLocale::formatTimestamp($intTime, $dateFormat, $timeoffset); // use XoopsLocale in xoops26
    }

    /**
     * @param int $prob
     *
     * @return bool
     */
    public function probCheck($prob = 11)
    {
        // $prob is a percentage: 0 never, 100 always
        return mt_rand(1, 100) <= (int)$prob;
    }

    /**
     * @param null $post
     * @param int  $uid
     * @param bool $unsetPass
     */
    public function patchLoginHistory($post = null, $uid = 0, $unsetPass = true)
    {
        if ($uid > 0 || empty($post['pass']) || empty($post['uname'])) {
            return $post;
        }
        $postPatch                = $post;
        $postPatch['login_patch'] = 1;
        if ($unsetPass) {
            $postPatch['pass'] = 'unset_pass';
            if (isset($postPatch['vpass'])) {
                $postPatch['vpass'] = 'unset_vpass';
            }
        }
        $memberHandler = xoops_getHandler('member');
        $loginSuccess  = $memberHandler->loginUser($post['uname'], $post['pass']); // check login to find if this user is exist in database
        // only for successful login/register
        if (is_object($loginSuccess)) {
            $postPatch['success'] = 1;
            $postPatch['uid']     = $loginSuccess->getVar('uid');
            if (($level = $loginSuccess->getVar('level')) > 0) {
                $postPatch['level'] = $level;
            }
            if (($last_visit = $loginSuccess->getVar('last_login')) > 0) {
                $postPatch['last_visit'] = $last_visit;
            }
        }

        return $postPatch;
    }

    private function initLogModule()
    {
        global $xoopsModule;
        if (isset($xoopsModule) && is_object($xoopsModule)) {
            $this->logmodule = $xoopsModule;
        } else {
            $moduleHandler = xoops_getHandler('module');
            // submitted forms are logged before XOOPS loads the module of an admin page: go by the script then
            $dirname = PageView::moduleOfScript((string)($_SERVER['SCRIPT_NAME'] ?? ''));
            $module  = '' === $dirname ? false : $moduleHandler->getByDirname($dirname);
            if (is_object($module)) {
                $this->logmodule = $module;

                return;
            }
            $this->logmodule = $moduleHandler->getByDirname('system');
            $this->logmodule->setVar('dirname', 'system-root');
        }
        $this->addLog('INIT LOGMODULE');
    }

    private function initUser()
    {
        global $xoopsUser;
        if (isset($xoopsUser) && is_object($xoopsUser)) {
            $this->user = $xoopsUser;
        } else {
            $this->user = null;
        }
        $this->addLog('INIT USER');
    }

    private function initGroupList()
    {
        /** @var \XoopsMemberHandler $groupHandler */
        $groupHandler    = xoops_getHandler('member');
        $this->groupList = $groupHandler->getGroupList();
        $this->addLog('INIT GROUP LIST');
    }

    /**
     * Get an Object Handler
     *
     * @param string $name name of handler to load
     *
     * @return bool|\XoopsObjectHandler|\XoopsPersistableObjectHandler
     */
    public function getHandler($name)
    {
        $ret   = false;

        $class = '\\XoopsModules\\' . ucfirst(mb_strtolower(basename(dirname(__DIR__)))) . '\\' . $name . 'Handler';
        if (!class_exists($class)) {
            throw new \RuntimeException("Class '$class' not found");
        }
        /** @var \XoopsMySQLDatabase $db */
        $db     = \XoopsDatabaseFactory::getDatabaseConnection();
        $helper = self::getInstance();
        $ret    = new $class($db, $helper);
        $this->addLog("Getting handler '{$name}'");
        return $ret;
    }
}
