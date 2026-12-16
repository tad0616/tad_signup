<div class="ts-page-head">
    <div>
        <h2 class="my ts-page-title"><{$smarty.const._MD_TAD_SIGNUP_MY_RECORD}></h2>
        <p class="ts-page-desc"><{$smarty.const._MD_TAD_SIGNUP_MY_DESC}></p>
    </div>
</div>

<{if $my_signup|default:false}>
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
            <{foreach from=$my_signup item=signup_data}>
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
                            <span class="ts-status ts-status-open"><i class="fa fa-check" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_ACCEPT}></span>
                        <{elseif $signup_data.accept|default:'' === '0'}>
                            <span class="ts-status ts-status-closed"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_NOT_ACCEPT}></span>
                        <{else}>
                            <span class="ts-status ts-status-pending"><i class="fa fa-hourglass-half" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_ANNOUNCEMENT_NOT_YET}></span>
                        <{/if}>
                    </td>
                </tr>
            <{/foreach}>
        </tbody>
    </table>
    </div>
<{else}>
    <div class="ts-empty">
        <div class="ts-empty-icon"><i class="fa fa-calendar" aria-hidden="true"></i></div>
        <p class="ts-empty-title"><{$smarty.const._MD_TAD_SIGNUP_MY_EMPTY_TITLE}></p>
        <p class="ts-empty-desc"><{$smarty.const._MD_TAD_SIGNUP_MY_EMPTY_DESC}></p>
    </div>
<{/if}>
