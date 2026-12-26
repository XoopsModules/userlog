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
 * @package         userlog admin
 * @since           1
 * @author          irmtfan (irmtfan@yahoo.com)
 * @author          XOOPS Project <www.xoops.org> <www.xoops.ir>
 */

use XoopsModules\Userlog;

require_once __DIR__ . '/admin_header.php';

xoops_cp_header();

$adminObject = \Xmf\Module\Admin::getInstance();
/** @var Userlog\Helper $helper */
$helper = Userlog\Helper::getInstance();

// trims the log table and the log files to their limits
$statsObj = Userlog\Stats::getInstance();
$statsObj->updateAll('log', 100); // prob = 100
$statsObj->updateAll('file', 100); // prob = 100

$settings = (int)$helper->getHandler('Setting')->getCount();
$counts   = $helper->logCounts();
// if no set in database - start with a setting!
if (0 === $settings) {
    $adminObject->addItemButton(_AM_USERLOG_SET_ADD, 'setting.php');
} else {
    $adminObject->addInfoBox(_AM_USERLOG_SUMMARY);
    $adminObject->addInfoBoxLine('<a href="logs.php?options[referer]=del&options[request_method]=POST">' . _AM_USERLOG_SUMMARY_DELETED . '</a>');
    $adminObject->addInfoBoxLine('<a href="logs.php?options[admin]=1">' . _AM_USERLOG_SUMMARY_ADMIN . '</a>');
    $adminObject->addInfoBoxLine('<a href="logs.php?options[referer]=google.com">' . _AM_USERLOG_SUMMARY_GOOGLE . '</a>');
}
$adminObject->addInfoBox(_AM_USERLOG_OV_STORED);
$lines = [
    _AM_USERLOG_TODAY                  => $counts['today'],
    sprintf(_AM_USERLOG_OV_PERIOD, 7)  => $counts['week'],
    sprintf(_AM_USERLOG_OV_PERIOD, 30) => $counts['month'],
    _AM_USERLOG_ALL                    => $counts['all'],
    _AM_USERLOG_STATS_FILE             => $helper->getAllLogFiles()[1],
    _AM_USERLOG_OV_SETTINGS            => $settings,
];
foreach ($lines as $label => $number) {
    $adminObject->addInfoBoxLine($label . ': <b>' . number_format((int)$number) . '</b>');
}
// can the web server write the logs? (permission numbers mean little on Windows)
$logFolder = $helper->getConfig('logfilepath') . '/' . USERLOG_DIRNAME;
$writable  = is_dir($logFolder) ? is_writable($logFolder) : is_writable($helper->getConfig('logfilepath'));
$adminObject->addConfigBoxLine("<span class='bold " . ($writable ? 'green' : 'red') . "'>" . sprintf($writable ? _AM_USERLOG_FOLDER_OK : _AM_USERLOG_FOLDER_ERROR, $logFolder) . '</span>', 'default');
$adminObject->addConfigBoxLine("<span class='bold " . ($helper->getConfig('status') ? 'green' : 'red') . "'>" . _MI_USERLOG_STATUS . ' ' . ($helper->getConfig('status') ? _MI_USERLOG_ACTIVE : _MI_USERLOG_IDLE) . '</span>', 'default');

$adminObject->displayNavigation(basename(__FILE__));
$adminObject->displayButton('left');
$adminObject->displayIndex();

xoops_cp_footer();
