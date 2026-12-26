<div class="outer">
    <{if $block.empty|default:''}>
        <p class="ul-empty"><{$block.empty|escape}></p>
    <{/if}>
    <{foreach from=$block.items key=link item=item_content}>
        <{if $block.sort eq "module" || $block.sort eq "module_name" || $block.sort eq "module_count"}>
            <{if $lastmodule neq $item_content.module}>
                <h1><{$item_content.module_name|escape:'html':'UTF-8':false}>(<{$smarty.const._AM_USERLOG_VIEW_MODULE}>
                    :<{$item_content.module_count}>)</h1>
            <{/if}>
            <{assign var=lastmodule value=$item_content.module}>
        <{/if}>
        <div class="<{cycle values="even,odd"}> border">
            <a href="<{$xoops_url}>/<{$link|escape:'html':'UTF-8':false}>"
               title="<{$item_content.pagetitle|escape:'html':'UTF-8':false}>(<{$smarty.const._AM_USERLOG_VIEW}>:<{$item_content.count}>)">[<{$item_content.module_name|escape:'html':'UTF-8':false}>
                ]&nbsp;<{$item_content.pagetitle|escape:'html':'UTF-8':false}>(<{$smarty.const._AM_USERLOG_VIEW}>:<{$item_content.count}>)</a>
        </div>
    <{/foreach}>
</div>
