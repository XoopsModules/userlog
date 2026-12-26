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

$moduleWorkspace->header();
/** @var Userlog\Helper $helper */
$helper = Userlog\Helper::getInstance();

// trims the log table and the log files to their limits
$statsObj = Userlog\Stats::getInstance();
$statsObj->updateAll('log', 100); // prob = 100
$statsObj->updateAll('file', 100); // prob = 100

$settings = (int)$helper->getHandler('Setting')->getCount();
$counts   = $helper->logCounts();
// can the web server write the logs? (permission numbers mean little on Windows)
$logFolder = $helper->getConfig('logfilepath') . '/' . USERLOG_DIRNAME;
$writable  = is_dir($logFolder) ? is_writable($logFolder) : is_writable($helper->getConfig('logfilepath'));

if ($moduleWorkspace->modern()) {
    $failures = $helper->failedLogins()->count(time() - 86400);
    $expiring = $helper->expiringLogFiles();
    // most urgent first
    $attention = array_values(array_filter([
        $writable ? null : ['label' => _AM_USERLOG_HOME_FOLDER, 'url' => 'file.php', 'icon' => 'triangle-exclamation', 'detail' => $logFolder],
        $helper->getConfig('status') ? null : ['label' => _AM_USERLOG_HOME_IDLE, 'url' => XOOPS_URL . '/modules/system/admin.php?fct=preferences&op=showmod&mod=' . (int)$helper->getModule()->getVar('mid'), 'icon' => 'pause'],
        $settings ? null : ['label' => _AM_USERLOG_HOME_NOSETTING, 'url' => 'setting.php#setting', 'icon' => 'plus'],
        $failures ? ['label' => _AM_USERLOG_HOME_FAILED, 'url' => 'security.php?days=1', 'icon' => 'shield-halved', 'count' => $failures] : null,
        $expiring ? ['label' => _AM_USERLOG_HOME_EXPIRING, 'url' => 'file.php', 'icon' => 'clock', 'count' => count($expiring)] : null,
    ]));
    [$from, $to] = Userlog\StatsOverview::period(7);
    $week        = $helper->dailyTotals()->perDay($from, $to);
    $protector   = null !== Userlog\ProtectorBridge::create();
    $activity    = [];
    foreach (array_slice(Userlog\Query::getInstance()->adminActions(7), 0, 5) as $action) {
        $activity[] = [
            'label'     => $action['text'],
            'url'       => 'security.php',
            'status'    => constant('_AM_USERLOG_HOME_ACT_' . strtoupper($action['action'])),
            'tone'      => $action['tone'],
            'author'    => $action['uname'],
            'timestamp' => $action['timestamp'],
            'date'      => $action['time'],
        ];
    }
    $health = '';
    foreach ([
        [sprintf($writable ? _AM_USERLOG_FOLDER_OK : _AM_USERLOG_FOLDER_ERROR, $logFolder), $writable],
        [_MI_USERLOG_STATUS . ' ' . ($helper->getConfig('status') ? _MI_USERLOG_ACTIVE : _MI_USERLOG_IDLE), (bool)$helper->getConfig('status')],
        [$protector ? _AM_USERLOG_HOME_PROTECTOR : _AM_USERLOG_HOME_NOPROTECTOR, $protector],
    ] as [$text, $good]) {
        $health .= '<li>' . ($good ? '' : '<b>! </b>') . htmlspecialchars($text, ENT_QUOTES) . '</li>';
    }
    $moduleWorkspace->home($attention, [
        sprintf(_AM_USERLOG_HOME_VIEWS, 7)    => (int)array_sum(array_column($week, 'views')),
        sprintf(_AM_USERLOG_HOME_VISITORS, 7) => (int)array_sum(array_column($week, 'visitors')),
        _AM_USERLOG_HOME_TODAY                => (int)$counts['today'],
        _AM_USERLOG_OV_SETTINGS               => $settings,
    ], $activity, '<ul class="ul-health">' . $health . '</ul>');
    $moduleWorkspace->footer();

    return;
}

$adminObject = \Xmf\Module\Admin::getInstance();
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
$adminObject->addConfigBoxLine("<span class='bold " . ($writable ? 'green' : 'red') . "'>" . sprintf($writable ? _AM_USERLOG_FOLDER_OK : _AM_USERLOG_FOLDER_ERROR, $logFolder) . '</span>', 'default');
$adminObject->addConfigBoxLine("<span class='bold " . ($helper->getConfig('status') ? 'green' : 'red') . "'>" . _MI_USERLOG_STATUS . ' ' . ($helper->getConfig('status') ? _MI_USERLOG_ACTIVE : _MI_USERLOG_IDLE) . '</span>', 'default');

$moduleWorkspace->navigation($adminObject, basename(__FILE__));
$adminObject->displayButton('left');
$adminObject->displayIndex();

$moduleWorkspace->footer();
