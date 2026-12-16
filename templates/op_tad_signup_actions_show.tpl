<{assign var="now_str" value=$smarty.now|date_format:'%Y-%m-%d %H:%M:%S'}>
<div class="ts-page-head">
    <div>
        <h2 class="my ts-page-title"><{$title|default:''|escape}></h2>
    </div>
    <div class="ts-page-head-actions">
        <{if !$enable|default:false}>
            <span class="ts-status ts-status-closed"><i class="fa fa-ban" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_STATUS_DISABLED}></span>
        <{elseif $end_date|default:'' < $now_str}>
            <span class="ts-status ts-status-closed"><i class="fa fa-clock" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_STATUS_CLOSED}></span>
        <{elseif $signup_count|default:0 >= ($number|default:0 + $candidate|default:0)}>
            <span class="ts-status ts-status-full"><i class="fa fa-users" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_STATUS_FULL}></span>
        <{elseif $signup_count|default:0 >= $number|default:0}>
            <span class="ts-status ts-status-full"><i class="fa fa-hourglass-half" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_STATUS_WAITLIST}></span>
        <{else}>
            <span class="ts-status ts-status-open"><i class="fa fa-check" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_IN_PROGRESS}></span>
        <{/if}>
    </div>
</div>

<div class="ts-info-panel">
    <dl class="ts-info-grid">
        <div class="ts-info-item">
            <span class="ts-info-icon"><i class="fa fa-calendar" aria-hidden="true"></i></span>
            <dt><{$smarty.const._MD_TAD_SIGNUP_ACTION_DATE}></dt>
            <dd><{$action_date|default:''|escape}></dd>
        </div>
        <div class="ts-info-item">
            <span class="ts-info-icon"><i class="fa fa-calendar-check" aria-hidden="true"></i></span>
            <dt><{$smarty.const._MD_TAD_SIGNUP_END_DATE_COL}></dt>
            <dd><{$end_date|default:''|escape}></dd>
        </div>
        <div class="ts-info-item">
            <span class="ts-info-icon"><i class="fa fa-users" aria-hidden="true"></i></span>
            <dt><{$smarty.const._MD_TAD_SIGNUP_APPLY_MAX}></dt>
            <dd><{$number|default:''|escape}><{if $candidate|default:false}> <span data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}>">(<span class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}></span>+<{$candidate|default:''|escape}>)</span><{/if}></dd>
        </div>
        <div class="ts-info-item">
            <span class="ts-info-icon"><i class="fa fa-user-check" aria-hidden="true"></i></span>
            <dt><{$smarty.const._MD_TAD_SIGNUP_NUMBER_OF_APPLIED}></dt>
            <dd>
                <span class="ts-quota">
                    <span class="ts-quota-text"><{$signup_count|default:0|escape}> / <{$number|default:0|escape}></span>
                    <{assign var="quota_pct" value=0}>
                    <{if $number|default:0 > 0}>
                        <{assign var="quota_pct" value=($signup_count|default:0)*100/($number|default:1)}>
                        <{if $quota_pct > 100}><{assign var="quota_pct" value=100}><{/if}>
                    <{/if}>
                    <span class="ts-quota-track" aria-hidden="true"><span class="ts-quota-fill" style="width: <{$quota_pct|escape}>%"></span></span>
                </span>
            </dd>
        </div>
    </dl>
</div>

<{if $detail|default:false}>
    <div class="ts-info-panel">
        <{* detail 為富文字，已由後端淨化（HTMLPurifier／FilterInput），樣板不 escape 以免重複編碼 *}>
        <{$detail|default:''}>
    </div>
<{/if}>

<{* files 為 PHP 產生的附檔 HTML，不 escape；附檔檔名須由後端跳脫 *}>
<{$files|default:''}>

<{if $smarty.session.can_add|default:false && $uid|default:0 == $now_uid|default:-1}>
    <div class="ts-toolbar" role="group" aria-label="<{$smarty.const._MD_TAD_SIGNUP_MANAGE_TOOLS}>">
        <h3 class="ts-toolbar-title"><{$smarty.const._MD_TAD_SIGNUP_MANAGE_TOOLS}></h3>
        <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_actions_edit&amp;id=<{$id|default:''|escape:'url'}>" class="btn btn-outline-warning"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_EDIT_ACTION}></a>
        <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_data_pdf_setup&amp;id=<{$id|default:''|escape:'url'}>" class="btn btn-outline-info"><i class="fa fa-save" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_EXPORT_SIGNIN_TABLE}></a>
        <form action="<{$xoops_url}>/modules/tad_signup/html.php" method="post" class="d-inline">
            <{$token_form|default:''}>
            <input type="hidden" name="id" value="<{$id|default:''|escape}>">
            <button type="submit" class="btn btn-outline-primary"><i class="fa fa-html5" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_EXPORT_HTML}></button>
        </form>
        <span class="ts-toolbar-spacer"></span>
        <form action="index.php" method="post" class="d-inline" onsubmit="return confirm('<{$smarty.const._MD_TAD_SIGNUP_DESTROY_CONFIRM}>');">
            <{$token_form|default:''}>
            <input type="hidden" name="op" value="tad_signup_actions_destroy">
            <input type="hidden" name="id" value="<{$id|default:''|escape}>">
            <button type="submit" class="btn btn-outline-danger"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_DESTROY_ACTION}></button>
        </form>
    </div>
<{/if}>

<div class="ts-toolbar">
    <h3 class="ts-toolbar-title"><{$smarty.const._MD_TAD_SIGNUP_APPLIED_DATA}> <span class="ts-count-badge"><{$signup_list_count|default:0|escape}> <{$smarty.const._MD_TAD_SIGNUP_ITEMS}></span></h3>
</div>

<{if $signup|default:false}>
<div class="table-responsive">
<table class="table tad-signup-table" data-toggle="table" data-pagination="true" data-page-size="20" data-page-list="[10, 20, 50, 100, All]" data-search="true" data-mobile-responsive="true" data-sticky-header="true">
    <caption class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_APPLIED_DATA}></caption>
    <thead>
        <tr>
            <{if $titles|default:false}><{foreach from=$titles item=col_name name=tdc}>
                <th scope="col" data-sortable="true" class="c text-nowrap"><{$col_name|default:''|escape}></th>
            <{/foreach}><{/if}>
            <th scope="col" data-sortable="true" class="c text-nowrap"><{$smarty.const._MD_TAD_SIGNUP_ACCEPT}></th>
            <th scope="col" data-sortable="true" class="c text-nowrap"><{$smarty.const._MD_TAD_SIGNUP_APPLY_DATE}></th>
        </tr>
    </thead>
    <tbody>
        <{assign var="name_pattern" value='/.*'|cat:$smarty.const._MD_TAD_SIGNUP_NAME|cat:'.*/s'}>
        <{if $signup|default:false}><{foreach from=$signup item=signup_data}>
            <tr>
                <{if $titles|default:false}><{foreach from=$titles item=col_name}>
                    <{assign var="user_data" value=$signup_data.tdc.$col_name|default:''}>
                    <td>
                        <{if ($smarty.session.can_add|default:false && $uid|default:0 == $now_uid|default:-1) || $signup_data.uid|default:0 == $now_uid|default:-1}>
                            <{foreach from=$user_data item=data}>
                                <div>
                                    <a href="<{$xoops_url}>/modules/tad_signup/index.php?op=tad_signup_data_show&amp;id=<{$signup_data.id|default:''|escape:'url'}>"><{$data|default:''|escape}></a>
                                </div>
                            <{/foreach}>
                        <{else}>
                            <{assign var="is_name_col" value=$col_name|default:''|regex_replace:$name_pattern:'1'}>
                            <{if $is_name_col == '1'}>
                                <{foreach from=$user_data item=data}>
                                    <{assign var="latin_part" value=$data|default:''|regex_replace:'/[^a-zA-Z]/':''}>
                                    <{if $latin_part != ''}>
                                        <div><{$data|default:''|regex_replace:'/[a-z]/':'*'|escape}></div>
                                    <{else}>
                                        <div><{$data|default:''|regex_replace:'/^(.{1})(.{1})?(.*)$/us':'$1O$3'|escape}></div>
                                    <{/if}>
                                <{/foreach}>
                            <{else}>
                                <div>****</div>
                            <{/if}>
                        <{/if}>
                    </td>
                <{/foreach}><{/if}>

                <td>
                    <{if $signup_data.accept|default:''==='1'}>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <{if $smarty.session.can_add|default:false && $uid|default:0 == $now_uid|default:-1}>
                                <form action="index.php" method="post" class="d-inline">
                                    <{$token_form|default:''}>
                                    <input type="hidden" name="op" value="tad_signup_data_accept">
                                    <input type="hidden" name="id" value="<{$signup_data.id|default:''|escape}>">
                                    <input type="hidden" name="action_id" value="<{$id|default:''|escape}>">
                                    <input type="hidden" name="accept" value="0">
                                    <button type="submit" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_SIGNUP_CHANGE_TO}><{$smarty.const._MD_TAD_SIGNUP_NOT_ACCEPT}>" aria-label="<{$smarty.const._MD_TAD_SIGNUP_CHANGE_TO}><{$smarty.const._MD_TAD_SIGNUP_NOT_ACCEPT}>"><i class="fa fa-times" aria-hidden="true"></i></button>
                                </form>
                            <{/if}>
                            <span class="ts-status ts-status-open"><i class="fa fa-check" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_ACCEPT}></span>
                        </div>
                    <{elseif $signup_data.accept|default:''==='0'}>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <{if $smarty.session.can_add|default:false && $uid|default:0 == $now_uid|default:-1}>
                                <form action="index.php" method="post" class="d-inline">
                                    <{$token_form|default:''}>
                                    <input type="hidden" name="op" value="tad_signup_data_accept">
                                    <input type="hidden" name="id" value="<{$signup_data.id|default:''|escape}>">
                                    <input type="hidden" name="action_id" value="<{$id|default:''|escape}>">
                                    <input type="hidden" name="accept" value="1">
                                    <button type="submit" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_SIGNUP_CHANGE_TO}><{$smarty.const._MD_TAD_SIGNUP_ACCEPT}>" aria-label="<{$smarty.const._MD_TAD_SIGNUP_CHANGE_TO}><{$smarty.const._MD_TAD_SIGNUP_ACCEPT}>"><i class="fa fa-check" aria-hidden="true"></i></button>
                                </form>
                            <{/if}>
                            <span class="ts-status ts-status-closed"><i class="fa fa-times" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_NOT_ACCEPT}></span>
                        </div>
                    <{else}>
                        <span class="ts-status ts-status-pending"><i class="fa fa-hourglass-half" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_ACCEPT_NOT_YET}></span>
                        <{if $smarty.session.can_add|default:false && $uid|default:0 == $now_uid|default:-1}>
                            <form action="index.php" method="post" class="d-inline">
                                <{$token_form|default:''}>
                                <input type="hidden" name="op" value="tad_signup_data_accept">
                                <input type="hidden" name="id" value="<{$signup_data.id|default:''|escape}>">
                                <input type="hidden" name="action_id" value="<{$id|default:''|escape}>">
                                <input type="hidden" name="accept" value="0">
                                <button type="submit" class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_SIGNUP_NOT_ACCEPT}>" aria-label="<{$smarty.const._MD_TAD_SIGNUP_NOT_ACCEPT}>"><i class="fa fa-times" aria-hidden="true"></i></button>
                            </form>
                            <form action="index.php" method="post" class="d-inline">
                                <{$token_form|default:''}>
                                <input type="hidden" name="op" value="tad_signup_data_accept">
                                <input type="hidden" name="id" value="<{$signup_data.id|default:''|escape}>">
                                <input type="hidden" name="action_id" value="<{$id|default:''|escape}>">
                                <input type="hidden" name="accept" value="1">
                                <button type="submit" class="btn btn-sm btn-success" data-bs-toggle="tooltip" title="<{$smarty.const._MD_TAD_SIGNUP_ACCEPT}>" aria-label="<{$smarty.const._MD_TAD_SIGNUP_ACCEPT}>"><i class="fa fa-check" aria-hidden="true"></i></button>
                            </form>
                        <{/if}>
                    <{/if}>
                </td>
                <td>
                    <{$signup_data.signup_date|default:''|escape}>
                    <{if $signup_data.tag|default:false}>
                        <div><span class="badge bg-primary"><{$signup_data.tag|default:''|escape}></span></div>
                    <{/if}>
                </td>
            </tr>
        <{/foreach}><{/if}>
    </tbody>
</table>
</div>
<{else}>
    <div class="ts-empty">
        <div class="ts-empty-icon"><i class="fa fa-users" aria-hidden="true"></i></div>
        <p class="ts-empty-title"><{$smarty.const._MD_TAD_SIGNUP_SIGNUP_LIST_EMPTY}></p>
    </div>
<{/if}>

<{if $statistics|default:false}>
    <div class="ts-toolbar">
        <h3 class="ts-toolbar-title"><{$smarty.const._MD_TAD_SIGNUP_STATISTICS}></h3>
    </div>
    <div class="ts-info-panel">
        <div class="table-responsive">
        <table class="table table-sm tad-signup-table mb-0">
            <caption class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_STATISTICS}></caption>
            <thead>
                <tr>
                    <{foreach from=$statistics key=title item=options}>
                        <th scope="col"><{$title|default:''|escape}></th>
                    <{/foreach}>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <{foreach from=$statistics key=title item=options}>
                        <td>
                            <{foreach from=$options key=i item=count name=options}>
                                <div><{$i|default:''|escape}> : <{$count|default:''|escape}></div>
                            <{/foreach}>
                        </td>
                    <{/foreach}>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
<{/if}>

<{if $smarty.session.can_add|default:false && $uid|default:0 == $now_uid|default:-1}>
    <section class="ts-form-section" aria-label="<{$smarty.const._MD_TAD_SIGNUP_EXPORT_IMPORT_TITLE}>">
        <h3 class="ts-form-section-title"><{$smarty.const._MD_TAD_SIGNUP_EXPORT_IMPORT_TITLE}></h3>
        <p class="ts-form-section-desc"><{$smarty.const._MD_TAD_SIGNUP_EXPORT_IMPORT_DESC}></p>
        <{if $signup|default:false}>
            <div class="ts-toolbar">
                <span class="ts-toolbar-title"><{$smarty.const._MD_TAD_SIGNUP_EXPORT_APPLY_LIST}></span>
                <a href="<{$xoops_url}>/modules/tad_signup/csv.php?id=<{$id|default:''|escape:'url'}>&amp;type=signup" class="btn btn-outline-info"><i class="fa fa-file-text" aria-hidden="true"></i> CSV</a>
                <a href="<{$xoops_url}>/modules/tad_signup/excel.php?id=<{$id|default:''|escape:'url'}>&amp;type=signup" class="btn btn-outline-success"><i class="fa fa-file-excel" aria-hidden="true"></i> Excel</a>
                <a href="<{$xoops_url}>/modules/tad_signup/pdf.php?id=<{$id|default:''|escape:'url'}>" class="btn btn-outline-danger"><i class="fa fa-file-pdf" aria-hidden="true"></i> PDF</a>
                <a href="<{$xoops_url}>/modules/tad_signup/word.php?id=<{$id|default:''|escape:'url'}>" class="btn btn-outline-primary"><i class="fa fa-file-word" aria-hidden="true"></i> Word</a>
            </div>
        <{/if}>
        <form action="index.php" method="post" class="mb-3" enctype="multipart/form-data">
            <{$token_form|default:''}>
            <div class="input-group">
                <label class="input-group-text" for="csv_file"><{$smarty.const._MD_TAD_SIGNUP_IMPORT_APPLY_LIST}> CSV</label>
                <input type="file" name="csv" id="csv_file" class="form-control" accept="text/csv">
                <input type="hidden" name="id" value="<{$id|default:''|escape}>">
                <input type="hidden" name="op" value="tad_signup_data_preview_csv">
                <button type="submit" class="btn btn-primary"><{$smarty.const._MD_TAD_SIGNUP_IMPORT}> CSV</button>
                <a href="<{$xoops_url}>/modules/tad_signup/csv.php?id=<{$id|default:''|escape:'url'}>" class="btn btn-outline-secondary"><i class="fa fa-file-text" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_DOWNLOAD}> CSV <{$smarty.const._MD_TAD_SIGNUP_IMPORT_FILE}></a>
            </div>
        </form>

        <form action="index.php" method="post" class="mb-3" enctype="multipart/form-data">
            <{$token_form|default:''}>
            <div class="input-group">
                <label class="input-group-text" for="excel_file"><{$smarty.const._MD_TAD_SIGNUP_IMPORT_APPLY_LIST}> Excel</label>
                <input type="file" name="excel" id="excel_file" class="form-control" accept=".xlsx">
                <input type="hidden" name="id" value="<{$id|default:''|escape}>">
                <input type="hidden" name="op" value="tad_signup_data_preview_excel">
                <button type="submit" class="btn btn-primary"><{$smarty.const._MD_TAD_SIGNUP_IMPORT}> Excel</button>
                <a href="<{$xoops_url}>/modules/tad_signup/excel.php?id=<{$id|default:''|escape:'url'}>" class="btn btn-outline-secondary"><i class="fa fa-file-excel" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_DOWNLOAD}> Excel <{$smarty.const._MD_TAD_SIGNUP_IMPORT_FILE}></a>
            </div>
        </form>
    </section>
<{/if}>
