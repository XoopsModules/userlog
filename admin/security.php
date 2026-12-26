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
 *  userlog module: failed logins and admin actions
 *
 * @copyright       XOOPS Project (https://xoops.org)
 * @license         GNU GPL 2 (http://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
 * @package         userlog admin
 * @since           1.21
 */

use Xmf\Request;
use XoopsModules\Userlog;

require_once __DIR__ . '/admin_header.php';
xoops_cp_header();
/** @var Userlog\Helper $helper */
$helper    = Userlog\Helper::getInstance();
$queryObj  = Userlog\Query::getInstance();
$logins    = $helper->failedLogins();

if ('testmail' === Request::getString('op', '', 'POST')) {
    if (!$GLOBALS['xoopsSecurity']->check()) {
        redirect_header('security.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
    }
    $alerts = new Userlog\SecurityAlerts(\XoopsDatabaseFactory::getDatabaseConnection());
    $sent   = $alerts->send(
        sprintf(_AM_USERLOG_MAIL_TEST_SUBJECT, $GLOBALS['xoopsConfig']['sitename']),
        _AM_USERLOG_MAIL_TEST . "\n\n" . sprintf(_AM_USERLOG_MAIL_FOOTER, XOOPS_URL . '/modules/' . USERLOG_DIRNAME . '/admin/security.php')
    );
    $address = htmlspecialchars((string)$GLOBALS['xoopsConfig']['adminmail'], ENT_QUOTES);
    redirect_header('security.php', $sent ? 5 : 10, $sent
        ? sprintf(_AM_USERLOG_SEC_TESTMAIL_SENT, $address)
        : sprintf(_AM_USERLOG_SEC_TESTMAIL_FAILED, $address, htmlspecialchars($alerts->error, ENT_QUOTES)));
}
$protector = Userlog\ProtectorBridge::create();
$blocked   = $protector ? $protector->blocked() : [];
$periods   = [1, 7, 30];
$days      = Request::getInt('days', 7);
$days      = in_array($days, $periods, true) ? $days : 7;
$since     = time() - $days * 86400;
$logins->prune(time());

$byAddress = [];
foreach ($logins->byAddress($since) as $row) {
    $until       = $blocked[$row['ip']] ?? 0;
    $byAddress[] = [
        'ip'       => $row['ip'],
        'total'    => (int)$row['total'],
        'accounts' => (int)$row['accounts'],
        'last'     => $helper->formatTime((int)$row['last'], 'elapse'),
        'blocked'  => $until > time() ? ($until >= 0x7fffffff ? _AM_USERLOG_SEC_FOREVER : $helper->formatTime($until)) : '',
    ];
}
$byAccount = [];
foreach ($logins->byAccount($since) as $row) {
    $byAccount[] = ['uname' => $row['uname'], 'total' => (int)$row['total'], 'addresses' => (int)$row['addresses'], 'last' => $helper->formatTime((int)$row['last'], 'elapse')];
}

$limit = (int)$helper->getConfig('blockafter');
$notes = [
    $protector ? sprintf(_AM_USERLOG_SEC_PROTECTOR_ON, $protector->attemptLimit()) : _AM_USERLOG_SEC_PROTECTOR_OFF,
];
if (!$helper->getConfig('faillogins')) {
    $notes[] = _AM_USERLOG_SEC_NOT_RECORDED;
}
if ($protector) {
    $notes[] = $limit > 0 ? sprintf(_AM_USERLOG_SEC_BLOCK_ON, max(Userlog\ProtectorBridge::MIN_LIMIT, $limit)) : _AM_USERLOG_SEC_BLOCK_OFF;
}
if ($helper->getConfig('faillogins')) {
    $notes[] = $helper->getConfig('alertmail') ? _AM_USERLOG_SEC_MAIL_ON : _AM_USERLOG_SEC_MAIL_OFF;
}

$adminObject = \Xmf\Module\Admin::getInstance();
$GLOBALS['xoopsTpl']->assign([
    'days'          => $days,
    'periods'       => $periods,
    'notes'         => $notes,
    'protectorOn'   => null !== $protector,
    'tiles'         => [
        [_AM_USERLOG_SEC_FAILED, $logins->count($since)],
        [_AM_USERLOG_SEC_ADDRESSES, $logins->countAddresses($since)],
        [_AM_USERLOG_SEC_BLOCKED, $protector ? count(array_filter($blocked, static fn (int $until): bool => $until > time())) : '-'],
    ],
    'byAddress'     => $byAddress,
    'byAccount'     => $byAccount,
    'actions'       => $queryObj->adminActions($days),
    'loginsHistory' => $queryObj->loginregHistoryShow([10, 0, 0, 0, 0, 'DESC']),
    'moduleAdmin'   => $queryObj->modulesadminShow([10]),
    'logo'          => $adminObject->displayNavigation(basename(__FILE__)),
]);
$GLOBALS['xoopsTpl']->display('db:' . USERLOG_DIRNAME . '_admin_security.tpl');
xoops_cp_footer();
