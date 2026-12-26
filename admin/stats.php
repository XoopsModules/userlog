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

use Xmf\Request;
use XoopsModules\Userlog;

require_once __DIR__ . '/admin_header.php';
require_once XOOPS_ROOT_PATH . '/class/pagenav.php';
xoops_cp_header();
/** @var Userlog\Helper $helper */
$helper   = Userlog\Helper::getInstance();
$queryObj = Userlog\Query::getInstance();

// Where do we start ?
$startentry       = Request::getInt('startentry', 0);
$limitentry       = Request::getInt('limitentry', 10);
$sortentry        = Request::getString('sortentry', 'count');
$orderentry       = Request::getString('orderentry', 'DESC');
$modules          = Request::getArray('modules');
$moduleScriptItem = Request::getArray('moduleScriptItem');
$log_timeGT       = Request::getInt('log_timeGT', 30);
$withAdmin        = Request::getBool('withAdmin', false);
$days             = Request::getInt('days', 30);
$days             = in_array($days, Userlog\StatsOverview::PERIODS, true) ? $days : 30;
$users            = array_map('intval', Request::getArray('users', [-1])) ?: [-1];
$groups           = array_map('intval', Request::getArray('groups', [0])) ?: [0];
$sortentry        = in_array($sortentry, ['count', 'module', 'module_name', 'module_count'], true) ? $sortentry : 'count';
$orderentry       = 'ASC' === strtoupper($orderentry) ? 'ASC' : 'DESC';

$adminObject = \Xmf\Module\Admin::getInstance();

// START overview from the daily totals
$totals = $helper->dailyTotals();
$since  = $totals->since();
$sum    = static fn (array $perDay): array => [array_sum(array_column($perDay, 'views')), array_sum(array_column($perDay, 'visitors'))];

[$from, $to]         = Userlog\StatsOverview::period($days);
[$oldFrom, $oldTo]   = Userlog\StatsOverview::period($days, 1);
$perDay              = $totals->perDay($from, $to);
[$views, $visitors]  = $sum($perDay);
[$oldViews, $oldVisitors] = $sum($totals->perDay($oldFrom, $oldTo));
$comparable          = '' !== $since && $since <= $oldFrom;
$changeText          = static function (?int $change) use ($days): string {
    return null === $change ? _AM_USERLOG_OV_NOCHANGE : sprintf(_AM_USERLOG_OV_CHANGE, ($change > 0 ? '+' : '') . $change, $days);
};
$formatDay           = static fn (string $day): string => date(_SHORTDATESTRING, (int)strtotime($day . ' 12:00'));
$chart               = Userlog\StatsOverview::chart($perDay);
foreach ($chart['columns'] as $i => $column) {
    $chart['columns'][$i]['label'] = $formatDay($column['from']) . ($column['from'] === $column['to'] ? '' : ' - ' . $formatDay($column['to']));
}
$dirNames    = $helper->getModules();
$moduleViews = [];
foreach ($totals->modules($from, $to) as $dir => $count) {
    $moduleViews[] = ['name' => 'system-root' === $dir ? _YOURHOME : ($dirNames[$dir] ?? $dir), 'views' => $count];
}
$counts = $helper->logCounts();

$GLOBALS['xoopsTpl']->assign([
    'days'        => $days,
    'periods'     => Userlog\StatsOverview::PERIODS,
    'tiles'       => [
        ['title' => _AM_USERLOG_OV_VIEWS, 'value' => number_format($views), 'note' => $changeText(Userlog\StatsOverview::change($views, $oldViews, $comparable))],
        ['title' => _AM_USERLOG_OV_VISITORS, 'value' => number_format($visitors), 'note' => $changeText(Userlog\StatsOverview::change($visitors, $oldVisitors, $comparable)), 'hint' => _AM_USERLOG_OV_VISITORS_DSC],
        ['title' => _AM_USERLOG_OV_PER_VISITOR, 'value' => $visitors ? number_format($views / $visitors, 1) : '-', 'note' => ''],
    ],
    'chart'       => $chart,
    'chartTitle'  => $days > 90 ? _AM_USERLOG_OV_PER_WEEK : _AM_USERLOG_OV_PER_DAY,
    'countedNote' => '' === $since
        ? ($helper->getHandler('Setting')->getCount() ? _AM_USERLOG_OV_EMPTY : _AM_USERLOG_OV_NOSETTING)
        : sprintf(_AM_USERLOG_OV_COUNTED, $formatDay($since)),
    'topPages'    => $totals->top(Userlog\DailyTotals::PAGE, $from, $to),
    'moduleViews' => $moduleViews,
    'referrers'   => $totals->top(Userlog\DailyTotals::REFERRAL, $from, $to),
    'browsers'    => $totals->top(Userlog\DailyTotals::BROWSER, $from, $to, 6),
    'systems'     => $totals->top(Userlog\DailyTotals::SYSTEM, $from, $to, 6),
    'activeUsers' => $queryObj->activeUsers($days),
    'stored'      => [
        _AM_USERLOG_TODAY        => $counts['today'],
        sprintf(_AM_USERLOG_OV_PERIOD, 7)  => $counts['week'],
        sprintf(_AM_USERLOG_OV_PERIOD, 30) => $counts['month'],
        _AM_USERLOG_ALL          => $counts['all'],
        _AM_USERLOG_STATS_FILE   => $helper->getAllLogFiles()[1],
    ],
    'loginsHistory' => $queryObj->loginregHistoryShow([10, 0, 0, 0, 0, 'DESC']),
    'moduleAdmin'   => $queryObj->modulesadminShow([10]),
]);
// END overview

// START module - script - item
$module = [];
// items
foreach ($moduleScriptItem as $key => $item) {
    $module_script_item = explode('-', $item); // news:article.php-storyid news:index.php-storytopic => $module["news"]=array("storyid","storytopic");
    $module_script      = explode(':', $module_script_item[0]); //  news:article.php => $module_script = array(news,article.php);
    if (!isset($module[$module_script[0]])) {
        $module[$module_script[0]]['item_name'] = [];
        $module[$module_script[0]]['script']    = array_slice($module_script, 1);
    }
    $module[$module_script[0]]['script']      = array_unique(array_merge($module[$module_script[0]]['script'], array_slice($module_script, 1)));
    $module[$module_script[0]]['item_name'][] = $module_script_item[1];
}
// add modules dont have item_name
foreach ($modules as $dir) {
    if (!isset($module[$dir])) {
        $module[$dir] = null;
    }
}
// END module - script - item
$loglogObj = Userlog\Log::getInstance();

// get items views
$queried = Request::hasVar('limitentry');
$items   = !$queried ? [] : $loglogObj->getViews($limitentry, $startentry, $sortentry, $orderentry, $module, $log_timeGT, (-1 != $users[0]) ? $users : [], (0 != $groups[0]) ? $groups : [], 0, $withAdmin);
$GLOBALS['xoopsTpl']->assign('queried', $queried);
$GLOBALS['xoopsTpl']->assign('sortentry', $sortentry);
$GLOBALS['xoopsTpl']->assign('items', $items);
// SRART form
$form = new \XoopsThemeForm(_AM_USERLOG_OV_QUERY, 'views', 'stats.php', 'post', true);
// number of items to display element
$limitEl = new \XoopsFormText(_AM_USERLOG_ITEMS_NUM, 'limitentry', 10, 255, $limitentry);
$sortEl  = new \XoopsFormSelect(_AM_USERLOG_SORT, 'sortentry', $sortentry);
$sortEl->addOptionArray([
                            'count'        => _AM_USERLOG_VIEW,
                            'module'       => _AM_USERLOG_MODULE,
                            'module_name'  => _AM_USERLOG_MODULE_NAME,
                            'module_count' => _AM_USERLOG_VIEW_MODULE,
                        ]);
$sortEl->setDescription(_AM_USERLOG_SORT_DSC);
$orderEl = new \XoopsFormSelect(_AM_USERLOG_ORDER, 'orderentry', $orderentry);
$orderEl->addOption('DESC', _DESCENDING);
$orderEl->addOption('ASC', _ASCENDING);
$orderEl->setDescription(_AM_USERLOG_ORDER_DSC);
// modules, items elements
$moduleObjs = $helper->getModules([], null, true);
$itemLinks  = [];
foreach ($moduleObjs as $mObj) {
    $dirNames[$mObj->dirname()] = $mObj->name();
    $not_config                 = $mObj->getInfo('notification');
    if (!empty($not_config['category'])) {
        foreach ($not_config['category'] as $category) {
            if (!empty($category['item_name'])) {
                $script                                                                     = is_array($category['subscribe_from']) ? implode(':', $category['subscribe_from']) : $category['subscribe_from'];
                $itemLinks[$mObj->dirname() . ':' . $script . '-' . $category['item_name']] = $mObj->dirname() . '/' . $script . '?' . $category['item_name'] . '=ITEM_ID';
            }
        }
    }
}
$moduleEl = new \XoopsFormSelect(_AM_USERLOG_MODULES, 'modules', $modules, 5, true);
$moduleEl->addOptionArray($dirNames);
$itemsEl = new \XoopsFormSelect(_AM_USERLOG_ITEMS, 'moduleScriptItem', $moduleScriptItem, 5, true);
$itemsEl->addOptionArray($itemLinks);
$itemsEl->setDescription(_AM_USERLOG_ITEMS_DSC);

$timeEl = new \XoopsFormText(_AM_USERLOG_LOG_TIMEGT, 'log_timeGT', 10, 255, $log_timeGT);
$timeEl->setDescription(_AM_USERLOG_LOG_TIMEGT_FORM);

$userRadioEl = new \XoopsFormRadio(_AM_USERLOG_UID, 'users', $users[0]);
$userRadioEl->addOption(-1, _ALL);
$userRadioEl->addOption((-1 != $users[0]) ? $users[0] : 0, _SELECT); // if no user in selection box it select uid=0 anon users
$userRadioEl->setExtra("onchange=\"var el=document.getElementById('users'); el.disabled=(this.id == 'users1'); if (!el.value) {el.value= this.value}\""); // if user dont select any option it select "all"
$userSelectEl = new \XoopsFormSelectUser(_AM_USERLOG_UID, 'users', true, $users, 3, true);
$userEl       = new \XoopsFormLabel(_AM_USERLOG_UID, $userRadioEl->render() . $userSelectEl->render());

$groupRadioEl = new \XoopsFormRadio(_AM_USERLOG_GROUPS, 'groups', $groups[0]);
$groupRadioEl->addOption(0, _ALL);
$groupRadioEl->addOption((0 != $groups[0]) ? $groups[0] : 2, _SELECT); // if no group in selection box it select gid=2 registered users
$groupRadioEl->setExtra("onchange=\"var el=document.getElementById('groups'); el.disabled=(this.id == 'groups1'); if (!el.value) {el.value= this.value}\""); // if group dont select any option it select "all"
$groupSelectEl = new \XoopsFormSelectGroup(_AM_USERLOG_GROUPS, 'groups', true, $groups, 3, true);
$groupEl       = new \XoopsFormLabel(_AM_USERLOG_GROUPS, $groupRadioEl->render() . $groupSelectEl->render());

$submitEl = new \XoopsFormButton(_SUBMIT, 'submitlogs', _SUBMIT, 'submit');
// add all elements to form
$form->addElement($limitEl);
$form->addElement(new \XoopsFormRadioYN(_AM_USERLOG_OV_WITH_ADMIN, 'withAdmin', (int)$withAdmin));
$form->addElement($moduleEl);
$form->addElement($itemsEl);
$form->addElement($timeEl);
$form->addElement($userEl);
$form->addElement($groupEl);
$form->addElement($sortEl);
$form->addElement($orderEl);
$form->addElement($submitEl);
$GLOBALS['xoopsTpl']->assign('form', $form->render());
$GLOBALS['xoopsTpl']->assign('logo', $adminObject->displayNavigation(basename(__FILE__)));
// template
$template_main = USERLOG_DIRNAME . '_admin_stats.tpl';
if (!empty($template_main)) {
    $GLOBALS['xoopsTpl']->display("db:{$template_main}");
}
xoops_cp_footer();
