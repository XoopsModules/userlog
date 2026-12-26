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
 * @package         userlog language
 * @since           1
 * @author          irmtfan (irmtfan@yahoo.com)
 * @author          XOOPS Project <www.xoops.org> <www.xoops.ir>
 */
// admin menus
define('_AM_USERLOG_ADMENU_INDEX', 'Home');
define('_AM_USERLOG_ADMENU_SETTING', 'Settings');
define('_AM_USERLOG_ADMENU_LOGS', 'Logs');
define('_AM_USERLOG_ADMENU_FILE', 'File manager');
define('_AM_USERLOG_ADMENU_STATS', 'Statistics');
define('_AM_USERLOG_ADMENU_SECURITY', 'Security');
define('_AM_USERLOG_ABOUT', 'About');
// general error
define('_AM_USERLOG_ERROR', 'An error occurred during the operation. %1$s');
// setting.php loglog object options
define('_AM_USERLOG_LOG_ID', 'Log ID');
define('_AM_USERLOG_LOG_ID_DSC', 'Log ID in the database');
define('_AM_USERLOG_LOG_TIME', 'Log time');
define('_AM_USERLOG_LOG_TIME_DSC', 'Time of log record');
define('_AM_USERLOG_UID', 'User ID');
define('_AM_USERLOG_UID_DSC', 'User ID number');
define('_AM_USERLOG_ADMIN', 'Is an administrator');
define('_AM_USERLOG_ADMIN_DSC', 'True if user is Admin in all or any section of your website that have been logged, e.g.: webmasters, moderator in forums.');
define('_AM_USERLOG_PAGEADMIN', 'Is an admin page');
define('_AM_USERLOG_PAGEADMIN_DSC', 'True if page is in admin side.');
define('_AM_USERLOG_GROUPS', 'Groups');
define('_AM_USERLOG_GROUPS_DSC', 'All Groups');
define('_AM_USERLOG_UNAME', 'Username');
define('_AM_USERLOG_UNAME_DSC', 'Username in database');
define('_AM_USERLOG_LAST_LOGIN', 'Last visit');
define('_AM_USERLOG_LAST_LOGIN_DSC', 'User Last Visit in the website');
define('_AM_USERLOG_USER_IP', 'IP address');
define('_AM_USERLOG_USER_AGENT', 'Browser');
define('_AM_USERLOG_URL', 'Address (URL)');
define('_AM_USERLOG_SCRIPT', 'File name');
define('_AM_USERLOG_SCRIPT_DSC', 'Script name, e.g.: in your homepage it is index.php.');
define('_AM_USERLOG_REFERER', 'Came from');
define('_AM_USERLOG_PAGETITLE', 'Page title');
define('_AM_USERLOG_MODULE', 'Module folder');
define('_AM_USERLOG_MODULE_NAME', 'Module name');
define('_AM_USERLOG_ITEM_NAME', 'Item type');
define('_AM_USERLOG_ITEM_ID', 'Item number');
define('_AM_USERLOG_REQUEST_METHOD', 'Request type');
define('_AM_USERLOG_GET', 'Address parameters ($_GET)');
define('_AM_USERLOG_POST', 'Submitted forms ($_POST)');
define('_AM_USERLOG_REQUEST', 'All request data ($_REQUEST)');
define('_AM_USERLOG_FILES', 'Uploads ($_FILES)');
define('_AM_USERLOG_ENV', 'Server variables ($_ENV)');
define('_AM_USERLOG_SESSION', 'Session ($_SESSION)');
define('_AM_USERLOG_COOKIE', 'Cookie names ($_COOKIE)');
define('_AM_USERLOG_HEADER', 'Response headers');
define('_AM_USERLOG_LOGGER', 'PHP errors');
define('_AM_USERLOG_SET_ACTIVE', 'This setting is active');
define('_AM_USERLOG_INSIDE', 'Visits from links on this site');
define('_AM_USERLOG_OUTSIDE', 'Visits from other sites');
define('_AM_USERLOG_UNSET_PASS', 'Leave out passwords');
define('_AM_USERLOG_STORE_FILE', 'Store in files (recommended)');
define('_AM_USERLOG_STORE_DB', 'Store in the database');
define('_AM_USERLOG_VIEWS', 'Article or topic shown');
// setting.php logset object
define('_AM_USERLOG_SET_ADD', 'Add a setting');
define('_AM_USERLOG_SET_ID', 'ID');
define('_AM_USERLOG_SET_NAME', 'Setting name');
define('_AM_USERLOG_SET_NAME_DSC', 'Type a name for this setting in your own language');
define('_AM_USERLOG_SET_LOGBY', 'Log by');
define('_AM_USERLOG_SET_LOGBY_DSC', "Log user activities by fetching this value from users table in database? priority: IF exist uid log it ELSEIF exist gid log it ELSEIf exist ip log it ELSE if Unique id = 0 log all users ELSE don't log");
define('_AM_USERLOG_SET_UNIQUE_ID', 'Unique ID');
define('_AM_USERLOG_SET_UNIQUE_ID_DSC', 'Unique id, e.g.: uid=1, gid=3 (anonymous), ip=66.249.66.1, 0=all users');
define('_AM_USERLOG_SET_GID', 'Group');
define('_AM_USERLOG_SET_IP', 'IP address');
define('_AM_USERLOG_SET_DB_WARNING', 'Database storage adds one row for every logged page view, roughly %s KB each. At 1,000 page views a day that is about %s MB a month. The table is trimmed to about %s rows (about %s MB) when statistics are updated; change that limit in Preferences.');
define('_AM_USERLOG_SET_DB_CONFIRM', 'I understand how the database will grow, turn on database storage');
define('_AM_USERLOG_SET_DB_NOT_CONFIRMED', 'Database storage was NOT turned on because it was not confirmed. This setting stores to file.');
define('_AM_USERLOG_FILE_EXPIRING', '%d old log file(s) will be deleted soon: %s. To keep them, zip or rename them in File manager.');
define('_AM_USERLOG_VIEWS_NODATA', 'No page views logged yet.');
define('_AM_USERLOG_LOGIN_NONE', 'No logins recorded yet.');
define('_AM_USERLOG_LOGIN_NODATA', 'Logins are not recorded. To record them, tick "Submitted forms" in a logging setting.');
define('_AM_USERLOG_STATS_NODATA', 'No visitors counted yet.');
// setting form
define('_AM_USERLOG_SET_STATE', 'State');
define('_AM_USERLOG_SET_WHO', 'Applies to');
define('_AM_USERLOG_SET_WHO_TITLE', 'Whose visits');
define('_AM_USERLOG_SET_WHO_DSC', 'When several settings fit a visitor, the one for the user is used, then the one for a group, then for the IP address, then for everybody.');
define('_AM_USERLOG_SET_EVERYBODY', 'Everybody');
define('_AM_USERLOG_SET_ONE_USER', 'One user');
define('_AM_USERLOG_SET_ONE_GROUP', 'One group');
define('_AM_USERLOG_SET_ONE_IP', 'One IP address');
define('_AM_USERLOG_SET_WHAT', 'What is recorded');
define('_AM_USERLOG_SET_FIELDS', '%d details');
define('_AM_USERLOG_SET_RECOMMENDED', 'Recommended selection');
define('_AM_USERLOG_SET_NOTHING', 'Clear selection');
define('_AM_USERLOG_SET_VISITOR', 'About the visitor');
define('_AM_USERLOG_SET_PAGE', 'About the page');
define('_AM_USERLOG_SET_DATA', 'Submitted and technical data');
define('_AM_USERLOG_SET_DATA_DSC', 'These can contain private information, such as the text of messages. Record them only for as long as you look for a problem.');
define('_AM_USERLOG_SET_WHERE', 'Storage');
define('_AM_USERLOG_SET_SAVE', 'Save setting');
define('_AM_USERLOG_SET_EXISTS', 'There is already a setting for these visitors: %s. Change that one instead.');
// files and logs
define('_AM_USERLOG_FILE_FOLDER', 'Log files are in %s');
define('_AM_USERLOG_FILE_NAME', 'File');
define('_AM_USERLOG_FILE_SIZE', 'Size');
define('_AM_USERLOG_FILE_CHANGED', 'Last entry');
define('_AM_USERLOG_FILE_NONE', 'There are no log files yet.');
define('_AM_USERLOG_FILE_DELETE_CONFIRM', 'Delete the selected log files permanently?');
define('_AM_USERLOG_LOGS_MORE', 'More options');
define('_AM_USERLOG_QUICK_NOADMIN', 'Hide admin pages');
define('_AM_USERLOG_QUICK_NOTME', 'Hide my visits');
define('_AM_USERLOG_QUICK_FORMS', 'Submitted forms only');
// security view
define('_AM_USERLOG_SEC_TESTMAIL', 'Send a test email');
define('_AM_USERLOG_SEC_TESTMAIL_SENT', 'A test email was handed over for %s. Please check that it arrives.');
define('_AM_USERLOG_SEC_TESTMAIL_FAILED', 'The test email to %1$s could not be sent: %2$s');
define('_AM_USERLOG_MAIL_TEST_SUBJECT', '%s: UserLog test');
define('_AM_USERLOG_MAIL_TEST', 'This is a test. Warnings about attacks will reach you at this address.');
define('_AM_USERLOG_SEC_DAY', 'Last 24 hours');
define('_AM_USERLOG_SEC_FAILED', 'Failed logins');
define('_AM_USERLOG_SEC_ADDRESSES', 'IP addresses with failed logins');
define('_AM_USERLOG_SEC_BLOCKED', 'Addresses blocked now');
define('_AM_USERLOG_SEC_BY_ADDRESS', 'Failed logins by IP address');
define('_AM_USERLOG_SEC_BY_ACCOUNT', 'Failed logins by account');
define('_AM_USERLOG_SEC_ACCOUNTS', 'Accounts tried');
define('_AM_USERLOG_SEC_LAST', 'Last attempt');
define('_AM_USERLOG_SEC_UNTIL', 'Blocked until');
define('_AM_USERLOG_SEC_FOREVER', 'No end');
define('_AM_USERLOG_SEC_NOT_BLOCKED', 'Not blocked');
define('_AM_USERLOG_SEC_UNKNOWN', 'Unknown names');
define('_AM_USERLOG_SEC_UNKNOWN_DSC', 'Names that belong to no account are not stored, because some people type their password there by mistake.');
define('_AM_USERLOG_SEC_NONE', 'No failed logins in this period.');
define('_AM_USERLOG_SEC_ACTIONS', 'What administrators did');
define('_AM_USERLOG_SEC_NOACTIONS', 'No admin form was submitted in this period.');
define('_AM_USERLOG_SEC_PROTECTOR_ON', 'Protector is active. It blocks an address by itself after more than %d login attempts in 10 minutes.');
define('_AM_USERLOG_SEC_PROTECTOR_OFF', 'Protector is not active. Failed logins are listed here, but nothing is blocked.');
define('_AM_USERLOG_SEC_NOT_RECORDED', 'Failed logins are not recorded. You can turn that on in Preferences.');
define('_AM_USERLOG_SEC_BLOCK_ON', 'UserLog asks Protector to block an address after %d failed logins in 24 hours.');
define('_AM_USERLOG_SEC_BLOCK_OFF', 'Slow attacks, spread over hours, are only listed. To block them too, set a number in Preferences.');
define('_AM_USERLOG_SEC_MAIL_ON', 'The administrator gets an email when an address reaches the limit or an account is under attack.');
define('_AM_USERLOG_SEC_MAIL_OFF', 'Emails about attacks are turned off.');
// emails: subject %1$s site, %2$s address or account; text %1$s address or account, %2$d number
define('_AM_USERLOG_MAIL_BLOCKED_SUBJECT', '%1$s: IP address %2$s blocked');
define('_AM_USERLOG_MAIL_BLOCKED', 'Protector has blocked the IP address %1$s after %2$d failed logins in 24 hours. The block ends after the suspension time set in Protector.');
define('_AM_USERLOG_MAIL_NOT_BLOCKED_SUBJECT', '%1$s: many failed logins from %2$s');
define('_AM_USERLOG_MAIL_NOT_BLOCKED', 'There were %2$d failed logins from the IP address %1$s in 24 hours. It was NOT blocked, because Protector is not active or trusts this address.');
define('_AM_USERLOG_MAIL_ACCOUNT_SUBJECT', '%1$s: failed logins for the account %2$s');
define('_AM_USERLOG_MAIL_ACCOUNT', 'There were %2$d failed logins for the account %1$s in 24 hours. Perhaps somebody is guessing the password, or the owner has forgotten it. A strong password and two-factor sign-in protect the account.');
define('_AM_USERLOG_MAIL_FOOTER', 'Details: %s');
// %1$s user, %2$s what, %3$s module
define('_AM_USERLOG_SEC_ACT_SAVED', '%1$s saved %2$s in %3$s');
define('_AM_USERLOG_SEC_ACT_SAVED_FORM', '%1$s submitted a form in %3$s');
define('_AM_USERLOG_SEC_ACT_DELETED', '%1$s deleted %2$s in %3$s');
define('_AM_USERLOG_SEC_ACT_DELETED_FORM', '%1$s deleted something in %3$s');
define('_AM_USERLOG_SEC_ACT_INSTALLED', '%1$s installed the module %2$s');
define('_AM_USERLOG_SEC_ACT_UPDATED', '%1$s updated the module %2$s');
define('_AM_USERLOG_SEC_ACT_UNINSTALLED', '%1$s uninstalled the module %2$s');
// statistics overview
define('_AM_USERLOG_OV_PERIOD', 'Last %d days');
define('_AM_USERLOG_OV_VIEWS', 'Page views');
define('_AM_USERLOG_OV_VISITORS', 'Visitors');
define('_AM_USERLOG_OV_VISITORS_DSC', 'Each visitor counts once a day');
define('_AM_USERLOG_OV_PER_VISITOR', 'Pages per visitor');
define('_AM_USERLOG_OV_CHANGE', '%s%% compared with the %d days before');
define('_AM_USERLOG_OV_NOCHANGE', 'Not enough data yet to compare');
define('_AM_USERLOG_OV_PER_DAY', 'Page views per day');
define('_AM_USERLOG_OV_PER_WEEK', 'Page views per week');
define('_AM_USERLOG_OV_TABLE', 'Show as table');
define('_AM_USERLOG_OV_DAY', 'Date');
define('_AM_USERLOG_OV_CONTENT', 'Most read pages');
define('_AM_USERLOG_OV_MODULES', 'Views by module');
define('_AM_USERLOG_OV_REFERRERS', 'Sites that link here');
define('_AM_USERLOG_OV_NOREFERRERS', 'No visits from other sites yet.');
define('_AM_USERLOG_OV_SYSTEMS', 'Operating systems');
define('_AM_USERLOG_OV_BROWSERS', 'Browsers');
define('_AM_USERLOG_OV_USERS', 'Most active users');
define('_AM_USERLOG_OV_USERS_DSC', 'Pages opened, admin pages included. From the logs, so only as far back as they are kept.');
define('_AM_USERLOG_OV_NOUSERS', 'No registered user was active in this period.');
define('_AM_USERLOG_OV_NOMODULES', 'No module was installed, updated or removed.');
define('_AM_USERLOG_OV_COUNTED', 'Public pages only, without crawlers. Counting since %s.');
define('_AM_USERLOG_OV_EMPTY', 'Nothing counted yet. Open a public page of the site, then come back.');
define('_AM_USERLOG_OV_NOSETTING', 'Nothing is counted: there is no active logging setting.');
define('_AM_USERLOG_OV_QUERY', 'Search views in the logs');
define('_AM_USERLOG_OV_WITH_ADMIN', 'Include admin pages');
define('_AM_USERLOG_OV_STORED', 'Stored logs');
define('_AM_USERLOG_OV_SETTINGS', 'Logging settings');
define('_AM_USERLOG_FOLDER_OK', 'The log folder %s is writable.');
define('_AM_USERLOG_FOLDER_ERROR', 'The log folder %s is not writable. Nothing can be stored in files.');
define('_AM_USERLOG_SET_DEFAULT', 'Default');
define('_AM_USERLOG_SET_OPTIONS', 'Options');
define('_AM_USERLOG_SET_OPTIONS_DSC',
       'Log which user/page data? Notice: selecting no option means all options. Selecting no store option (File and/or Database) means File. Selecting views means store uid, groups, script name, pagetitle, pageadmin, module dirname, module name, item name, item id in Database');
define('_AM_USERLOG_SET_SCOPE', 'Modules');
define('_AM_USERLOG_SET_SCOPE_DSC', 'All modules, unless you select some');
// setting.php add/edit
define('_AM_USERLOG_SET_ERROR', "Error. You've entered wrong data!");
define('_AM_USERLOG_SET_CREATE', 'Setting %1$s created successfully.');
define('_AM_USERLOG_SET_EDIT', 'Setting %1$s edited successfully.');
define('_AM_USERLOG_SET_UPDATE', 'Caution! Your new submitted setting is not created because setting %1$s has been in database with the same Log by and Unique ID. But it updated with your new options successfully.');
define('_AM_USERLOG_SET_CANCEL', 'Cancel');
// setting.php delete
define('_AM_USERLOG_SET_DELETE_CONFIRM', 'Are you sure to delete setting %1$s?');
define('_AM_USERLOG_SET_DELETE_ERROR', 'Cannot delete setting %1$s');
define('_AM_USERLOG_SET_DELETE_SUCCESS', 'Setting %1$s deleted successfully.');
// setting.php create/clean cache
define('_AM_USERLOG_SET_CACHE', 'Appropriate cached setting file created/edited successfully.');
define('_AM_USERLOG_SET_CLEANCACHE', 'Appropriate cached setting file deleted successfully.');
define('_AM_USERLOG_SET_CLEANCACHE_ALL', 'Delete all cached setting files?');
define('_AM_USERLOG_SET_CLEANCACHE_SUCCESS', '%1$d cached setting files deleted successfully.');
define('_AM_USERLOG_SET_CLEANCACHE_NOFILE', 'No cached setting file is exist to delete.');
// logs.php form
define('_AM_USERLOG_LOGFORM', 'Enter data and push enter or click on submit button to show logs');
define('_AM_USERLOG_LOGS_PERPAGE', 'Entries per page');
define('_AM_USERLOG_LOGS_PERPAGE_DSC', 'The default value is %1$s defined in Preferences');
define('_AM_USERLOG_SORT', 'Sort by');
define('_AM_USERLOG_SORT_DSC', 'Select one field to sort logs based on that field');
define('_AM_USERLOG_ORDER', 'Order by');
define('_AM_USERLOG_ORDER_DSC', 'Ascending or Descending order');
// for all INT logs use these definition
define('_AM_USERLOG_INTGT', '%1$s greater than');
define('_AM_USERLOG_INTLT', '%1$s lower than');
define('_AM_USERLOG_TIMEGT', '%1$s since');
define('_AM_USERLOG_TIMELT', '%1$s until');
define('_AM_USERLOG_INT_FORM', "Enter one '%1\$s' or several '%2\$s's separated with comma to show logs based on that, e.g.: 23,32,12.");
define('_AM_USERLOG_INTGT_FORM', "Enter one '%1\$s' to show all '%2\$s's greater than it.");
define('_AM_USERLOG_INTLT_FORM', "Enter one '%1\$s' to show all '%2\$s's lower than it.");
define('_AM_USERLOG_TIMEGT_FORM', "Enter Time of '%1\$s' to show all logs since that time. Positive for days and negative for hours, e.g.: 1 means since one day ago.");
define('_AM_USERLOG_TIMELT_FORM', "Enter Time of '%1\$s' to show all logs until that time. Positive for days and negative for hours, e.g.: 1 means until one day ago.");
// Translators: do not touch below for now
// START DO NOT TOUCH
define('_AM_USERLOG_LOG_ID_FORM', _AM_USERLOG_INT_FORM);
define('_AM_USERLOG_LOG_IDGT', sprintf(_AM_USERLOG_INTGT, _AM_USERLOG_LOG_ID));
define('_AM_USERLOG_LOG_IDGT_FORM', _AM_USERLOG_INTGT_FORM);
define('_AM_USERLOG_LOG_IDLT', sprintf(_AM_USERLOG_INTLT, _AM_USERLOG_LOG_ID));
define('_AM_USERLOG_LOG_IDLT_FORM', _AM_USERLOG_INTLT_FORM);
define('_AM_USERLOG_LOG_TIMEGT', sprintf(_AM_USERLOG_TIMEGT, _AM_USERLOG_LOG_TIME));
define('_AM_USERLOG_LOG_TIMEGT_FORM', sprintf(_AM_USERLOG_TIMEGT_FORM, _AM_USERLOG_LOG_TIME));
define('_AM_USERLOG_LOG_TIMELT', sprintf(_AM_USERLOG_TIMELT, _AM_USERLOG_LOG_TIME));
define('_AM_USERLOG_LOG_TIMELT_FORM', sprintf(_AM_USERLOG_TIMELT_FORM, _AM_USERLOG_LOG_TIME));
define('_AM_USERLOG_UID_FORM', _AM_USERLOG_INT_FORM);
define('_AM_USERLOG_UIDGT', sprintf(_AM_USERLOG_INTGT, _AM_USERLOG_UID));
define('_AM_USERLOG_UIDGT_FORM', _AM_USERLOG_INTGT_FORM);
define('_AM_USERLOG_UIDLT', sprintf(_AM_USERLOG_INTLT, _AM_USERLOG_UID));
define('_AM_USERLOG_UIDLT_FORM', _AM_USERLOG_INTLT_FORM);
define('_AM_USERLOG_LAST_LOGINGT', sprintf(_AM_USERLOG_TIMEGT, _AM_USERLOG_LAST_LOGIN));
define('_AM_USERLOG_LAST_LOGINGT_FORM', sprintf(_AM_USERLOG_TIMEGT_FORM, _AM_USERLOG_LAST_LOGIN));
define('_AM_USERLOG_LAST_LOGINLT', sprintf(_AM_USERLOG_TIMELT, _AM_USERLOG_LAST_LOGIN));
define('_AM_USERLOG_LAST_LOGINLT_FORM', sprintf(_AM_USERLOG_TIMELT_FORM, _AM_USERLOG_LAST_LOGIN));
define('_AM_USERLOG_ITEM_ID_FORM', _AM_USERLOG_INT_FORM);
define('_AM_USERLOG_ITEM_IDGT', sprintf(_AM_USERLOG_INTGT, _AM_USERLOG_ITEM_ID));
define('_AM_USERLOG_ITEM_IDGT_FORM', _AM_USERLOG_INTGT_FORM);
define('_AM_USERLOG_ITEM_IDLT', sprintf(_AM_USERLOG_INTLT, _AM_USERLOG_ITEM_ID));
define('_AM_USERLOG_ITEM_IDLT_FORM', _AM_USERLOG_INTLT_FORM);
// END DO NOT TOUCH
define('_AM_USERLOG_ADMIN_FORM', 'SELECT "Yes" TO SHOW ALL LOGS FROM Admins');
define('_AM_USERLOG_PAGEADMIN_FORM', 'Select Yes to show all pages in admin side of modules');
define('_AM_USERLOG_GROUPS_FORM',
       "Enter one group with 'g' prefix (or several groups separated with comma) to show logs for all users belonging to those groups. Enter '!g' prefix to show logs for users not in those groups, e.g.: g1, g2, !g4 means all users belonging to group 1 OR group 2 AND not belong to group 4.");
// for all other text logs use just one definition
define('_AM_USERLOG_TEXT_FORM', "Enter one exact '%1\$s' or part of '%2\$s' to show all logs for users have that (with prefix '!' have not that). You can enter several separated with comma, e.g.: TERM1, !TERM2, TERM3 means all logs have TERM1 and TERM3, but have not TERM2.");
// Translators: do not touch below for now
// START DO NOT TOUCH
define('_AM_USERLOG_UNAME_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_USER_IP_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_USER_AGENT_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_URL_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_SCRIPT_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_REFERER_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_PAGETITLE_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_MODULE_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_MODULE_NAME_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_ITEM_NAME_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_REQUEST_METHOD_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_GET_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_POST_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_REQUEST_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_FILES_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_ENV_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_SESSION_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_COOKIE_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_HEADER_FORM', _AM_USERLOG_TEXT_FORM);
define('_AM_USERLOG_LOGGER_FORM', _AM_USERLOG_TEXT_FORM);
// END DO NOT TOUCH
// logs.php engine/file
define('_AM_USERLOG_ENGINE', 'Read from');
define('_AM_USERLOG_ENGINE_DSC', 'Select the engine you want to get logs from.');
define('_AM_USERLOG_ENGINE_FILE', 'Files');
define('_AM_USERLOG_ENGINE_DB', 'Database');
define('_AM_USERLOG_FILE', 'Files');
define('_AM_USERLOG_FILE_DSC', 'Select files you want to get logs from.');
define('_AM_USERLOG_FILE_WORKING', 'In use');
// logs.php error
define('_AM_USERLOG_LOG_ERROR', 'No Log is found with this criteria.');
define('_AM_USERLOG_LOG_STATUS', '%1$s entries');
define('_AM_USERLOG_LOG_PAGE', 'Pages');
// logs.php delete
define('_AM_USERLOG_LOG_DELETE_SELECT', 'Delete');
define('_AM_USERLOG_LOG_PURGE_ALL', 'Delete all listed');
define('_AM_USERLOG_LOG_DELETE_CONFIRM', 'Are you sure you want to delete logs? Logs will permanently be deleted from database.');
define('_AM_USERLOG_LOG_DELETE_SUCCESS', '%1$d logs deleted successfully.');
define('_AM_USERLOG_LOG_DELETE_SUCCESS_QUERY', "%1\$d logs deleted successfully with '%2\$s' query.");
define('_AM_USERLOG_LOG_DELETE_ERROR', 'Error. You input an invalid criteria for delete.');
define('_AM_USERLOG_LOG_DELETE_ERRORSELECT', 'You select nothing to delete.');
// logs.php select
define('_AM_USERLOG_LOG_SELECT', 'With selected entries');
define('_AM_USERLOG_LOG_SELECT_BULK', 'Select action to operate in all pages.');
define('_AM_USERLOG_LOG_ERRORSELECT', 'Select at least one row first.');
// logs.php export
define('_AM_USERLOG_LOG_EXPORT_JSON_SELECT', 'Export as JSON');
define('_AM_USERLOG_LOG_EXPORT_JSON_ALL', 'Export all as JSON');
define('_AM_USERLOG_LOG_EXPORT_SUCCESS', '%1$d logs exported successfully to a JSON file: %2$s');
define('_AM_USERLOG_LOG_EXPORT_ERROR', 'Error. You input an invalid criteria for export.');
// logs.php template
define('_AM_USERLOG_SHOW_FORM', 'Show head form');
define('_AM_USERLOG_HIDE_FORM', 'Hide head form');
define('_AM_USERLOG_UP', 'Go up');
define('_AM_USERLOG_DOWN', 'Go down');
// views block
define('_AM_USERLOG_VIEW_ALL', 'All views');
define('_AM_USERLOG_VIEW_MODULE', 'Module views');
define('_AM_USERLOG_VIEW_USER', 'User views');
define('_AM_USERLOG_VIEW_GROUP', 'Group views');
define('_AM_USERLOG_VIEW', 'Views');
// index.php stats.php
define('_AM_USERLOG_STATS_ABSTRACT', 'Statistics Overview');
define('_AM_USERLOG_STATS_TYPE_PERIOD', 'There are %1$s %2$s exist in %3$s');
// %2\$s for above
define('_AM_USERLOG_STATS_LOG', 'Logs');
define('_AM_USERLOG_STATS_LOGDEL', 'Deleted logs');
define('_AM_USERLOG_STATS_SET', 'Sets');
define('_AM_USERLOG_STATS_FILE', 'Files');
define('_AM_USERLOG_STATS_FILEALL', 'Files in all paths');
define('_AM_USERLOG_STATS_VIEWS', 'Views');
define('_AM_USERLOG_STATS_REFERRAL', 'Referrals');
define('_AM_USERLOG_STATS_BROWSER', 'Browser');
define('_AM_USERLOG_STATS_OS', 'Operating System');
define('_AM_USERLOG_STATS_TIME_UPDATE', 'Last update time:');
define('_AM_USERLOG_STATS_TYPE', 'Types to get stats');
define('_AM_USERLOG_STATS_TYPE_DSC', _AM_USERLOG_STATS_REFERRAL . ' | ' . _AM_USERLOG_STATS_BROWSER . ' | ' . _AM_USERLOG_STATS_OS);
// %3\$s for above
define('_AM_USERLOG_ALL', 'All Times');
define('_AM_USERLOG_TODAY', 'Today');
define('_AM_USERLOG_WEEK', 'This week');
define('_AM_USERLOG_MONTH', 'This Month');
// index.php summary
define('_AM_USERLOG_SUMMARY', 'Useful searches');
define('_AM_USERLOG_SUMMARY_DELETED', 'Deleted items');
define('_AM_USERLOG_SUMMARY_ADMIN', 'What administrators opened');
define('_AM_USERLOG_SUMMARY_GOOGLE', 'Visitors from Google');
// file.php
define('_AM_USERLOG_FILE_ACTION', 'With selected files');
define('_AM_USERLOG_FILE_SELECT_ONE', 'You must select one file.');
define('_AM_USERLOG_FILE_RENAME', 'Rename');
define('_AM_USERLOG_FILE_COPY', 'Copy');
define('_AM_USERLOG_FILE_ZIP', 'Compress (ZIP)');
define('_AM_USERLOG_FILE_MERGE', 'Merge');
define('_AM_USERLOG_FILE_EXPORT_JSON', 'Export as JSON');
define('_AM_USERLOG_FILE_FILENAME', 'Name of the new file (optional)');
define('_AM_USERLOG_FILE_FILENAME_DSC', 'Advise: Leave it empty to auto generate by using the current criteria and date. If you enter an already existed file name for zip file, new files will be added/overwritten in old archive file.');
define('_AM_USERLOG_FILE_MERGE_SUCCESS', '%1$d files merged successfully into %2$s');
define('_AM_USERLOG_FILE_DELETE_SUCCESS', '%1$d files deleted successfully.');
define('_AM_USERLOG_FILE_RENAME_SUCCESS', 'file %1$s renamed successfully into %2$s');
define('_AM_USERLOG_FILE_COPY_SUCCESS', 'file %1$s copied successfully into %2$s');
define('_AM_USERLOG_FILE_ZIP_SUCCESS', '%1$d files zipped successfully into %2$s');
define('_AM_USERLOG_FILE_EXOPORT_SUCCESS', '%1$d files exported successfully into %2$s');
define('_AM_USERLOG_FILE_CONFIRM', 'Are you sure you want to do this action?');
// stats.php, views block
define('_AM_USERLOG_MODULES', 'Select modules');
define('_AM_USERLOG_ITEMS', 'Select items');
define('_AM_USERLOG_ITEMS_DSC', 'These are typical links of your active modules.');
define('_AM_USERLOG_ITEMS_NUM', 'Number of items to display.');
define('_AM_USERLOG_CONFIG_CHMOD_ERROR', "Could not create any folder inside '%1\$s' because its chmod is under %2\$d.");
define('_AM_USERLOG_CONFIG_CREATE_FOLDER', "If you need to store logs in file, you should create folder '%1\$s' and set chmod = %2\$d manually using Cpanel.");
define('_AM_USERLOG_LOGIN_REG_HISTORY', 'Login/Register History');
// stats.php, login_reg_history block
define('_AM_USERLOG_FAIL', 'failed');
define('_AM_USERLOG_SUCCESS', 'successful');

//1.17
define('_AM_USERLOG_UPGRADEFAILED0', "Update failed - couldn't rename field '%s'");
define('_AM_USERLOG_UPGRADEFAILED1', "Update failed - couldn't add new fields");
define('_AM_USERLOG_UPGRADEFAILED2', "Update failed - couldn't rename table '%s'");
define('_AM_USERLOG_ERROR_COLUMN', 'Could not create column in database : %s');
define('_AM_USERLOG_ERROR_BAD_XOOPS', 'This module requires XOOPS %s+ (%s installed)');
define('_AM_USERLOG_ERROR_BAD_PHP', 'This module requires PHP version %s+ (%s installed)');
define('_AM_USERLOG_ERROR_TAG_REMOVAL', 'Could not remove tags from Tag Module');

// admin screens
define('_AM_USERLOG_APPLY', 'Apply');
define('_AM_USERLOG_CLEAR', 'Clear filters');
define('_AM_USERLOG_DETAILS', 'Details');
define('_AM_USERLOG_GUEST', 'Guest');
define('_AM_USERLOG_EMPTY', 'No entries match. Change or clear the filters, or check that a logging setting is active.');
define('_AM_USERLOG_LASTDAYS', 'Last days');
define('_AM_USERLOG_FILTER', 'Filter the views');
// start page
define('_AM_USERLOG_HOME_FOLDER', 'The log folder is not writable');
define('_AM_USERLOG_HOME_IDLE', 'Logging is switched off in Preferences');
define('_AM_USERLOG_HOME_NOSETTING', 'Nothing is logged yet: add the first setting');
define('_AM_USERLOG_HOME_FAILED', '{count} failed logins in the last 24 hours');
define('_AM_USERLOG_HOME_EXPIRING', '{count} old log files will be deleted soon');
define('_AM_USERLOG_HOME_VIEWS', 'Page views, last %d days');
define('_AM_USERLOG_HOME_VISITORS', 'Visitors, last %d days');
define('_AM_USERLOG_HOME_TODAY', 'Log entries today');
define('_AM_USERLOG_HOME_PROTECTOR', 'Protector is active and can block attackers.');
define('_AM_USERLOG_HOME_NOPROTECTOR', 'Protector is not active: UserLog cannot block attackers.');
define('_AM_USERLOG_HOME_ACT_SAVED', 'Saved');
define('_AM_USERLOG_HOME_ACT_DELETED', 'Deleted');
define('_AM_USERLOG_HOME_ACT_INSTALLED', 'Installed');
define('_AM_USERLOG_HOME_ACT_UPDATED', 'Updated');
define('_AM_USERLOG_HOME_ACT_UNINSTALLED', 'Uninstalled');
