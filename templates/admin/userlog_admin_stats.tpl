<{$logo}>
<div class="ul">
    <div class="ul-grid">
        <section class="ul-panel ul-wide">
            <h2><{$smarty.const._AM_USERLOG_VIEW}></h2>
            <{if $items}>
                <ul class="ul-list">
                    <{foreach from=$items key=link item=item_content}>
                        <li>
                            <a class="ul-break" href="<{$xoops_url}>/<{$link|escape:'html':'UTF-8':false}>"><{$item_content.pagetitle|default:$link|escape:'html':'UTF-8':false}></a>
                            <span><span class="ul-muted"><{$item_content.module_name|escape:'html':'UTF-8':false}></span> &nbsp; <b><{$item_content.count}></b></span>
                        </li>
                    <{/foreach}>
                </ul>
            <{else}>
                <p class="ul-empty"><{$smarty.const._AM_USERLOG_EMPTY}></p>
            <{/if}>
            <details>
                <summary><{$smarty.const._AM_USERLOG_FILTER}></summary>
                <{$form}>
            </details>
        </section>
        <section class="ul-panel">
            <h2><{$smarty.const._AM_USERLOG_STATS_REFERRAL}></h2>
            <{include file="db:`$smarty.const.USERLOG_DIRNAME`_block_stats_type.tpl" block=$refViews}>
        </section>
        <section class="ul-panel">
            <h2><{$smarty.const._AM_USERLOG_STATS_BROWSER}></h2>
            <{include file="db:`$smarty.const.USERLOG_DIRNAME`_block_stats_type.tpl" block=$browserViews}>
        </section>
        <section class="ul-panel">
            <h2><{$smarty.const._AM_USERLOG_STATS_OS}></h2>
            <{include file="db:`$smarty.const.USERLOG_DIRNAME`_block_stats_type.tpl" block=$OSViews}>
        </section>
        <section class="ul-panel">
            <h2><{$smarty.const._AM_USERLOG_LOGIN_REG_HISTORY}></h2>
            <{include file="db:`$smarty.const.USERLOG_DIRNAME`_block_login_reg_history.tpl" block=$loginsHistory}>
        </section>
        <section class="ul-panel">
            <h2><{$smarty.const._AM_SYSTEM_MODULES_ADMIN}></h2>
            <{include file="db:`$smarty.const.USERLOG_DIRNAME`_admin_stats_moduleadmin.tpl" block=$moduleAdmin}>
        </section>
        <section class="ul-panel"><{$stats_abstract}></section>
    </div>
</div>
