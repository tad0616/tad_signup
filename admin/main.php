<?php
use Xmf\Request;
use XoopsModules\Tad_signup\Tad_signup_actions;

/*-----------引入檔案區--------------*/
$GLOBALS['xoopsOption']['template_main'] = 'tad_signup_admin.tpl';
require_once __DIR__ . '/header.php';
//後台管理者視為可開設活動；session 綁定目前登入者，前台會依登入者重算
$_SESSION['tad_signup_adm'] = true;
$_SESSION['can_add'] = true;
$_SESSION['tad_signup_perm_uid'] = (isset($xoopsUser) && is_object($xoopsUser)) ? (int) $xoopsUser->uid() : 0;

/*-----------變數過濾----------*/
$op = Request::getString('op');
$id = Request::getInt('id');

/*-----------執行動作判斷區----------*/
switch ($op) {

    //新增活動表單
    case 'tad_signup_actions_create':
        Tad_signup_actions::create();
        break;

    //新增活動資料
    case 'tad_signup_actions_store':
        $id = Tad_signup_actions::store();
        // header("location: {$_SERVER['PHP_SELF']}?id=$id");
        redirect_header($_SERVER['PHP_SELF'] . "?id=$id", 3, _MA_TAD_SIGNUP_CREATE_SUCCESS);
        exit;

    //修改用表單
    case 'tad_signup_actions_edit':
        Tad_signup_actions::create($id);
        $op = 'tad_signup_actions_create';
        break;

    //更新資料
    case 'tad_signup_actions_update':
        Tad_signup_actions::update($id);
        // header("location: {$_SERVER['PHP_SELF']}?id=$id");
        redirect_header($_SERVER['PHP_SELF'] . "?id=$id", 3, _MA_TAD_SIGNUP_UPDATE_SUCCESS);
        exit;

    //刪除資料
    case 'tad_signup_actions_destroy':
        Tad_signup_actions::destroy($id);
        // header("location: {$_SERVER['PHP_SELF']}");
        redirect_header($_SERVER['PHP_SELF'], 3, _MA_TAD_SIGNUP_DESTROY_SUCCESS);
        exit;

    default:
        if (empty($id)) {
            Tad_signup_actions::index(false);
            //活動管理列表為卡片式（與前台共用樣板），不使用 Bootstrap-Table；筆數由 PHP assign 供標題列徽章
            $all_data = method_exists($xoopsTpl, 'getTemplateVars')
                ? $xoopsTpl->getTemplateVars('all_data')
                : $xoopsTpl->get_template_vars('all_data');
            $xoopsTpl->assign('item_count', is_array($all_data) ? count($all_data) : 0);
            $op = 'tad_signup_actions_index';
        } else {
            Tad_signup_actions::show($id);
            $op = 'tad_signup_actions_show';
        }
        break;
}

/*-----------功能函數區----------*/

/*-----------秀出結果區--------------*/
$xoopsTpl->assign('now_op', $op);
require_once __DIR__ . '/footer.php';
