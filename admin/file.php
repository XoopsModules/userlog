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
$helper    = Userlog\Helper::getInstance();
$loglogObj = Userlog\Log::getInstance();

$adminObject = \Xmf\Module\Admin::getInstance();

// Where do we start ?
$opentry    = Request::getString('op', '');
$file       = Request::getArray('file', !empty($opentry) ? '' : $helper->getConfig('file'));
$filename   = Request::getString('filename', '');
$confirm    = Request::getString('confirm', 0, 'post');
$file       = $loglogObj->parseFiles($file);
$totalFiles = count($file);
if (!empty($opentry) && !$GLOBALS['xoopsSecurity']->check()) {
    redirect_header('file.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
}
if (!empty($opentry) && (0 == $confirm || 0 == $totalFiles)) {
    redirect_header('file.php', 5, sprintf(_AM_USERLOG_ERROR, ''));
}
switch ($opentry) {
    case 'del':
        if ($deleteFiles = $loglogObj->deleteFiles($file)) {
            $msgDel = sprintf(_AM_USERLOG_FILE_DELETE_SUCCESS, $deleteFiles) . "<br>" . implode("<br>", $loglogObj->getErrors());
            redirect_header('file.php', 5, $msgDel);
        }
        redirect_header('file.php', 5, sprintf(_AM_USERLOG_ERROR, implode("<br>", $loglogObj->getErrors())));
        break;
    case 'rename':
        // only one file. 0 file or more than one file => error
        if (1 != $totalFiles) {
            redirect_header('file.php', 5, sprintf(_AM_USERLOG_ERROR, _AM_USERLOG_FILE_SELECT_ONE));
        }
        if ($newFile = $loglogObj->renameFile($file[0], $filename)) {
            redirect_header('file.php', 5, sprintf(_AM_USERLOG_FILE_RENAME_SUCCESS, $file[0], $newFile));
        }
        redirect_header('file.php', 5, sprintf(_AM_USERLOG_ERROR, implode("<br>", $loglogObj->getErrors())));
        break;
    case 'copy':
        // only one file. 0 file or more than one file => error
        if (1 != $totalFiles) {
            redirect_header('file.php', 5, sprintf(_AM_USERLOG_ERROR, _AM_USERLOG_FILE_SELECT_ONE));
        }
        if ($newFile = $loglogObj->copyFile($file[0], $filename)) {
            redirect_header('file.php', 5, sprintf(_AM_USERLOG_FILE_COPY_SUCCESS, $file[0], $newFile));
        }
        redirect_header('file.php', 5, sprintf(_AM_USERLOG_ERROR, implode("<br>", $loglogObj->getErrors())));
        break;
    case 'merge':
        if ($mergeFile = $loglogObj->mergeFiles($file, $filename)) {
            redirect_header('file.php', 5, sprintf(_AM_USERLOG_FILE_MERGE_SUCCESS, $totalFiles, $mergeFile));
        }
        redirect_header('file.php', 5, sprintf(_AM_USERLOG_ERROR, implode("<br>", $loglogObj->getErrors())));
        break;
    case 'zip':
        if ($zipFile = $loglogObj->zipFiles($file, $filename)) {
            $msgZip = sprintf(_AM_USERLOG_FILE_ZIP_SUCCESS, $totalFiles, $zipFile) . "<br>" . implode("<br>", $loglogObj->getErrors());
            redirect_header('file.php', 5, $msgZip);
        }
        redirect_header('file.php', 5, sprintf(_AM_USERLOG_ERROR, implode("<br>", $loglogObj->getErrors())));
        break;
    case 'export-json':
        if ($jsonFile = $loglogObj->exportFilesToJson($file, $filename)) {
            $msgJson = sprintf(_AM_USERLOG_FILE_EXOPORT_SUCCESS, $totalFiles, $jsonFile);
            redirect_header('file.php', 5, $msgJson);
        }
        redirect_header('file.php', 5, sprintf(_AM_USERLOG_ERROR, implode("<br>", $loglogObj->getErrors())));
        break;
}
$folder  = $helper->getConfig('logfilepath') . '/' . USERLOG_DIRNAME;
$logRows = [];
foreach ($helper->getAllLogFiles()[0][$folder] ?? [] as $name) {
    $path      = $folder . '/' . $name;
    $size      = (int)filesize($path);
    $logRows[] = [
        'path'    => $path,
        'name'    => $name,
        'size'    => $size < 1048576 ? number_format($size / 1024, 1) . ' KB' : number_format($size / 1048576, 1) . ' MB',
        'time'    => $helper->formatTime((int)filemtime($path)),
        'working' => $path === $helper->getWorkingFile(),
    ];
}
// the working file first, then the newest
usort($logRows, static fn (array $a, array $b): int => [$b['working'], $b['name']] <=> [$a['working'], $a['name']]);
$GLOBALS['xoopsTpl']->assign([
    'logFiles'   => $logRows,
    'folderNote' => sprintf(_AM_USERLOG_FILE_FOLDER, htmlspecialchars($folder, ENT_QUOTES)),
    'actions'    => [
        'zip'         => _AM_USERLOG_FILE_ZIP,
        'export-json' => _AM_USERLOG_FILE_EXPORT_JSON,
        'merge'       => _AM_USERLOG_FILE_MERGE,
        'copy'        => _AM_USERLOG_FILE_COPY,
        'rename'      => _AM_USERLOG_FILE_RENAME,
        'del'         => _DELETE,
    ],
]);
// template
$template_main = USERLOG_DIRNAME . '_admin_file.tpl';
if (!empty($template_main)) {
    $GLOBALS['xoopsTpl']->display("db:{$template_main}");
}
$moduleWorkspace->footer();
