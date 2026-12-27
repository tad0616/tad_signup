<?php
namespace XoopsModules\Tad_signup;

use Xmf\Request;
use XoopsModules\Tadtools\BootstrapTable;
use XoopsModules\Tadtools\CkEditor;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\My97DatePicker;
use XoopsModules\Tadtools\SweetAlert;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\TadFiles;
use XoopsModules\Tadtools\TadFiles\TadFilesException;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_signup\Tad_signup_data;

class Tad_signup_actions
{
    //附件工具，下載一律由 index.php 處理（後台與匯出的靜態頁沒有下載功能）；TadTools 版本不足時提示升級
    public static function files($subdir = '')
    {
        if (!class_exists(TadFiles::class)) {
            $autoloader = XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
            if (is_file($autoloader)) {
                require $autoloader;
            }
        }
        if (!class_exists(TadFiles::class)) {
            xoops_loadLanguage('main', 'tad_signup');
            redirect_header(XOOPS_URL . '/', 5, _MD_TAD_SIGNUP_NEED_TADTOOLS);
        }

        return TadFiles::module('tad_signup', $subdir, downloadPage: XOOPS_URL . '/modules/tad_signup/index.php');
    }

    //下載附件；停用活動的附件僅擁有者／管理員可下載，規則與 show() 相同
    public static function download($files_sn)
    {
        $files = self::files();
        $file  = $files->find((int) $files_sn);
        if ($file && 'action_id' === $file->itemName) {
            $action = self::get($file->itemSn);
            if (empty($action['enable']) && !self::can_manage($action)) {
                redirect_header($_SERVER['PHP_SELF'], 3, _TAD_PERMISSION_DENIED);
            }
        }
        $files->downloadOrRedirect((int) $files_sn);
    }

    //儲存活動的附件；有檔案不符規定時，其他檔案仍會存入，再回到活動頁說明原因
    private static function save_files($id)
    {
        try {
            self::files()->item('action_id', $id)->saveForm('upfile', maxWidth: 1280, thumbWidth: 240);
        } catch (TadFilesException $e) {
            redirect_header($_SERVER['PHP_SELF'] . '?id=' . (int) $id, 5, TadFiles::escape($e->getMessage()));
        }
    }

    //目前登入者 uid，未登入為 0
    public static function current_uid()
    {
        global $xoopsUser;
        return (isset($xoopsUser) && is_object($xoopsUser)) ? (int) $xoopsUser->uid() : 0;
    }

    //是否為模組管理員（session 由 interface.php 依目前登入者重算，後台進入時亦會綁定 uid）
    public static function is_admin()
    {
        return !empty($_SESSION['tad_signup_adm']);
    }

    //是否可管理此活動：活動擁有者或模組管理員
    public static function can_manage($action)
    {
        if (empty($action) || !is_array($action)) {
            return false;
        }
        $now_uid = self::current_uid();
        return self::is_admin() || ($now_uid > 0 && (int) ($action['uid'] ?? 0) === $now_uid);
    }

    //無管理權限時導回並顯示權限不足（伺服器端驗歸屬，不靠隱藏按鈕）
    public static function require_manage($action)
    {
        if (empty($action) || !is_array($action)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_ACTION_NOT_FOUND);
        }
        if (!self::can_manage($action)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _TAD_PERMISSION_DENIED);
        }
        return $action;
    }

    //狀態變更只接受 POST 並驗證權杖（權杖須放在 POST body）
    public static function require_post_token()
    {
        if ('POST' !== strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? ''))) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_METHOD_NOT_ALLOWED);
        }
        Utility::xoops_security_check();
    }

    //把權杖 HTML assign 給樣板：新表單用 token，既有表單沿用 token_form（兩者為同一份 HTML）
    public static function assign_token()
    {
        global $xoopsTpl;
        if (isset($xoopsTpl) && is_object($xoopsTpl)) {
            $token_html = $GLOBALS['xoopsSecurity']->getTokenHTML();
            $xoopsTpl->assign('token', $token_html);
            $xoopsTpl->assign('token_form', $token_html);
        }
    }

    //富文字淨化：優先 HTMLPurifier，2.5.x 無 HTMLPurifier 時用 Xmf\FilterInput 白名單，再不行全跳脫
    public static function clean_html($html)
    {
        $html = (string) ($html ?? '');
        if ('' === trim($html)) {
            return '';
        }
        if (class_exists('HTMLPurifier') && class_exists('HTMLPurifier_Config')) {
            try {
                static $purifier = null;
                if (null === $purifier) {
                    $config = \HTMLPurifier_Config::createDefault();
                    //不寫入快取檔，避免目錄權限問題
                    $config->set('Cache.DefinitionImpl', null);
                    $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);
                    $purifier = new \HTMLPurifier($config);
                }
                return $purifier->purify($html);
            } catch (\Throwable $e) {
                //落入下方白名單清理
            }
        }
        if (class_exists('Xmf\\FilterInput')) {
            $tags = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'a', 'ul', 'ol', 'li', 'blockquote', 'h2', 'h3', 'h4', 'h5', 'h6', 'table', 'thead', 'tbody', 'tr', 'th', 'td', 'span', 'div', 'img', 'hr', 'pre', 'code'];
            $attrs = ['href', 'title', 'target', 'rel', 'src', 'alt', 'width', 'height', 'class', 'colspan', 'rowspan'];
            return \Xmf\FilterInput::getInstance($tags, $attrs, 0, 0, 1)->process($html);
        }
        return htmlspecialchars($html, ENT_QUOTES, 'UTF-8');
    }

    //下載檔名淨化：移除路徑與控制字元
    public static function safe_filename($name, $fallback = 'tad_signup')
    {
        $name = preg_replace('/[\/\\\\:*?"<>|\x00-\x1F\x7F]/u', '_', (string) $name);
        $name = trim((string) $name, " .\t\n\r\0\x0B");
        return '' !== $name ? $name : $fallback;
    }

    //列出所有資料
    public static function index($only_enable = true)
    {
        global $xoopsTpl;

        $all_data = self::get_all($only_enable);
        $xoopsTpl->assign('all_data', $all_data);
        $xoopsTpl->assign('now_uid', self::current_uid());
        self::assign_token();
    }

    //編輯表單
    public static function create($id = '')
    {
        global $xoopsTpl;
        if (empty($_SESSION['can_add']) && !self::is_admin()) {
            redirect_header($_SERVER['PHP_SELF'], 3, _TAD_PERMISSION_DENIED);
        }

        $uid = self::current_uid();
        $detail = '';
        if ($id) {
            //抓取預設值，編輯限活動擁有者或模組管理員
            $db_values = self::require_manage(self::get($id));
            $detail = (string) ($db_values['detail'] ?? '');
            foreach (['id', 'title', 'detail', 'action_date', 'end_date', 'number', 'setup', 'uid', 'enable', 'candidate'] as $col_name) {
                $xoopsTpl->assign($col_name, $db_values[$col_name] ?? '');
            }
        } else {
            $xoopsTpl->assign('uid', $uid);
            $xoopsTpl->assign('number', 50);
            $xoopsTpl->assign('enable', 1);
        }

        $op = empty($id) ? 'tad_signup_actions_store' : 'tad_signup_actions_update';
        $xoopsTpl->assign('next_op', $op);
        self::assign_token();

        //套用formValidator驗證機制
        $formValidator = new FormValidator('#myForm', true);
        $formValidator->render();

        My97DatePicker::render();
        $CkEditor = new CkEditor('tad_signup', 'detail', $detail);
        $xoopsTpl->assign('editor', $CkEditor->render());

        $xoopsTpl->assign('upform', self::files()->item('action_id', $id ?: '')->form('upfile'));
    }

    //讀取並驗證活動表單欄位（明確白名單，不展開 $_POST；uid 不取自表單）
    private static function read_action_input()
    {
        $title = trim(Request::getString('title', '', 'POST'));
        $detail = self::clean_html(Request::getText('detail', '', 'POST'));
        $action_date = trim(Request::getString('action_date', '', 'POST'));
        $end_date = trim(Request::getString('end_date', '', 'POST'));
        $number = Request::getInt('number', 0, 'POST');
        $candidate = Request::getInt('candidate', 0, 'POST');
        $setup = trim(Request::getText('setup', '', 'POST'));
        $enable = Request::getInt('enable', 0, 'POST') ? 1 : 0;

        $date_ok = static function ($value) {
            $ts = strtotime((string) $value);
            return false !== $ts && preg_match('/^\d{4}-\d{2}-\d{2}([ ]\d{2}:\d{2}(:\d{2})?)?$/', (string) $value);
        };
        if ('' === $title || '' === $setup || $number < 1 || $candidate < 0 || !$date_ok($action_date) || !$date_ok($end_date)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_INVALID_DATA);
        }
        //統一為 datetime 格式
        $action_date = date('Y-m-d H:i:s', strtotime($action_date));
        $end_date = date('Y-m-d H:i:s', strtotime($end_date));

        return [$title, $detail, $action_date, $end_date, $number, $setup, $enable, $candidate];
    }

    //新增資料
    public static function store()
    {
        global $xoopsDB;
        if (empty($_SESSION['can_add']) && !self::is_admin()) {
            redirect_header($_SERVER['PHP_SELF'], 3, _TAD_PERMISSION_DENIED);
        }
        self::require_post_token();

        list($title, $detail, $action_date, $end_date, $number, $setup, $enable, $candidate) = self::read_action_input();
        //活動擁有者一律為目前登入者，不接受表單傳入 uid
        $uid = self::current_uid();
        if ($uid <= 0) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_LOGIN_REQUIRED);
        }

        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_signup_actions') . '` (
            `title`, `detail`, `action_date`, `end_date`, `number`, `setup`, `uid`, `enable`, `candidate`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
        Utility::query($sql, 'ssssisiii', [$title, $detail, $action_date, $end_date, $number, $setup, $uid, $enable, $candidate]);

        $id = $xoopsDB->getInsertId();

        self::save_files($id);

        return $id;
    }

    //以流水號秀出某筆資料內容
    public static function show($id = '')
    {
        global $xoopsTpl;

        if (empty($id)) {
            return;
        }

        $id = (int) $id;
        $data = self::get($id, true);
        if (empty($data)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_ACTION_NOT_FOUND);
        }
        $can_manage = self::can_manage($data);
        //停用活動僅擁有者／管理員可檢視
        if (empty($data['enable']) && !$can_manage) {
            redirect_header($_SERVER['PHP_SELF'], 3, _TAD_PERMISSION_DENIED);
        }

        foreach ($data as $col_name => $col_val) {
            $xoopsTpl->assign($col_name, $col_val);
        }
        $xoopsTpl->assign('can_manage', $can_manage);
        $xoopsTpl->assign('now_uid', self::current_uid());
        self::assign_token();

        //刪除確認改以 POST 送出，權杖隨表單欄位送出（不放在實際請求網址）
        $SweetAlert = new SweetAlert();
        $SweetAlert->method = 'post';
        $token = $GLOBALS['xoopsSecurity']->createToken();
        //後台刪除送往 admin/main.php，前台送往 index.php
        $destroy_url = (false !== strpos((string) ($_SERVER['SCRIPT_NAME'] ?? ''), '/admin/')) ? 'main.php' : 'index.php';
        $SweetAlert->render('del_action', $destroy_url . '?op=tad_signup_actions_destroy&XOOPS_TOKEN_REQUEST=' . urlencode($token) . '&id=', 'id');

        //報名名單：管理者看全部，一般使用者僅看自己的報名
        $signup = Tad_signup_data::get_all($id, null, true);
        if (!$can_manage) {
            $now_uid = self::current_uid();
            $signup = array_values(array_filter($signup, static function ($row) use ($now_uid) {
                return $now_uid > 0 && (int) ($row['uid'] ?? 0) === $now_uid;
            }));
        }
        $xoopsTpl->assign('signup', $signup);
        $xoopsTpl->assign('signup_list_count', is_array($signup) ? count($signup) : 0);
        $xoopsTpl->assign('statistics', $can_manage ? Tad_signup_data::statistics($data['setup'], $signup) : []);

        BootstrapTable::render();

        $TadDataCenter = new TadDataCenter('tad_signup');
        $xoopsTpl->assign('titles', $TadDataCenter->getAllColItems($data['setup']));
    }

    //更新某一筆資料
    public static function update($id = '')
    {
        global $xoopsDB;
        self::require_post_token();

        //以資料庫中的活動擁有者判權，不以表單傳入的 uid 判權
        $action = self::require_manage(self::get((int) $id));
        list($title, $detail, $action_date, $end_date, $number, $setup, $enable, $candidate) = self::read_action_input();

        //uid 維持原擁有者，不因管理員編輯而變更歸屬
        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_signup_actions') . '` SET
        `title` = ?, `detail` = ?, `action_date` = ?, `end_date` = ?, `number` = ?, `setup` = ?, `enable` = ?, `candidate` = ?
        WHERE `id` = ?';
        Utility::query($sql, 'ssssisiii', [$title, $detail, $action_date, $end_date, $number, $setup, $enable, $candidate, (int) $action['id']]);

        self::save_files((int) $action['id']);
        return (int) $action['id'];
    }

    //刪除某筆資料資料
    public static function destroy($id = '')
    {
        global $xoopsDB;
        self::require_post_token();

        $action = self::require_manage(self::get((int) $id));

        $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_signup_actions') . '` WHERE `id` = ?';
        $affected = Utility::query($sql, 'i', [(int) $action['id']], true, false, null, true);
        if (!$affected) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_ACTION_NOT_FOUND);
        }

        //前面已確認可以刪除活動，其他人上傳的附件也一併刪除
        self::files()->item('action_id', (int) $action['id'])->deleteAll(force: true);
    }

    //以流水號取得某筆資料，查無資料回傳 null
    public static function get($id = '', $filter = false)
    {
        global $xoopsDB;

        $id = (int) $id;
        if ($id <= 0) {
            return null;
        }

        $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_signup_actions') . '` WHERE `id` = ?';
        $result = Utility::query($sql, 'i', [$id]);
        $data = $xoopsDB->fetchArray($result);
        if (empty($data)) {
            return null;
        }

        //已報名人數以 COUNT 彙總，不全載報名名單
        $count_sql = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_signup_data') . '` WHERE `action_id` = ?';
        $count_result = Utility::query($count_sql, 'i', [$id]);
        $data['signup_count'] = (int) ($xoopsDB->fetchRow($count_result)[0] ?? 0);

        if ($filter) {
            $myts = \MyTextSanitizer::getInstance();
            $data['detail'] = self::clean_html($myts->displayTarea((string) $data['detail'], 1, 0, 0, 0, 0));
            //標題為純文字，由樣板 |escape 跳脫（匯出端各自跳脫），此處不預先編碼避免雙重編碼
        }

        //區塊也會呼叫此方法，TadTools 版本不足時只是不顯示附件，避免首頁不斷重新導向
        if (!class_exists(TadFiles::class)) {
            $autoloader = XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
            if (is_file($autoloader)) {
                require $autoloader;
            }
        }
        $data['files'] = class_exists(TadFiles::class) ? self::files()->item('action_id', $id)->render('thumb') : '';

        return $data;
    }

    //取得所有資料陣列
    public static function get_all($only_enable = true, $auto_key = false, $show_number = 0, $order = ', `action_date` desc')
    {
        global $xoopsDB, $xoopsModuleConfig, $xoopsTpl;
        $myts = \MyTextSanitizer::getInstance();

        //排序僅接受允許清單（區塊設定值），避免任意 SQL 片段
        $allowed_orders = [
            ', `action_date` desc' => ', `action_date` DESC',
            ', `action_date`' => ', `action_date` ASC',
            ', `end_date` desc' => ', `end_date` DESC',
            ', `end_date`' => ', `end_date` ASC',
        ];
        $order_sql = $allowed_orders[strtolower(trim((string) $order))] ?? ', `action_date` DESC';

        $and_enable = $only_enable ? "AND `enable` = '1' AND `end_date` >= NOW() " : '';
        $show_number = max(0, (int) $show_number);
        $limit = $show_number ? "LIMIT 0, {$show_number}" : '';
        $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_signup_actions') . "` WHERE 1 {$and_enable} ORDER BY `enable`{$order_sql} {$limit}";

        if (!$show_number && empty($_SESSION['api_mode']) && isset($xoopsTpl) && is_object($xoopsTpl)) {
            $PageBar = Utility::getPageBar($sql, $xoopsModuleConfig['show_number'] ?? 20, 10);
            $xoopsTpl->assign('bar', $PageBar['bar']);
            $xoopsTpl->assign('total', $PageBar['total']);
            $sql = $PageBar['sql'];
        }

        $result = $xoopsDB->query($sql) or Utility::web_error($sql, __FILE__, __LINE__);
        $rows = [];
        while ($data = $xoopsDB->fetchArray($result)) {
            $rows[] = $data;
        }

        //報名人數一次彙總查詢，避免逐列全載報名名單（N+1）
        $counts = [];
        if (!empty($rows)) {
            $ids = array_map(static function ($row) {
                return (int) $row['id'];
            }, $rows);
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $count_sql = 'SELECT `action_id`, COUNT(*) AS `cnt` FROM `' . $xoopsDB->prefix('tad_signup_data') . "` WHERE `action_id` IN ({$placeholders}) GROUP BY `action_id`";
            $count_result = Utility::query($count_sql, str_repeat('i', count($ids)), $ids);
            while ($count_row = $xoopsDB->fetchArray($count_result)) {
                $counts[(int) $count_row['action_id']] = (int) $count_row['cnt'];
            }
        }

        $data_arr = [];
        foreach ($rows as $data) {
            //標題為純文字，由樣板 |escape 跳脫（匯出端各自跳脫），此處不預先編碼避免雙重編碼
            $data['detail'] = self::clean_html($myts->displayTarea((string) $data['detail'], 1, 0, 0, 0, 0));
            $data['signup_count'] = $counts[(int) $data['id']] ?? 0;

            if (!empty($_SESSION['api_mode']) || $auto_key) {
                $data_arr[] = $data;
            } else {
                $data_arr[$data['id']] = $data;
            }
        }
        return $data_arr;
    }

    //複製活動（限活動擁有者或模組管理員，複製後歸屬目前登入者且預設停用）
    public static function copy($id)
    {
        global $xoopsDB;
        self::require_post_token();

        $action = self::require_manage(self::get((int) $id));
        $uid = self::current_uid();
        if ($uid <= 0) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_LOGIN_REQUIRED);
        }
        $end_date = date('Y-m-d 17:30:00', strtotime('+2 weeks'));
        $action_date = date('Y-m-d 09:00:00', strtotime('+16 days'));
        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_signup_actions') . '` (
            `title`, `detail`, `action_date`, `end_date`, `number`, `setup`, `uid`, `enable`, `candidate`
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
        Utility::query($sql, 'ssssisiii', [
            $action['title'] . '_copy',
            $action['detail'],
            $action_date,
            $end_date,
            (int) $action['number'],
            $action['setup'],
            $uid,
            0,
            (int) $action['candidate'],
        ]);

        return $xoopsDB->getInsertId();
    }
}
