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
 *  userlog module: records a refused login
 *
 * @copyright       XOOPS Project (https://xoops.org)
 * @license         GNU GPL 2 (http://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
 * @package         userlog include
 * @since           1.21
 */

use XoopsModules\Userlog;

defined('XOOPS_ROOT_PATH') || die('Restricted access');

/**
 * Called when XOOPS redirects with a message.
 */
function userlog_failed_login(string $message): void
{
    static $done = false;
    $refused = defined('_US_INCORRECTLOGIN') ? _US_INCORRECTLOGIN : '';
    if ($done || !Userlog\FailedLogins::isRefusal((string)($_SERVER['REQUEST_METHOD'] ?? ''), $_POST, $message, $refused)) {
        return;
    }
    $done = true;
    require_once __DIR__ . '/common.php';
    /** @var Userlog\Helper $helper */
    $helper = Userlog\Helper::getInstance();
    if (!$helper->getConfig('status') || !$helper->getConfig('faillogins')) {
        return;
    }
    $ip     = (string)\Xmf\IPAddress::fromRequest()->asReadable();
    $logins = $helper->failedLogins();
    $logins->record($_POST['uname'], $ip);

    $limit = (int)$helper->getConfig('blockafter');
    if ($limit > 0 && '' !== $ip) {
        $failures = $logins->count(time() - Userlog\ProtectorBridge::WINDOW, $ip);
        if (Userlog\ProtectorBridge::shouldBlock($failures, $limit)) {
            Userlog\ProtectorBridge::create()?->blockVisitor($ip, $failures);
        }
    }
}
