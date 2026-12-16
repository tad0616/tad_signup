<?php
use Xmf\Request;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_signup\Tad_signup_data;

/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';
$GLOBALS['xoopsOption']['template_main'] = 'tad_signup_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------變數過濾----------*/
$op = Request::getString('op');
//我的報名一律以目前登入者為準，不接受外部傳入 uid

/*-----------執行動作判斷區----------*/
switch ($op) {
    default:
        Tad_signup_data::my();
        $op = 'tad_signup_data_my';
        break;
}

/*-----------秀出結果區--------------*/
unset($_SESSION['api_mode']);
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('now_op', $op);
$xoTheme->addStylesheet('modules/tad_signup/css/module.css?v=' . filemtime(__DIR__ . '/css/module.css'));
require_once XOOPS_ROOT_PATH . '/footer.php';
