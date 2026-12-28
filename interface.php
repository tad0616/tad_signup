<?php
use XoopsModules\Tadtools\Utility;
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(__DIR__ . '/preloads/autoloader.php')) {
    require_once __DIR__ . '/preloads/autoloader.php';
}
//權限依目前登入者每次重算並綁定 uid，避免登入切換／權限變更／後台進入後殘留舊權限
$now_uid = (isset($xoopsUser) && is_object($xoopsUser)) ? (int) $xoopsUser->uid() : 0;
$_SESSION['tad_signup_perm_uid'] = $now_uid;
$_SESSION['tad_signup_adm'] = $now_uid > 0 ? (bool) $xoopsUser->isAdmin() : false;
$_SESSION['can_add'] = $now_uid > 0 ? (bool) Utility::power_chk('tad_signup', '1', 0, true, 'tad_signup') : false;

//回模組首頁
$interface_menu[_MD_TAD_SIGNUP_INDEX] = 'index.php';
$interface_icon[_MD_TAD_SIGNUP_INDEX] = 'fa-check-square';

$interface_menu[_MD_TAD_SIGNUP_MY_RECORD] = 'my_signup.php';
$interface_icon[_MD_TAD_SIGNUP_MY_RECORD] = 'fa-bars';
