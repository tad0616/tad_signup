<{if $block|default:false}>
<div class="mod-tad_signup">
    <{assign var="now_str" value=$smarty.now|date_format:'%Y-%m-%d %H:%M:%S'}>
    <ul class="list-group">
        <{foreach from=$block item=action}>
            <li class="list-group-item">
                <span class="badge bg-info"><{$action.action_date|default:''|regex_replace:'/:[0-9]{2}$/':''|escape}></span>
                <small>
                    <{$smarty.const._MB_TAD_SIGNUP_QUOTA}> <{$action.number|default:''|escape}>
                    <{if $action.candidate|default:false}><span data-bs-toggle="tooltip" title="<{$smarty.const._MB_TAD_SIGNUP_CANDIDATES_QUOTA}>">(<span class="visually-hidden"><{$smarty.const._MB_TAD_SIGNUP_CANDIDATES_QUOTA}></span><{$action.candidate|default:''|escape}>)</span><{/if}>
                    <{$smarty.const._MB_TAD_SIGNUP_PEOPLE}><{$smarty.const._MB_TAD_SIGNUP_APPLIED}> <{$action.signup_count|default:''|escape}> <{$smarty.const._MB_TAD_SIGNUP_PEOPLE}>
                </small>
                <div>
                    <{if $action.enable|default:false && ($action.number|default:0 + $action.candidate|default:0) > $action.signup_count|default:0 && $action.end_date|default:'' >= $now_str}>
                        <i class="fa fa-check text-success" data-bs-toggle="tooltip" title="<{$smarty.const._MB_TAD_SIGNUP_IN_PROGRESS}>" aria-hidden="true"></i><span class="visually-hidden"><{$smarty.const._MB_TAD_SIGNUP_IN_PROGRESS}></span>
                    <{else}>
                        <i class="fa fa-times text-danger" data-bs-toggle="tooltip" title="<{$smarty.const._MB_TAD_SIGNUP_CANT_APPLY}>" aria-hidden="true"></i><span class="visually-hidden"><{$smarty.const._MB_TAD_SIGNUP_CANT_APPLY}></span>
                    <{/if}>
                    <a href="<{$xoops_url}>/modules/tad_signup/index.php?id=<{$action.id|default:''|escape:'url'}>"><{$action.title|default:''|escape}></a>
                </div>
            </li>
        <{/foreach}>
    </ul>
</div>
<{/if}>
