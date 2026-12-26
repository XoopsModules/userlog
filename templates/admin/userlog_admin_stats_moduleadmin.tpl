<{if $block}>
    <ul class="ul-list">
        <{foreach from=$block item=modulesadmin}>
            <li>
                <span><b><{$modulesadmin.op_lang|escape:'html':'UTF-8':false}></b> <{$modulesadmin.module|escape:'html':'UTF-8':false}></span>
                <span class="ul-muted"><{$modulesadmin.log_time}>
                    <{if $modulesadmin.link_id}><a href="<{$smarty.const.USERLOG_ADMIN_URL}>/logs.php?engine=db&amp;options[log_id]=<{$modulesadmin.link_id}>,<{$modulesadmin.link_id-1}>">#<{$modulesadmin.link_id}></a><{/if}></span>
            </li>
        <{/foreach}>
    </ul>
<{else}>
    <p class="ul-empty"><{$smarty.const._AM_USERLOG_OV_NOMODULES}></p>
<{/if}>
