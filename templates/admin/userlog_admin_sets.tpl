<{$logo}>
<div class="ul">
    <{if $sets}>
        <div class="ul-panel ul-scroll">
            <table>
                <thead>
                <tr>
                    <th><{$smarty.const._AM_USERLOG_SET_NAME}></th>
                    <th><{$smarty.const._AM_USERLOG_SET_ACTIVE}></th>
                    <th><{$smarty.const._AM_USERLOG_SET_LOGBY}></th>
                    <th><{$smarty.const._AM_USERLOG_SET_OPTIONS}></th>
                    <th><{$smarty.const._AM_USERLOG_SET_SCOPE}></th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <{foreach item=set from=$sets}>
                    <tr>
                        <td><{$set.name|escape:'html':'UTF-8':false}></td>
                        <td><span class="ul-state<{if $set.active}> ul-state-on<{/if}>"><{if $set.active}><{$smarty.const._MI_USERLOG_ACTIVE}><{else}><{$smarty.const._MI_USERLOG_IDLE}><{/if}></span></td>
                        <td class="ul-nowrap"><{$set.logby}>: <{$set.unique_id|escape:'html':'UTF-8':false}></td>
                        <td class="ul-break"><details><summary><{$smarty.const._AM_USERLOG_DETAILS}></summary><{$set.options|replace:',':', '}></details></td>
                        <td class="ul-break"><{$set.scope|replace:',':' '}></td>
                        <td class="ul-nowrap">
                            <a href="setting.php?set_id=<{$set.set_id}>"><{$smarty.const._EDIT}></a>
                            &nbsp; <a href="setting.php?op=del&amp;set_id=<{$set.set_id}>" style="color:var(--ul-danger)"><{$smarty.const._DELETE}></a>
                        </td>
                    </tr>
                <{/foreach}>
                </tbody>
            </table>
            <{$pagenav}>
        </div>
    <{/if}>
    <{$addset}>
    <div class="ul-panel ul-scroll"><{$form}></div>
</div>
