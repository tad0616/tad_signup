<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

//反安裝前
function xoops_module_pre_uninstall_tad_signup(XoopsModule $module)
{
    return true;
}

//反安裝後：備份 uploads 目錄（檢查存在與 rename 結果，目標已存在時加時間避免覆蓋）
function xoops_module_uninstall_tad_signup(XoopsModule $module)
{
    $source = XOOPS_ROOT_PATH . '/uploads/tad_signup';
    if (!is_dir($source)) {
        return true;
    }
    $target = XOOPS_ROOT_PATH . '/uploads/tad_signup_bak_' . date('Ymd');
    if (file_exists($target)) {
        $target .= '_' . date('His');
    }
    return rename($source, $target);
}
