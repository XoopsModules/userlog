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

use Xmf\Request;
use XoopsModules\Userlog;

defined('XOOPS_ROOT_PATH') || die('Restricted access');
// to insure include only once
if (defined('USERLOG_LOG_DEFINED')) {
    return;
}
define('USERLOG_LOG_DEFINED', true);

require_once __DIR__ . '/common.php';
$moduleDirName = basename(dirname(__DIR__));
/** @var Userlog\Helper $helper */
$helper = Userlog\Helper::getInstance();
if (!$helper->getConfig('status')) {
    return;
}
$logsetObj = Userlog\Setting::getInstance();
$statsObj  = Userlog\Stats::getInstance();
$setting   = $scope = '';
// getSet() returns false when no setting matches
list($setting, $scope) = $logsetObj->getSet() ?: ['', ''];

// if there is a setting and setting is active
$setting = Userlog\Json::decodeList($setting);
if (in_array('active', $setting, true)) {
    // check scope
    $scope_arr = Userlog\Json::decodeList($scope);
    if ($scope_arr) { // empty scope means ALL
        // if this URI is not in scope return
        if (!in_array($helper->getLogModule()->dirname(), $scope_arr, true)) {
            return true;
        }
    }

    // Pages outside any module use the System module object; its name is still a language constant.
    if ('system-root' === $helper->getLogModule()->dirname()) {
        xoops_loadLanguage('modinfo', 'system');
        if (defined('_MI_SYSTEM_NAME')) {
            $helper->getLogModule()->setVar('name', _MI_SYSTEM_NAME);
        }
    }

    // get log values
    $tolog = $logsetObj->getOptions($setting, 'value');
    // the daily totals do not depend on which fields the setting records
    $visit = $logsetObj->getOptions(['uid', 'user_ip', 'user_agent', 'script', 'referer', 'pagetitle', 'pageadmin', 'module', 'request_method'], 'value');
    // check if all values are empty
    if (empty($tolog)) {
        return true;
    }

    // if there is referer option inside/outside
    if ((empty($tolog['outside']) || empty($tolog['inside'])) && !empty(Request::getString('HTTP_REFERER', '', 'SERVER'))) {
        // if referer is outside
        if (false === mb_strpos(Request::getString('HTTP_REFERER', '', 'SERVER'), XOOPS_URL)) {
            if (empty($tolog['outside'])) {
                return true;
            }
        } else {
            if (empty($tolog['inside'])) {
                return true;
            }
        }
    }
    // Views below read the module manifest, so use the real folder name. The stored values
    // were read above and keep 'system-root' for pages outside any module.
    if ('system-root' === $helper->getLogModule()->dirname()) {
        $helper->getLogModule()->setVar('dirname', 'system');
    }

    // create log
    $logObj = $helper->getHandler('Log')->create();

    // store: 1->db 2->file 3->both; a setting that names neither goes to file
    $logObj->store = !empty($tolog['store_db']) ? $tolog['store_db'] : 0;
    if (!empty($tolog['store_file'])) {
        $logObj->store += $tolog['store_file'] * 2;
    }
    $logObj->store = $logObj->store ?: 2;

    // logger
    if (!empty($tolog['logger'])) {
        xoops_loadLanguage('logger');
        $GLOBALS['xoopsLogger']->activated = true;
        //$GLOBALS['xoopsLogger']->enableRendering();
    }

    // which item (article, topic, ...) this page shows
    $logObj->setVar('script', $visit['script'] ?? '');
    $logObj->setItem();
    $pageView = Userlog\PageView::fromEntry(
        ['item_name' => $logObj->item_name(), 'item_id' => $logObj->item_id()] + $visit,
        $_SERVER,
        defined('USERLOG_REDIRECT') || http_response_code() >= 300
    );
    $isWebmaster = $helper->getUser() && in_array((int)XOOPS_GROUP_ADMIN, array_map('intval', $helper->getUser()->getGroups()), true);
    if ($pageView && !($isWebmaster && $helper->getConfig('skipadmins'))) {
        $helper->dailyTotals()->record($pageView, XOOPS_URL, (int)($helper->getConfig('keepstats') ?? Userlog\DailyTotals::MAX_DAYS));
    }
    if (!empty($tolog['views'])) {
        // add to save for file
        $tolog['item_name'] = $logObj->item_name();
        $tolog['item_id']   = $logObj->item_id();
    }

    // remove used settings that should not be logged
    unset($tolog['active'], $tolog['inside'], $tolog['outside'], $tolog['unset_pass'], $tolog['store_db'], $tolog['store_file'], $tolog['views']);

    // store log
    $logObj->store($tolog, true);
    // update all time stats
    $statsObj->updateAll('log', $helper->getConfig('probstats')); // default prob = 10
}
// update all time stats
$statsObj->updateAll('log', $helper->getConfig('probstatsallhit')); // default prob = 1
