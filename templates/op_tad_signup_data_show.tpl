<div class="ts-page-head">
    <div>
        <h2 class="my ts-page-title"><{$action.title|default:''|escape}></h2>
    </div>
    <div class="ts-page-head-actions">
        <{if $action.enable|default:false}>
            <span class="ts-status ts-status-open"><i class="fa fa-check" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_IN_PROGRESS}></span>
        <{else}>
            <span class="ts-status ts-status-closed"><i class="fa fa-ban" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_CANT_APPLY}></span>
        <{/if}>
    </div>
</div>

<div class="ts-info-panel">
    <dl class="ts-info-grid">
        <div class="ts-info-item">
            <span class="ts-info-icon"><i class="fa fa-calendar" aria-hidden="true"></i></span>
            <dt><{$smarty.const._MD_TAD_SIGNUP_ACTION_DATE}></dt>
            <dd><{$action.action_date|default:''|escape}></dd>
        </div>
        <div class="ts-info-item">
            <span class="ts-info-icon"><i class="fa fa-calendar-check" aria-hidden="true"></i></span>
            <dt><{$smarty.const._MD_TAD_SIGNUP_END_DATE_COL}></dt>
            <dd><{$action.end_date|default:''|escape}></dd>
        </div>
        <div class="ts-info-item">
            <span class="ts-info-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
            <dt><{$smarty.const._MD_TAD_SIGNUP_APPLY_MAX}></dt>
            <dd><{$action.number|default:''|escape}><{if $action.candidate|default:false}> <span data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}>">(<span class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}></span>+<{$action.candidate|default:''|escape}>)</span><{/if}></dd>
        </div>
    </dl>
</div>

<{if $action.detail|default:false}>
    <div class="ts-info-panel">
        <{* detail 為富文字，已由後端淨化，樣板不 escape *}>
        <{$action.detail|default:''}>
    </div>
<{/if}>

<div class="ts-toolbar">
    <h3 class="ts-toolbar-title"><{$smarty.const._MD_TAD_SIGNUP_APPLY_FORM}></h3>
</div>

<div class="ts-info-panel">
    <div class="table-responsive">
    <table class="table tad-signup-table mb-0">
        <caption class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_APPLY_FORM}></caption>
        <tbody>
        <{if $tdc|default:false}><{foreach from=$tdc key=title item=signup name=tdc}>
            <tr>
                <th scope="row" class="text-nowrap"><{$title|default:''|escape}></th>
                <td>
                    <{foreach from=$signup key=i item=val name=signup}>
                        <div><{$val|default:''|escape}></div>
                    <{/foreach}>
                </td>
            </tr>
        <{/foreach}><{/if}>
        </tbody>
    </table>
    </div>
</div>

<{if $can_add|default:false || $uid|default:0 == $now_uid|default:-1}>
    <div class="ts-toolbar">
        <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_data_edit&amp;id=<{$id|default:''|escape:'url'}>&amp;action_id=<{$action_id|default:''|escape:'url'}>" class="btn btn-outline-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_EDIT_APPLY}></a>
        <span class="ts-toolbar-spacer"></span>
        <form action="index.php" method="post" class="d-inline" onsubmit="return confirm('<{$smarty.const._MD_TAD_SIGNUP_DESTROY_CONFIRM}>');">
            <{$token_form|default:''}>
            <input type="hidden" name="op" value="tad_signup_data_destroy">
            <input type="hidden" name="id" value="<{$id|default:''|escape}>">
            <input type="hidden" name="action_id" value="<{$action_id|default:''|escape}>">
            <button type="submit" class="btn btn-outline-danger"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_DESTROY_APPLY}></button>
        </form>
    </div>
<{/if}>
