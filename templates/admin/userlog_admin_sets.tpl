<{$logo}>
<div class="ul">
    <{if $sets}>
        <div class="ul-panel ul-scroll">
            <table class="ul-table">
                <thead>
                <tr>
                    <th><{$smarty.const._AM_USERLOG_SET_NAME}></th>
                    <th><{$smarty.const._AM_USERLOG_SET_STATE}></th>
                    <th><{$smarty.const._AM_USERLOG_SET_WHO}></th>
                    <th><{$smarty.const._AM_USERLOG_SET_WHAT}></th>
                    <th><{$smarty.const._AM_USERLOG_SET_SCOPE}></th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <{foreach item=set from=$sets}>
                    <tr>
                        <td><b><{$set.name|escape}></b></td>
                        <td><span class="ul-state<{if $set.active}> ul-state-on<{/if}>"><{if $set.active}><{$smarty.const._MI_USERLOG_ACTIVE}><{else}><{$smarty.const._MI_USERLOG_IDLE}><{/if}></span></td>
                        <td class="ul-nowrap"><{$set.who|escape:'html':'UTF-8':false}></td>
                        <td class="ul-break"><details><summary class="ul-more"><{$smarty.const._AM_USERLOG_SET_FIELDS|sprintf:$set.fields}></summary><{$set.options|replace:',':', '}></details></td>
                        <td class="ul-break"><{$set.scope|escape:'html':'UTF-8':false}></td>
                        <td class="ul-nowrap">
                            <a href="setting.php?set_id=<{$set.set_id}>#setting"><{$smarty.const._EDIT}></a>
                            &nbsp; <a class="ul-danger" href="setting.php?op=del&amp;set_id=<{$set.set_id}>"><{$smarty.const._DELETE}></a>
                        </td>
                    </tr>
                <{/foreach}>
                </tbody>
            </table>
            <{$pagenav}>
        </div>
    <{/if}>

    <{if $form}>
    <form id="setting" class="ul-form" name="setting" action="setting.php?op=addsetting" method="post">
        <{securityToken}>
        <input type="hidden" name="set_id" value="<{$form.set_id}>">
        <div class="ul-toolbar">
            <h2><{$form.title|escape:'html':'UTF-8':false}></h2>
            <{if $form.set_id}><a class="ul-btn ul-btn-quiet" href="setting.php"><{$smarty.const._AM_USERLOG_SET_ADD}></a><{/if}>
        </div>

        <fieldset>
            <legend><{$smarty.const._AM_USERLOG_SET_WHO_TITLE}></legend>
            <div class="ul-bar">
                <label><{$smarty.const._AM_USERLOG_SET_NAME}>
                    <input type="text" name="name" value="<{$form.name|escape:'html':'UTF-8':false}>" size="24" maxlength="100" required></label>
                <label><{$smarty.const._AM_USERLOG_SET_WHO}>
                    <select name="logby">
                        <{foreach from=$form.whos key=value item=label}><option value="<{$value}>"<{if $value == $form.logby}> selected<{/if}>><{$label}></option><{/foreach}>
                    </select></label>
                <label data-ul-when="logby:uid"><{$smarty.const._AM_USERLOG_UID}>
                    <input type="number" name="user_id" min="1" value="<{if $form.logby == 'uid'}><{$form.unique_id|escape}><{/if}>" style="width:9em" data-ul-required></label>
                <label data-ul-when="logby:gid"><{$smarty.const._AM_USERLOG_GROUPS}>
                    <select name="group_id">
                        <{foreach from=$form.groups key=value item=label}><option value="<{$value}>"<{if $form.logby == 'gid' && $value == $form.unique_id}> selected<{/if}>><{$label|escape:'html':'UTF-8':false}></option><{/foreach}>
                    </select></label>
                <label data-ul-when="logby:ip"><{$smarty.const._AM_USERLOG_USER_IP}>
                    <input type="text" name="ip_address" value="<{if $form.logby == 'ip'}><{$form.unique_id|escape}><{/if}>" placeholder="192.0.2.10" size="18" data-ul-required></label>
            </div>
            <p class="ul-muted" style="margin-top:10px"><{$smarty.const._AM_USERLOG_SET_WHO_DSC}></p>
            <div class="ul-choices">
                <{foreach from=$form.when item=field}><label><input type="checkbox" name="option[]" value="<{$field.name}>"<{if $field.on}> checked<{/if}>> <{$field.label}></label><{/foreach}>
            </div>
        </fieldset>

        <fieldset>
            <legend><{$smarty.const._AM_USERLOG_SET_WHAT}></legend>
            <p class="ul-tabs">
                <button class="ul-btn ul-btn-quiet" type="button" data-ul-preset="<{$form.preset|escape}>"><{$smarty.const._AM_USERLOG_SET_RECOMMENDED}></button>
                <button class="ul-btn ul-btn-quiet" type="button" data-ul-preset="[]"><{$smarty.const._AM_USERLOG_SET_NOTHING}></button>
            </p>
            <{foreach from=$form.what item=group}>
                <{if $group.caution}>
                    <details<{if $group.open}> open<{/if}>>
                        <summary class="ul-more"><{$group.title}></summary>
                        <div class="ul-panel ul-note ul-note-warning" style="margin:8px 0"><p><{$group.caution}></p></div>
                <{else}>
                    <h3><{$group.title}></h3>
                <{/if}>
                <div class="ul-choices">
                    <{foreach from=$group.fields item=field}><label><input type="checkbox" name="option[]" value="<{$field.name}>"<{if $field.on}> checked<{/if}>> <{$field.label}></label><{/foreach}>
                </div>
                <{if $group.caution}></details><{/if}>
            <{/foreach}>
        </fieldset>

        <fieldset>
            <legend><{$smarty.const._AM_USERLOG_SET_WHERE}></legend>
            <div class="ul-choices">
                <{foreach from=$form.where item=field}><label><input type="checkbox" name="option[]" value="<{$field.name}>"<{if $field.on}> checked<{/if}>> <{$field.label}></label><{/foreach}>
            </div>
            <div class="ul-panel ul-note ul-note-warning"><p><{$form.db_warning}></p>
                <label><input type="checkbox" name="db_confirm" value="1"<{if $form.db_on}> checked<{/if}>> <{$smarty.const._AM_USERLOG_SET_DB_CONFIRM}></label></div>
        </fieldset>

        <fieldset>
            <legend><{$smarty.const._AM_USERLOG_SET_SCOPE}></legend>
            <details<{if $form.scoped}> open<{/if}>>
                <summary class="ul-more"><{$smarty.const._AM_USERLOG_SET_SCOPE_DSC}></summary>
                <div class="ul-choices">
                    <{foreach from=$form.scope item=field}><label><input type="checkbox" name="scope[]" value="<{$field.name|escape}>"<{if $field.on}> checked<{/if}>> <{$field.label|escape:'html':'UTF-8':false}></label><{/foreach}>
                </div>
            </details>
        </fieldset>
        <button class="ul-btn" type="submit" name="post" value="1"><{$smarty.const._AM_USERLOG_SET_SAVE}></button>
    </form>
    <{/if}>
</div>
