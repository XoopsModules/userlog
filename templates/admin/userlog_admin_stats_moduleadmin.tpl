<{if $block}>
    <ul class="ul-list">
        <{foreach from=$block key=log_id item=modulesadmin}>
            <li>
                <span><b><{$modulesadmin.op_lang|escape:'html':'UTF-8':false}></b> <{$modulesadmin.module|escape:'html':'UTF-8':false}></span>
                <span class="ul-muted"><{$modulesadmin.log_time}>
                    <a href="<{$smarty.const.USERLOG_ADMIN_URL}>/logs.php?options[log_id]=<{$log_id}>,<{$log_id-1}>">#<{$log_id}></a></span>
            </li>
        <{/foreach}>
    </ul>
<{else}>
    <p class="ul-empty">&ndash;</p>
<{/if}>
