<{$logo}>
<div class="ul">
    <p class="ul-muted"><{$folderNote}></p>
    <div class="ul-panel">
        <{if $logFiles}>
            <form name="filemanager" action="file.php" method="post" data-ul-rows="file[]"
                  data-ul-none="<{$smarty.const._AM_USERLOG_LOG_ERRORSELECT|escape}>" data-ul-confirm="<{$smarty.const._AM_USERLOG_FILE_DELETE_CONFIRM|escape}>">
                <{securityToken}>
                <input type="hidden" name="confirm" value="1">
                <div class="ul-scroll"><table class="ul-table">
                    <thead><tr>
                        <th class="ul-check"><input type="checkbox" data-ul-all="file[]" aria-label="<{$smarty.const._ALL}>"></th>
                        <th><{$smarty.const._AM_USERLOG_FILE_NAME}></th>
                        <th class="ul-num"><{$smarty.const._AM_USERLOG_FILE_SIZE}></th>
                        <th><{$smarty.const._AM_USERLOG_FILE_CHANGED}></th>
                        <th></th>
                    </tr></thead>
                    <tbody>
                    <{foreach from=$logFiles item=row}>
                        <tr>
                            <td><input type="checkbox" name="file[]" value="<{$row.path|escape}>" aria-label="<{$row.name|escape}>"></td>
                            <td class="ul-break"><a href="logs.php?engine=file&amp;file[]=<{$row.path|escape:'url'}>"><{$row.name|escape}></a></td>
                            <td class="ul-num ul-nowrap"><{$row.size}></td>
                            <td class="ul-nowrap"><{$row.time}></td>
                            <td><{if $row.working}><span class="ul-state ul-state-on"><{$smarty.const._AM_USERLOG_FILE_WORKING}></span><{/if}></td>
                        </tr>
                    <{/foreach}>
                    </tbody>
                </table></div>
                <div class="ul-bar" style="margin-top:14px">
                    <label><{$smarty.const._AM_USERLOG_FILE_ACTION}>
                        <select name="op" required>
                            <{foreach from=$actions key=value item=label}><option value="<{$value}>"><{$label}></option><{/foreach}>
                        </select></label>
                    <label class="ul-grow" data-ul-when="op:zip rename copy merge export-json"><{$smarty.const._AM_USERLOG_FILE_FILENAME}>
                        <input type="text" name="filename" maxlength="100"></label>
                    <button class="ul-btn" type="submit"><{$smarty.const._AM_USERLOG_APPLY}></button>
                </div>
            </form>
        <{else}>
            <p class="ul-empty"><{$smarty.const._AM_USERLOG_FILE_NONE}></p>
        <{/if}>
    </div>
</div>
