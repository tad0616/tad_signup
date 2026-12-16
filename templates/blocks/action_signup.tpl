<{if $block.id|default:false}>
<div class="mod-tad_signup">
    <{assign var="now_str" value=$smarty.now|date_format:'%Y-%m-%d %H:%M:%S'}>
    <{if $block.enable|default:false && ($block.number|default:0 + $block.candidate|default:0) > $block.signup_count|default:0 && $block.end_date|default:'' >= $now_str}>
        <{assign var="ts_open" value=1}>
    <{else}>
        <{assign var="ts_open" value=0}>
    <{/if}>

    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <h2 class="my mb-0"><{$block.title|default:''|escape}></h2>
        <{if $ts_open}>
            <span class="ts-status ts-status-open"><i class="fa fa-check" aria-hidden="true"></i> <{$smarty.const._MB_TAD_SIGNUP_IN_PROGRESS}></span>
        <{else}>
            <span class="ts-status ts-status-closed"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._MB_TAD_SIGNUP_CANT_APPLY}></span>
        <{/if}>
    </div>

    <{if $block.detail|default:false}>
        <div class="ts-info-panel">
            <{* detail 為富文字，已由後端淨化，樣板不 escape *}>
            <{$block.detail|default:''}>
        </div>
    <{/if}>

    <div class="ts-info-panel">
        <div class="d-flex align-items-baseline gap-2">
            <i class="fa fa-calendar fa-fw" aria-hidden="true"></i>
            <span class="fw-semibold"><{$smarty.const._MB_TAD_SIGNUP_ACTION_DATE}></span>
            <span><{$block.action_date|default:''|regex_replace:'/:[0-9]{2}$/':''|escape}></span>
        </div>
        <div class="d-flex align-items-baseline gap-2">
            <i class="fa fa-calendar-check fa-fw" aria-hidden="true"></i>
            <span class="fw-semibold"><{$smarty.const._MB_TAD_SIGNUP_END_DATE}></span>
            <span><{$block.end_date|default:''|regex_replace:'/:[0-9]{2}$/':''|escape}></span>
        </div>
        <div class="d-flex align-items-baseline gap-2">
            <i class="fa fa-users fa-fw" aria-hidden="true"></i>
            <span class="fw-semibold"><{$smarty.const._MB_TAD_SIGNUP_STATUS}></span>
            <span>
                <{$block.signup_count|default:0|escape}>/<{$block.number|default:0|escape}>
                <{if $block.candidate|default:false}><span data-bs-toggle="tooltip" title="<{$smarty.const._MB_TAD_SIGNUP_CANDIDATES_QUOTA}>">(<span class="visually-hidden"><{$smarty.const._MB_TAD_SIGNUP_CANDIDATES_QUOTA}></span><{$block.candidate|default:''|escape}>)</span><{/if}>
            </span>
        </div>
    </div>

    <div class="text-center my-3">
        <{if $ts_open && $xoops_isuser|default:false}>
            <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_data_create&amp;action_id=<{$block.id|default:''|escape:'url'}>" class="btn btn-lg btn-info"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MB_TAD_SIGNUP_APPLY_NOW}></a>
        <{else}>
            <{assign var="ts_reason" value=$smarty.const._MB_TAD_SIGNUP_CANT_APPLY}>
            <{if $ts_open && !$xoops_isuser|default:false}><{assign var="ts_reason" value=$smarty.const._MB_TAD_SIGNUP_LOGIN_REQUIRED}><{/if}>
            <span class="d-inline-block" title="<{$ts_reason|escape}>">
                <button type="button" class="btn btn-lg btn-info" disabled aria-disabled="true" aria-describedby="ts-signup-reason-<{$block.id|default:''|escape}>"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MB_TAD_SIGNUP_APPLY_NOW}></button>
            </span>
            <p class="fw-semibold mt-2 mb-0" id="ts-signup-reason-<{$block.id|default:''|escape}>"><{$ts_reason|escape}></p>
        <{/if}>
    </div>
</div>
<{/if}>
