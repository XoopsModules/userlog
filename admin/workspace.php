<?php

declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

use Xmf\Module\Helper;
use Xoops\ModuleTools\Admin\Workspace;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

// Pages of the module, for the tabs here and for the search in all modules (Ctrl+K), which loads this file alone.
$userlogHelper = Helper::getHelper(basename(dirname(__DIR__)));
$userlogHelper->loadLanguage('admin');
$userlogHelper->loadLanguage('modinfo');

return ['pages' => [
    'home'     => ['label' => _AM_USERLOG_ADMENU_INDEX, 'url' => 'index.php', 'kind' => 'home', 'icon' => 'house'],
    'setting'  => ['label' => _AM_USERLOG_ADMENU_SETTING, 'url' => 'setting.php', 'kind' => 'settings', 'icon' => 'sliders'],
    'logs'     => ['label' => _AM_USERLOG_ADMENU_LOGS, 'url' => 'logs.php', 'kind' => 'list', 'icon' => 'list'],
    'file'     => ['label' => _AM_USERLOG_ADMENU_FILE, 'url' => 'file.php', 'kind' => 'list', 'icon' => 'folder-open'],
    'stats'    => ['label' => _AM_USERLOG_ADMENU_STATS, 'url' => 'stats.php', 'kind' => 'tools', 'icon' => 'chart-column'],
    'security' => ['label' => _AM_USERLOG_ADMENU_SECURITY, 'url' => 'security.php', 'kind' => 'tools', 'icon' => 'shield-halved'],
    'about'    => ['label' => _AM_USERLOG_ABOUT, 'url' => 'about.php', 'kind' => 'tools', 'icon' => 'circle-info'],
    'help'     => ['label' => _MI_USERLOG_HELP, 'url' => Workspace::helpUrl($userlogHelper->getModule()), 'kind' => 'tools', 'icon' => 'circle-question'],
]];
