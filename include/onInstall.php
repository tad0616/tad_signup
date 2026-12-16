<?php
use XoopsModules\Tadtools\Utility;
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

use XoopsModules\Tad_signup\Update;
if (!class_exists('XoopsModules\Tad_signup\Update')) {
    require dirname(__DIR__) . '/preloads/autoloader.php';
}

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

// 安裝前
// function xoops_module_pre_install_tad_signup(XoopsModule $module)
// {
// }

// 安裝後
function xoops_module_install_tad_signup(XoopsModule $module)
{
    // 有上傳功能才需要
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_signup");
    // 若有用到CKEditor編輯器才需要
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_signup/file");
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_signup/image");
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_signup/image/.thumbs");

    $groupid = Utility::mk_group(_MI_TAD_SIGNUP_ADMIN);
    if (!$groupid) {
        // 群組建立失敗只記錄，不中斷安裝；管理員可於後台權限設定補建
        error_log('[tad_signup] 安裝時建立管理群組失敗');
        return true;
    }
    $perm_handler = xoops_getHandler('groupperm');
    $perm = $perm_handler->create();
    $perm->setVar('gperm_groupid', $groupid);
    $perm->setVar('gperm_itemid', 1);
    $perm->setVar('gperm_name', $module->dirname()); //一般為模組目錄名稱
    $perm->setVar('gperm_modid', $module->mid());
    if (!$perm_handler->insert($perm)) {
        error_log('[tad_signup] 安裝時寫入群組權限失敗');
    }
    return true;
}
