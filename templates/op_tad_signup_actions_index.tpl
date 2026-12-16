<h2 class="my"><{$smarty.const._MD_TAD_SIGNUP_ACTION_LIST}></h2>
<{assign var="now_str" value=$smarty.now|date_format:'%Y-%m-%d %H:%M:%S'}>

<div class="table-responsive">
<table class="table table-bordered tad-signup-table">
    <caption class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_ACTION_LIST}></caption>
    <thead>
        <tr>
            <th scope="col" class="c text-nowrap"><{$smarty.const._MD_TAD_SIGNUP_TITLE}></th>
            <th scope="col" class="c text-nowrap"><{$smarty.const._MD_TAD_SIGNUP_ACTION_DATE}></th>
            <th scope="col" class="c text-nowrap"><{$smarty.const._MD_TAD_SIGNUP_END_DATE_COL}></th>
            <th scope="col" class="c text-nowrap"><{$smarty.const._MD_TAD_SIGNUP_NUMBER_OF_APPLIED}></th>
            <th scope="col" class="c text-nowrap"><{$smarty.const._TAD_FUNCTION}></th>
        </tr>
    </thead>
    <tbody>
        <{if $all_data|default:false}><{foreach from=$all_data key=id item=action name=all_data}>
            <tr>
                <td>
                    <{if $action.enable|default:false && ($action.number|default:0 + $action.candidate|default:0) > $action.signup_count|default:0 && $action.end_date|default:'' >= $now_str}>
                        <i class="fa fa-check text-success" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_SIGNUP_IN_PROGRESS}>" aria-hidden="true"></i><span class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_IN_PROGRESS}></span>
                    <{else}>
                        <i class="fa fa-times text-danger" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_SIGNUP_CANT_APPLY}>" aria-hidden="true"></i><span class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_CANT_APPLY}></span>
                    <{/if}>
                    <a href="<{$xoops_url}>/modules/tad_signup/index.php?id=<{$action.id|default:''|escape:'url'}>"><{$action.title|default:''|escape}></a>
                </td>
                <td><{$action.action_date|default:''|escape}></td>
                <td><{$action.end_date|default:''|escape}></td>
                <td>
                    <{$action.signup_count|default:0|escape}>/<{$action.number|default:0|escape}>
                    <{if $action.candidate|default:false}><span data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}>">(<span class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}></span><{$action.candidate|default:''|escape}>)</span><{/if}>
                </td>
                <td>
                    <{if $smarty.session.can_add|default:false && ($action.uid|default:0==$now_uid|default:-1 || $smarty.session.tad_signup_adm|default:false)}>
                        <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_actions_edit&amp;id=<{$action.id|default:''|escape:'url'}>" class="btn btn-sm btn-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._EDIT}></a>
                        <form action="index.php" method="post" class="d-inline">
                            <{$token_form|default:''}>
                            <input type="hidden" name="op" value="tad_signup_actions_copy">
                            <input type="hidden" name="id" value="<{$action.id|default:''|escape}>">
                            <button type="submit" class="btn btn-sm btn-info"><i class="fa fa-copy" aria-hidden="true"></i> <{$smarty.const._CLONE}></button>
                        </form>
                    <{/if}>

                    <{if $action.enable|default:false && ($action.number|default:0 + $action.candidate|default:0) > $action.signup_count|default:0 && $xoops_isuser|default:false && $action.end_date|default:'' >= $now_str}>
                        <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_data_create&amp;action_id=<{$action.id|default:''|escape:'url'}>" class="btn btn-sm btn-info"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_APPLY_NOW}></a>
                    <{else}>
                        <a href="<{$xoops_url}>/modules/tad_signup/index.php?id=<{$action.id|default:''|escape:'url'}>" class="btn btn-sm btn-success"><i class="fa fa-file" aria-hidden="true"></i> <{$smarty.const._MORE}></a>
                    <{/if}>
                </td>
            </tr>
        <{/foreach}><{/if}>
    </tbody>
</table>
</div>

<{* bar 為 PHP 產生的分頁 HTML，不 escape *}>
<{$bar|default:''}>

<{if $smarty.session.can_add|default:false}>
    <div class="bar">
        <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_actions_create" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_ADD_ACTION}></a>
    </div>
<{/if}>
