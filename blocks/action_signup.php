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
    $block                 = Tad_signup_actions::get($options[0], true);
    $block['signup_count'] = count(Tad_signup_data::get_all($options[0], null, true));
    return $block;
}

// 活動報名焦點的編輯函式
function action_signup_edit($options)
{
    $actions = Tad_signup_actions::get_all(true);
    $opt     = '';
    foreach ($actions as $action) {
        $selected = Utility::chk($options[0], $action['id'], '', "selected");
        $opt .= "<option value='{$action['id']}' $selected>{$action['action_date']} {$action['title']}</option>";
    }
    $form = "
    <ol class='my-form'>
        <li class='my-row'>
            <lable class='my-label'>" . _MB_TAD_SIGNUP_SELECT_ACTION . "</lable>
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
