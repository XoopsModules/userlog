<div id="help-template" class="outer">
    <{* Only while the module supports a core without its own help header: XOOPS 2.8 prints the header itself. *}>
    <{include file=$smarty.const._MI_USERLOG_HELP_HEADER}>

    <h2 id="overview">Overview</h2>
    <p>UserLog records who opened which page of your site, and when. It shows page views and visitors, lists failed logins and what administrators did, and can ask the Protector module to block an attacker.</p>
    <p>It does not replace a full web statistics service. It gives you the most useful figures without sending data to anybody else.</p>

    <h2 id="installation">Installation</h2>
    <p>UserLog needs XOOPS 2.8.0, PHP 8.4 and ModuleTools 1.12.0, which comes with XOOPS. Blocking attackers also needs the Protector module.</p>
    <ol>
        <li>Copy the folder <code>userlog</code> into <code>modules</code>.</li>
        <li>Install the module in System &gt; Modules. A first setting that records everybody is created for you, and logs are stored in files.</li>
        <li>To update, replace the files and choose Update in System &gt; Modules.</li>
    </ol>

    <h2 id="usage">Usage</h2>
    <h3>First steps for administrators</h3>
    <ol>
        <li>Open Home. "Needs attention" lists what you should look at first.</li>
        <li>Open Settings to choose whose visits are recorded and which details. "Recommended selection" is right for most sites.</li>
        <li>Open Preferences to set how long log files are kept, and after how many failed logins an address is blocked.</li>
        <li>Open Security and choose "Send a test email" to see whether warnings reach you.</li>
    </ol>
    <h3>Settings</h3>
    <p>A setting applies to everybody, one user, one group or one IP address. When several fit a visitor, only one is used: first the one for the user, then for a group, then for the IP address, then for everybody. Under Modules you can limit a setting to some modules.</p>
    <p>"Submitted and technical data" can contain private information, such as the text of messages. Record it only for as long as you look for a problem.</p>
    <h3>Logs</h3>
    <p>The buttons at the top hide admin pages or your own visits, or show only submitted forms. In the text fields, <code>!</code> in front of a word leaves it out: <code>!/admin</code> as the address hides the admin pages. "More options" switches between files and database.</p>
    <h3>File manager</h3>
    <p>UserLog starts a new log file when the current one is full, compresses the old one, and deletes the oldest by number and age. Here you can compress, copy, rename, merge, export or delete files. Exports are JSON files in the folder <code>export</code>, ZIP files are in the folder <code>zip</code>, both inside the log folder.</p>
    <h3>Statistics</h3>
    <p>Page views and visitors of the public pages for up to one year, without crawlers. The daily totals hold no names or IP addresses. Preferences can leave webmasters out.</p>
    <h3>Security</h3>
    <p>Failed logins by IP address and by account, blocked addresses, and what administrators saved, deleted or installed. Passwords are never stored.</p>
    <h3>For users</h3>
    <p>There are no pages for visitors. Three blocks can be shown on the site: views of all pages, the login and registration history, and referrers, browsers or operating systems. The login history is meant for administrators, so check the groups that may see it.</p>
    <h3>Permissions</h3>
    <p>Everybody who may administer the module can read all logs. Set this right for each group in System &gt; Groups. To limit it further to some webmasters, list them in <code>admin/addon/perm.php</code>.</p>

    <h2 id="troubleshooting">Troubleshooting</h2>
    <h3>Nothing is logged</h3>
    <p><strong>Why:</strong> There is no active setting, logging is switched off in Preferences, or the web server cannot write into the log folder.</p>
    <p><strong>What to do:</strong> Open Home. It names each of these problems and links to the page where you can solve it.</p>
    <h3>The Logs page is empty, but the site has visitors</h3>
    <p><strong>Why:</strong> The page reads files while your setting stores in the database, or the other way round.</p>
    <p><strong>What to do:</strong> Change "Read from" under "More options", or for good the engine in Preferences.</p>
    <h3>The database becomes too large</h3>
    <p><strong>Why:</strong> A setting stores in the database, which adds one row for each page view.</p>
    <p><strong>What to do:</strong> Edit the setting and choose "Store in files" only. You can also lower the maximum number of logs in Preferences.</p>
    <h3>An attacker is not blocked</h3>
    <p><strong>Why:</strong> Protector is not active, the limit in Preferences is 0, or the address is on Protector's list of reliable IPs.</p>
    <p><strong>What to do:</strong> Open Security. The first lines say whether Protector is active and which limit applies.</p>
    <h3>No warning arrives by email</h3>
    <p><strong>Why:</strong> The site cannot send email, or warnings are switched off in Preferences.</p>
    <p><strong>What to do:</strong> Choose "Send a test email" on the Security page. If it fails, the answer of the mail server is shown. Check it in System &gt; Preferences &gt; Email Settings.</p>
</div>
