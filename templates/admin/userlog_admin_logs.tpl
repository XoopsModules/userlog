<div class="ul">
    <{if $expiringWarning}>
        <div class="ul-panel ul-note ul-note-warning"><p><{$expiringWarning|escape}></p></div>
    <{/if}>
    <div class="ul-panel">
        <p class="ul-tabs">
            <{foreach from=$quickFilters item=quick}><a class="ul-btn ul-btn-quiet" role="button" aria-pressed="<{if $quick.on}>true<{else}>false<{/if}>" href="<{$quick.url}>"><{$quick.label}></a><{/foreach}>
        </p>
        <form action="logs.php" method="get">
            <div class="ul-bar">
                <label><{$smarty.const._AM_USERLOG_UNAME}>
                    <input type="search" name="options[uname]" value="<{$filters.uname|escape}>" size="14"></label>
                <label><{$smarty.const._AM_USERLOG_USER_IP}>
                    <input type="search" name="options[user_ip]" value="<{$filters.user_ip|escape}>" size="15"></label>
                <label><{$smarty.const._AM_USERLOG_MODULE}>
                    <input type="search" name="options[module]" value="<{$filters.module|escape}>" size="12"></label>
                <label class="ul-grow"><{$smarty.const._AM_USERLOG_URL}>
                    <input type="search" name="options[url]" value="<{$filters.url|escape}>"></label>
                <label><{$smarty.const._AM_USERLOG_REQUEST_METHOD}>
                    <select name="options[request_method]">
                        <option value=""><{$smarty.const._ALL}></option>
                        <{foreach from=['GET', 'POST', 'PUT', 'DELETE'] item=m}>
                            <option value="<{$m}>"<{if $filters.request_method == $m}> selected<{/if}>><{$m}></option>
                        <{/foreach}>
                    </select></label>
                <label><{$smarty.const._AM_USERLOG_LASTDAYS}>
                    <input type="number" name="options[log_timeGT]" value="<{$filters.log_timeGT|escape}>" min="1" style="width:6em"></label>
                <button class="ul-btn" type="submit"><{$smarty.const._AM_USERLOG_APPLY}></button>
                <a class="ul-btn ul-btn-quiet" href="logs.php?engine=<{$engine}>"><{$smarty.const._AM_USERLOG_CLEAR}></a>
            </div>
            <details<{if $moreOpen}> open<{/if}> style="margin-top:10px">
                <summary class="ul-more"><{$smarty.const._AM_USERLOG_LOGS_MORE}></summary>
                <div class="ul-bar" style="margin-top:8px">
                    <label><{$smarty.const._AM_USERLOG_ENGINE}>
                        <select name="engine" onchange="this.form.submit()">
                            <option value="file"<{if $engine == 'file'}> selected<{/if}>><{$smarty.const._AM_USERLOG_ENGINE_FILE}></option>
                            <option value="db"<{if $engine == 'db'}> selected<{/if}>><{$smarty.const._AM_USERLOG_ENGINE_DB}></option>
                        </select></label>
                    <{if $engine == 'file'}>
                        <label><{$smarty.const._AM_USERLOG_FILE}>
                            <select name="file[]" multiple size="3">
                                <{foreach from=$logFiles key=path item=label}>
                                    <option value="<{$path|escape}>"<{if in_array($path, $selectedFiles)}> selected<{/if}>><{$label|escape}></option>
                                <{/foreach}>
                            </select></label>
                    <{/if}>
                    <label><{$smarty.const._AM_USERLOG_LOGS_PERPAGE}>
                        <input type="number" name="limitentry" value="<{$limitentry}>" min="1" max="500" style="width:6em"></label>
                </div>
                <p style="margin:10px 0 0"><b><{$smarty.const._AM_USERLOG_SUMMARY}>:</b>
                    <{foreach from=$searches item=search}><a href="<{$search.url}>"><{$search.label}></a> &nbsp; <{/foreach}></p>
            </details>
            <input type="hidden" name="sortentry" value="<{$sortentry}>">
            <input type="hidden" name="orderentry" value="<{$orderentry}>">
            <{foreach from=$extraFilters key=key item=val}>
                <input type="hidden" name="options[<{$key|escape}>]" value="<{$val|escape}>">
            <{/foreach}>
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
            <b><{$status}></b>
            <{if $rows}>
                <form class="ul-bar" action="logs.php?op=<{$query_entry}><{if $query_page}>&amp;<{$query_page}><{/if}>" method="post">
                    <{securityToken}>
                    <input type="hidden" name="confirm" value="1">
                    <input type="hidden" name="log_id" value="bulk">
                    <button class="ul-btn ul-btn-quiet" type="submit" name="op" value="export-json"><{$smarty.const._AM_USERLOG_LOG_EXPORT_JSON_ALL}></button>
                    <{if $engine == 'db'}><button class="ul-btn ul-btn-quiet" type="submit" name="op" value="del" onclick="return confirm('<{$smarty.const._AM_USERLOG_LOG_DELETE_CONFIRM|escape:'javascript'}>')"><{$smarty.const._AM_USERLOG_LOG_PURGE_ALL}></button><{/if}>
                </form>
            <{/if}>
        </div>
        <{if $rows}>
            <form name="select" action="logs.php?op=<{$query_entry}><{if $query_page}>&amp;<{$query_page}><{/if}>" method="post" data-ul-rows="log_id[]"
                  data-ul-none="<{$smarty.const._AM_USERLOG_LOG_ERRORSELECT|escape}>" data-ul-confirm="<{$smarty.const._AM_USERLOG_LOG_DELETE_CONFIRM|escape}>">
                <{securityToken}>
                <input type="hidden" name="confirm" value="1">
                <div class="ul-scroll">
                    <table class="ul-table">
                        <thead>
                        <tr>
                            <th class="ul-check"><input type="checkbox" data-ul-all="log_id[]" aria-label="<{$smarty.const._ALL}>"></th>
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
                                <td class="ul-optional"><{if $row.module == 'system-root'}><{$smarty.const._YOURHOME}><{else}><{$row.module_name|default:$row.module|escape:'html':'UTF-8':false}><{/if}></td>
                                <td class="ul-break">
                                    <{if $row.details}>
                                        <details>
                                            <summary><{if $row.method}><span class="ul-method ul-method-<{$row.method|escape}>"><{$row.method|escape}></span><{/if}><{$row.url|escape}></summary>
                                            <dl>
                                                <{foreach from=$row.details key=title item=value}>
                                                    <dt><{$title}></dt>
                                                    <dd><{$value|escape}></dd>
                                                <{/foreach}>
                                            </dl>
                                        </details>
                                    <{else}>
                                        <{if $row.method}><span class="ul-method ul-method-<{$row.method|escape}>"><{$row.method|escape}></span><{/if}><{$row.url|escape}>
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
