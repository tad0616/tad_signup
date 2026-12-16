<div class="ts-page-head">
    <div>
        <h2 class="my ts-page-title"><{$action.title|default:''|escape}></h2>
        <p class="ts-page-desc"><{$smarty.const._MD_TAD_SIGNUP_FORM_DESC}></p>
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

<form action="index.php" method="post" id="myForm" enctype="multipart/form-data">
    <section class="ts-form-section" aria-label="<{$smarty.const._MD_TAD_SIGNUP_APPLY_FORM}>">
        <h3 class="ts-form-section-title"><{$smarty.const._MD_TAD_SIGNUP_SECTION_FILL}></h3>
        <{* signup_form 為 TadDataCenter 產生的表單 HTML，不 escape；欄位值須由後端跳脫 *}>
        <{$signup_form|default:''}>
    </section>
    <{$token_form|default:''}>
    <input type="hidden" name="op" value="<{$next_op|default:''|escape}>">
    <input type="hidden" name="id" value="<{$id|default:''|escape}>">
    <input type="hidden" name="action_id" value="<{$action.id|default:''|escape}>">
    <input type="hidden" name="uid" value="<{$uid|default:''|escape}>">
    <div class="ts-toolbar">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fa fa-save" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
        </button>
        <{if $smarty.session.can_add|default:false}>
            <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_actions_edit&amp;id=<{$action.id|default:''|escape:'url'}>" class="btn btn-outline-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_EDIT_ACTION}></a>
        <{/if}>
    </div>
</form>
