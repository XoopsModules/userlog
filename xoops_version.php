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
 * @package         userlog
 * @since           1
 * @author          irmtfan (irmtfan@yahoo.com)
 * @author          XOOPS Project <www.xoops.org> <www.xoops.ir>
 */

defined('XOOPS_ROOT_PATH') || die('Restricted access');

require_once __DIR__ . '/preloads/autoloader.php';

$moduleDirName = basename(__DIR__);

// ------------------- Informations ------------------- //
$modversion = [
    'version'             => 1.21,
    'module_status'       => 'Beta 1',
    'release_date'        => '2026/12/26', //yyyy/mm/dd
    'name'                => _MI_USERLOG_NAME,
    'description'         => _MI_USERLOG_DSC,
    'official'            => 0, //1 indicates supported by XOOPS Dev Team, 0 means 3rd party supported
    'author'              => 'xoops.org (irmtfan)',
    'nickname'            => 'irmtfan',
    'author_mail'         => 'author-email',
    'author_website_url'  => 'https://xoops.org',
    'author_website_name' => 'XOOPS',
    'credits'             => 'XOOPS Project Team, trabis, irmtfan, mamba, tatane, cesagonchu, zyspec, blackrx, timgno, chefry',
    'license'             => 'GPL 2.0 or later',
    'license_url'         => 'www.gnu.org/licenses/gpl-2.0.html/',
    'help'                => 'page=help',

    'release_info' => 'Changelog',
    'release_file' => XOOPS_URL . "/modules/{$moduleDirName}/docs/changelog file",

    'manual'              => 'link to manual file',
    'manual_file'         => XOOPS_URL . "/modules/{$moduleDirName}/docs/install.txt",
    // images
    'image'               => 'assets/images/logoModule.png',
    'iconsmall'           => 'assets/images/iconsmall.png',
    'iconbig'             => 'assets/images/iconbig.png',
    'dirname'             => $moduleDirName,
    // Local path icons
    'modicons16'          => 'assets/images/icons/16',
    'modicons32'          => 'assets/images/icons/32',
    //About
    //    'release'             => '2015-04-04',
    'demo_site_url'       => 'https://xoops.org',
    'demo_site_name'      => 'XOOPS Demo Site',
    'support_url'         => 'https://xoops.org/modules/newbb/',
    'support_name'        => 'Support Forum',
    'module_website_url'  => 'https://xoops.org',
    'module_website_name' => 'XOOPS Project',
    'module_github_repository' => 'XoopsModules25x/userlog',
    // ------------------- Min Requirements -------------------
    'min_php'             => '8.2.0',
    'min_xoops'           => '2.8.0-Alpha1',
    'min_admin'           => '1.2',
    'min_db'              => ['mysql' => '5.7'],
    // ------------------- Admin Menu -------------------
    'system_menu'         => 1,
    'hasAdmin'            => 1,
    'adminindex'          => 'admin/index.php',
    'adminmenu'           => 'admin/menu.php',
    // ------------------- Main Menu -------------------
    'hasMain'             => 0, // no user-side pages
    // ------------------- Search ---------------------------
    'hasSearch'           => 0,
    //    'search'              => [
    //        'file'   => 'include/search.inc.php',
    //        'func'   => 'XXXX_search'],
    // ------------------- Comments -------------------------
    'hasComments'         => 0,
    //    'comments'              => array(
    //        'pageName'   => 'index.php',
    //        'itemName'   => 'id'),

    // Install/Update
    'onInstall'           => 'include/oninstall.php',
    'onUninstall'         => 'include/onuninstall.php',
    'onUpdate'            => 'include/onupdate.php',
    // ------------------- Mysql -----------------------------
    'sqlfile'             => ['mysql' => 'sql/mysql.sql'],
    // ------------------- Tables ----------------------------
    'tables'              => [
        $moduleDirName . '_log',
        $moduleDirName . '_set',
        $moduleDirName . '_stats',
        $moduleDirName . '_daily',
        $moduleDirName . '_visitor',
        $moduleDirName . '_login',
    ],
];

// ------------------- Help files ------------------- //
$modversion['helpsection'] = [
    ['name' => _MI_USERLOG_OVERVIEW, 'link' => 'page=help'],
    ['name' => _MI_USERLOG_DISCLAIMER, 'link' => 'page=disclaimer'],
    ['name' => _MI_USERLOG_LICENSE, 'link' => 'page=license'],
    ['name' => _MI_USERLOG_SUPPORT, 'link' => 'page=support'],
];

// ------------------- Templates ------------------- //

xoops_loadLanguage('admin', $moduleDirName);

// Templates - if you don't define 'type' it will be 'module' | '' -> templates
$modversion['templates'] = [
    [
        'file'        => $moduleDirName . '_admin_sets.tpl',
        'type'        => 'admin', // $type = 'blocks' -> templates/blocks , 'admin' -> templates/admin , 'module' | '' -> templates
        'description' => 'list of userlog setting',
    ],
    [
        'file'        => $moduleDirName . '_admin_logs.tpl',
        'type'        => 'admin', // $type = 'blocks' -> templates/blocks , 'admin' -> templates/admin , 'module' | '' -> templates
        'description' => 'list of userlog logs',
    ],
    [
        'file'        => $moduleDirName . '_admin_file.tpl',
        'type'        => 'admin', // $type = 'blocks' -> templates/blocks , 'admin' -> templates/admin , 'module' | '' -> templates
        'description' => 'File manager',
    ],
    [
        'file'        => $moduleDirName . '_admin_stats.tpl',
        'type'        => 'admin', // $type = 'blocks' -> templates/blocks , 'admin' -> templates/admin , 'module' | '' -> templates
        'description' => 'Logs Statistics',
    ],
    [
        'file'        => $moduleDirName . '_admin_security.tpl',
        'type'        => 'admin', // $type = 'blocks' -> templates/blocks , 'admin' -> templates/admin , 'module' | '' -> templates
        'description' => 'Failed logins and admin actions',
    ],
    [
        'file'        => $moduleDirName . '_admin_stats_list.tpl',
        'type'        => 'admin', // $type = 'blocks' -> templates/blocks , 'admin' -> templates/admin , 'module' | '' -> templates
        'description' => 'One list of the statistics overview',
    ],
    [
        'file'        => $moduleDirName . '_admin_stats_moduleadmin.tpl',
        'type'        => 'admin', // $type = 'blocks' -> templates/blocks , 'admin' -> templates/admin , 'module' | '' -> templates
        'description' => 'module admin history',
    ],
];
// ------------------- blocks ------------------- //

// options[0] - number of items to show in block. the default is 10
// options[1] - items to select in Where claus
// options[2] - Time period - default: 1 day
// options[3] - Uid in WHERE claus: select some users to only count views by them -1 -> all (by default)
// options[4] - Gid in WHERE claus: select some groups to only count views by them 0 -> all (by default)
// options[5] - Sort - views, module dirname, module name, module views default: views
// options[6] - Order - DESC, ASC default: DESC

$modversion['blocks'][] = [
    'file'        => 'views.php',
    'name'        => _MI_USERLOG_BLOCK_VIEWS,
    'description' => _MI_USERLOG_BLOCK_VIEWS_DSC,
    'show_func'   => $moduleDirName . '_views_show',
    'edit_func'   => $moduleDirName . '_views_edit',
    'options'     => '10|0|1|-1|0|count|DESC',
    'template'    => $moduleDirName . '_block_views.tpl',
];

// options[0] - number of items to show in block. the default is 10
// options[1] - login or register or both radio select
// options[2] - failed or successful or both radio select
// options[3] - inactive or active or both
// options[4] - never login before or login before or both
// options[5] - Order - DESC, ASC default: DESC

$modversion['blocks'][] = [
    'file'        => 'login_reg_history.php',
    'name'        => _AM_USERLOG_LOGIN_REG_HISTORY,
    'description' => _AM_USERLOG_LOGIN_REG_HISTORY,
    'show_func'   => $moduleDirName . '_login_reg_history_show',
    'edit_func'   => $moduleDirName . '_login_reg_history_edit',
    'options'     => '10|0|0|0|0|DESC',
    'template'    => $moduleDirName . '_block_login_reg_history.tpl',
];

// options[0] - number of items to show in block. the default is 10
// options[1] - stats_type - referral (default), browser, OS
// options[2] - Sort - stats_link, stats_value (default), time_update
// options[3] - Order - DESC, ASC default: DESC

$modversion['blocks'][] = [
    'file'        => 'stats_type.php',
    'name'        => _AM_USERLOG_STATS_TYPE,
    'description' => _AM_USERLOG_STATS_TYPE_DSC,
    'show_func'   => $moduleDirName . '_stats_type_show',
    'edit_func'   => $moduleDirName . '_stats_type_edit',
    'options'     => '10|referral|stats_value|DESC',
    'template'    => $moduleDirName . '_block_stats_type.tpl',
];

// Config categories
$modversion['configcat']['logfile']['name']        = _MI_USERLOG_CONFCAT_LOGFILE;
$modversion['configcat']['logfile']['description'] = _MI_USERLOG_CONFCAT_LOGFILE_DSC;
$modversion['configcat']['format']['name']         = _MI_USERLOG_CONFCAT_FORMAT;
$modversion['configcat']['format']['description']  = _MI_USERLOG_CONFCAT_FORMAT_DSC;
$modversion['configcat']['pagenav']['name']        = _MI_USERLOG_CONFCAT_PAGENAV;
$modversion['configcat']['pagenav']['description'] = _MI_USERLOG_CONFCAT_PAGENAV_DSC;
$modversion['configcat']['logdb']['name']          = _MI_USERLOG_CONFCAT_LOGDB;
$modversion['configcat']['logdb']['description']   = _MI_USERLOG_CONFCAT_LOGDB_DSC;
$modversion['configcat']['prob']['name']           = _MI_USERLOG_CONFCAT_PROB;
$modversion['configcat']['prob']['description']    = _MI_USERLOG_CONFCAT_PROB_DSC;

// Config Settings (only for modules that need config settings generated automatically)
################### Log file ####################
$modversion['log_paths'] = [
    'XOOPS_VAR_PATH'    => XOOPS_VAR_PATH,
    'XOOPS_UPLOAD_PATH' => XOOPS_UPLOAD_PATH,
];

$modversion['config'][] = [
    'name'        => 'status',
    'title'       => '_MI_USERLOG_STATUS',
    'description' => '_MI_USERLOG_STATUS_DSC',
    'formtype'    => 'select',
    'valuetype'   => 'int',
    'default'     => 1,
    'options'     => [
        _MI_USERLOG_ACTIVE => 1,
        _MI_USERLOG_IDLE   => 0,
    ],
];

$modversion['config'][] = [
    'name'        => 'postlog',
    'title'       => '_MI_USERLOG_POSTLOG',
    'description' => '_MI_USERLOG_POSTLOG_DSC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
    'options'     => [],
];

$modversion['config'][] = [
    'name'        => 'skipadmins',
    'title'       => '_MI_USERLOG_SKIPADMINS',
    'description' => '_MI_USERLOG_SKIPADMINS_DSC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 0,
    'options'     => [],
];

$modversion['config'][] = [
    'name'        => 'faillogins',
    'title'       => '_MI_USERLOG_FAILLOGINS',
    'description' => '_MI_USERLOG_FAILLOGINS_DSC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
    'options'     => [],
];

$modversion['config'][] = [
    'name'        => 'blockafter',
    'title'       => '_MI_USERLOG_BLOCKAFTER',
    'description' => '_MI_USERLOG_BLOCKAFTER_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 30,
];

$modversion['config'][] = [
    'name'        => 'alertmail',
    'title'       => '_MI_USERLOG_ALERTMAIL',
    'description' => '_MI_USERLOG_ALERTMAIL_DSC',
    'formtype'    => 'yesno',
    'valuetype'   => 'int',
    'default'     => 1,
    'options'     => [],
];

$modversion['config'][] = [
    'name'        => 'logfile',
    'title'       => '_MI_USERLOG_CONFCAT_LOGFILE_DSC',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'odd',
    'category'    => 'logfile',
];

$modversion['config'][] = [
    'name'        => 'maxlogfilesize',
    'title'       => '_MI_USERLOG_MAXLOGFILESIZE',
    'description' => '_MI_USERLOG_MAXLOGFILESIZE_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 1000000, // bytes below 1MB because some servers have limitations
    'category'    => 'logfile',
];

$modversion['config'][] = [
    'name'        => 'maxlogfiles',
    'title'       => '_MI_USERLOG_MAXLOGFILES',
    'description' => '_MI_USERLOG_MAXLOGFILES_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 10,
    'category'    => 'logfile',
];

$modversion['config'][] = [
    'name'        => 'maxlogfilesperiod',
    'title'       => '_MI_USERLOG_MAXLOGFILESPERIOD',
    'description' => '_MI_USERLOG_MAXLOGFILESPERIOD_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 30,
    'category'    => 'logfile',
];

$modversion['config'][] = [
    'name'        => 'logfilepath',
    'title'       => '_MI_USERLOG_LOGFILEPATH',
    'description' => '_MI_USERLOG_LOGFILEPATH_DSC',
    'formtype'    => 'select',
    'valuetype'   => 'text',
    'default'     => XOOPS_VAR_PATH,
    'options'     => $modversion['log_paths'],
    'category'    => 'logfile',
];

$modversion['config'][] = [
    'name'        => 'logfilename',
    'title'       => '_MI_USERLOG_LOGFILENAME',
    'description' => '_MI_USERLOG_LOGFILENAME_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'text',
    'default'     => 'userlognav',
    'category'    => 'logfile',
];

$modversion['config'][] = [
    'name'        => 'format',
    'title'       => '_MI_USERLOG_CONFCAT_FORMAT_DSC',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'even',
    'category'    => 'format',
];

$modversion['config'][] = [
    'name'        => 'format_date',
    'title'       => '_MI_USERLOG_DATEFORMAT',
    'description' => '_MI_USERLOG_DATEFORMAT_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'text',
    'default'     => 'd-M-Y H:i',
    'category'    => 'format',
];

$modversion['config'][] = [
    'name'        => 'format_date_history',
    'title'       => '_MI_USERLOG_DATEFORMAT_HISTORY',
    'description' => '_MI_USERLOG_DATEFORMAT_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'text',
    'default'     => 'elapse',
    'category'    => 'format',
];

$modversion['config'][] = [
    'name'        => 'pagenav',
    'title'       => '_MI_USERLOG_CONFCAT_PAGENAV_DSC',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'odd',
    'category'    => 'pagenav',
];

$modversion['config'][] = [
    'name'        => 'sets_perpage',
    'title'       => '_MI_USERLOG_SETS_PERPAGE',
    'description' => '_MI_USERLOG_SETS_PERPAGE_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 20,
    'category'    => 'pagenav',
];

$modversion['config'][] = [
    'name'        => 'logs_perpage',
    'title'       => '_MI_USERLOG_LOGS_PERPAGE',
    'description' => '_MI_USERLOG_LOGS_PERPAGE_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 100,
    'category'    => 'pagenav',
];

$modversion['config'][] = [
    'name'        => 'engine',
    'title'       => '_MI_USERLOG_ENGINE',
    'description' => '_MI_USERLOG_ENGINE_DSC',
    'formtype'    => 'select',
    'valuetype'   => 'text',
    'default'     => 'file',
    'options'     => [
        _AM_USERLOG_ENGINE_DB   => 'db',
        _AM_USERLOG_ENGINE_FILE => 'file',
    ],
    'category'    => 'pagenav',
];

$modversion['config'][] = [
    'name'        => 'file',
    'title'       => '_MI_USERLOG_FILE',
    'description' => '_MI_USERLOG_FILE_DSC',
    'formtype'    => 'select',
    'valuetype'   => 'text',
    'default'     => '0',
    'options'     => [
        _AM_USERLOG_FILE_WORKING  => '0',
        _AM_USERLOG_STATS_FILEALL => 'all',
    ],
    'category'    => 'pagenav',
];

$modversion['config'][] = [
    'name'        => 'logdb',
    'title'       => '_MI_USERLOG_CONFCAT_LOGDB_DSC',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'even',
    'category'    => 'logdb',
];

$modversion['config'][] = [
    'name'        => 'maxlogs',
    'title'       => '_MI_USERLOG_MAXLOGS',
    'description' => '_MI_USERLOG_MAXLOGS_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 10000,
    'category'    => 'logdb',
];

$modversion['config'][] = [
    'name'        => 'maxlogsperiod',
    'title'       => '_MI_USERLOG_MAXLOGSPERIOD',
    'description' => '_MI_USERLOG_MAXLOGSPERIOD_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 0,
    'category'    => 'logdb',
];

$modversion['config'][] = [
    'name'        => 'keepstats',
    'title'       => '_MI_USERLOG_KEEPSTATS',
    'description' => '_MI_USERLOG_KEEPSTATS_DSC',
    'formtype'    => 'textbox',
    'valuetype'   => 'int',
    'default'     => 365,
    'category'    => 'logdb',
];

$modversion['config'][] = [
    'name'        => 'prob',
    'title'       => '_MI_USERLOG_CONFCAT_PROB_DSC',
    'description' => '',
    'formtype'    => 'line_break',
    'valuetype'   => 'textbox',
    'default'     => 'odd',
    'category'    => 'prob',
];

$modversion['config'][] = [
    'name'        => 'probstats',
    'title'       => '_MI_USERLOG_PROBSTATS',
    'description' => '_MI_USERLOG_PROBSTATS_DSC',
    'formtype'    => 'select',
    'valuetype'   => 'text',
    'default'     => 10,
    'options'     => range(0, 100),
    'category'    => 'prob',
];

$modversion['config'][] = [
    'name'        => 'probstatsallhit',
    'title'       => '_MI_USERLOG_PROBSTATSALLHIT',
    'description' => '_MI_USERLOG_PROBSTATSALLHIT_DSC',
    'formtype'    => 'select',
    'valuetype'   => 'text',
    'default'     => 1,
    'options'     => range(0, 100),
    'category'    => 'prob',
];

// Preferences of the shared administration: look, keyboard shortcuts, order of the tabs
if (class_exists(\Xoops\ModuleTools\Admin\Workspace::class)) {
    \Xoops\ModuleTools\Admin\Workspace::register($modversion, 'admin/workspace-tools.php');
}
