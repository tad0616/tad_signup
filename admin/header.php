<?php
/**
 * You may not change or alter any portion of this comment or credits
 * of supporting developers from this source code or any supporting source code
 * which is considered copyrighted (c) material of the original comment or credit authors.
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * @copyright    XOOPS Project (https://xoops.org)
 * @license      http://www.fsf.org/copyleft/gpl.html GNU public license
 * @package
 * @since        2.5.0
 * @author
 * @version      $Id $
 **/
require_once dirname(dirname(dirname(__DIR__))) . '/include/cp_header.php';
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
xoops_loadLanguage('main', $xoopsModule->getVar('dirname'));

if (!isset($xoopsTpl) || !is_object($xoopsTpl)) {
    require_once XOOPS_ROOT_PATH . '/class/template.php';
    $xoopsTpl = new \XoopsTpl();
}

xoops_cp_header();

// Define Stylesheet and JScript
$xoTheme->addStylesheet('modules/tadtools/css/iconize.css');
$bootstrap = isset($_SESSION['bootstrap']) ? (string) $_SESSION['bootstrap'] : '';
$xoTheme->addStylesheet(XOOPS_URL . "/modules/tadtools/css/xoops_adm{$bootstrap}.css");
//模組 CSS 帶 filemtime 版本參數破快取，避免改版後瀏覽器仍吃舊樣式
foreach (['module.css', 'admin.css'] as $css_file) {
    $css_path = XOOPS_ROOT_PATH . '/modules/' . $xoopsModule->getVar('dirname') . '/css/' . $css_file;
    $css_version = is_file($css_path) ? (int) filemtime($css_path) : 0;
    $xoTheme->addStylesheet('modules/' . $xoopsModule->getVar('dirname') . '/css/' . $css_file . ($css_version > 0 ? '?v=' . $css_version : ''));
}
//後台由核心驗證模組管理權限；session 綁定目前登入者，前台 interface.php 會依登入者重算
$_SESSION['tad_signup_adm'] = true;
$_SESSION['tad_signup_perm_uid'] = (isset($xoopsUser) && is_object($xoopsUser)) ? (int) $xoopsUser->uid() : 0;
