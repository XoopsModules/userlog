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
defined('XOOPS_ROOT_PATH') || die('Restricted access');
require_once __DIR__ . '/common.php';

/**
 * Honours the extra restriction in admin/addon/perm.php.
 */
function xoops_module_pre_install_userlog(\XoopsModule $module): bool
{
    return \XoopsModules\Userlog\Access::isAllowed($GLOBALS['xoopsUser'] ?? null);
}

/**
 * Start with one setting that logs page views to file, so the module records something right away.
 */
function xoops_module_install_userlog(\XoopsModule $module): bool
{
    xoops_loadLanguage('admin', USERLOG_DIRNAME);
    $setting = new \XoopsModules\Userlog\Setting();
    $setting->setNew();
    $setting->setVar('name', _AM_USERLOG_SET_DEFAULT);
    $setting->setVar('logby', 'uid');
    $setting->setVar('unique_id', 0);
    $setting->setVar('options', \XoopsModules\Userlog\Json::encode(\XoopsModules\Userlog\StorageDefaults::FIRST_SETTING));
    $setting->setVar('scope', '');

    return $setting->storeSet(true);
}

