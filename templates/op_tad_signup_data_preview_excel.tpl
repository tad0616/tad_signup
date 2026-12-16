<{assign var="preview_total" value=$preview_total|default:0}>
<{assign var="quota_number" value=$action.number|default:0}>
<{assign var="quota_candidate" value=$action.candidate|default:0}>
<div class="ts-page-head">
    <div>
        <h2 class="my ts-page-title"><{$smarty.const._MD_TAD_SIGNUP_IMPORT}> Excel <{$smarty.const._MD_TAD_SIGNUP_DATA_PREVIEW}></h2>
        <p class="ts-page-desc"><{$action.title|default:''|escape}></p>
    </div>
    <div class="ts-page-head-actions">
        <span class="badge bg-dark" aria-label="<{$smarty.const._MD_TAD_SIGNUP_DATA_PREVIEW}> <{$preview_total|default:0|escape}>"><{$preview_total|default:0|escape}></span>
    </div>
</div>
<div class="ts-info-panel" role="status">
    <{$smarty.const._MD_TAD_SIGNUP_IMPORT_PREVIEW_SUMMARY|string_format:$quota_number:$quota_candidate:$preview_total}>
</div>
<form action="index.php" method="post" id="myForm">
    <div class="table-responsive">
    <table class="table table-hover align-middle tad-signup-table ts-preview-table">
        <caption class="visually-hidden"><{$smarty.const._MD_TAD_SIGNUP_DATA_PREVIEW}></caption>
        <thead class="table-light">
            <tr>
                <{if $head|default:false}><{foreach from=$head item=title}>
                    <th scope="col"><{$title|default:''|escape}></th>
                <{/foreach}><{/if}>
            </tr>
        </thead>
        <tbody>
            <{if $preview_data|default:false}><{foreach from=$preview_data key=i item=data name=preview_data}>
                <{if $smarty.foreach.preview_data.iteration > 1}>
                    <tr>
                        <{foreach from=$data key=j item=val}>
                            <{assign var="title" value=$head.$j|default:''}>
                            <{assign var="input_type" value=$type.$j|default:''}>
                            <{assign var="options_arr" value=$options.$j|default:''}>
                            <{if $title!=''}>
                                <td>
                                    <{if $input_type=="checkbox"}>
                                        <{assign var="val_arr" value=$preview_checked.$i.$j|default:[]}>
                                        <{foreach from=$options_arr item=option}>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="tdc[<{$i|default:''|escape}>][<{$title|default:''|escape}>][]" id="tdc_<{$i|default:''|escape}>_<{$j|default:''|escape}>_<{$option|default:''|escape}>" value="<{$option|default:''|escape}>" <{foreach from=$val_arr item=sel}><{if $sel==$option}>checked<{/if}><{/foreach}>>
                                                <label class="form-check-label" for="tdc_<{$i|default:''|escape}>_<{$j|default:''|escape}>_<{$option|default:''|escape}>"><{$option|default:''|escape}></label>
                                            </div>
                                        <{/foreach}>
                                    <{elseif $input_type=="radio"}>
                                        <{foreach from=$options_arr item=option}>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="tdc[<{$i|default:''|escape}>][<{$title|default:''|escape}>]" id="tdc_<{$i|default:''|escape}>_<{$j|default:''|escape}>_<{$option|default:''|escape}>" value="<{$option|default:''|escape}>" <{if $option==$val}>checked<{/if}>>
                                                <label class="form-check-label" for="tdc_<{$i|default:''|escape}>_<{$j|default:''|escape}>_<{$option|default:''|escape}>"><{$option|default:''|escape}></label>
                                            </div>
                                        <{/foreach}>
                                    <{elseif $input_type=="select"}>
                                        <select name="tdc[<{$i|default:''|escape}>][<{$title|default:''|escape}>]" class="form-select validate[required]" aria-label="<{$title|default:''|escape}>">
                                            <{foreach from=$options_arr item=option}>
                                                <option value="<{$option|default:''|escape}>" <{if $option==$val}>selected<{/if}>><{$option|default:''|escape}></option>
                                            <{/foreach}>
                                        </select>
                                    <{elseif $input_type=="const" || $input_type=="hidden"}>
                                        <input type="hidden" name="tdc[<{$i|default:''|escape}>][<{$title|default:''|escape}>]" value="<{$val|default:''|escape}>"><{$val|default:''|escape}>
                                    <{else}>
                                        <input type="text" name="tdc[<{$i|default:''|escape}>][<{$title|default:''|escape}>]" value="<{$val|default:''|escape}>" class="form-control form-control-sm" aria-label="<{$title|default:''|escape}>">
                                    <{/if}>
                                </td>
                            <{/if}>
                        <{/foreach}>
                    </tr>
                <{/if}>
            <{/foreach}><{/if}>
        </tbody>
    </table>
    </div>

    <{$token_form|default:''}>
    <input type="hidden" name="id" value="<{$action.id|default:''|escape}>">
    <input type="hidden" name="op" value="tad_signup_data_import_excel">
    <div class="bar ts-action-bar">
        <button type="submit" class="btn btn-primary">
            <i class="fa fa-save" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_IMPORT}> Excel
        </button>
    </div>
</form>
