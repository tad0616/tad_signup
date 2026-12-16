<h2 class="my">
    <{if $action.enable|default:false}>
        <i class="fa fa-check text-success" aria-hidden="true"></i><span class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_IN_PROGRESS}></span>
    <{else}>
        <i class="fa fa-times text-danger" aria-hidden="true"></i><span class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_CANT_APPLY}></span>
    <{/if}>
    <{$action.title|default:''|escape}>
    <small><i class="fa fa-calendar" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_ACTION_DATE}><{$smarty.const._TAD_FOR}><{$action.action_date|default:''|escape}></small>
</h2>

<div class="alert alert-info">
    <{* detail 為富文字，已由後端淨化，樣板不 escape *}>
    <{$action.detail|default:''}>
</div>

<h3 class="my">
    <{$smarty.const._MD_TAD_SIGNUP_APPLY_FORM}>
    <small>
        <i class="fa fa-calendar-check" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_END_DATE_COL}><{$smarty.const._TAD_FOR}><{$action.end_date|default:''|escape}>
        <i class="fa fa-users" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_APPLY_MAX}><{$smarty.const._TAD_FOR}><{$action.number|default:''|escape}>
        <{if $action.candidate|default:false}><span data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}>">(<span class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}></span><{$action.candidate|default:''|escape}>)</span><{/if}>
    </small>
</h3>

<div class="table-responsive">
<table class="table tad-signup-table">
    <caption class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_APPLY_FORM}></caption>
    <tbody>
    <{if $tdc|default:false}><{foreach from=$tdc key=title item=signup name=tdc}>
        <tr>
            <th scope="row"><{$title|default:''|escape}></th>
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

<{if $can_add|default:false || $uid|default:0 == $now_uid|default:-1}>
    <div class="bar">
        <form action="index.php" method="post" class="d-inline" onsubmit="return confirm('<{$smarty.const._MD_TAD_SIGNUP_DESTROY_CONFIRM}>');">
            <{$token_form|default:''}>
            <input type="hidden" name="op" value="tad_signup_data_destroy">
            <input type="hidden" name="id" value="<{$id|default:''|escape}>">
            <input type="hidden" name="action_id" value="<{$action_id|default:''|escape}>">
            <button type="submit" class="btn btn-danger"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_DESTROY_APPLY}></button>
        </form>
        <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_data_edit&amp;id=<{$id|default:''|escape:'url'}>&amp;action_id=<{$action_id|default:''|escape:'url'}>" class="btn btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_EDIT_APPLY}></a>
    </div>
<{/if}>
