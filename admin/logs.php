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
$moduleWorkspace->header();
$moduleWorkspace->navigation(\Xmf\Module\Admin::getInstance(), basename(__FILE__));
/** @var Userlog\Helper $helper */
$helper = Userlog\Helper::getInstance();
// Where do we start ?
$startentry = Request::getInt('startentry', 0);
$limitentry = Request::getInt('limitentry', $helper->getConfig('logs_perpage'));
$sortentry  = Request::getString('sortentry', 'log_id');
$orderentry = Request::getString('orderentry', 'DESC');

$options   = Request::getArray('options');
$engine    = Request::getString('engine', $helper->getConfig('engine'));
$file      = Request::getArray('file', $helper->getConfig('file'));
$opentry   = Request::getString('op', '', 'post');
$log_id    = Request::getArray('log_id', [], 'post');
$logsetObj = Userlog\Setting::getInstance();
// START build Criteria for database
// get var types int, text, bool , ...
$type_vars = $logsetObj->getOptions('', 'type');
// only real columns may reach a query
$columns    = array_diff(array_keys($type_vars), ['active', 'inside', 'outside', 'unset_pass', 'store_file', 'store_db', 'views']);
$options    = array_filter($options, static fn ($val, $key): bool => is_string($val) && '' !== trim($val) && in_array(preg_replace('/(GT|LT)$/', '', (string)$key), $columns, true), ARRAY_FILTER_USE_BOTH);
$sortentry  = in_array($sortentry, $columns, true) ? $sortentry : 'log_id';
$orderentry = 'ASC' === strtoupper($orderentry) ? 'ASC' : 'DESC';
$engine     = 'file' === $engine ? 'file' : 'db';
//$query_types = array("="=>"",">"=>"GT", "<"=>"LT");
$criteria = new \CriteriaCompo();
foreach ($options as $key => $val) {
    // deal with greater than and lower than
    $tt = mb_substr($key, -2);
    switch ($tt) {
        case 'GT':
            $op = mb_substr($key, 0, -2);
            $t  = '>';
            break;
        case 'LT':
            $op = mb_substr($key, 0, -2);
            $t  = '<';
            break;
        default:
            $op = $key;
            $t  = '=';
            break;
    }
    $criteria_q[$key]  = new \CriteriaCompo();
    $val_arr           = explode(',', $val);
    $query_array[$key] = "options[{$key}]=" . rawurlencode($val); // to keep options in url. very important
    if ('groups' === $op) {
        foreach ($val_arr as $qry) {
            $not = str_starts_with($qry, '!');
            foreach (Userlog\Json::groupPatterns((int)ltrim($qry, '!g ')) as $pattern) {
                $criteria_q[$key]->add(new \Criteria($op, $pattern, $not ? 'NOT LIKE' : 'LIKE'), $not ? 'AND' : 'OR');
            }
        }
    } elseif ('text' === $type_vars[$op]) {
        foreach ($val_arr as $qry) {
            // if !QUERY eg: !logs.php,views.php
            if (0 === mb_strpos($qry, '!')) {
                $criteria_q[$key]->add(new \Criteria($op, '%' . mb_substr($qry, 1) . '%', 'NOT LIKE'), 'AND');
            } else {
                $criteria_q[$key]->add(new \Criteria($op, '%' . $qry . '%', 'LIKE'), 'OR');
            }
        }
    } else {
        // if there is one value - deal with =, > ,<
        if (1 == count($val_arr)) {
            $val_int = $val_arr[0];
            if ('log_time' === $op || 'last_login' === $op) {
                $val_int = time() - $helper->getSinceTime($val_int);
            }
            // query is one int $t (=, < , >)
            $criteria_q[$key]->add(new \Criteria($op, $val_int, $t));
        } else {
            // query is an array of int separate with comma. use OR ???
            $criteria_q[$key]->add(new \Criteria($op, array_map('trim', $val_arr), 'IN'));
        }
    }
    // add criteria
    $criteria->add($criteria_q[$key]);
}
// END build Criteria for database

// parse query page
if (!empty($query_array)) {
    $query_page = implode('&amp;', array_values($query_array));
}
// create query entry
$query_entry = '&amp;engine=' . $engine . '&amp;limitentry=' . $limitentry . '&amp;sortentry=' . $sortentry . '&amp;orderentry=' . $orderentry;
if ('file' === $engine) {
    foreach ($file as $oneFile) {
        $query_entry .= '&amp;file[]=' . rawurlencode((string)$oneFile);
    }
}

// START delete/purge
$confirm = Request::getString('confirm', 0, 'post');
if ('' !== $opentry && !$GLOBALS['xoopsSecurity']->check()) {
    redirect_header('logs.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
}
if ('del' === $opentry && !empty($confirm)) {
    if ('db' === $engine) {
        // delete logs in database
        $statsObj = Userlog\Stats::getInstance();
        if (is_numeric($log_id[0] ?? null)) {
            $log_id        = array_map('intval', $log_id);
            $criteriaLogId = new \CriteriaCompo();
            $criteriaLogId->add(new \Criteria('log_id', '(' . implode(',', $log_id) . ')', 'IN'));
            $numDel = $statsObj->delete('log', 0, 0, $criteriaLogId);
            redirect_header('logs.php?op=' . $query_entry . (!empty($query_page) ? '&amp;' . $query_page : ''), 1, sprintf(_AM_USERLOG_LOG_DELETE_SUCCESS, $numDel));
        } elseif ('bulk' === ($log_id[0] ?? null)) {
            $numDel = $statsObj->delete('log', 0, 0, $criteria);
            redirect_header('logs.php?op=' . $query_entry, 10, sprintf(_AM_USERLOG_LOG_DELETE_SUCCESS_QUERY, $numDel, $query_page));
        }
        redirect_header('logs.php?op=' . $query_entry . (!empty($query_page) ? '&amp;' . $query_page : ''), 1, _AM_USERLOG_LOG_DELETE_ERROR);
        // for file
    } else {
        redirect_header('logs.php?op=' . $query_entry . (!empty($query_page) ? '&amp;' . $query_page : ''), 1, _AM_USERLOG_LOG_DELETE_ERROR);
    }
}
// END delete/purge

// get logs from engine: 1- db 2- file
$loglogObj = Userlog\Log::getInstance();
if ('db' === $engine) {
    $logs      = $helper->getHandler('Log')->getLogs($limitentry, $startentry, $criteria, '`' . $sortentry . '`', $orderentry, null, false);
    $totalLogs = $helper->getHandler('Log')->getLogsCount($criteria);
} else {
    list($logs, $totalLogs) = $loglogObj->getLogsFromFiles($file, $limitentry, $startentry, $options, $sortentry, $orderentry);
}

// pagenav to template
$pagenav = new \XoopsPageNav($totalLogs, $limitentry, $startentry, 'startentry', $query_entry . (!empty($query_page) ? '&amp;' . $query_page : ''));
$GLOBALS['xoopsTpl']->assign('pagenav', !empty($pagenav) ? $pagenav->renderNav() : '');

// options/entries to template
$GLOBALS['xoopsTpl']->assign('options', $options);
$GLOBALS['xoopsTpl']->assign('totalLogs', $totalLogs);
$GLOBALS['xoopsTpl']->assign('pages', $limitentry > 0 ? ceil($totalLogs / $limitentry) : 1);
$GLOBALS['xoopsTpl']->assign('status', sprintf(_AM_USERLOG_LOG_STATUS, $totalLogs));

$GLOBALS['xoopsTpl']->assign('startentry', $startentry);
$GLOBALS['xoopsTpl']->assign('limitentry', $limitentry);
$GLOBALS['xoopsTpl']->assign('sortentry', $sortentry);
$GLOBALS['xoopsTpl']->assign('orderentry', $orderentry);

// the export takes the rows as stored
$storedLogs = $logs;

// prepared for display. timestamps and var_export
$logs = $loglogObj->arrayToDisplay($logs);

// column titles
$headers = $logsetObj->getOptions('', 'title');
unset($headers['active'], $headers['inside'], $headers['outside'], $headers['unset_pass'], $headers['store_db'], $headers['store_file'], $headers['views']);

// START export
if (0 === mb_strpos($opentry, 'export')) {
    list($opentry, $export) = explode('-', $opentry);
    if ('json' === $export) {
        if (!empty($log_id[0]) && 'bulk' !== $log_id[0]) {
            // selected rows of the current page
            $exportRows = $helper->getFromKeys($storedLogs, $log_id);
        } elseif ('db' === $engine) {
            // all pages: the listed rows are only one page
            $exportRows = $helper->getHandler('Log')->getLogs(0, 0, $criteria, '`' . $sortentry . '`', $orderentry, null, false);
        } else {
            [$exportRows] = $loglogObj->getLogsFromFiles($file, 0, 0, $options, $sortentry, $orderentry);
        }
        $backUrl    = 'logs.php?op=' . $query_entry . (!empty($query_page) ? '&amp;' . $query_page : '');
        $totalRows  = count($exportRows);
        $exportFile = $loglogObj->exportLogsToJson($exportRows, 'engine_' . $engine . '_total_' . $totalRows);
        if ($exportFile) {
            redirect_header($backUrl, 7, sprintf(_AM_USERLOG_LOG_EXPORT_SUCCESS, $totalRows, $exportFile));
        }
        redirect_header($backUrl, 3, _AM_USERLOG_LOG_EXPORT_ERROR);
    }
}
// END export

$baseUrl = 'logs.php?engine=' . $engine . '&amp;limitentry=' . $limitentry . (!empty($query_page) ? '&amp;' . $query_page : '');
if ('file' === $engine) {
    foreach ($file as $oneFile) {
        $baseUrl .= '&amp;file[]=' . rawurlencode((string)$oneFile);
    }
}
$columns = [];
foreach (['log_time', 'uname', 'user_ip', 'module', 'url'] as $key) {
    $next          = ($sortentry === $key && 'DESC' === $orderentry) ? 'ASC' : 'DESC';
    $columns[$key] = ['title' => $headers[$key], 'url' => $baseUrl . '&amp;sortentry=' . $key . '&amp;orderentry=' . $next];
}

$shown = ['log_time', 'uid', 'uname', 'user_ip', 'module', 'url', 'request_method'];
$rows  = [];
foreach ($logs as $id => $log) {
    [$method, $data] = array_pad(explode("\n", (string)($log['request_method'] ?? ''), 2), 2, '');
    $details         = [];
    foreach ($headers as $key => $title) {
        if (!in_array($key, $shown, true) && !in_array($key, ['zget', 'post', 'request', 'files', 'env'], true) && !empty($log[$key])) {
            $details[$title] = is_array($log[$key]) ? var_export($log[$key], true) : (string)$log[$key];
        }
    }
    if ('' !== trim($data)) {
        $details[$headers['request_method']] = trim($data);
    }
    // file entries are all log_id 0, so their row key is the id from LogFile::keyLines()
    $rows['db' === $engine ? ($log['log_id'] ?? $id) : $id] = [
        'time'    => (string)($log['log_time'] ?? ''),
        'uid'     => (int)($log['uid'] ?? 0),
        'uname'   => (string)($log['uname'] ?? ''),
        'user_ip' => (string)($log['user_ip'] ?? ''),
        'module'  => (string)($log['module'] ?? ''),
        'module_name' => (string)($log['module_name'] ?? ''),
        'url'     => (string)($log['url'] ?? ''),
        'method'  => trim($method),
        'details' => $details,
    ];
}

$quick    = ['uname', 'user_ip', 'module', 'url', 'request_method', 'log_timeGT'];
$logFiles = [];
if ('file' === $engine) {
    [$allFiles] = $helper->getAllLogFiles();
    foreach ((array)$allFiles as $path => $names) {
        foreach ($names as $name) {
            $logFiles[$path . '/' . $name] = $name;
        }
    }
}

// one click switches a filter on or off
$me           = (string)$GLOBALS['xoopsUser']->getVar('uname', 'n');
$quickFilters = [];
foreach ([
    [_AM_USERLOG_QUICK_NOADMIN, 'url', '!/admin'],
    [_AM_USERLOG_QUICK_NOTME, 'uname', '!' . $me],
    [_AM_USERLOG_QUICK_FORMS, 'request_method', 'POST'],
    [_AM_USERLOG_SEC_DAY, 'log_timeGT', '1'],
] as [$label, $key, $value]) {
    $on             = ($options[$key] ?? '') === $value;
    $others         = $on ? array_diff_key($options, [$key => 1]) : [$key => $value] + $options;
    $quickFilters[] = ['label' => $label, 'on' => $on, 'url' => htmlspecialchars('logs.php?' . http_build_query(['engine' => $engine, 'limitentry' => $limitentry, 'options' => $others]), ENT_QUOTES)];
}

$expiring = 'file' === $engine ? $helper->expiringLogFiles() : [];

$GLOBALS['xoopsTpl']->assign([
    'quickFilters'  => $quickFilters,
    'searches'      => [
        ['label' => _AM_USERLOG_SUMMARY_DELETED, 'url' => 'logs.php?options[referer]=del&amp;options[request_method]=POST'],
        ['label' => _AM_USERLOG_SUMMARY_ADMIN, 'url' => 'logs.php?options[admin]=1'],
        ['label' => _AM_USERLOG_SUMMARY_GOOGLE, 'url' => 'logs.php?options[referer]=google.com'],
    ],
    'moreOpen'      => $engine !== $helper->getConfig('engine') || Request::hasVar('file', 'GET'),
    'expiringWarning' => $expiring ? sprintf(_AM_USERLOG_FILE_EXPIRING, count($expiring), implode(', ', $expiring)) : '',
    'rows'          => $rows,
    'columns'       => $columns,
    'filters'       => array_merge(array_fill_keys($quick, ''), array_intersect_key($options, array_flip($quick))),
    'extraFilters'  => array_diff_key($options, array_flip($quick)),
    'engine'        => $engine,
    'logFiles'      => $logFiles,
    'selectedFiles' => array_values(array_map('strval', (array)$file)),
]);

$GLOBALS['xoopsTpl']->display('db:' . USERLOG_DIRNAME . '_admin_logs.tpl');
$moduleWorkspace->footer();
