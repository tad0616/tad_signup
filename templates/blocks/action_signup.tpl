<{if $block.id|default:false}>
<div class="mod-tad_signup">
    <{assign var="now_str" value=$smarty.now|date_format:'%Y-%m-%d %H:%M:%S'}>
    <h2 class="my">
        <{if $block.enable|default:false && ($block.number|default:0 + $block.candidate|default:0) > $block.signup_count|default:0 && $block.end_date|default:'' >= $now_str}>
            <i class="fa fa-check text-success" aria-hidden="true"></i><span class="visually-hidden"><{$smarty.const._MB_TAD_SIGNUP_IN_PROGRESS}></span>
        <{else}>
            <i class="fa fa-times text-danger" aria-hidden="true"></i><span class="visually-hidden"><{$smarty.const._MB_TAD_SIGNUP_CANT_APPLY}></span>
        <{/if}>
        <{$block.title|default:''|escape}>
    </h2>

    <{if $block.detail|default:false}>
        <div class="alert alert-info">
            <{* detail 為富文字，已由後端淨化，樣板不 escape *}>
            <{$block.detail|default:''}>
        </div>
    <{/if}>

    <h4 class="my">
        <small>
            <div><i class="fa fa-calendar" aria-hidden="true"></i> <{$smarty.const._MB_TAD_SIGNUP_ACTION_DATE}><{$smarty.const._TAD_FOR}><{$block.action_date|default:''|regex_replace:'/:[0-9]{2}$/':''|escape}></div>
            <div><i class="fa fa-calendar-check" aria-hidden="true"></i> <{$smarty.const._MB_TAD_SIGNUP_END_DATE}><{$smarty.const._TAD_FOR}><{$block.end_date|default:''|regex_replace:'/:[0-9]{2}$/':''|escape}></div>
            <div>
                <i class="fa fa-users" aria-hidden="true"></i> <{$smarty.const._MB_TAD_SIGNUP_STATUS}><{$smarty.const._TAD_FOR}><{$block.signup_count|default:0|escape}>/<{$block.number|default:0|escape}>
                <{if $block.candidate|default:false}><span data-bs-toggle="tooltip" title="<{$smarty.const._MB_TAD_SIGNUP_CANDIDATES_QUOTA}>">(<span class="visually-hidden"><{$smarty.const._MB_TAD_SIGNUP_CANDIDATES_QUOTA}></span><{$block.candidate|default:''|escape}>)</span><{/if}>
            </div>
        </small>
    </h4>

    <div class="text-center my-3">
        <{if $block.enable|default:false && ($block.number|default:0 + $block.candidate|default:0) > $block.signup_count|default:0 && $xoops_isuser|default:false && $block.end_date|default:'' >= $now_str}>
            <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_data_create&amp;action_id=<{$block.id|default:''|escape:'url'}>" class="btn btn-lg btn-info"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MB_TAD_SIGNUP_APPLY_NOW}></a>
        <{else}>
            <button type="button" class="btn btn-lg btn-info" disabled aria-disabled="true"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MB_TAD_SIGNUP_APPLY_NOW}></button>
        <{/if}>
    </div>
</div>
<{/if}>
