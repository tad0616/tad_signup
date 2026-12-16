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

// 更新前
function xoops_module_pre_update_tad_signup(XoopsModule $module, $old_version)
{
    // 有上傳功能才需要
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_signup");
    // 若有用到CKEditor編輯器才需要
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_signup/file");
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_signup/image");
    Utility::mk_dir(XOOPS_ROOT_PATH . "/uploads/tad_signup/image/.thumbs");

    $gperm_handler = xoops_getHandler('groupperm');
    $groupid = Utility::mk_group(_MI_TAD_SIGNUP_ADMIN);
    if (!$groupid) {
        // 群組建立失敗只記錄，不中斷更新；管理員可於後台權限設定補建
        error_log('[tad_signup] 更新時建立管理群組失敗');
    } elseif (!$gperm_handler->checkRight($module->dirname(), 1, $groupid, $module->mid())) {
        $perm = $gperm_handler->create();
        $perm->setVar('gperm_groupid', $groupid);
        $perm->setVar('gperm_itemid', 1);
        $perm->setVar('gperm_name', $module->dirname()); //一般為模組目錄名稱
        $perm->setVar('gperm_modid', $module->mid());
        if (!$gperm_handler->insert($perm)) {
            error_log('[tad_signup] 更新時寫入群組權限失敗');
        }
    }
    return true;
}

// 更新後
function xoops_module_update_tad_signup(XoopsModule $module, $old_version)
{
    // 新增候補欄位
    if (Update::chk_candidate()) {
        Update::go_candidate();
    }

    // 2.1 資料表遷移（InnoDB／utf8mb4／型別／索引，冪等可重跑；
    // 單一步驟失敗只記錄於 error_log 並繼續，未完成部分再執行模組更新即可續跑）
    try {
        Update::migrate_2_1();
    } catch (Throwable $e) {
        error_log('[tad_signup] 2.1 資料表遷移發生例外：' . $e->getMessage());
    }

    return true;
}
