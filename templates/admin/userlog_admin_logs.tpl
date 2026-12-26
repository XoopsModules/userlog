<{$logo}>
<div class="ul">
    <{if $expiringWarning}>
        <div style="border-left:4px solid #d9822b;background:#fff4e0;color:#333;padding:8px 12px;margin-bottom:8px"><{$expiringWarning|escape}></div>
    <{/if}>
    <div class="ul-panel">
        <form class="ul-bar" action="logs.php" method="get">
            <label><{$smarty.const._AM_USERLOG_UNAME}>
                <input type="search" name="options[uname]" value="<{$filters.uname|escape}>" size="14"></label>
            <label><{$smarty.const._AM_USERLOG_USER_IP}>
                <input type="search" name="options[user_ip]" value="<{$filters.user_ip|escape}>" size="16"></label>
            <label><{$smarty.const._AM_USERLOG_MODULE}>
                <input type="search" name="options[module]" value="<{$filters.module|escape}>" size="12"></label>
            <label><{$smarty.const._AM_USERLOG_URL}>
                <input type="search" name="options[url]" value="<{$filters.url|escape}>" size="24"></label>
            <label><{$smarty.const._AM_USERLOG_REQUEST_METHOD}>
                <select name="options[request_method]">
                    <option value=""><{$smarty.const._ALL}></option>
                    <{foreach from=['GET', 'POST', 'PUT', 'DELETE'] item=m}>
                        <option value="<{$m}>"<{if $filters.request_method == $m}> selected<{/if}>><{$m}></option>
                    <{/foreach}>
                </select></label>
            <label><{$smarty.const._AM_USERLOG_LASTDAYS}>
                <input type="number" name="options[log_timeGT]" value="<{$filters.log_timeGT|escape}>" min="1" style="width:7em"></label>
            <label><{$smarty.const._AM_USERLOG_ENGINE}>
                <select name="engine" onchange="this.form.submit()">
                    <option value="db"<{if $engine == 'db'}> selected<{/if}>><{$smarty.const._AM_USERLOG_ENGINE_DB}></option>
                    <option value="file"<{if $engine == 'file'}> selected<{/if}>><{$smarty.const._AM_USERLOG_ENGINE_FILE}></option>
                </select></label>
            <{if $engine == 'file'}>
                <label><{$smarty.const._AM_USERLOG_FILE}>
                    <select name="file[]" multiple size="4">
                        <{foreach from=$logFiles key=path item=label}>
                            <option value="<{$path|escape}>"<{if in_array($path, $selectedFiles)}> selected<{/if}>><{$label|escape}></option>
                        <{/foreach}>
                    </select></label>
            <{/if}>
            <label><{$smarty.const._AM_USERLOG_LOGS_PERPAGE}>
                <input type="number" name="limitentry" value="<{$limitentry}>" min="1" max="500" style="width:6em"></label>
            <input type="hidden" name="sortentry" value="<{$sortentry}>">
            <input type="hidden" name="orderentry" value="<{$orderentry}>">
            <{foreach from=$extraFilters key=key item=val}>
                <input type="hidden" name="options[<{$key|escape}>]" value="<{$val|escape}>">
            <{/foreach}>
            <button class="ul-btn" type="submit"><{$smarty.const._AM_USERLOG_APPLY}></button>
            <a class="ul-btn ul-btn-quiet" href="logs.php?engine=<{$engine}>"><{$smarty.const._AM_USERLOG_CLEAR}></a>
        </form>
        <{if $extraFilters}>
            <div class="ul-chips">
                <{foreach from=$extraFilters key=key item=val}>
                    <span class="ul-chip"><{$key|escape}>: <{$val|escape}></span>
                <{/foreach}>
            </div>
        <{/if}>
    </div>

    <div class="ul-panel">
        <div class="ul-toolbar">
            <span><{$status}></span>
            <{if $rows}>
                <form class="ul-bar" action="logs.php?op=<{$query_entry}><{if $query_page}>&amp;<{$query_page}><{/if}>" method="post"
                      onsubmit="return this.op.value !== 'del' || confirm('<{$smarty.const._AM_USERLOG_LOG_DELETE_CONFIRM|escape:'javascript'}>');">
                    <{securityToken}>
                    <input type="hidden" name="confirm" value="1">
                    <input type="hidden" name="log_id" value="bulk">
                    <select name="op" required aria-label="<{$smarty.const._AM_USERLOG_LOG_SELECT_BULK}>">
                        <option value=""><{$smarty.const._AM_USERLOG_LOG_SELECT_BULK}></option>
                        <option value="export-json"><{$smarty.const._AM_USERLOG_LOG_EXPORT_JSON_ALL}></option>
                        <{if $engine == 'db'}><option value="del"><{$smarty.const._AM_USERLOG_LOG_PURGE_ALL}></option><{/if}>
                    </select>
                    <button class="ul-btn ul-btn-quiet" type="submit"><{$smarty.const._AM_USERLOG_APPLY}></button>
                </form>
            <{/if}>
        </div>
        <{if $rows}>
            <form name="select" action="logs.php?op=<{$query_entry}><{if $query_page}>&amp;<{$query_page}><{/if}>" method="post"
                  onsubmit="if (!this.querySelector('[name=\'log_id[]\']:checked')) { alert('<{$smarty.const._AM_USERLOG_LOG_ERRORSELECT|escape:'javascript'}>'); return false; } return this.op.value !== 'del' || confirm('<{$smarty.const._AM_USERLOG_LOG_DELETE_CONFIRM|escape:'javascript'}>');">
                <{securityToken}>
                <input type="hidden" name="confirm" value="1">
                <div class="ul-scroll">
                    <table>
                        <thead>
                        <tr>
                            <th><input type="checkbox" aria-label="<{$smarty.const._ALL}>"
                                       onclick="this.form.querySelectorAll('[name=\'log_id[]\']').forEach(c => c.checked = this.checked)"></th>
                            <{foreach from=$columns key=key item=column}>
                                <th<{if $key == 'user_ip' || $key == 'module'}> class="ul-optional"<{/if}>>
                                    <a href="<{$column.url}>"><{$column.title}></a><{if $sortentry == $key}> <{if $orderentry == 'ASC'}>&#9650;<{else}>&#9660;<{/if}><{/if}>
                                </th>
                            <{/foreach}>
                        </tr>
                        </thead>
                        <tbody>
                        <{foreach from=$rows key=id item=row}>
                            <tr>
                                <td><input type="checkbox" name="log_id[]" value="<{$id|escape}>" aria-label="<{$id|escape}>"></td>
                                <td class="ul-nowrap"><{$row.time|escape}></td>
                                <td>
                                    <{if $row.uid > 0}>
                                        <a href="<{$xoops_url}>/userinfo.php?uid=<{$row.uid}>"><{$row.uname|escape:'html':'UTF-8':false}></a>
                                    <{else}>
                                        <span class="ul-muted"><{$smarty.const._AM_USERLOG_GUEST}></span>
                                    <{/if}>
                                </td>
                                <td class="ul-optional ul-break"><a href="logs.php?engine=<{$engine}>&amp;options[user_ip]=<{$row.user_ip|escape:'url'}>"><{$row.user_ip|escape}></a></td>
                                <td class="ul-optional"><{if $row.module == 'system-root'}><{$smarty.const._YOURHOME}><{else}><{$row.module|escape}><{/if}></td>
                                <td class="ul-break">
                                    <span class="ul-method ul-method-<{$row.method|escape}>"><{$row.method|escape}></span><{$row.url|escape}>
                                    <{if $row.details}>
                                        <details>
                                            <summary><{$smarty.const._AM_USERLOG_DETAILS}></summary>
                                            <dl>
                                                <{foreach from=$row.details key=title item=value}>
                                                    <dt><{$title}></dt>
                                                    <dd><{$value|escape}></dd>
                                                <{/foreach}>
                                            </dl>
                                        </details>
                                    <{/if}>
                                </td>
                            </tr>
                        <{/foreach}>
                        </tbody>
                    </table>
                </div>
                <div class="ul-toolbar" style="margin-top:10px">
                    <div class="ul-bar">
                        <select name="op" required aria-label="<{$smarty.const._AM_USERLOG_LOG_SELECT}>">
                            <option value=""><{$smarty.const._AM_USERLOG_LOG_SELECT}></option>
                            <option value="export-json"><{$smarty.const._AM_USERLOG_LOG_EXPORT_JSON_SELECT}></option>
                            <{if $engine == 'db'}><option value="del"><{$smarty.const._AM_USERLOG_LOG_DELETE_SELECT}></option><{/if}>
                        </select>
                        <button class="ul-btn ul-btn-quiet" type="submit"><{$smarty.const._AM_USERLOG_APPLY}></button>
                    </div>
                    <{$pagenav}>
                </div>
            </form>
        <{else}>
            <p class="ul-empty"><{$smarty.const._AM_USERLOG_EMPTY}></p>
        <{/if}>
    </div>
</div>
