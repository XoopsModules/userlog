<?php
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
 * @package         userlog include
 * @since           1
 * @author          irmtfan (irmtfan@yahoo.com)
 * @author          XOOPS Project <www.xoops.org> <www.xoops.ir>
 */

use XoopsModules\Userlog;

defined('XOOPS_ROOT_PATH') || die('Restricted access');
require_once __DIR__ . '/common.php';

/**
 * Honours the extra restriction in admin/addon/perm.php.
 */
function xoops_module_pre_update_userlog(\XoopsModule $module): bool
{
    return \XoopsModules\Userlog\Access::isAllowed($GLOBALS['xoopsUser'] ?? null);
}


/**
 * @param \XoopsModule $module
 * @param null        $prev_version
 *
 * @return bool|mixed
 */
function xoops_module_update_userlog(\XoopsModule $module, $prev_version = null)
{
    $ret = true;
    // drop the module list that earlier versions reordered; XOOPS rebuilds it
    \XoopsCache::delete('system_modules_active');
    create_missing_userlog_tables($module);
    Userlog\Setting::getInstance()->cleanCache(); // also the cached block results
    // first db update
    if (100 == $prev_version) {
        $ret = update_userlog_v100($module);
    }
    if ($prev_version < 114) {
        $ret = update_userlog_v114($module);
    }
    if ($prev_version < 115) {
        $ret = update_userlog_v115($module);
    }
    if ($prev_version < 116) {
        $ret = update_userlog_v116($module);
    }
    if ($prev_version < 121) {
        $ret = update_userlog_v121($module) && $ret;
    }

    return $ret;
}

/**
 * Tables that this copy of the module does not have yet, from the same file the installer uses.
 */
function create_missing_userlog_tables(\XoopsModule $module): void
{
    $db = \XoopsDatabaseFactory::getDatabaseConnection();
    preg_match_all('/CREATE TABLE (userlog_\w+) (\(.*?\)\s*ENGINE = InnoDB);/s', (string)file_get_contents(dirname(__DIR__) . '/sql/mysql.sql'), $tables, PREG_SET_ORDER);
    foreach ($tables as [, $name, $definition]) {
        if (!$db->exec('CREATE TABLE IF NOT EXISTS ' . $db->prefix($name) . ' ' . $definition)) {
            $module->setErrors('Database update failed: ' . $db->error());
        }
    }
}

// update database from v1 to 1.01 (Beta1 to RC1)
// module_name VARCHAR(25) change to VARCHAR(50)
/**
 * @param \XoopsModule $module
 *
 * @return bool
 */
function update_userlog_v100(\XoopsModule $module)
{
    $field = 'module_name';
    /** @var Userlog\Helper $helper */
    $helper = Userlog\Helper::getInstance();
    $ret    = $helper->getHandler('Log')->showFields($field);
    preg_match_all('!\d+!', $ret[$field]['Type'], $nums);
    // only change if module_name Type was VARCHAR(25)
    if (25 == $nums[0][0]) {
        $ret2 = $helper->getHandler('Log')->changeField($field, "VARCHAR(50) NOT NULL default ''");
    } else {
        $ret2 = true;
        $module->setErrors("Your table field ({$field}) with size {$ret[$field]['Type']} don't need change.");
    }

    return $ret2;
}

// add ",active,inside,outside,unset_pass" to all settings
/**
 * @param \XoopsModule $module
 *
 * @return bool
 */
function update_userlog_v114(\XoopsModule $module)
{
    /** @var Userlog\Helper $helper */
    $helper     = Userlog\Helper::getInstance();
    $logsetsObj = $helper->getHandler('Setting')->getAll();
    $ret        = true;
    foreach ($logsetsObj as $setObj) {
        $options = Userlog\Json::decodeList($setObj->getVar('options', 'n'));
        if (in_array('active', $options, true)) {
            continue;
        }
        $setObj->setVar('options', Userlog\Json::encode(array_merge($options, ['active', 'inside', 'outside', 'unset_pass'])));
        if (!$setObj->storeSet(true)) {
            $ret = false;
            $module->setErrors(_AM_USERLOG_SET_ERROR . ' id=' . $setObj->set_id() . ' options=' . $setObj->options());
        }
    }

    return $ret;
}

/**
 * @param \XoopsModule $module
 *
 * @return mixed
 */
function update_userlog_v115(\XoopsModule $module)
{
    /** @var Userlog\Helper $helper */
    $helper = Userlog\Helper::getInstance();
    // Only change the field from INDEX to UNIQUE if it is not unique
    // if (isset($indexArr[0]["Non_unique"]) || $indexArr[0]["Non_unique"] == 1) { }
    // change the index in _stats table
    if (!$ret = $helper->getHandler('Stats')->changeIndex('stats_type_link_period', ['stats_type', 'stats_link', 'stats_period'], 'UNIQUE')) {
        $module->setErrors("'stats_type_link_period' index is not changed to unique. Warning: do not use module until you change this index to unique.");
    }
    // drop the index in _log table
    if (!$ret = $helper->getHandler('Log')->dropIndex('log_id_uid')) {
        $module->setErrors("'log_id_uid' index is not dropped.");
    }
    // add the index in _log table
    if (!$ret = $helper->getHandler('Log')->addIndex('log_time', ['log_time'])) {
        $module->setErrors("'log_time' index is not added.");
    }

    return $ret;
}

/**
 * @param \XoopsModule $module
 *
 * @return bool
 */
function update_userlog_v116(\XoopsModule $module)
{
    // remove old html template files
    $template_directory = XOOPS_ROOT_PATH . '/modules/' . $module->getVar('dirname', 'n') . '/templates/';
    $template_list      = array_diff(scandir($template_directory, SCANDIR_SORT_NONE), ['..', '.']);
    foreach ($template_list as $k => $v) {
        $fileinfo = new \SplFileInfo($template_directory . $v);
        if ('html' === $fileinfo->getExtension() && 'index.html' !== $fileinfo->getFilename()) {
            @unlink($template_directory . $v);
        }
    }

    return true;
}

/**
 * Widen user_ip so that IPv6 addresses fit.
 *
 * @param \XoopsModule $module
 *
 * @return bool
 */
function update_userlog_v121(\XoopsModule $module)
{
    $db  = \XoopsDatabaseFactory::getDatabaseConnection();
    $log = $db->prefix('userlog_log');
    $ret = true;
    foreach (userlog_v121_statements($log) as $sql) {
        if (!$db->exec($sql)) {
            $module->setErrors('Database update failed: ' . $db->error());

            return false;
        }
    }

    // settings: comma separated strings to JSON lists
    $set    = $db->prefix('userlog_set');
    $result = $db->query("SELECT set_id, options, scope FROM {$set}");
    while (false !== ($row = $db->fetchArray($result))) {
        $options = Userlog\Json::encode(Userlog\Json::decodeList($row['options']));
        $scope   = Userlog\Json::decodeList($row['scope']);
        $scope   = $scope ? Userlog\Json::encode($scope) : '';
        $sql     = "UPDATE {$set} SET options = " . $db->quote($options) . ', scope = ' . $db->quote($scope) . ' WHERE set_id = ' . (int)$row['set_id'];
        $ret     = $db->exec($sql) && $ret;
    }
    // cached copies of the settings are rebuilt from the database
    Userlog\Setting::getInstance()->cleanCache();

    return $ret;
}

/**
 * Changes of the log table for 1.21. Every statement can safely run again.
 *
 * @return list<string>
 */
function userlog_v121_statements(string $log): array
{
    return [
        "ALTER TABLE {$log}
            MODIFY log_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
            MODIFY user_ip VARCHAR(45) NOT NULL DEFAULT '',
            MODIFY `groups` VARCHAR(255) NOT NULL DEFAULT '',
            MODIFY zget MEDIUMTEXT NOT NULL,
            MODIFY request MEDIUMTEXT NOT NULL,
            MODIFY files MEDIUMTEXT NOT NULL,
            MODIFY env MEDIUMTEXT NOT NULL,
            MODIFY session MEDIUMTEXT NOT NULL,
            MODIFY cookie MEDIUMTEXT NOT NULL,
            MODIFY header MEDIUMTEXT NOT NULL,
            MODIFY logger MEDIUMTEXT NOT NULL",
        // "g1g2" becomes "[1,2]"
        "UPDATE {$log} SET `groups` = CONCAT('[', REPLACE(SUBSTRING(`groups`, 2), 'g', ','), ']') WHERE `groups` LIKE 'g%'",
    ];
}
