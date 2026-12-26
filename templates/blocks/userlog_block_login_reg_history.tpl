<div class="ul">
    <{if $block.empty|default:''}>
        <p class="ul-empty"><{$block.empty|escape}></p>
    <{elseif $block}>
        <ul class="ul-list">
            <{foreach from=$block key=log_id item=user}>
                <li>
                    <span>
                        <b><{if $user.loginOrRegister == "register"}><{$smarty.const._REGISTER}><{else}><{$smarty.const._LOGIN}><{/if}></b>
                        <{if $user.success eq 1}>
                            <a href="<{$xoops_url}>/userinfo.php?uid=<{$user.uid}>"><{$user.uname|escape:'html':'UTF-8':false}></a>
                        <{/if}>
                    </span>
                    <span class="ul-state<{if $user.success eq 1}> ul-state-on<{/if}>"><{$user.msg|escape:'html':'UTF-8':false}></span>
                    <span class="ul-muted">
                        <{$user.log_time}>
                        <{if $xoops_isadmin && $user.link_id}>
                            <a href="<{$smarty.const.USERLOG_ADMIN_URL}>/logs.php?options[log_id]=<{$log_id}>,<{$log_id+1}>">#<{$log_id}></a>
                        <{/if}>
                    </span>
                </li>
            <{/foreach}>
        </ul>
    <{else}>
        <p class="ul-empty">&ndash;</p>
    <{/if}>
</div>
