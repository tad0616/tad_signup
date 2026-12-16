<h2 class="my"><{$action.title|default:''|escape}> <{$smarty.const._MD_TAD_SIGNUP_SETUP_SIGNIN_TABLE}></h2>
<form action="index.php" method="post" id="myForm" enctype="multipart/form-data">

    <{* tmt_box 為 PHP 產生的欄位設定 HTML，不 escape *}>
    <{$tmt_box|default:''}>
    <{$token_form|default:''}>
    <input type="hidden" name="op" value="tad_signup_data_pdf_setup_save">
    <input type="hidden" name="action_id" value="<{$action.id|default:''|escape}>">
    <div class="bar">
        <button type="submit" class="btn btn-danger" name="file" value="pdf">
            <i class="fa fa-file-pdf" aria-hidden="true"></i> PDF <{$smarty.const._MD_TAD_SIGNUP_SIGNIN_TABLE}>
        </button>
        <button type="submit" class="btn btn-primary" name="file" value="word">
            <i class="fa fa-file-word" aria-hidden="true"></i> Word <{$smarty.const._MD_TAD_SIGNUP_SIGNIN_TABLE}>
        </button>
        <button type="submit" class="btn btn-success" name="file" value="odt">
            <i class="fa fa-file-alt" aria-hidden="true"></i> ODT <{$smarty.const._MD_TAD_SIGNUP_SIGNIN_TABLE}>
        </button>
    </div>
</form>
