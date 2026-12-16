<?php
use Xmf\Request;
use XoopsModules\Tad_signup\Tad_signup_actions;
use XoopsModules\Tad_signup\Tad_signup_data;
use \PhpOffice\PhpWord\TemplateProcessor;
/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
require_once XOOPS_ROOT_PATH . '/modules/tadtools/vendor/autoload.php';

$id = Request::getInt('id');

//匯出含報名個資，限活動擁有者或模組管理員
$action = Tad_signup_actions::require_manage(Tad_signup_actions::get($id));
$signup = Tad_signup_data::get_all($action['id']);

$template_file = __DIR__ . '/signup.docx';
if (!is_file($template_file)) {
    redirect_header('index.php?id=' . (int) $action['id'], 3, _MD_TAD_SIGNUP_EXPORT_FAILED);
}
//範本值一律 XML 跳脫（data 欄位保留 <w:br/> 換行，逐段跳脫後再串接）
$esc = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};
$templateProcessor = new TemplateProcessor($template_file);
$templateProcessor->setValue('title', $esc($action['title']));
$templateProcessor->setValue('detail', $esc(strip_tags((string) $action['detail'])));
$templateProcessor->setValue('action_date', $action['action_date']);
$templateProcessor->setValue('end_date', $action['end_date']);
$templateProcessor->setValue('number', $action['number']);
$templateProcessor->setValue('candidate', $action['candidate']);
$templateProcessor->setValue('signup', count($signup));
$templateProcessor->setValue('url', XOOPS_URL . "/modules/tad_signup/index.php?op=tad_signup_data_create&amp;action_id={$action['id']}");

$templateProcessor->cloneRow('id', count($signup));

$i = 1;
foreach ($signup as $id => $signup_data) {
    $iteam = [];
    foreach ($signup_data['tdc'] as $head => $user_data) {
        $iteam[] = $esc($head) . '：' . $esc(implode('、', array_map(static function ($value) {
            return is_scalar($value) ? (string) $value : '';
        }, (array) $user_data)));
    }
    if ($signup_data['accept'] === '1') {
        $accept = _MD_TAD_SIGNUP_ACCEPT;
    } elseif ($signup_data['accept'] === '0') {
        $accept = _MD_TAD_SIGNUP_NOT_ACCEPT;
    } else {
        $accept = _MD_TAD_SIGNUP_ACCEPT_NOT_YET;
    }
    $iteam[] = $accept;
    $data = implode('<w:br/>', $iteam);

    $templateProcessor->setValue("id#{$i}", $id);
    $templateProcessor->setValue("accept#{$i}", $esc($accept));
    $templateProcessor->setValue("data#{$i}", $data);
    $i++;
}

header('Content-Type: application/vnd.ms-word');
header('Content-Disposition: attachment; filename="tad_signup_' . (int) $action['id'] . '.docx"; filename*=UTF-8\'\'' . rawurlencode(Tad_signup_actions::safe_filename($action['title'] . _MD_TAD_SIGNUP_APPLY_LIST) . '.docx'));
header('Cache-Control: max-age=0');
$templateProcessor->saveAs('php://output');
