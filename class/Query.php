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
 * @since           1.16
 * @author          irmtfan (irmtfan@yahoo.com)
 * @author          XOOPS Project <www.xoops.org> <www.xoops.ir>
 */

use XoopsModules\Userlog;

// Important note: use $eleNamePrefix = "options" because it is hard-coded in XOOPS CORE > BLOCKS

defined('XOOPS_ROOT_PATH') || die('Restricted access');
require_once dirname(__DIR__) . '/include/common.php';

xoops_loadLanguage('admin', USERLOG_DIRNAME);
xoops_load('XoopsFormLoader');
xoops_loadLanguage('user');
xoops_loadLanguage('findusers');

/**
 * Class UserlogQuery
 */
class Query
{
    public $helper = null;

    protected function __construct()
    {
        /** @var Userlog\Helper $this ->helper */
        $this->helper = Userlog\Helper::getInstance();
    }

    /**
     * @return Userlog\Query
     */
    public static function getInstance()
    {
        static $instance;
        if (null === $instance) {
            $instance = new static();
        }

        return $instance;
    }

    // args[0] - number of items to show in block. the default is 10
    // args[1] - login or register or both radio select
    // args[2] - failed or successful or both radio select
    // args[3] - inactive or active or both
    // args[4] - never login before or login before or both
    // args[5] - Order - DESC, ASC default: DESC

    /**
     * @param array $args
     * @param int   $maxEntries newest log file entries to read; 0 = all. Not used for the database.
     *
     * @return array
     */
    public function loginregHistoryShow($args, $maxEntries = 0)
    {
        if ($this->helper->readsFiles()) {
            $build  = fn (): array => FileReport::logins($this->helper->fileRows($maxEntries), (int)$args[0], (int)$args[1], (int)$args[2], (int)$args[3], (int)$args[4], (string)$args[5]);
            $logins = $maxEntries ? $this->helper->cached('logins', $args, $build) : $build();

            return $this->loginRows($logins);
        }
        $criteria = new \CriteriaCompo();
        $criteria->add(new \Criteria('uid', 0), 'AND');
        $criteria->add(new \Criteria('post', '%pass%', 'LIKE'), 'AND'); // login or register
        $criteria->add(new \Criteria('post', '%login_patch%', 'LIKE'), 'AND'); // login/register was patched
        $opt[0] = 0;
        $opt[1] = 'NOT LIKE';
        $opt[2] = 'LIKE';

        $i = 1;
        if (!empty($args[$i])) {
            $criteria->add(new \Criteria('post', '%vpass%', $opt[$args[$i]]), 'AND'); // login "NOT LIKE" register "LIKE"
        }
        ++$i; //2
        if (!empty($args[$i])) {
            $criteria->add(new \Criteria('post', '%success%', $opt[$args[$i]]), 'AND'); // falied "NOT LIKE" success "LIKE"
        }
        ++$i; //3
        if (!empty($args[$i])) {
            $criteria->add(new \Criteria('post', '%level%', $opt[$args[$i]]), 'AND'); // inactive "NOT LIKE" active "LIKE"
        }
        ++$i; //4
        if (!empty($args[$i])) {
            $criteria->add(new \Criteria('post', '%last_visit%', $opt[$args[$i]]), 'AND'); // never login before "NOT LIKE" login before "LIKE"
        }
        $loginsObj = $this->helper->getHandler('Log')->getLogs($args[0], 0, $criteria, 'log_id', $args[5], ['log_id', 'log_time', 'post'], true); // true => as Obj
        $logins    = [];
        foreach ($loginsObj ?: [] as $log_id => $loginObj) {
            $logins[$log_id] = ['log_time' => $loginObj->getVar('log_time'), 'post' => (array)$loginObj->post()]; // dont use getVar("post")
        }

        return $this->loginRows($logins, true);
    }

    /**
     * @param array $logins    [['log_time' => int, 'post' => array], ...]
     * @param bool  $linkToLog the keys are database log ids
     *
     * @return array rows for the template
     */
    private function loginRows(array $logins, bool $linkToLog = false): array
    {
        if ([] === $logins) {
            return ['empty' => $this->helper->recordsForms() ? _AM_USERLOG_LOGIN_NONE : _AM_USERLOG_LOGIN_NODATA];
        }
        $block = [];
        foreach ($logins as $log_id => $login) {
            $block[$log_id]                    = $login['post'];
            $block[$log_id]['link_id']         = $linkToLog ? $log_id : 0;
            $block[$log_id]['loginOrRegister'] = !empty($block[$log_id]['vpass']) ? 'register' : 'login';
            if (!empty($block[$log_id]['success'])) {
                $block[$log_id]['msg'] = _AM_USERLOG_SUCCESS . ' ';
                if (empty($block[$log_id]['level'])) {
                    $block[$log_id]['msg']   .= _MA_USER_LEVEL_INACTIVE;
                    $block[$log_id]['color'] = 'YELLOW';
                } else {
                    $block[$log_id]['msg']   .= _MA_USER_LEVEL_ACTIVE;
                    $block[$log_id]['color'] = 'GREEN';
                }
                if (empty($block[$log_id]['last_visit'])) {
                    if ('register' === $block[$log_id]['loginOrRegister']) {
                        $block[$log_id]['msg']   .= ' ' . sprintf(_US_HASJUSTREG, $block[$log_id]['uname']);
                        $block[$log_id]['color'] = 'GREEN';
                    } else {
                        $block[$log_id]['msg']   .= ' ' . sprintf(_US_CONFMAIL, $block[$log_id]['uname']);
                        $block[$log_id]['color'] = 'BROWN';
                    }
                }
            } else {
                $block[$log_id]['success'] = 0;
                $block[$log_id]['msg']     = _AM_USERLOG_FAIL . ' ';
                $block[$log_id]['msg']     .= ('register' === $block[$log_id]['loginOrRegister']) ? _ERRORS : _US_INCORRECTLOGIN;
                $block[$log_id]['color']   = 'RED';
            }
            $block[$log_id]['log_time'] = $this->helper->formatTime($login['log_time'], $this->helper->getConfig('format_date_history'));
            unset($block[$log_id]['pass'], $block[$log_id]['vpass']);
        }

        return $block;
    }

    /**
     * @param        $args
     * @param string $eleNamePrefix
     *
     * @return string
     */
    public function loginregHistoryForm($args, $eleNamePrefix = 'options')
    {
        // require_once XOOPS_ROOT_PATH . "/class/blockform.php"; //reserve for 2.6
        xoops_load('XoopsFormLoader');
        // $form = new \XoopsBlockForm(); //reserve for 2.6
        $form = new \XoopsThemeForm(_AM_USERLOG_LOGIN_REG_HISTORY, 'login_reg_history', '');

        $i = 0;
        // number of items to display element
        $numitemsEle = new \XoopsFormText(_AM_USERLOG_ITEMS_NUM, "{$eleNamePrefix}[{$i}]", 10, 255, (int)$args[$i]);

        ++$i;
        $loginRegRadioEle = new \XoopsFormRadio(_LOGIN . '|' . _REGISTER, "{$eleNamePrefix}[{$i}]", $args[$i]);
        $loginRegRadioEle->addOption(1, _LOGIN);
        $loginRegRadioEle->addOption(2, _REGISTER);
        $loginRegRadioEle->addOption(0, _ALL);

        ++$i;
        $failSucRadioEle = new \XoopsFormRadio(_AM_USERLOG_FAIL . '|' . _AM_USERLOG_SUCCESS, "{$eleNamePrefix}[{$i}]", $args[$i]);
        $failSucRadioEle->addOption(1, _LOGIN . '|' . _REGISTER . ' ' . _AM_USERLOG_FAIL);
        $failSucRadioEle->addOption(2, _LOGIN . '|' . _REGISTER . ' ' . _AM_USERLOG_SUCCESS);
        $failSucRadioEle->addOption(0, _ALL);

        ++$i;
        $inactiveActiveRadioEle = new \XoopsFormRadio(_MA_USER_LEVEL_INACTIVE . '|' . _MA_USER_LEVEL_ACTIVE, "{$eleNamePrefix}[{$i}]", $args[$i]);
        $inactiveActiveRadioEle->addOption(1, _MA_USER_LEVEL_INACTIVE);
        $inactiveActiveRadioEle->addOption(2, _MA_USER_LEVEL_ACTIVE);
        $inactiveActiveRadioEle->addOption(0, _ALL);

        ++$i;
        $lastVisitRadioEle = new \XoopsFormRadio(_AM_USERLOG_LAST_LOGIN, "{$eleNamePrefix}[{$i}]", $args[$i]);
        $lastVisitRadioEle->addOption(1, _NONE);
        $lastVisitRadioEle->addOption(2, _YES);
        $lastVisitRadioEle->addOption(0, _ALL);
        $lastVisitRadioEle->setDescription(_AM_USERLOG_LAST_LOGIN_DSC);

        ++$i;
        $orderEle = new \XoopsFormSelect(_AM_USERLOG_ORDER, "{$eleNamePrefix}[{$i}]", $args[$i]);
        $orderEle->addOption('DESC', _DESCENDING);
        $orderEle->addOption('ASC', _ASCENDING);
        $orderEle->setDescription(_AM_USERLOG_ORDER_DSC);

        // add all elements to form
        $form->addElement($numitemsEle);
        $form->addElement($loginRegRadioEle);
        $form->addElement($failSucRadioEle);
        $form->addElement($inactiveActiveRadioEle);
        $form->addElement($lastVisitRadioEle);
        $form->addElement($orderEle);

        return $form->render();
    }

    // args[0] - number of items to show in block. the default is 10
    // args[1] - stats_type - referral (default), browser, OS
    // args[2] - Sort - stats_link, stats_value (default), time_update
    // args[3] - Order - DESC, ASC default: DESC
    // args[4] - days to look back, default: 30

    /**
     * @param $args
     *
     * @return array|bool
     */
    public function stats_typeShow($args)
    {
        [$from, $to] = StatsOverview::period((int)($args[4] ?? 30));
        $sort        = ['stats_link' => 'name', 'time_update' => 'day'][$args[2]] ?? 'views';
        $rows        = $this->helper->dailyTotals()->top((string)$args[1], $from, $to, (int)$args[0], $sort, (string)$args[3]);
        if ([] === $rows) {
            return ['empty' => DailyTotals::REFERRAL === $args[1] ? _AM_USERLOG_OV_NOREFERRERS : _AM_USERLOG_STATS_NODATA];
        }
        $block = ['stats' => $rows, 'stats_type' => $args[1]];

        return $block;
    }

    /**
     * @param        $args
     * @param string $eleNamePrefix
     *
     * @return string
     */
    public function stats_typeForm($args, $eleNamePrefix = 'options')
    {
        // require_once XOOPS_ROOT_PATH . "/class/blockform.php"; //reserve for 2.6
        xoops_load('XoopsFormLoader');
        // $form = new \XoopsBlockForm(); //reserve for 2.6
        $form = new \XoopsThemeForm(_AM_USERLOG_STATS_TYPE, 'stats_type', '');

        $i = 0;
        // number of items to display element
        $numitemsEle = new \XoopsFormText(_AM_USERLOG_ITEMS_NUM, "{$eleNamePrefix}[{$i}]", 10, 255, (int)$args[$i]);
        ++$i;
        $typeEle = new \XoopsFormSelect(_AM_USERLOG_STATS_TYPE, "{$eleNamePrefix}[{$i}]", $args[$i]);
        $typeEle->addOptionArray([
                                     'referral' => _AM_USERLOG_STATS_REFERRAL,
                                     'browser'  => _AM_USERLOG_STATS_BROWSER,
                                     'OS'       => _AM_USERLOG_STATS_OS,
                                 ]);
        $typeEle->setDescription(_AM_USERLOG_STATS_TYPE_DSC);

        ++$i;
        $sortEle = new \XoopsFormSelect(_AM_USERLOG_SORT, "{$eleNamePrefix}[{$i}]", $args[$i]);
        $sortEle->addOptionArray([
                                     'stats_link'  => _AM_USERLOG_ITEM_NAME,
                                     'stats_value' => _AM_USERLOG_VIEW,
                                     'time_update' => _AM_USERLOG_STATS_TIME_UPDATE,
                                 ]);
        $sortEle->setDescription(_AM_USERLOG_SORT_DSC);

        ++$i;
        $orderEle = new \XoopsFormSelect(_AM_USERLOG_ORDER, "{$eleNamePrefix}[{$i}]", $args[$i]);
        $orderEle->addOption('DESC', _DESCENDING);
        $orderEle->addOption('ASC', _ASCENDING);
        $orderEle->setDescription(_AM_USERLOG_ORDER_DSC);

        // add all elements to form
        $form->addElement($numitemsEle);
        $form->addElement($typeEle);
        $form->addElement($sortEle);
        $form->addElement($orderEle);

        return $form->render();
    }

    // args[0] - number of items to show in block. the default is 10
    // args[1] - module dirname - 0 or empty = all modules

    /**
     * @param $args
     *
     * @return array
     */
    public function modulesadminShow($args)
    {
        xoops_loadLanguage('admin/modulesadmin', 'system');
        if ($this->helper->readsFiles()) {
            $rows = [];
            foreach (FileReport::moduleAdmin($this->helper->fileRows(), (int)$args[0], (string)($args[1] ?? '')) as $row) {
                $rows[] = ['referer' => $row['referer'], 'log_time' => $this->helper->formatTime($row['log_time'] ?? 0), 'link_id' => 0];
            }

            return $this->moduleAdminRows($rows);
        }
        $criteria = new \CriteriaCompo();
        $criteria->add(new \Criteria('module', 'system'), 'AND');
        $criteria->add(new \Criteria('request_method', 'POST'), 'AND'); // only POST method
        $refLike = '%modulesadmin&op=%';
        if (!empty($args[1])) {
            $refLike .= "module={$args[1]}";
        }
        $criteria->add(new \Criteria('referer', $refLike, 'LIKE'), 'AND'); // modules admin

        $modulesadminObjs = $this->helper->getHandler('Log')->getLogs($args[0], 0, $criteria, 'log_id', 'DESC', ['log_id', 'log_time', 'referer'], true); // true => as Obj
        $rows = [];
        foreach ($modulesadminObjs ?: [] as $maObj) {
            $rows[] = ['referer' => $maObj->getVar('referer', 'n'), 'log_time' => $maObj->getLogTime(), 'link_id' => $maObj->getVar('log_id')];
        }

        return $this->moduleAdminRows($rows);
    }

    /**
     * @param list<array{referer: string, log_time: string, link_id: int}> $rows
     *
     * @return array rows for the template
     */
    private function moduleAdminRows(array $rows): array
    {
        $block = [];
        foreach ($rows as $row) {
            $query = [];
            parse_str((string)parse_url((string)$row['referer'], PHP_URL_QUERY), $query);
            $op     = is_string($query['op'] ?? null) ? $query['op'] : '';
            $module = is_string($query['module'] ?? null) ? $query['module'] : '';
            if ('' === $op || '' === $module) {
                continue;
            }
            $constant = '_AM_SYSTEM_MODULES_' . mb_strtoupper($op);
            $block[]  = ['op_lang' => defined($constant) ? constant($constant) : $op, 'module' => $module] + $row;
        }

        return $block;
    }

    /**
     * @return list<array{text: string, time: string, ip: string}> submitted admin forms in plain words
     */
    public function adminActions(int $days, int $limit = 30): array
    {
        if ($this->helper->readsFiles()) {
            $rows = $this->helper->fileRows(0, $days);
        } else {
            $criteria = new \CriteriaCompo(new \Criteria('request_method', 'POST'));
            $criteria->add(new \Criteria('pageadmin', 1));
            $criteria->add(new \Criteria('log_time', time() - $days * 86400, '>'));
            $fields = ['log_id', 'log_time', 'uid', 'uname', 'user_ip', 'url', 'referer', 'pageadmin', 'module', 'module_name', 'request_method', 'post'];
            $rows   = array_map(
                static fn (Log $log): array => array_combine($fields, array_map(static fn (string $f) => $log->getVar($f, 'n'), $fields)),
                $this->helper->getHandler('Log')->getLogs($limit, 0, $criteria, 'log_id', 'DESC', $fields, true)
            );
        }
        $list = [];
        foreach (AdminActions::fromRows($rows, $limit) as $action) {
            $constant = '_AM_USERLOG_SEC_ACT_' . strtoupper($action['action']) . ('' === $action['object'] ? '_FORM' : '');
            $list[]   = [
                'text' => sprintf(constant($constant), $action['uname'], $action['object'], $action['module']),
                'time' => $this->helper->formatTime($action['time'], 'elapse'),
                'ip'   => $action['ip'],
                'action'    => $action['action'],
                'uname'     => (string)$action['uname'],
                'timestamp' => (int)$action['time'],
                'tone'      => in_array($action['action'], [AdminActions::DELETED, AdminActions::UNINSTALLED], true) ? 'warning' : 'neutral',
            ];
        }

        return $list;
    }

    /**
     * Registered users by pages opened, from the logs (so never longer ago than the logs are kept).
     *
     * @return list<array{uid: int, uname: string, views: int, last: string}>
     */
    public function activeUsers(int $days, int $limit = 10): array
    {
        if ($this->helper->readsFiles()) {
            $users = FileReport::users($this->helper->fileRows(0, $days), $limit);
        } else {
            $db     = \XoopsDatabaseFactory::getDatabaseConnection();
            $result = $db->query('SELECT uid, MAX(uname) AS uname, COUNT(*) AS views, MAX(log_time) AS last FROM ' . $db->prefix(USERLOG_DIRNAME . '_log')
                                 . ' WHERE uid > 0 AND log_time > ' . (time() - $days * 86400) . ' GROUP BY uid ORDER BY views DESC, uid ASC', $limit, 0);
            $users  = [];
            while ($db->isResultSet($result) && is_array($row = $db->fetchArray($result))) {
                $users[] = ['uid' => (int)$row['uid'], 'uname' => $row['uname'], 'views' => (int)$row['views'], 'last' => (int)$row['last']];
            }
        }

        return array_map(fn (array $user): array => ['last' => $this->helper->formatTime($user['last'], 'elapse')] + $user, $users);
    }
}
