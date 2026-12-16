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

<form action="index.php" method="post" id="myForm" enctype="multipart/form-data">

    <div class="alert alert-success">
        <{* signup_form 為 TadDataCenter 產生的表單 HTML，不 escape；欄位值須由後端跳脫 *}>
        <{$signup_form|default:''}>
    </div>
    <{$token_form|default:''}>
    <input type="hidden" name="op" value="<{$next_op|default:''|escape}>">
    <input type="hidden" name="id" value="<{$id|default:''|escape}>">
    <input type="hidden" name="action_id" value="<{$action.id|default:''|escape}>">
    <input type="hidden" name="uid" value="<{$uid|default:''|escape}>">
    <div class="bar">
        <button type="submit" class="btn btn-primary">
            <i class="fa fa-save" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
        </button>
    </div>
</form>

<{if $smarty.session.can_add|default:false}>
    <div class="bar">
        <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_actions_edit&amp;id=<{$action.id|default:''|escape:'url'}>" class="btn btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_EDIT_ACTION}></a>
    </div>
<{/if}>
