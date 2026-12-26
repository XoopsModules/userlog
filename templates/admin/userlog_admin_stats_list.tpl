<section class="ul-panel">
    <h2><{$title}></h2>
    <{if $rows}>
        <ul class="ul-list">
            <{foreach from=$rows item=row}>
                <li><span class="ul-break"><{if $site}><a href="http://<{$row.name|escape}>" rel="noopener noreferrer"><{$row.name|escape}></a><{else}><{$row.name|escape:'html':'UTF-8':false}><{/if}></span><b><{$row.views|number_format}></b></li>
            <{/foreach}>
        </ul>
    <{else}>
        <p class="ul-empty"><{$empty}></p>
    <{/if}>
</section>
