<h2 class="my"><{$smarty.const._MD_TAD_SIGNUP_MY_RECORD}></h2>

<div class="table-responsive">
<table class="table tad-signup-table" data-toggle="table" data-pagination="true" data-page-size="20" data-page-list="[10, 20, 50, 100, All]" data-search="true" data-mobile-responsive="true" data-sticky-header="true">
    <caption class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_MY_RECORD}></caption>
    <thead>
        <tr>
            <th scope="col" data-sortable="true"><{$smarty.const._MD_TAD_SIGNUP_TITLE}></th>
            <th scope="col" data-sortable="true"><{$smarty.const._MD_TAD_SIGNUP_ACTION_DATE}></th>
            <th scope="col" data-sortable="true"><{$smarty.const._MD_TAD_SIGNUP_APPLY_DATE}></th>
            <th scope="col" data-sortable="true"><{$smarty.const._MD_TAD_SIGNUP_ACCEPT_STATUS}></th>
        </tr>
    </thead>
    <tbody>
        <{if $my_signup|default:false}><{foreach from=$my_signup item=signup_data}>
            <tr>
                <td>
                    <a href="<{$xoops_url}>/modules/tad_signup/index.php?id=<{$signup_data.action_id|default:''|escape:'url'}>">
                        <{$signup_data.action.title|default:''|escape}>
                    </a>
                </td>
                <td><{$signup_data.action.action_date|default:''|escape}></td>
                <td><{$signup_data.signup_date|default:''|escape}></td>
                <td>
                    <{if $signup_data.accept|default:'' === '1'}>
                        <div class="text-primary"><{$smarty.const._MD_TAD_SIGNUP_ACCEPT}></div>
                    <{elseif $signup_data.accept|default:'' === '0'}>
                        <div class="text-muted"><{$smarty.const._MD_TAD_SIGNUP_NOT_ACCEPT}></div>
                    <{else}>
                    <div class="text-warning"><{$smarty.const._MD_TAD_SIGNUP_ANNOUNCEMENT_NOT_YET}></div>
                    <{/if}>
                </td>
            </tr>
        <{/foreach}><{/if}>
    </tbody>
</table>
</div>
