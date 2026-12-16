<?php
require_once __DIR__ . '/header.php';

include_once $GLOBALS['xoops']->path('class/xoopsform/grouppermform.php');
//權限項目陣列（編號超級重要！設定後，以後切勿隨便亂改。）
$item_list = array(
    '1' => _MA_TAD_SIGNUP_CREATE_ACTION,
    // '2' => "權限二",
);
$mid = $xoopsModule->mid();
$perm_name = $xoopsModule->dirname();
//標題與說明由下方頁首呈現，表單本身不重複輸出標題
$formi = new XoopsGroupPermForm('', $mid, $perm_name, '', null, false);
foreach ($item_list as $item_id => $item_name) {
    $formi->addItem($item_id, $item_name);
}
echo '<div class="mod-tad_signup ts-admin-shell">';
echo '<div class="ts-admin-head"><div>';
echo '<h2 class="ts-admin-title">' . htmlspecialchars(_MA_TAD_SIGNUP_PERMISSION_SETTING, ENT_QUOTES, 'UTF-8') . '</h2>';
echo '<p class="ts-admin-desc">' . htmlspecialchars(_MA_TAD_SIGNUP_CHECK_PERMISSIONS, ENT_QUOTES, 'UTF-8') . '</p>';
echo '</div></div>';
echo '<section class="ts-admin-panel ts-power-panel" aria-label="' . htmlspecialchars(_MA_TAD_SIGNUP_PERMISSION_SETTING, ENT_QUOTES, 'UTF-8') . '">';
echo $formi->render();
echo '</section></div>';

require_once __DIR__ . '/footer.php';
