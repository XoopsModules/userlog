<div class="ul">
    <{if $block.empty|default:''}>
        <p class="ul-empty"><{$block.empty|escape}></p>
    <{elseif $block}>
        <ul class="ul-list">
            <{foreach from=$block.stats key=stats_link item=views}>
                <li>
                    <span class="ul-break">
                        <{if $block.stats_type eq "referral"}>
                            <a href="http://<{$stats_link|escape:'html':'UTF-8':false}>" rel="noopener noreferrer"><{$stats_link|escape:'html':'UTF-8':false}></a>
                        <{else}>
                            <{$stats_link|escape:'html':'UTF-8':false}>
                        <{/if}>
                    </span>
                    <b title="<{$smarty.const._AM_USERLOG_STATS_TIME_UPDATE}> <{$views.0.time_update}>"><{$views.0.value}></b>
                </li>
            <{/foreach}>
        </ul>
    <{else}>
        <p class="ul-empty">&ndash;</p>
    <{/if}>
</div>
