<?php
use Xmf\Request;
use XoopsModules\Tad_signup\Tad_signup_api;

require_once dirname(dirname(__DIR__)) . '/mainfile.php';
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(__DIR__ . '/preloads/autoloader.php')) {
    require_once __DIR__ . '/preloads/autoloader.php';
}
/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$token = Request::getString('token');
$action_id = Request::getInt('action_id');

$api = new Tad_signup_api($token);

switch ($op) {
    // 取得所有活動
    case 'tad_signup_actions_index':
        echo $api->tad_signup_actions_index($xoopsModuleConfig['only_enable'] ?? true);
        break;

    // 取得活動所有報名資料
    case 'tad_signup_data_index':
        echo $api->tad_signup_data_index($action_id);
        break;

    default:
        echo $api->user();
        break;
}

//API 模式僅限本次請求，避免殘留 session 影響前台分頁
unset($_SESSION['api_mode']);
