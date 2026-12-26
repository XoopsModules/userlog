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
$op     = Request::getString('op');
// Where do we start ?
$set_id    = Request::getInt('set_id', 0);
$logsetObj = $set_id ? $helper->getHandler('Setting')->get($set_id) : Userlog\Setting::getInstance();
if ($set_id && !is_object($logsetObj)) {
    redirect_header('setting.php', 1, _AM_USERLOG_SET_ERROR);
}
$name  = Request::getString('name', '', 'post');
$logby = Request::getString('logby', '', 'post');
// "everybody" is stored as user id 0
$unique_id = match ($logby) {
    'all'   => 0,
    'uid'   => Request::getInt('user_id', 0, 'post') ?: -1,
    'gid'   => Request::getInt('group_id', 0, 'post') ?: -1,
    'ip'    => ip2long(Request::getString('ip_address', '', 'post')),
    default => -1,
};
$logby = 'all' === $logby ? 'uid' : $logby;
$option = Request::getArray('option', '', 'post');

$scope = array_values(array_filter(Request::getArray('scope', [], 'post')));

$startentry = Request::getInt('startentry', 0);

// every change needs a valid token; delete asks first
if (('addsetting' === $op || ('del' === $op && Request::getBool('confirm', false, 'post')))
    && !$GLOBALS['xoopsSecurity']->check()) {
    redirect_header('setting.php', 3, implode('<br>', $GLOBALS['xoopsSecurity']->getErrors()));
}
switch ($op) {
    case 'del':
        if (empty($set_id)) {
            redirect_header('setting.php', 1, _AM_USERLOG_SET_ERROR);
        }
        $confirm = Request::getString('confirm', 0, 'post');
        if ($confirm) {
            if (!$helper->getHandler('Setting')->delete($logsetObj)) {
                redirect_header('setting.php', 1, sprintf(_AM_USERLOG_SET_DELETE_ERROR, $logsetObj->name()));
            }
            // after the database delete, so no request can cache the removed setting again
            $numFiles = $logsetObj->rebuildCache();
            $msgDel   = sprintf(_AM_USERLOG_SET_CLEANCACHE_SUCCESS, $numFiles) . '<br>' . sprintf(_AM_USERLOG_SET_DELETE_SUCCESS, $logsetObj->name());
            redirect_header('setting.php', 1, $msgDel);
        } else {
            xoops_confirm(['op' => 'del', 'set_id' => $logsetObj->set_id(), 'confirm' => 1], 'setting.php', sprintf(_AM_USERLOG_SET_DELETE_CONFIRM, $logsetObj->name()), _DELETE);
            $moduleWorkspace->footer();
        }
        break;
    case 'addsetting':
        $message = _AM_USERLOG_SET_EDIT;
        if (false === $unique_id || $unique_id < 0) {
            redirect_header('setting.php' . ($set_id ? '?set_id=' . $set_id : ''), 5, _AM_USERLOG_SET_ERROR);
        }
        // one setting for each user, group, IP address and everybody
        $criteria = new \CriteriaCompo();
        $criteria->add(new \Criteria('unique_id', $unique_id));
        if (0 !== $unique_id) {
            $criteria->add(new \Criteria('logby', $logby));
        }
        foreach ($helper->getHandler('Setting')->getObjects($criteria) as $other) {
            if ((int)$other->set_id() !== $set_id) {
                redirect_header('setting.php?set_id=' . (int)$other->set_id() . '#setting', 5, sprintf(_AM_USERLOG_SET_EXISTS, $other->name()));
            }
        }
        if (!$set_id) {
            $logsetObj = $helper->getHandler('Setting')->create();
            $message   = _AM_USERLOG_SET_CREATE;
        }
        $logsetObj->setVar('name', $name);
        $logsetObj->setVar('logby', $logby);
        $logsetObj->setVar('unique_id', $unique_id);
        $ticked = $option ?: [];
        // select views means store uid, groups, script name, pagetitle, pageadmin, module, module_name, item name, item id in Database
        if (in_array('views', $option)) {
            $option = array_merge([
                                      'uid',
                                      'groups',
                                      'script',
                                      'pagetitle',
                                      'pageadmin',
                                      'module',
                                      'module_name',
                                      'item_name',
                                      'item_id',
                                  ], $option);
        }
        // always log id and time
        if (!empty($option[0])) {
            $option = array_merge(['log_id', 'log_time'], $option);
        }
        $options_arr = $logsetObj->getOptions($option, 'key'); // empty means all. sanitize options
        $options_arr = Userlog\StorageDefaults::apply($ticked, array_values(array_unique($options_arr)));
        $alreadyOn   = !$logsetObj->isNew() && in_array('store_db', Userlog\Json::decodeList($logsetObj->getVar('options', 'n')), true);
        $gated       = Userlog\StorageDefaults::gateDatabase($options_arr, $alreadyOn, Request::getBool('db_confirm', false, 'post'));
        if ($gated !== $options_arr) {
            $message .= '<br>' . _AM_USERLOG_SET_DB_NOT_CONFIRMED;
        }
        $logsetObj->setVar('options', Userlog\Json::encode($gated));
        $logsetObj->setVar('scope', $scope ? Userlog\Json::encode($scope) : '');
        if ($logsetObj->storeSet(true)) {
            $message .= '<br>' . _AM_USERLOG_SET_CACHE;
        } else {
            redirect_header('setting.php', 1, _AM_USERLOG_SET_ERROR);
        }
        redirect_header('setting.php', $gated !== $options_arr ? 8 : 1, sprintf($message, $logsetObj->name()));
        break;
    case 'default':
    default:
        // get all dirnames for scope
        $dirNames = $helper->getModules();
        // unset userlog
        //unset($dirNames[USERLOG_DIRNAME]);
        // get all settings as array
        $sets      = $helper->getHandler('Setting')->getSets($helper->getConfig('sets_perpage'), $startentry);
        $totalSets = $helper->getHandler('Setting')->getCount();
        $pagenav   = new \XoopsPageNav($totalSets, $helper->getConfig('sets_perpage'), $startentry, 'startentry');
        // check set arrays
        foreach ($sets as $id => $setObj) {
            // the stored values: escaped ones are no longer JSON
            $set = [];
            foreach (['set_id', 'name', 'logby', 'unique_id', 'options', 'scope'] as $field) {
                $set[$field] = $setObj->getVar($field, 'n');
            }
            $sets[$id] = $set;
            // ip to string
            if ('ip' === $set['logby']) {
                $sets[$id]['unique_id'] = long2ip((int)$set['unique_id']);
            }
            $sets[$id]['who'] = match (true) {
                0 === (int)$set['unique_id'] => _AM_USERLOG_SET_EVERYBODY,
                'gid' === $set['logby']      => $logsetObj->all_logby['gid'] . ': ' . ($helper->getGroupList()[$set['unique_id']] ?? $set['unique_id']),
                default                      => $logsetObj->all_logby[$set['logby']] . ': ' . $sets[$id]['unique_id'],
            };

            // options to title
            $options              = $logsetObj->getOptions(Userlog\Json::decodeList($set['options']), 'title');
            $sets[$id]['active']  = !empty($options['active']); // add active option to smarty var
            // what is recorded, without the rules
            $options              = array_diff_key($options, array_flip(['active', 'inside', 'outside', 'unset_pass', 'store_file', 'store_db', 'views']));
            $sets[$id]['fields']  = count($options);
            $sets[$id]['options'] = implode(',', $options);

            // modules to name
            $scope = Userlog\Json::decodeList($set['scope']);
            // no scope means all
            $sets[$id]['scope'] = [] === $scope || [] === array_diff(array_keys($dirNames), $scope)
                ? _ALL
                : implode(', ', array_intersect_key($dirNames, array_flip($scope)));
        }
        // buttons
        $adminObject = \Xmf\Module\Admin::getInstance();
        // template
        $template_main = USERLOG_DIRNAME . '_admin_sets.tpl';
        // form
        $ticked = $set_id ? Userlog\Json::decodeList($logsetObj->getVar('options', 'n')) : Userlog\StorageDefaults::FIRST_SETTING;
        $titles = $logsetObj->getOptions('', 'title');
        $fields = static fn (array $names): array => array_map(static fn (string $field): array => ['name' => $field, 'label' => $titles[$field], 'on' => in_array($field, $ticked, true)], $names);

        $entryBytes = Userlog\StorageDefaults::averageEntrySize($helper->getWorkingFile());
        $maxLogs    = (int)$helper->getConfig('maxlogs');
        $scope_arr  = $set_id ? Userlog\Json::decodeList($logsetObj->getVar('scope', 'n')) : [];
        $scopes     = [];
        foreach ($dirNames as $dir => $dirName) {
            $scopes[] = ['name' => $dir, 'label' => $dirName, 'on' => in_array((string)$dir, $scope_arr, true)];
        }
        $everybody = !$set_id || 0 === (int)$logsetObj->getVar('unique_id');
        $form      = [
            'set_id'     => $set_id,
            'title'      => $set_id ? _EDIT . ': ' . $logsetObj->name() : _AM_USERLOG_SET_ADD,
            'name'       => $set_id ? $logsetObj->name() : '',
            'whos'       => ['all' => _AM_USERLOG_SET_EVERYBODY, 'uid' => _AM_USERLOG_SET_ONE_USER, 'gid' => _AM_USERLOG_SET_ONE_GROUP, 'ip' => _AM_USERLOG_SET_ONE_IP],
            'logby'      => $everybody ? 'all' : $logsetObj->logby(),
            'unique_id'  => $everybody ? '' : $logsetObj->unique_id(),
            'groups'     => $helper->getGroupList(),
            'when'       => $fields(['active', 'inside', 'outside']),
            'what'       => [
                ['title' => _AM_USERLOG_SET_VISITOR, 'caution' => '', 'fields' => $fields(['uname', 'uid', 'groups', 'admin', 'last_login', 'user_ip', 'user_agent'])],
                ['title' => _AM_USERLOG_SET_PAGE, 'caution' => '', 'fields' => $fields(['url', 'pagetitle', 'module', 'module_name', 'script', 'views', 'item_name', 'item_id', 'pageadmin', 'request_method', 'referer'])],
                [
                    'title'   => _AM_USERLOG_SET_DATA,
                    'caution' => _AM_USERLOG_SET_DATA_DSC,
                    'open'    => [] !== array_intersect($ticked, Userlog\StorageDefaults::DATA_FIELDS),
                    'fields'  => $fields(Userlog\StorageDefaults::DATA_FIELDS),
                ],
            ],
            'preset'     => Userlog\Json::encode(Userlog\StorageDefaults::FIRST_SETTING),
            'where'      => $fields(['store_file', 'store_db', 'unset_pass']),
            'db_on'      => in_array('store_db', $ticked, true),
            'db_warning' => sprintf(
                _AM_USERLOG_SET_DB_WARNING,
                number_format($entryBytes / 1024, 1),
                number_format($entryBytes * 1000 * 30 / 1048576),
                number_format($maxLogs),
                number_format($entryBytes * $maxLogs / 1048576)
            ),
            'scope'      => $scopes,
            'scoped'     => [] !== $scope_arr,
        ];

        break;
}
if (!empty($form)) {
    $GLOBALS['xoopsTpl']->assign('form', $form);
}
if (!empty($sets)) {
    //add set arrays to template
    $GLOBALS['xoopsTpl']->assign('sets', $sets);
}
if (!empty($pagenav)) {
    $GLOBALS['xoopsTpl']->assign('pagenav', $pagenav->renderNav());
}
if (!empty($adminObject)) {
    }
if (!empty($template_main)) {
    $GLOBALS['xoopsTpl']->display("db:{$template_main}");
}
$moduleWorkspace->footer();
