<{$logo}>
<div class="ul">
    <nav class="ul-toolbar" aria-label="<{$smarty.const._AM_USERLOG_ADMENU_SECURITY}>">
        <span class="ul-tabs">
            <{foreach from=$periods item=period}>
                <a class="ul-btn<{if $period != $days}> ul-btn-quiet<{/if}>" href="security.php?days=<{$period}>"<{if $period == $days}> aria-current="page"<{/if}>><{if $period == 1}><{$smarty.const._AM_USERLOG_SEC_DAY}><{else}><{$smarty.const._AM_USERLOG_OV_PERIOD|sprintf:$period}><{/if}></a>
            <{/foreach}>
        </span>
        <form action="security.php" method="post">
            <{securityToken}>
            <button class="ul-btn ul-btn-quiet" type="submit" name="op" value="testmail"><{$smarty.const._AM_USERLOG_SEC_TESTMAIL}></button>
        </form>
    </nav>
    <div class="ul-panel ul-note<{if !$protectorOn}> ul-note-warning<{/if}>">
        <{foreach from=$notes item=note}><p><{$note}></p><{/foreach}>
    </div>

    <div class="ul-tiles">
        <{foreach from=$tiles item=tile}>
            <section class="ul-panel ul-tile"><h2><{$tile.0}></h2><p class="ul-figure"><{$tile.1}></p></section>
        <{/foreach}>
    </div>

        <section class="ul-panel">
            <h2><{$smarty.const._AM_USERLOG_SEC_BY_ADDRESS}></h2>
            <{if $byAddress}>
                <div class="ul-scroll"><table class="ul-table">
                    <thead><tr>
                        <th><{$smarty.const._AM_USERLOG_USER_IP}></th>
                        <th class="ul-num"><{$smarty.const._AM_USERLOG_SEC_FAILED}></th>
                        <th class="ul-num"><{$smarty.const._AM_USERLOG_SEC_ACCOUNTS}></th>
                        <th><{$smarty.const._AM_USERLOG_SEC_LAST}></th>
                        <th><{$smarty.const._AM_USERLOG_SEC_UNTIL}></th>
                    </tr></thead>
                    <tbody>
                    <{foreach from=$byAddress item=row}>
                        <tr>
                            <td class="ul-break"><a href="logs.php?options[user_ip]=<{$row.ip|escape:'url'}>"><{$row.ip|escape}></a></td>
                            <td class="ul-num"><{$row.total}></td>
                            <td class="ul-num"><{$row.accounts}></td>
                            <td><{$row.last}></td>
                            <td><{if $row.blocked}><span class="ul-state ul-state-on"><{$row.blocked}></span><{else}><span class="ul-muted"><{$smarty.const._AM_USERLOG_SEC_NOT_BLOCKED}></span><{/if}></td>
                        </tr>
                    <{/foreach}>
                    </tbody>
                </table></div>
            <{else}>
                <p class="ul-empty"><{$smarty.const._AM_USERLOG_SEC_NONE}></p>
            <{/if}>
        </section>

    <div class="ul-grid">
        <section class="ul-panel ul-two">
            <h2><{$smarty.const._AM_USERLOG_SEC_ACTIONS}></h2>
            <{if $actions}>
                <ul class="ul-list">
                    <{foreach from=$actions item=action}>
                        <li><span class="ul-break"><{$action.text|escape:'html':'UTF-8':false}></span><span class="ul-muted" title="<{$action.ip|escape}>"><{$action.time}></span></li>
                    <{/foreach}>
                </ul>
            <{else}>
                <p class="ul-empty"><{$smarty.const._AM_USERLOG_SEC_NOACTIONS}></p>
            <{/if}>
        </section>
        <section class="ul-panel">
            <h2><{$smarty.const._AM_USERLOG_SEC_BY_ACCOUNT}></h2>
            <{if $byAccount}>
                <ul class="ul-list">
                    <{foreach from=$byAccount item=row}>
                        <li><span class="ul-break"><{if $row.uname}><{$row.uname|escape:'html':'UTF-8':false}><{else}><i><{$smarty.const._AM_USERLOG_SEC_UNKNOWN}></i><{/if}> <span class="ul-muted"><{$row.last}></span></span><b><{$row.total}></b></li>
                    <{/foreach}>
                </ul>
                <p class="ul-muted"><{$smarty.const._AM_USERLOG_SEC_UNKNOWN_DSC}></p>
            <{else}>
                <p class="ul-empty"><{$smarty.const._AM_USERLOG_SEC_NONE}></p>
            <{/if}>
        </section>
        <section class="ul-panel">
            <h2><{$smarty.const._AM_SYSTEM_MODULES_ADMIN}></h2>
            <{include file="db:`$smarty.const.USERLOG_DIRNAME`_admin_stats_moduleadmin.tpl" block=$moduleAdmin}>
        </section>
        <section class="ul-panel">
            <h2><{$smarty.const._AM_USERLOG_LOGIN_REG_HISTORY}></h2>
            <{include file="db:`$smarty.const.USERLOG_DIRNAME`_block_login_reg_history.tpl" block=$loginsHistory}>
        </section>
    </div>
</div>
