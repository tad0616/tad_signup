<{if $block|default:false}>
<div class="mod-tad_signup">
    <{assign var="now_str" value=$smarty.now|date_format:'%Y-%m-%d %H:%M:%S'}>
    <ul class="ts-block-list">
        <{foreach from=$block item=action}>
            <li class="ts-block-item">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge bg-info"><i class="fa fa-calendar" aria-hidden="true"></i> <{$action.action_date|default:''|regex_replace:'/:[0-9]{2}$/':''|escape}></span>
                    <{if $action.enable|default:false && ($action.number|default:0 + $action.candidate|default:0) > $action.signup_count|default:0 && $action.end_date|default:'' >= $now_str}>
                        <span class="ts-status ts-status-open ms-auto"><i class="fa fa-check" aria-hidden="true"></i> <{$smarty.const._MB_TAD_SIGNUP_IN_PROGRESS}></span>
                    <{else}>
                        <span class="ts-status ts-status-closed ms-auto"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._MB_TAD_SIGNUP_CANT_APPLY}></span>
                    <{/if}>
                </div>
                <div class="fw-semibold mt-2">
                    <a href="<{$xoops_url}>/modules/tad_signup/index.php?id=<{$action.id|default:''|escape:'url'}>"><{$action.title|default:''|escape}></a>
                </div>
                <div class="ts-block-meta mt-1">
                    <span>
                        <i class="fa fa-users" aria-hidden="true"></i>
                        <{$smarty.const._MB_TAD_SIGNUP_QUOTA}> <{$action.number|default:''|escape}>
                        <{if $action.candidate|default:false}><span data-bs-toggle="tooltip" title="<{$smarty.const._MB_TAD_SIGNUP_CANDIDATES_QUOTA}>">(<span class="visually-hidden"><{$smarty.const._MB_TAD_SIGNUP_CANDIDATES_QUOTA}></span><{$action.candidate|default:''|escape}>)</span><{/if}>
                        <{$smarty.const._MB_TAD_SIGNUP_PEOPLE}><{$smarty.const._MB_TAD_SIGNUP_APPLIED}> <{$action.signup_count|default:''|escape}> <{$smarty.const._MB_TAD_SIGNUP_PEOPLE}>
                    </span>
                </div>
            </li>
        <{/foreach}>
    </ul>
</div>
<{else}>
<div class="mod-tad_signup"><p class="ts-empty"><{$smarty.const._MB_TAD_SIGNUP_NO_ACTIONS}></p></div>
<{/if}>
