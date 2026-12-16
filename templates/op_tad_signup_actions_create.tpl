<div class="ts-page-head">
    <div>
        <h2 class="my ts-page-title"><{$smarty.const._MD_TAD_SIGNUP_ACTION_SETTING}></h2>
        <p class="ts-page-desc"><{$smarty.const._MD_TAD_SIGNUP_ACTION_FORM_DESC}></p>
    </div>
</div>

<form action="index.php" method="post" id="myForm" enctype="multipart/form-data">
    <section class="ts-form-section" aria-label="<{$smarty.const._MD_TAD_SIGNUP_SECTION_BASIC}>">
        <h3 class="ts-form-section-title"><{$smarty.const._MD_TAD_SIGNUP_SECTION_BASIC}></h3>

    <div class="row mb-3">
        <label class="col-sm-2 col-form-label text-md-end" for="title">
            <{$smarty.const._MD_TAD_SIGNUP_TITLE}>
        </label>
        <div class="col-sm-10">
            <input type="text" name="title" id="title" class="form-control validate[required]" value="<{$title|default:''|escape}>" placeholder="<{$smarty.const._MD_TAD_SIGNUP_KEYIN}><{$smarty.const._MD_TAD_SIGNUP_TITLE}>">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-sm-2 col-form-label text-md-end">
            <{$smarty.const._MD_TAD_SIGNUP_DETAIL}>
        </div>
        <div class="col-sm-10">
            <{* editor 為 PHP 產生的編輯器 HTML，不 escape；detail 值由後端填入並淨化 *}>
            <{$editor|default:''}>
        </div>
    </div>

    </section>

    <section class="ts-form-section" aria-label="<{$smarty.const._MD_TAD_SIGNUP_SECTION_TIME_QUOTA}>">
        <h3 class="ts-form-section-title"><{$smarty.const._MD_TAD_SIGNUP_SECTION_TIME_QUOTA}></h3>

    <div class="row mb-3">
        <label class="col-sm-2 col-form-label text-md-end" for="end_date">
            <{$smarty.const._MD_TAD_SIGNUP_END_DATE_COL}>
        </label>
        <div class="col-sm-10">
            <input type="text" name="end_date" id="end_date" class="form-control validate[required]" value="<{$end_date|default:''|escape}>" placeholder="<{$smarty.const._MD_TAD_SIGNUP_KEYIN}><{$smarty.const._MD_TAD_SIGNUP_END_DATE_COL}>" onClick="WdatePicker({dateFmt:'yyyy-MM-dd HH:mm:00' , startDate:'%y-%M-%d %H:%m:%s}'})">
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-sm-2 col-form-label text-md-end" for="action_date">
            <{$smarty.const._MD_TAD_SIGNUP_ACTION_DATE}>
        </label>
        <div class="col-sm-10">
            <input type="text" name="action_date" id="action_date" class="form-control validate[required]" value="<{$action_date|default:''|escape}>" placeholder="<{$smarty.const._MD_TAD_SIGNUP_KEYIN}><{$smarty.const._MD_TAD_SIGNUP_ACTION_DATE}>" onClick="WdatePicker({dateFmt:'yyyy-MM-dd HH:mm:00' , startDate:'%y-%M-%d %H:%m:%s}'})">
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-sm-2 col-form-label text-md-end" for="number">
            <{$smarty.const._MD_TAD_SIGNUP_NUMBER}>
        </label>
        <div class="col-sm-10">
            <input type="number" name="number" id="number" class="form-control validate[required]" value="<{$number|default:''|escape}>" placeholder="<{$smarty.const._MD_TAD_SIGNUP_KEYIN}><{$smarty.const._MD_TAD_SIGNUP_NUMBER}>">
        </div>
    </div>

    <div class="row mb-3">
        <label class="col-sm-2 col-form-label text-md-end" for="candidate">
            <{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}>
        </label>
        <div class="col-sm-10">
            <input type="number" name="candidate" id="candidate" class="form-control validate[required]" value="<{$candidate|default:''|escape}>" placeholder="<{$smarty.const._MD_TAD_SIGNUP_KEYIN}><{$smarty.const._MD_TAD_SIGNUP_CANDIDATES_QUOTA}>">
        </div>
    </div>

    </section>

    <section class="ts-form-section" aria-label="<{$smarty.const._MD_TAD_SIGNUP_SECTION_FIELDS}>">
        <h3 class="ts-form-section-title"><{$smarty.const._MD_TAD_SIGNUP_SECTION_FIELDS}></h3>

    <div class="row mb-3">
        <div class="col-sm-2 col-form-label text-md-end">
            <label for="setup"><{$smarty.const._MD_TAD_SIGNUP_SETUP}></label>
            <div>
                <button type="button" class="btn btn-link btn-sm tad-signup-example-btn" onClick="popupwindow('eguide_code.php', 'eguide code', 1024, 600)"><{$smarty.const._MD_TAD_SIGNUP_EXAMPLE}></button>
            </div>
            <div>
                <button type="button" class="btn btn-link btn-sm tad-signup-editor-btn" onClick="popupwindow('eguide_editor.php', 'eguide editor', 1024, 600)"><i class="fa fa-pencil" aria-hidden="true"></i> <{$smarty.const._MD_TAD_SIGNUP_EDITOR}></button>
            </div>
        </div>
        <div class="col-sm-10">
            <textarea name="setup" id="setup" class="form-control validate[required]" placeholder="<{$smarty.const._MD_TAD_SIGNUP_KEYIN}><{$smarty.const._MD_TAD_SIGNUP_SETUP}>"><{$setup|default:''|escape}></textarea>
        </div>
    </div>

    <fieldset class="row mb-3">
        <legend class="col-sm-2 col-form-label text-md-end">
            <{$smarty.const._MD_TAD_SIGNUP_ENABLE}>
        </legend>
        <div class="col-sm-10" style="padding-top: 8px;">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="enable" id="enable_1" value="1" <{if $enable|default:''=='1'}>checked<{/if}>>
                <label class="form-check-label" for="enable_1"><{$smarty.const._YES}></label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="enable" id="enable_0" value="0" <{if $enable|default:''=='0'}>checked<{/if}>>
                <label class="form-check-label" for="enable_0"><{$smarty.const._NO}></label>
            </div>
        </div>
    </fieldset>

    <div class="row mb-3">
        <div class="col-sm-2 col-form-label text-md-end">
            <{$smarty.const._MD_TAD_SIGNUP_UPLOADS}>
        </div>
        <div class="col-sm-10">
            <{* upform 為 PHP 產生的上傳表單 HTML，不 escape *}>
            <{$upform|default:''}>
        </div>
    </div>

    </section>

    <{$token_form|default:''}>
    <input type="hidden" name="uid" value="<{$uid|default:''|escape}>">
    <input type="hidden" name="id" value="<{$id|default:''|escape}>">
    <input type="hidden" name="op" value="<{$next_op|default:''|escape}>">
    <div class="ts-toolbar">
        <button type="submit" class="btn btn-primary btn-lg">
            <i class="fa fa-save" aria-hidden="true"></i> <{$smarty.const._TAD_SAVE}>
        </button>
    </div>
</form>

<script>
    function popupwindow(url, title, w, h) {
        const left = (screen.width/2)-(w/2);
        const top = (screen.height/2)-(h/2);
        var setupText = $('#setup').val();
        setupText = setupText.replace('+', '%2B');
        const toUrl = url+'?setup='+encodeURIComponent(setupText);
        return window.open(toUrl, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width='+w+', height='+h+', top='+top+', left='+left);
    }
</script>
