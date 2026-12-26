<div class="ul">
    <{if $block.empty|default:''}>
        <p class="ul-empty"><{$block.empty|escape}></p>
    <{elseif $block}>
        <ul class="ul-list">
            <{foreach from=$block.stats item=row}>
                <li>
                    <span class="ul-break">
                        <{if $block.stats_type eq "referral"}>
                            <a href="http://<{$row.name|escape}>" rel="noopener noreferrer"><{$row.name|escape}></a>
                        <{else}>
                            <{$row.name|escape}>
                        <{/if}>
                    </span>
                    <b><{$row.views}></b>
                </li>
            <{/foreach}>
        </ul>
    <{/if}>
</div>
