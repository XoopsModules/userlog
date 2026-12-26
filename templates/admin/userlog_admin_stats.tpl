<{$logo}>
<div class="ul">
    <nav class="ul-toolbar" aria-label="<{$smarty.const._AM_USERLOG_STATS_ABSTRACT}>">
        <span class="ul-tabs">
            <{foreach from=$periods item=period}>
                <a class="ul-btn<{if $period != $days}> ul-btn-quiet<{/if}>" href="stats.php?days=<{$period}>"<{if $period == $days}> aria-current="page"<{/if}>><{$smarty.const._AM_USERLOG_OV_PERIOD|sprintf:$period}></a>
            <{/foreach}>
        </span>
        <span class="ul-muted"><{$countedNote}></span>
    </nav>

    <div class="ul-grid">
        <{foreach from=$tiles item=tile}>
            <section class="ul-panel ul-tile">
                <h2><{$tile.title}></h2>
                <p class="ul-figure"><{$tile.value}></p>
                <{if $tile.note}><p class="ul-muted"><{$tile.note}></p><{/if}>
                <{if $tile.hint|default:''}><p class="ul-muted"><{$tile.hint}></p><{/if}>
            </section>
        <{/foreach}>

        <section class="ul-panel ul-wide">
            <h2><{$chartTitle}></h2>
            <div class="ul-chart">
                <span class="ul-axis" style="bottom:100%"><{$chart.max|number_format}></span>
                <span class="ul-axis" style="bottom:50%"><{math equation="x/2" x=$chart.max assign=half}><{$half|number_format}></span>
                <span class="ul-axis" style="bottom:0">0</span>
                <div class="ul-columns" role="img" aria-label="<{$chartTitle}>">
                    <{foreach from=$chart.columns item=column}>
                        <span class="ul-column" data-tip="<{$column.label}>: <{$column.views|number_format}> <{$smarty.const._AM_USERLOG_OV_VIEWS|lower}>, <{$column.visitors|number_format}> <{$smarty.const._AM_USERLOG_OV_VISITORS|lower}>"><i style="height:<{$column.height}>%"></i></span>
                    <{/foreach}>
                </div>
            </div>
            <div class="ul-range ul-muted"><span><{$chart.columns.0.label}></span><span><{$chart.columns[$chart.columns|count - 1].label}></span></div>
            <details>
                <summary><{$smarty.const._AM_USERLOG_OV_TABLE}></summary>
                <div class="ul-scroll"><table>
                    <thead><tr><th><{$smarty.const._AM_USERLOG_OV_DAY}></th><th><{$smarty.const._AM_USERLOG_OV_VIEWS}></th><th><{$smarty.const._AM_USERLOG_OV_VISITORS}></th></tr></thead>
                    <tbody><{foreach from=$chart.columns item=column}><tr><td><{$column.label}></td><td><{$column.views|number_format}></td><td><{$column.visitors|number_format}></td></tr><{/foreach}></tbody>
                </table></div>
            </details>
        </section>

        <section class="ul-panel ul-two">
            <h2><{$smarty.const._AM_USERLOG_OV_CONTENT}></h2>
            <{if $topPages}>
                <div class="ul-scroll"><table>
                    <thead><tr><th><{$smarty.const._AM_USERLOG_PAGETITLE}></th><th class="ul-num"><{$smarty.const._AM_USERLOG_OV_VIEWS}></th><th class="ul-num"><{$smarty.const._AM_USERLOG_OV_VISITORS}></th></tr></thead>
                    <tbody>
                    <{foreach from=$topPages item=page}>
                        <tr>
                            <td class="ul-break"><a href="<{$xoops_url}>/<{$page.name|escape:'html':'UTF-8':false}>"><{$page.title|default:$page.name|escape:'html':'UTF-8':false}></a><br><span class="ul-muted">/<{$page.name|escape:'html':'UTF-8':false}></span></td>
                            <td class="ul-num"><{$page.views|number_format}></td>
                            <td class="ul-num"><{$page.visitors|number_format}></td>
                        </tr>
                    <{/foreach}>
                    </tbody>
                </table></div>
            <{else}>
                <p class="ul-empty"><{$smarty.const._AM_USERLOG_VIEWS_NODATA}></p>
            <{/if}>
        </section>

        <{include file="db:`$smarty.const.USERLOG_DIRNAME`_admin_stats_list.tpl" title=$smarty.const._AM_USERLOG_OV_MODULES rows=$moduleViews empty=$smarty.const._AM_USERLOG_VIEWS_NODATA site=false}>
        <{include file="db:`$smarty.const.USERLOG_DIRNAME`_admin_stats_list.tpl" title=$smarty.const._AM_USERLOG_OV_REFERRERS rows=$referrers empty=$smarty.const._AM_USERLOG_OV_NOREFERRERS site=true}>
        <{include file="db:`$smarty.const.USERLOG_DIRNAME`_admin_stats_list.tpl" title=$smarty.const._AM_USERLOG_OV_BROWSERS rows=$browsers empty=$smarty.const._AM_USERLOG_STATS_NODATA site=false}>
        <{include file="db:`$smarty.const.USERLOG_DIRNAME`_admin_stats_list.tpl" title=$smarty.const._AM_USERLOG_OV_SYSTEMS rows=$systems empty=$smarty.const._AM_USERLOG_STATS_NODATA site=false}>

        <section class="ul-panel">
            <h2><{$smarty.const._AM_USERLOG_OV_USERS}></h2>
            <{if $activeUsers}>
                <ul class="ul-list">
                    <{foreach from=$activeUsers item=user}>
                        <li><span><a href="<{$xoops_url}>/userinfo.php?uid=<{$user.uid}>"><{$user.uname|default:$user.uid|escape:'html':'UTF-8':false}></a> <span class="ul-muted"><{$user.last}></span></span><b><{$user.views|number_format}></b></li>
                    <{/foreach}>
                </ul>
                <p class="ul-muted"><{$smarty.const._AM_USERLOG_OV_USERS_DSC}></p>
            <{else}>
                <p class="ul-empty"><{$smarty.const._AM_USERLOG_OV_NOUSERS}></p>
            <{/if}>
        </section>
        <section class="ul-panel">
            <h2><{$smarty.const._AM_USERLOG_LOGIN_REG_HISTORY}></h2>
            <{include file="db:`$smarty.const.USERLOG_DIRNAME`_block_login_reg_history.tpl" block=$loginsHistory}>
        </section>
        <section class="ul-panel">
            <h2><{$smarty.const._AM_SYSTEM_MODULES_ADMIN}></h2>
            <{include file="db:`$smarty.const.USERLOG_DIRNAME`_admin_stats_moduleadmin.tpl" block=$moduleAdmin}>
        </section>
        <section class="ul-panel">
            <h2><{$smarty.const._AM_USERLOG_OV_STORED}></h2>
            <ul class="ul-list">
                <{foreach from=$stored key=label item=number}><li><span><{$label}></span><b><{$number|number_format}></b></li><{/foreach}>
            </ul>
        </section>

        <section class="ul-panel ul-wide">
            <details<{if $queried}> open<{/if}>>
                <summary><{$smarty.const._AM_USERLOG_OV_QUERY}></summary>
                <{if $queried}>
                    <{if $items}>
                        <ul class="ul-list">
                            <{foreach from=$items key=link item=item_content}>
                                <li>
                                    <span class="ul-break"><a href="<{$xoops_url}>/<{$link|escape:'html':'UTF-8':false}>"><{$item_content.pagetitle|default:$link|escape:'html':'UTF-8':false}></a> <span class="ul-muted">/<{$link|escape:'html':'UTF-8':false}></span></span>
                                    <span><span class="ul-muted"><{$item_content.module_name|escape:'html':'UTF-8':false}></span> &nbsp; <b><{$item_content.count}></b></span>
                                </li>
                            <{/foreach}>
                        </ul>
                    <{else}>
                        <p class="ul-empty"><{$smarty.const._AM_USERLOG_VIEWS_NODATA}></p>
                    <{/if}>
                <{/if}>
                <{$form}>
            </details>
        </section>
    </div>
</div>
