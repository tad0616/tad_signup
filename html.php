<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_signup\Tad_signup_actions;

require_once __DIR__ . '/header.php';

//產生靜態活動頁會寫入 uploads，限活動擁有者或模組管理員，POST＋權杖
Tad_signup_actions::require_post_token();
$id = Request::getInt('id', 0, 'POST');
$action = Tad_signup_actions::require_manage(Tad_signup_actions::get($id));

$esc = static function ($value) {
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
};

$content = "
<h2 class='my'>
    " . $esc($action['title']) . "
</h2>
<div class='alert alert-info'>
    " . Tad_signup_actions::clean_html((string) $action['detail']) . "
</div>
{$action['files']}
<h4 class='my'>
    <small>
        <div><i class='fa fa-calendar' aria-hidden='true'></i> " . _MD_TAD_SIGNUP_ACTION_DATE . _TAD_FOR . $esc($action['action_date']) . "</div>
        <div><i class='fa fa-calendar-check' aria-hidden='true'></i> " . _MD_TAD_SIGNUP_END_DATE . _TAD_FOR . $esc($action['end_date']) . "</div>
        <div>
            <i class='fa fa-users' aria-hidden='true'></i> " . _MD_TAD_SIGNUP_STATUS . _TAD_FOR . (int) $action['signup_count'] . '/' . (int) $action['number'] . "
            <span title='" . $esc(_MD_TAD_SIGNUP_CANDIDATES_QUOTA) . "'>(" . (int) $action['candidate'] . ")</span>
        </div>
    </small>
</h4>

<div class='text-center my-3'>
    <a href='" . XOOPS_URL . "/modules/tad_signup/index.php?op=tad_signup_data_create&action_id=" . (int) $action['id'] . "' class='btn btn-lg btn-info'><i class='fa fa-plus' aria-hidden='true'></i> " . _MD_TAD_SIGNUP_APPLY_NOW . "</a>
</div>
";

$content = Utility::html5($content, false, true, 4, true, 'container', $action['title'], '<link rel="stylesheet" href="' . XOOPS_URL . '/modules/tad_signup/css/module.css" type="text/css" >');

$dir = XOOPS_ROOT_PATH . '/uploads/tad_signup';
if (!is_dir($dir) || !is_writable($dir)) {
    redirect_header('index.php?id=' . (int) $action['id'], 3, _MD_TAD_SIGNUP_EXPORT_FAILED);
}
if (false !== file_put_contents($dir . '/' . (int) $action['id'] . '.html', $content)) {
    header('location: ' . XOOPS_URL . '/uploads/tad_signup/' . (int) $action['id'] . '.html');
    exit;
}
redirect_header('index.php?id=' . (int) $action['id'], 3, _MD_TAD_SIGNUP_EXPORT_FAILED);
