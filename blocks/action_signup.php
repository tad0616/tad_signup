<?php
use XoopsModules\Tadtools\Utility;
if (! class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
use XoopsModules\Tad_signup\Tad_signup_actions;
use XoopsModules\Tad_signup\Tad_signup_data;
if (! class_exists('XoopsModules\Tad_signup\Tad_signup_actions')) {
    require XOOPS_ROOT_PATH . '/modules/tad_signup/preloads/autoloader.php';
}

// 活動報名焦點
function action_signup($options)
{
    $action_id = isset($options[0]) ? (int) $options[0] : 0;
    $block = Tad_signup_actions::get($action_id, true);
    //查無或已停用的活動不在區塊顯示
    if (empty($block) || empty($block['enable'])) {
        return [];
    }
    $block['signup_count'] = Tad_signup_data::count_by_action($action_id);
    return $block;
}

// 活動報名焦點的編輯函式
function action_signup_edit($options)
{
    $actions = Tad_signup_actions::get_all(true);
    $opt     = '';
    foreach ($actions as $action) {
        $selected = Utility::chk($options[0], $action['id'], '', "selected");
        $action_date = htmlspecialchars((string) $action['action_date'], ENT_QUOTES, 'UTF-8');
        $action_title = htmlspecialchars((string) $action['title'], ENT_QUOTES, 'UTF-8');
        //title 在 get_all 已跳脫，不重複跳脫
        $opt .= "<option value='" . (int) $action['id'] . "' $selected>{$action_date} {$action_title}</option>";
    }
    $form = "
    <ol class='my-form'>
        <li class='my-row'>
            <label class='my-label'>" . _MB_TAD_SIGNUP_SELECT_ACTION . "</label>
            <div class='my-content'>
                <select name='options[0]' class='my-input'>
                $opt
                </select>
            </div>
        </li>
    </ol>
    ";
    return $form;
}
