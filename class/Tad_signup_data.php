<?php
namespace XoopsModules\Tad_signup;

use Xmf\Request;
use XoopsModules\Tadtools\BootstrapTable;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\SweetAlert;
use XoopsModules\Tadtools\TadDataCenter;
use XoopsModules\Tadtools\Tmt;
use XoopsModules\Tadtools\Utility;
use XoopsModules\Tad_signup\Tad_signup_actions;

class Tad_signup_data
{
    //列出所有資料（限活動擁有者或模組管理員）
    public static function index($action_id)
    {
        global $xoopsTpl;
        Tad_signup_actions::require_manage(Tad_signup_actions::get((int) $action_id));
        $xoopsTpl->assign('all_data', self::get_all($action_id));
    }

    //某活動目前報名人數（COUNT 彙總）
    public static function count_by_action($action_id)
    {
        global $xoopsDB;
        $sql = 'SELECT COUNT(*) FROM `' . $xoopsDB->prefix('tad_signup_data') . '` WHERE `action_id` = ?';
        $result = Utility::query($sql, 'i', [(int) $action_id]);
        return (int) ($xoopsDB->fetchRow($result)[0] ?? 0);
    }

    //是否可檢視／管理某筆報名：報名本人、活動擁有者或模組管理員
    private static function can_access_signup($signup, $action = null)
    {
        if (empty($signup) || !is_array($signup)) {
            return false;
        }
        $now_uid = Tad_signup_actions::current_uid();
        if ($now_uid > 0 && (int) ($signup['uid'] ?? 0) === $now_uid) {
            return true;
        }
        if (null === $action) {
            $action = Tad_signup_actions::get((int) ($signup['action_id'] ?? 0));
        }
        return Tad_signup_actions::can_manage($action);
    }

    //取得報名並驗權限，無權限或查無資料時導回
    private static function require_signup($id)
    {
        $signup = self::get((int) $id);
        if (empty($signup)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_CANT_WATCH);
        }
        $action = Tad_signup_actions::get((int) $signup['action_id']);
        if (!self::can_access_signup($signup, $action)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _TAD_PERMISSION_DENIED);
        }
        return [$signup, $action];
    }

    //編輯表單
    public static function create($action_id, $id = '')
    {
        global $xoopsTpl;

        $action_id = (int) $action_id;
        $id = (int) $id;
        $action = Tad_signup_actions::get($action_id, true);
        if (empty($action)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_ACTION_NOT_FOUND);
        }
        $can_manage = Tad_signup_actions::can_manage($action);
        $now_uid = Tad_signup_actions::current_uid();

        if ($id) {
            //修改限報名本人、活動擁有者或模組管理員
            list($db_values) = self::require_signup($id);
            if ((int) $db_values['action_id'] !== $action_id) {
                redirect_header($_SERVER['PHP_SELF'] . "?id={$action_id}", 3, _MD_TAD_SIGNUP_CANNOT_BE_MODIFIED);
            }
            foreach (['id', 'action_id', 'uid', 'signup_date', 'accept'] as $col_name) {
                $xoopsTpl->assign($col_name, $db_values[$col_name] ?? '');
            }
        } else {
            //新增報名須先登入，且同一活動不可重複報名
            if ($now_uid <= 0) {
                redirect_header($_SERVER['PHP_SELF'] . "?id={$action_id}", 3, _MD_TAD_SIGNUP_LOGIN_REQUIRED);
            }
            if (self::find_by_action_uid($action_id, $now_uid)) {
                redirect_header($_SERVER['PHP_SELF'] . "?id={$action_id}", 3, _MD_TAD_SIGNUP_ALREADY_APPLIED);
            }
        }

        //活動狀態檢查：管理者修改既有報名時不受截止／停用／額滿限制
        if (!($id && $can_manage)) {
            if (time() > strtotime((string) $action['end_date'])) {
                redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_END);
            } elseif (empty($action['enable'])) {
                redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_CLOSED);
            } elseif (!$id && self::count_by_action($action_id) >= ((int) $action['number'] + (int) $action['candidate'])) {
                redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_FULL);
            }
        }

        $xoopsTpl->assign('next_op', $id ? 'tad_signup_data_update' : 'tad_signup_data_store');
        $xoopsTpl->assign('action', $action);
        $xoopsTpl->assign('uid', $now_uid);
        $xoopsTpl->assign('can_manage', $can_manage);
        Tad_signup_actions::assign_token();

        $formValidator = new FormValidator('#myForm', true);
        $formValidator->render();

        $TadDataCenter = new TadDataCenter('tad_signup');
        $TadDataCenter->set_col('id', $id);
        $xoopsTpl->assign('signup_form', $TadDataCenter->strToForm($action['setup']));
    }

    //查詢某使用者在某活動的報名，查無回傳 null
    private static function find_by_action_uid($action_id, $uid)
    {
        global $xoopsDB;
        $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_signup_data') . '` WHERE `action_id` = ? AND `uid` = ? LIMIT 1';
        $result = Utility::query($sql, 'ii', [(int) $action_id, (int) $uid]);
        $data = $xoopsDB->fetchArray($result);
        return empty($data) ? null : $data;
    }

    //依活動 setup 白名單過濾報名欄位值（TDC），選項類欄位僅接受設定中的選項
    private static function filter_tdc_input($action, $raw_tdc, $fail_url = null)
    {
        $TadDataCenter = new TadDataCenter('tad_signup');
        $labels = $TadDataCenter->getAllColItems($action['setup']);
        $types = $TadDataCenter->getAllColItems($action['setup'], 'type');
        $options = $TadDataCenter->getAllColItems($action['setup'], 'options');
        $values = $TadDataCenter->getAllColItems($action['setup'], 'value');
        $requires = [];
        foreach (explode("\n", (string) $action['setup']) as $line) {
            $col = $TadDataCenter->getColSetup($line);
            $requires[$col['label']] = !empty($col['require']);
        }

        if (!is_array($raw_tdc)) {
            $raw_tdc = [];
        }
        $filtered = [];
        foreach ($labels as $i => $label) {
            $label = (string) $label;
            if ('' === $label) {
                continue;
            }
            $type = (string) ($types[$i] ?? 'text');
            if ('const' === $type || 'hidden' === $type) {
                //常數／隱藏欄位一律用 setup 設定值，不接受表單傳入
                $filtered[$label] = is_array($values[$i] ?? null) ? $values[$i] : [(string) ($values[$i] ?? '')];
                continue;
            }
            $raw = $raw_tdc[$label] ?? null;
            if ('checkbox' === $type) {
                $allowed = array_map('strval', array_values((array) ($options[$i] ?? [])));
                $picked = is_array($raw) ? array_map('strval', $raw) : (null === $raw || '' === $raw ? [] : [(string) $raw]);
                $filtered[$label] = array_values(array_intersect($picked, $allowed));
            } elseif ('radio' === $type || 'select' === $type) {
                $allowed = array_map('strval', array_values((array) ($options[$i] ?? [])));
                $value = is_array($raw) ? (string) reset($raw) : (string) ($raw ?? '');
                $filtered[$label] = [in_array($value, $allowed, true) ? $value : ''];
            } else {
                $value = is_array($raw) ? implode('、', array_map('strval', $raw)) : (string) ($raw ?? '');
                $filtered[$label] = [mb_substr($value, 0, 10000, 'UTF-8')];
            }
            if (!empty($requires[$label])) {
                $joined = trim(implode('', array_map('strval', (array) $filtered[$label])));
                if ('' === $joined) {
                    redirect_header($fail_url ?: $_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_INVALID_DATA);
                }
            }
        }
        return $filtered;
    }

    //上傳欄位白名單：僅保留 setup 中的欄位且檔名參數為安全字元，避免路徑穿越
    private static function filter_uploads_input($action)
    {
        if (empty($_POST['uploads']) || !is_array($_POST['uploads'])) {
            unset($_POST['uploads']);
            return;
        }
        $TadDataCenter = new TadDataCenter('tad_signup');
        $labels = array_map('strval', $TadDataCenter->getAllColItems($action['setup']));
        $kept = [];
        foreach ($_POST['uploads'] as $name => $file_name) {
            if (in_array((string) $name, $labels, true) && is_string($file_name) && preg_match('/^[A-Za-z0-9_-]+$/', $file_name)) {
                $kept[$name] = $file_name;
            }
        }
        if (empty($kept)) {
            unset($_POST['uploads']);
        } else {
            $_POST['uploads'] = $kept;
        }
    }

    //新增資料（伺服器端驗登入、啟用、截止、名額與重複報名）
    public static function store()
    {
        global $xoopsDB;
        Tad_signup_actions::require_post_token();

        $uid = Tad_signup_actions::current_uid();
        if ($uid <= 0) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_LOGIN_REQUIRED);
        }
        //uid 一律取登入者，action_id 取自表單但須驗證活動狀態
        $action_id = Request::getInt('action_id', 0, 'POST');
        $action = Tad_signup_actions::get($action_id);
        if (empty($action)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_ACTION_NOT_FOUND);
        }
        if (empty($action['enable'])) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_CLOSED);
        }
        if (time() > strtotime((string) $action['end_date'])) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_END);
        }
        if (self::find_by_action_uid($action_id, $uid)) {
            redirect_header($_SERVER['PHP_SELF'] . "?id={$action_id}", 3, _MD_TAD_SIGNUP_ALREADY_APPLIED);
        }
        $count = self::count_by_action($action_id);
        if ($count >= ((int) $action['number'] + (int) $action['candidate'])) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_FULL);
        }

        $tdc = self::filter_tdc_input($action, Request::getArray('TDC', [], 'POST'));
        self::filter_uploads_input($action);

        $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_signup_data') . '` (`action_id`, `uid`, `signup_date`) VALUES (?, ?, NOW())';
        Utility::query($sql, 'ii', [$action_id, $uid]);
        $id = $xoopsDB->getInsertId();

        $TadDataCenter = new TadDataCenter('tad_signup');
        $TadDataCenter->set_col('id', $id);
        $TadDataCenter->saveData($tdc);

        //超過正式名額者標記為候補（候補邏輯維持原行為）
        if ($count >= (int) $action['number']) {
            $TadDataCenter->set_col('data_id', $id);
            $TadDataCenter->saveCustomData(['tag' => [_MD_TAD_SIGNUP_CANDIDATE]]);
        }
        return $id;
    }

    //以流水號秀出某筆資料內容（限本人、活動擁有者或管理員）
    public static function show($id = '')
    {
        global $xoopsTpl;

        if (empty($id)) {
            return;
        }
        $id = (int) $id;
        list($data, $action) = self::require_signup($id);

        $myts = \MyTextSanitizer::getInstance();
        foreach ($data as $col_name => $col_val) {
            //純文字由樣板 |escape 跳脫，避免雙重編碼
            $xoopsTpl->assign($col_name, (string) ($col_val ?? ''));
        }

        $TadDataCenter = new TadDataCenter('tad_signup');
        $TadDataCenter->set_col('id', $id);
        $xoopsTpl->assign('tdc', $TadDataCenter->getData());
        $xoopsTpl->assign('action', Tad_signup_actions::get((int) $data['action_id'], true));
        $xoopsTpl->assign('now_uid', Tad_signup_actions::current_uid());
        $xoopsTpl->assign('can_manage', Tad_signup_actions::can_manage($action));
        Tad_signup_actions::assign_token();

        //刪除確認改以 POST 送出，權杖隨表單欄位送出
        $SweetAlert = new SweetAlert();
        $SweetAlert->method = 'post';
        $token = $GLOBALS['xoopsSecurity']->createToken();
        $SweetAlert->render('del_data', 'index.php?op=tad_signup_data_destroy&XOOPS_TOKEN_REQUEST=' . urlencode($token) . '&action_id=' . (int) $data['action_id'] . '&id=', 'id');
    }

    //更新某一筆資料（限本人、活動擁有者或管理員）
    public static function update($id = '')
    {
        global $xoopsDB;
        Tad_signup_actions::require_post_token();

        $id = (int) $id;
        list($signup, $action) = self::require_signup($id);
        if (empty($action)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_ACTION_NOT_FOUND);
        }
        //一般報名者修改受截止／停用限制，活動管理者不受限
        if (!Tad_signup_actions::can_manage($action)) {
            if (time() > strtotime((string) $action['end_date'])) {
                redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_END);
            }
            if (empty($action['enable'])) {
                redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_CLOSED);
            }
        }

        $tdc = self::filter_tdc_input($action, Request::getArray('TDC', [], 'POST'));
        self::filter_uploads_input($action);

        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_signup_data') . '` SET `signup_date` = NOW() WHERE `id` = ?';
        Utility::query($sql, 'i', [$id]);

        $TadDataCenter = new TadDataCenter('tad_signup');
        $TadDataCenter->set_col('id', $id);
        $TadDataCenter->saveData($tdc);

        return $id;
    }

    //刪除某筆資料資料（限本人、活動擁有者或管理員）
    public static function destroy($id = '')
    {
        global $xoopsDB;
        Tad_signup_actions::require_post_token();

        $id = (int) $id;
        self::require_signup($id);

        $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_signup_data') . '` WHERE `id` = ?';
        $affected = Utility::query($sql, 'i', [$id], true, false, null, true);
        if (!$affected) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_CANT_WATCH);
        }

        $TadDataCenter = new TadDataCenter('tad_signup');
        $TadDataCenter->set_col('id', $id);
        $TadDataCenter->delData();
        $TadDataCenter->set_col('data_id', $id);
        $TadDataCenter->delData();
    }

    //以流水號取得某筆資料，查無回傳 null；$uid 有值時限定該使用者
    public static function get($id = '', $uid = '')
    {
        global $xoopsDB;

        $id = (int) $id;
        if ($id <= 0) {
            return null;
        }
        $uid = (int) $uid;
        if ($uid > 0) {
            $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_signup_data') . '` WHERE `id` = ? AND `uid` = ?';
            $result = Utility::query($sql, 'ii', [$id, $uid]);
        } else {
            $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_signup_data') . '` WHERE `id` = ?';
            $result = Utility::query($sql, 'i', [$id]);
        }
        $data = $xoopsDB->fetchArray($result);
        return empty($data) ? null : $data;
    }

    //取得所有資料陣列（tdc／tag／活動以批次查詢組裝，避免逐列查詢）
    public static function get_all($action_id = '', $uid = '', $auto_key = false, $only_accept = false)
    {
        global $xoopsDB, $xoopsUser;

        $and_accept = $only_accept ? "AND `accept` = '1'" : '';
        if ($action_id) {
            $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_signup_data') . '` WHERE `action_id` = ? ' . $and_accept . ' ORDER BY `signup_date`';
            $result = Utility::query($sql, 'i', [(int) $action_id]);
        } else {
            //未指定活動時僅查目前登入者自己的報名（my_signup 以登入者為準）
            $uid = Tad_signup_actions::current_uid();
            $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_signup_data') . '` WHERE `uid` = ? ' . $and_accept . ' ORDER BY `signup_date`';
            $result = Utility::query($sql, 'i', [$uid]);
        }

        $rows = [];
        while ($data = $xoopsDB->fetchArray($result)) {
            $rows[] = $data;
        }
        if (empty($rows)) {
            return [];
        }

        $ids = array_map(static function ($row) {
            return (int) $row['id'];
        }, $rows);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $types = str_repeat('i', count($ids));

        $TadDataCenter = new TadDataCenter('tad_signup');
        $mid = (int) $TadDataCenter->mid;
        $dc_table = $TadDataCenter->TadDataCenterTblName;

        //一次抓全部報名欄位值（col_name='id'）
        $tdc_map = [];
        $file_values = [];
        $sql = "SELECT `col_sn`, `data_name`, `data_sort`, `data_value` FROM `{$dc_table}` WHERE `mid` = ? AND `col_name` = 'id' AND `col_sn` IN ({$placeholders}) ORDER BY `sort`, `data_sort`";
        $result = Utility::query($sql, 'i' . $types, array_merge([$mid], $ids));
        while ($row = $xoopsDB->fetchArray($result)) {
            $col_sn = (int) $row['col_sn'];
            if (false !== strpos((string) $row['data_value'], 'files=')) {
                //上傳檔案欄位比照 TadDataCenter::getData 的處理方式
                $file_values[] = [$col_sn, (string) $row['data_name'], $row['data_sort'], str_replace('files=', '', (string) $row['data_value'])];
            } else {
                $tdc_map[$col_sn][(string) $row['data_name']][$row['data_sort']] = $row['data_value'];
            }
        }
        foreach ($file_values as list($col_sn, $data_name, $data_sort, $files_sn)) {
            //只取屬於這筆報名的檔案
            $files = Tad_signup_actions::files('/' . $data_name)->item('id', $col_sn)->legacy();
            $tdc_map[$col_sn][$data_name][$data_sort] = array_intersect_key($files, array_flip(array_map('intval', explode(',', $files_sn))));
        }

        //一次抓全部候補標記（col_name='data_id', data_name='tag'）
        $tag_map = [];
        $sql = "SELECT `col_sn`, `data_value` FROM `{$dc_table}` WHERE `mid` = ? AND `col_name` = 'data_id' AND `data_name` = 'tag' AND `data_sort` = 0 AND `col_sn` IN ({$placeholders})";
        $result = Utility::query($sql, 'i' . $types, array_merge([$mid], $ids));
        while ($row = $xoopsDB->fetchArray($result)) {
            $tag_map[(int) $row['col_sn']] = $row['data_value'];
        }

        //一次抓全部相關活動（不含附檔 HTML，欄位結構與 get() 相容）
        $action_ids = array_values(array_unique(array_map(static function ($row) {
            return (int) $row['action_id'];
        }, $rows)));
        $action_map = [];
        if (!empty($action_ids)) {
            $a_placeholders = implode(',', array_fill(0, count($action_ids), '?'));
            $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_signup_actions') . "` WHERE `id` IN ({$a_placeholders})";
            $result = Utility::query($sql, str_repeat('i', count($action_ids)), $action_ids);
            $myts = \MyTextSanitizer::getInstance();
            while ($action = $xoopsDB->fetchArray($result)) {
                $action['detail'] = Tad_signup_actions::clean_html($myts->displayTarea((string) $action['detail'], 1, 0, 0, 0, 0));
                $action['files'] = '';
                $action_map[(int) $action['id']] = $action;
            }
        }

        $data_arr = [];
        foreach ($rows as $data) {
            $data['tdc'] = $tdc_map[(int) $data['id']] ?? [];
            $data['action'] = $action_map[(int) $data['action_id']] ?? null;
            $data['tag'] = $tag_map[(int) $data['id']] ?? null;
            if (!empty($_SESSION['api_mode']) || $auto_key) {
                $data_arr[] = $data;
            } else {
                $data_arr[$data['id']] = $data;
            }
        }
        return $data_arr;
    }

    //將 tdc 的陣列進行統計
    public static function statistics($setup, $signup = [])
    {
        $result = [];
        foreach (explode("\n", (string) $setup) as $setup_item) {
            if (preg_match('/radio|checkbox|select/', $setup_item)) {
                $items = explode(',', $setup_item);
                $title = str_replace('*', '', $items[0]);
                foreach ($signup as $data) {
                    foreach ((array) ($data['tdc'][$title] ?? []) as $value) {
                        if (is_scalar($value)) {
                            $result[$title][$value] = ($result[$title][$value] ?? 0) + 1;
                        }
                    }
                }
            }
        }
        return $result;
    }

    //查詢目前登入者的報名紀錄（不接受外部 uid）
    public static function my($uid = null)
    {
        global $xoopsTpl;
        if (Tad_signup_actions::current_uid() <= 0) {
            redirect_header('index.php', 3, _MD_TAD_SIGNUP_LOGIN_REQUIRED);
        }
        $xoopsTpl->assign('my_signup', self::get_all(null, Tad_signup_actions::current_uid()));
        BootstrapTable::render();
    }

    //更改錄取狀態（限活動擁有者或模組管理員，POST＋權杖）
    public static function accept($id, $accept)
    {
        global $xoopsDB;
        Tad_signup_actions::require_post_token();

        $id = (int) $id;
        list($signup, $action) = self::require_signup($id);
        if (!Tad_signup_actions::can_manage($action)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _TAD_PERMISSION_DENIED);
        }
        $accept = (int) $accept ? 1 : 0;

        $sql = 'UPDATE `' . $xoopsDB->prefix('tad_signup_data') . '` SET `accept` = ? WHERE `id` = ?';
        Utility::query($sql, 'ii', [$accept, $id]);
    }

    //立即寄出（查無收件人或寄送失敗回傳 false，不中斷主流程）
    public static function send($title = _MD_TAD_SIGNUP_NO_TITLE, $content = _MD_TAD_SIGNUP_NO_CONTENT, $email = '')
    {
        global $xoopsUser, $xoopsModuleConfig;
        if (empty($xoopsModuleConfig['can_send_mail'])) {
            return false;
        }
        if (empty($email) && isset($xoopsUser) && is_object($xoopsUser)) {
            $email = $xoopsUser->email();
        }
        $email = trim((string) $email);
        if ('' === $email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        //主旨移除標籤與換行，避免郵件標頭注入
        $title = trim(str_replace(["\r", "\n"], ' ', strip_tags((string) $title)));
        try {
            $xoopsMailer = xoops_getMailer();
            $xoopsMailer->multimailer->ContentType = 'text/html';
            $xoopsMailer->addHeaders('MIME-Version: 1.0');
            return (bool) $xoopsMailer->sendMail($email, $title, $content, '');
        } catch (\Throwable $e) {
            return false;
        }
    }

    //產生通知信（查無使用者／活動時略過，寄信失敗不中斷主流程）
    public static function mail($id, $type, $signup = [])
    {
        global $xoopsUser, $xoopsModuleConfig;
        if (empty($xoopsModuleConfig['can_send_mail'])) {
            return false;
        }
        $id = (int) $id;
        if ($id <= 0) {
            return false;
        }
        $signup = !empty($signup) ? $signup : self::get($id);
        if (empty($signup)) {
            return false;
        }
        $action = Tad_signup_actions::get((int) ($signup['action_id'] ?? 0));
        if (empty($action)) {
            return false;
        }

        $now = date('Y-m-d H:i:s');
        $name = '';
        if (isset($xoopsUser) && is_object($xoopsUser)) {
            $name = $xoopsUser->name() ?: $xoopsUser->uname();
        }
        //通知信內容中的使用者資料一律跳脫
        $esc = static function ($value) {
            return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
        };
        $signup_date = $esc($signup['signup_date'] ?? '');
        $action_title = $esc($action['title']);
        $name = $esc($name);

        $member_handler = xoops_getHandler('member');
        $adm_user = $member_handler->getUser((int) $action['uid']);
        $adm_email = ($adm_user && is_object($adm_user)) ? (string) $adm_user->email() : '';
        $signup_user = $member_handler->getUser((int) ($signup['uid'] ?? 0));
        $email = ($signup_user && is_object($signup_user)) ? (string) $signup_user->email() : '';

        if ('destroy' === $type) {
            $title = sprintf(_MD_TAD_SIGNUP_DESTROY_TITLE, $action['title']);
            $head = sprintf(_MD_TAD_SIGNUP_DESTROY_HEAD, $signup_date, $action_title, $esc($now), $name);
            $foot = _MD_TAD_SIGNUP_DESTROY_FOOT . XOOPS_URL . '/modules/tad_signup/index.php?op=tad_signup_data_create&action_id=' . (int) $action['id'];
        } elseif ('store' === $type) {
            $title = sprintf(_MD_TAD_SIGNUP_STORE_TITLE, $action['title']);
            $head = sprintf(_MD_TAD_SIGNUP_STORE_HEAD, $signup_date, $action_title, $esc($now), $name);
            $foot = _MD_TAD_SIGNUP_FOOT . XOOPS_URL . '/modules/tad_signup/index.php?id=' . (int) $signup['action_id'];
        } elseif ('update' === $type) {
            $title = sprintf(_MD_TAD_SIGNUP_UPDATE_TITLE, $action['title']);
            $head = sprintf(_MD_TAD_SIGNUP_UPDATE_HEAD, $signup_date, $action_title, $esc($now), $name);
            $foot = _MD_TAD_SIGNUP_FOOT . XOOPS_URL . '/modules/tad_signup/index.php?id=' . (int) $signup['action_id'];
        } elseif ('accept' === $type) {
            $title = sprintf(_MD_TAD_SIGNUP_ACCEPT_TITLE, $action['title']);
            $head = ((string) ($signup['accept'] ?? '') === '1')
                ? sprintf(_MD_TAD_SIGNUP_ACCEPT_HEAD1, $signup_date, $action_title)
                : sprintf(_MD_TAD_SIGNUP_ACCEPT_HEAD0, $signup_date, $action_title);
            $foot = _MD_TAD_SIGNUP_FOOT . XOOPS_URL . '/modules/tad_signup/index.php?id=' . (int) $signup['action_id'];
        } else {
            return false;
        }

        $content = self::mk_content($id, $head, $foot, $action);
        $sent = self::send($title, $content, $email);
        //活動擁有者副本（與報名者相同信箱時不重複寄送）
        if ('' !== $adm_email && $adm_email !== $email) {
            self::send($title, $content, $adm_email);
        }
        return $sent;
    }

    //產生通知信內容（報名欄位值跳脫，活動說明為已淨化富文字）
    public static function mk_content($id, $head = '', $foot = '', $action = [])
    {
        $esc = static function ($value) {
            return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
        };
        $table = '';
        if ($id) {
            $TadDataCenter = new TadDataCenter('tad_signup');
            $TadDataCenter->set_col('id', (int) $id);
            $tdc = $TadDataCenter->getData();

            $table = '<table class="table">';
            foreach ((array) $tdc as $title => $signup) {
                $table .= '<tr><th>' . $esc($title) . '</th><td>';
                foreach ((array) $signup as $val) {
                    $table .= '<div>' . $esc(is_scalar($val) ? $val : '') . '</div>';
                }
                $table .= '</td></tr>';
            }
            $table .= '</table>';
        }

        $content = '
        <html>
            <head>
                <style>
                    .table{border:1px solid #000;border-collapse:collapse;margin:10px 0px;}
                    .table th, .table td{border:1px solid #000;padding:4px 10px;}
                    .table th{background:#c1e7f4;}
                    .well{border-radius:10px;background:#fcfcfc;border:2px solid #cfcfcf;padding:14px 16px;margin:10px 0px;}
                </style>
            </head>
            <body>
            ' . $head . '
            <h2>' . $esc($action['title'] ?? '') . '</h2>
            <div>' . _MD_TAD_SIGNUP_ACTION_DATE . _TAD_FOR . $esc($action['action_date'] ?? '') . '</div>
            <div class="well">' . Tad_signup_actions::clean_html((string) ($action['detail'] ?? '')) . '</div>
            ' . $table . '
            ' . $foot . '
            </body>
        </html>
        ';
        return $content;
    }

    //驗證匯入上傳檔案（副檔名／MIME／大小／is_uploaded_file），回傳暫存路徑
    private static function validate_import_file($field, array $allowed_ext, array $allowed_mime)
    {
        $tmp_name = $_FILES[$field]['tmp_name'] ?? '';
        $orig_name = $_FILES[$field]['name'] ?? '';
        $file_size = (int) ($_FILES[$field]['size'] ?? 0);
        $error = (int) ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE);
        $ext = strtolower(pathinfo((string) $orig_name, PATHINFO_EXTENSION));
        if (UPLOAD_ERR_OK !== $error || !is_string($tmp_name) || '' === $tmp_name || !is_uploaded_file($tmp_name)
            || !in_array($ext, $allowed_ext, true) || $file_size <= 0 || $file_size > 20 * 1024 * 1024) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_IMPORT_FILE_INVALID);
        }
        if (function_exists('mime_content_type')) {
            $mime = (string) mime_content_type($tmp_name);
            if (!in_array($mime, $allowed_mime, true)) {
                redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_IMPORT_FILE_INVALID);
            }
        }
        return $tmp_name;
    }

    //匯入預覽樣板資料預處理：筆數（不含標題列）與 checkbox 已選值，避免樣板用 PHP 函式修飾器
    private static function assign_preview($preview_data, $type)
    {
        global $xoopsTpl;
        $checked = [];
        foreach ((array) $preview_data as $i => $row) {
            foreach ((array) $row as $j => $val) {
                if (($type[$j] ?? '') === 'checkbox') {
                    $checked[$i][$j] = array_values(array_filter(array_map('trim', explode('|', (string) $val)), static function ($v) {
                        return '' !== $v;
                    }));
                }
            }
        }
        $xoopsTpl->assign('preview_data', $preview_data);
        $xoopsTpl->assign('preview_total', max(0, count((array) $preview_data) - 1));
        $xoopsTpl->assign('preview_checked', $checked);
    }

    //預覽 CSV（限活動擁有者或管理員，POST＋權杖＋檔案驗證）
    public static function preview_csv($action_id)
    {
        global $xoopsTpl;
        Tad_signup_actions::require_post_token();
        $action = Tad_signup_actions::require_manage(Tad_signup_actions::get((int) $action_id));
        $xoopsTpl->assign('action', $action);

        list($head, $type, $options) = self::get_head($action, true, true);
        $xoopsTpl->assign('head', $head);
        $xoopsTpl->assign('type', $type);
        $xoopsTpl->assign('options', $options);

        $tmp_name = self::validate_import_file('csv', ['csv'], ['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel', 'application/octet-stream']);
        $handle = fopen($tmp_name, 'r');
        if (false === $handle) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_IMPORT_FILE_INVALID);
        }
        $preview_data = [];
        $row_count = 0;
        //長度 0 表示不截斷長欄位；最多預覽 5001 列（含標題列）
        while (($val = fgetcsv($handle, 0)) !== false) {
            $row_count++;
            if ($row_count > 5001) {
                fclose($handle);
                redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_IMPORT_TOO_MANY);
            }
            //編碼偵測：UTF-8 直接使用，否則視為 Big5 轉換；去除 UTF-8 BOM
            $val = array_map(static function ($cell) {
                $cell = (string) ($cell ?? '');
                if (0 === strpos($cell, "\xEF\xBB\xBF")) {
                    $cell = substr($cell, 3);
                }
                if (!mb_check_encoding($cell, 'UTF-8')) {
                    $cell = mb_convert_encoding($cell, 'UTF-8', 'Big5');
                }
                return $cell;
            }, $val);
            $preview_data[] = $val;
        }
        fclose($handle);
        self::assign_preview($preview_data, $type);
        Tad_signup_actions::assign_token();
    }

    //批次匯入（CSV／Excel 共用）：驗結構／列數／選項，交易寫入，錄取依名額判定
    public static function import_csv($action_id)
    {
        global $xoopsDB;
        Tad_signup_actions::require_post_token();
        $action = Tad_signup_actions::require_manage(Tad_signup_actions::get((int) $action_id));
        $action_id = (int) $action['id'];
        $uid = Tad_signup_actions::current_uid();

        $raw_rows = Request::getArray('tdc', [], 'POST');
        if (!is_array($raw_rows) || empty($raw_rows) || count($raw_rows) > 5000) {
            redirect_header($_SERVER['PHP_SELF'] . "?id={$action_id}", 3, _MD_TAD_SIGNUP_IMPORT_DATA_INVALID);
        }

        //先逐列驗證並過濾（欄位白名單＋選項值），全部通過才寫入
        $rows = [];
        foreach ($raw_rows as $raw_row) {
            if (!is_array($raw_row)) {
                redirect_header($_SERVER['PHP_SELF'] . "?id={$action_id}", 3, _MD_TAD_SIGNUP_IMPORT_DATA_INVALID);
            }
            //整列空白略過
            $joined = '';
            array_walk_recursive($raw_row, static function ($value) use (&$joined) {
                $joined .= trim((string) $value);
            });
            if ('' === $joined) {
                continue;
            }
            $rows[] = self::filter_tdc_input($action, $raw_row, $_SERVER['PHP_SELF'] . "?id={$action_id}");
        }
        if (empty($rows)) {
            redirect_header($_SERVER['PHP_SELF'] . "?id={$action_id}", 3, _MD_TAD_SIGNUP_IMPORT_DATA_INVALID);
        }

        $existing = self::count_by_action($action_id);
        $capacity = (int) $action['number'] + (int) $action['candidate'];
        if ($existing + count($rows) > $capacity) {
            redirect_header($_SERVER['PHP_SELF'] . "?id={$action_id}", 3, _MD_TAD_SIGNUP_IMPORT_TOO_MANY);
        }

        $TadDataCenter = new TadDataCenter('tad_signup');
        //交易寫入（InnoDB 前提；MyISAM 時交易不生效，但仍逐列驗證後才寫入）
        $xoopsDB->queryF('START TRANSACTION');
        try {
            $position = $existing;
            foreach ($rows as $tdc) {
                $position++;
                //錄取依名額判定：正式名額內錄取，候補名額內未錄取並標記候補
                $accept = $position <= (int) $action['number'] ? 1 : 0;
                $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_signup_data') . '` (`action_id`, `uid`, `signup_date`, `accept`) VALUES (?, ?, NOW(), ?)';
                Utility::query($sql, 'iii', [$action_id, $uid, $accept]);
                $id = $xoopsDB->getInsertId();

                $TadDataCenter->set_col('id', $id);
                $TadDataCenter->saveCustomData($tdc);

                if ($position > (int) $action['number']) {
                    $TadDataCenter->set_col('data_id', $id);
                    $TadDataCenter->saveCustomData(['tag' => [_MD_TAD_SIGNUP_CANDIDATE]]);
                }
            }
            $xoopsDB->queryF('COMMIT');
        } catch (\Throwable $e) {
            $xoopsDB->queryF('ROLLBACK');
            redirect_header($_SERVER['PHP_SELF'] . "?id={$action_id}", 3, _MD_TAD_SIGNUP_IMPORT_DATA_INVALID);
        }
    }

    //預覽 Excel（限活動擁有者或管理員，POST＋權杖＋檔案驗證；tad_base PhpSpreadsheet）
    public static function preview_excel($action_id)
    {
        global $xoopsTpl;
        Tad_signup_actions::require_post_token();
        $action = Tad_signup_actions::require_manage(Tad_signup_actions::get((int) $action_id));
        $xoopsTpl->assign('action', $action);

        list($head, $type, $options) = self::get_head($action, true, true);
        $xoopsTpl->assign('head', $head);
        $xoopsTpl->assign('type', $type);
        $xoopsTpl->assign('options', $options);

        $tmp_name = self::validate_import_file('excel', ['xlsx'], ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream']);
        $autoload = XOOPS_ROOT_PATH . '/modules/tad_base/vendor/autoload.php';
        if (!file_exists($autoload)) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_TAD_BASE_REQUIRED);
        }
        require_once $autoload;
        try {
            $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader('Xlsx');
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($tmp_name);
        } catch (\Throwable $e) {
            redirect_header($_SERVER['PHP_SELF'], 3, _MD_TAD_SIGNUP_IMPORT_FILE_INVALID);
        }
        $sheet = $spreadsheet->getSheet(0);
        $max_row = min((int) $sheet->getHighestRow(), 5001);
        $max_column = min(self::getIndex($sheet->getHighestColumn()), 100);

        $preview_data = [];
        for ($row = 1; $row <= $max_row; $row++) {
            for ($column = 0; $column <= $max_column; $column++) {
                $value = $sheet->getCell(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($column + 1) . $row)->getCalculatedValue();
                $preview_data[$row][$column] = is_scalar($value) ? (string) $value : '';
            }
        }
        self::assign_preview($preview_data, $type);
        Tad_signup_actions::assign_token();
    }

    //將文字轉為數字
    private static function getIndex($let)
    {
        for ($num = 0, $i = 0; $let != ''; $let = substr($let, 0, -1), $i++) {
            $num += (ord(substr($let, -1)) - 65) * pow(26, $i);
        }
        return $num;
    }

    //批次匯入 Excel（與 CSV 共用同一匯入流程）
    public static function import_excel($action_id)
    {
        self::import_csv($action_id);
    }

    //取得報名的標題欄
    public static function get_head($action, $return_type = false, $only_tdc = false)
    {
        $TadDataCenter = new TadDataCenter('tad_signup');
        $head = $TadDataCenter->getAllColItems($action['setup']);
        $type = $TadDataCenter->getAllColItems($action['setup'], 'type');
        $options = $TadDataCenter->getAllColItems($action['setup'], 'options');

        if (!$only_tdc) {
            $head[] = _MD_TAD_SIGNUP_ACCEPT;
            $head[] = _MD_TAD_SIGNUP_APPLY_DATE;
            $head[] = _MD_TAD_SIGNUP_IDENTITY;
        }

        if ($return_type) {
            return [$head, $type, $options];
        }
        return $head;
    }

    //進行pdf的匯出設定（限活動擁有者或管理員）
    public static function pdf_setup($action_id)
    {
        global $xoopsTpl;
        $action = Tad_signup_actions::require_manage(Tad_signup_actions::get((int) $action_id));
        $xoopsTpl->assign('action', $action);
        Tad_signup_actions::assign_token();

        $TadDataCenter = new TadDataCenter('tad_signup');
        $TadDataCenter->set_col('pdf_setup_id', (int) $action_id);
        $pdf_setup_col = (string) ($TadDataCenter->getData('pdf_setup_col', 0) ?? '');
        $to_arr = '' === $pdf_setup_col ? [] : explode(',', $pdf_setup_col);

        $head_arr = self::get_head($action);
        //僅保留仍存在的欄位，避免舊設定殘留
        $to_arr = array_values(array_intersect($to_arr, $head_arr));
        $from_arr = array_diff($head_arr, $to_arr);

        $tmt_box = Tmt::render('pdf_setup_col', $from_arr, $to_arr, [], true, false);
        $xoopsTpl->assign('tmt_box', $tmt_box);
    }

    //儲存pdf的匯出設定（限活動擁有者或管理員，POST＋權杖，欄位白名單）
    public static function pdf_setup_save($action_id, $pdf_setup_col = '')
    {
        Tad_signup_actions::require_post_token();
        $action = Tad_signup_actions::require_manage(Tad_signup_actions::get((int) $action_id));

        $head_arr = self::get_head($action);
        $cols = array_filter(array_map('trim', explode(',', (string) $pdf_setup_col)), static function ($col) use ($head_arr) {
            return in_array($col, $head_arr, true);
        });

        $TadDataCenter = new TadDataCenter('tad_signup');
        $TadDataCenter->set_col('pdf_setup_id', (int) $action_id);
        $TadDataCenter->saveCustomData(['pdf_setup_col' => [implode(',', $cols)]]);
    }
}
