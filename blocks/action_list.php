<?php
use XoopsModules\Tadtools\Utility;
if (! class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
use XoopsModules\Tad_signup\Tad_signup_actions;
if (! class_exists('XoopsModules\Tad_signup\Tad_signup_actions')) {
    require XOOPS_ROOT_PATH . '/modules/tad_signup/preloads/autoloader.php';
}

// 可報名活動一覽
function action_list($options)
{
    $show_number = isset($options[0]) ? max(1, min(50, (int) $options[0])) : 5;
    $order = isset($options[1]) ? (string) $options[1] : ', `action_date` desc';
    return Tad_signup_actions::get_all(true, false, $show_number, $order);
}

// 可報名活動一覽的編輯函式
function action_list_edit($options)
{
    $options[0] = isset($options[0]) ? (int) $options[0] : 5;
    $options[1] = isset($options[1]) ? (string) $options[1] : ', `action_date` desc';
    $form = "
    <ol class='my-form'>
        <li class='my-row'>
            <label class='my-label'>" . _MB_TAD_SIGNUP_SHOW_ACTIONS_NUMBER . "</label>
            <div class='my-content'>
                <input type='text' class='my-input' name='options[0]' value='{$options[0]}' size=6>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label'>" . _MB_TAD_SIGNUP_ORDER_BY . "</label>
            <div class='my-content'>
                <select name='options[1]' class='my-input'>
                    <option value=', `action_date` desc' " . Utility::chk($options[1], ', `action_date` desc', '1', "selected") . ">" . _MB_TAD_SIGNUP_ORDER_BY_ACTION_DATE . "</option>
                    <option value=', `action_date`' " . Utility::chk($options[1], ', `action_date`', '', "selected") . ">" . _MB_TAD_SIGNUP_ORDER_BY_ACTION_DATE_DESC . "</option>
                    <option value=', `end_date` desc' " . Utility::chk($options[1], ', `end_date` desc', '', "selected") . ">" . _MB_TAD_SIGNUP_ORDER_BY_END_DATE . "</option>
                    <option value=', `end_date`' " . Utility::chk($options[1], ', `end_date`', '', "selected") . ">" . _MB_TAD_SIGNUP_ORDER_BY_END_DATE_DESC . "</option>
                </select>
            </div>
        </li>
    </ol>
    ";
    return $form;
}
