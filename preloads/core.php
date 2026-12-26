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
 * @package         userlog preloads
 * @since           1
 * @author          irmtfan (irmtfan@yahoo.com)
 * @author          XOOPS Project <www.xoops.org> <www.xoops.ir>
 */
defined('XOOPS_ROOT_PATH') || die('Restricted access');

/**
 * Class UserlogCorePreload
 */
class UserlogCorePreload extends \XoopsPreloadItem
{
    // to log main part of modules

    /**
     * @param $args
     */
    public static function eventCoreFooterStart($args)
    {
        require_once dirname(__DIR__) . '/include/log.php';
    }

    /**
     * First signal of a redirect. The System module can end the request at the next one,
     * so what must not be missed belongs here.
     *
     * @param $args [url, time, message, ...]
     */
    public static function eventCoreIncludeFunctionsRedirectheaderStart($args)
    {
        defined('USERLOG_REDIRECT') || define('USERLOG_REDIRECT', true);
        require_once dirname(__DIR__) . '/include/failedlogin.php';
        userlog_failed_login((string)($args[2] ?? ''));
    }

    // to log redirects because usually prorammers use exit() after redirect_header function.

    /**
     * @param $args
     */
    public static function eventCoreIncludeFunctionsRedirectheader($args)
    {
        require_once dirname(__DIR__) . '/include/log.php';
    }

    /**
     * @param $args
     */
    public static function eventCoreIncludeCommonEnd($args)
    {
        // to add PSR-4 autoloader
        require_once __DIR__ . '/autoloader.php';

        require_once dirname(__DIR__) . '/include/postlog.php';

        // With ajax redirect messages the System module sends the Location header and exits
        // before later listeners run. Log those at shutdown instead of reordering the modules.
        register_shutdown_function(static function (): void {
            if (defined('USERLOG_LOG_DEFINED')) {
                return;
            }
            foreach (headers_list() as $header) {
                if (0 === stripos($header, 'Location:')) {
                    require __DIR__ . '/../include/log.php';

                    return;
                }
            }
        });
    }

    // in XOOPS255/index.php (homepage) when no module is set for start page there is a bug in XOOPS255/header.php exit() should be commented
    /*$xoopsPreload->triggerEvent('core.header.checkcache');
    if ($xoTheme->checkCache()) {
        $xoopsPreload->triggerEvent('core.header.cacheend');
        //exit();
    } */

    // to log admin part of modules (must use moduleadmin class)

    /**
     * @param $args
     */
    public static function eventSystemClassGuiHeader($args)
    {
        require_once dirname(__DIR__) . '/include/log.php';
    }
}
