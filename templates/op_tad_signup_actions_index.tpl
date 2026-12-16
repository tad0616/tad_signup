<{assign var="now_str" value=$smarty.now|date_format:'%Y-%m-%d %H:%M:%S'}>
<div class="ts-page-head">
    <div>
        <h2 class="my ts-page-title"><{$smarty.const._MD_TAD_SIGNUP_ACTION_LIST}></h2>
        <p class="ts-page-desc"><{$smarty.const._MD_TAD_SIGNUP_LIST_DESC}> <span class="ts-count-badge"><{$total|default:$item_count|default:0|escape}> <{$smarty.const._MD_TAD_SIGNUP_ITEMS}></span></p>
    </div>
    <{if $smarty.session.can_add|default:false}>
        <div class="ts-page-head-actions">
            <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_actions_create" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_ADD_ACTION}></a>
        </div>
    <{/if}>
</div>

<{if $all_data|default:false}>
    <ul class="ts-action-list">
        <{foreach from=$all_data key=id item=action name=all_data}>
            <li class="ts-action-card">
                <div class="ts-action-card-head">
                    <h3 class="ts-action-card-title">
                        <a href="<{$xoops_url}>/modules/tad_signup/index.php?id=<{$action.id|default:''|escape:'url'}>"><{$action.title|default:''|escape}></a>
                    </h3>
                    <{if !$action.enable|default:false}>
                        <span class="ts-status ts-status-closed"><i class="fa fa-ban" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_STATUS_DISABLED}></span>
                    <{elseif $action.end_date|default:'' < $now_str}>
                        <span class="ts-status ts-status-closed"><i class="fa fa-clock" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_STATUS_CLOSED}></span>
                    <{elseif $action.signup_count|default:0 >= ($action.number|default:0 + $action.candidate|default:0)}>
                        <span class="ts-status ts-status-full"><i class="fa fa-users" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_STATUS_FULL}></span>
                    <{elseif $action.signup_count|default:0 >= $action.number|default:0}>
                        <span class="ts-status ts-status-full"><i class="fa fa-hourglass-half" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_STATUS_WAITLIST}></span>
                    <{else}>
                        <span class="ts-status ts-status-open"><i class="fa fa-check" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_IN_PROGRESS}></span>
                    <{/if}>
                </div>
                <div class="ts-action-meta">
                    <span class="ts-meta-item">
                        <i class="fa fa-calendar" aria-hidden="true"></i>
                        <span class="ts-meta-label"><{$smarty.const._MD_TAD_SIGNUP_ACTION_DATE}></span>
                        <{$action.action_date|default:''|escape}>
                    </span>
                    <span class="ts-meta-item">
                        <i class="fa fa-calendar-check" aria-hidden="true"></i>
                        <span class="ts-meta-label"><{$smarty.const._MD_TAD_SIGNUP_END_DATE_COL}></span>
                        <{$action.end_date|default:''|escape}>
                    </span>
                    <span class="ts-meta-item">
                        <i class="fa fa-users" aria-hidden="true"></i>
                        <span class="ts-meta-label"><{$smarty.const._MD_TAD_SIGNUP_NUMBER_OF_APPLIED}></span>
                        <span class="ts-quota">
                            <span class="ts-quota-text"><{$action.signup_count|default:0|escape}> / <{$action.number|default:0|escape}><{if $action.candidate|default:false}> <span data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}>">(<span class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}></span>+<{$action.candidate|default:''|escape}>)</span><{/if}></span>
                            <{assign var="quota_pct" value=0}>
                            <{if $action.number|default:0 > 0}>
                                <{assign var="quota_pct" value=($action.signup_count|default:0)*100/($action.number|default:1)}>
                                <{if $quota_pct > 100}><{assign var="quota_pct" value=100}><{/if}>
                            <{/if}>
                            <span class="ts-quota-track" aria-hidden="true"><span class="ts-quota-fill" style="width: <{$quota_pct|escape}>%"></span></span>
                        </span>
                    </span>
                </div>
                <div class="ts-action-card-actions">
                    <{if $action.enable|default:false && ($action.number|default:0 + $action.candidate|default:0) > $action.signup_count|default:0 && $xoops_isuser|default:false && $action.end_date|default:'' >= $now_str}>
                        <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_data_create&amp;action_id=<{$action.id|default:''|escape:'url'}>" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_APPLY_NOW}></a>
                        <a href="<{$xoops_url}>/modules/tad_signup/index.php?id=<{$action.id|default:''|escape:'url'}>" class="btn btn-outline-primary"><i class="fa fa-file" aria-hidden="true"></i> <{$smarty.const._MORE}></a>
                    <{else}>
                        <a href="<{$xoops_url}>/modules/tad_signup/index.php?id=<{$action.id|default:''|escape:'url'}>" class="btn btn-outline-primary"><i class="fa fa-file" aria-hidden="true"></i> <{$smarty.const._MORE}></a>
                    <{/if}>
                    <{if $smarty.session.can_add|default:false && ($action.uid|default:0==$now_uid|default:-1 || $smarty.session.tad_signup_adm|default:false)}>
                        <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_actions_edit&amp;id=<{$action.id|default:''|escape:'url'}>" class="btn btn-outline-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._EDIT}></a>
                        <form action="index.php" method="post" class="d-inline">
                            <{$token_form|default:''}>
                            <input type="hidden" name="op" value="tad_signup_actions_copy">
                            <input type="hidden" name="id" value="<{$action.id|default:''|escape}>">
                            <button type="submit" class="btn btn-outline-info"><i class="fa fa-copy" aria-hidden="true"></i> <{$smarty.const._CLONE}></button>
                        </form>
                    <{/if}>
                </div>
            </li>
        <{/foreach}>
    </ul>
<{else}>
    <div class="ts-empty">
        <div class="ts-empty-icon"><i class="fa fa-calendar" aria-hidden="true"></i></div>
        <p class="ts-empty-title"><{$smarty.const._MD_TAD_SIGNUP_LIST_EMPTY_TITLE}></p>
        <p class="ts-empty-desc"><{$smarty.const._MD_TAD_SIGNUP_LIST_EMPTY_DESC}></p>
    </div>
<{/if}>

<{* bar 為 PHP 產生的分頁 HTML，不 escape *}>
<{$bar|default:''}>
