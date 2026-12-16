<?php
namespace XoopsModules\Tad_signup;

use XoopsModules\Tadtools\SimpleRest;
use XoopsModules\Tad_signup\Tad_signup_actions;
use XoopsModules\Tad_signup\Tad_signup_data;

require dirname(dirname(dirname(__DIR__))) . '/mainfile.php';

class Tad_signup_api extends SimpleRest
{
    public $uid = 0;
    public $user = [];
    public $groups = [];
    private $token = '';

    public function __construct($token = '')
    {
        //token 介面維持相容（GET token 不改傳輸方式），但回傳欄位改白名單
        $this->token = (string) $token;
        $_SESSION['api_mode'] = true;
        $_SESSION['tad_signup_adm'] = false;
        $_SESSION['can_add'] = false;

        if ('' !== $this->token) {
            $result = $this->getXoopsUser($this->token);
            if (is_array($result) && !empty($result['uid'])) {
                $this->uid = (int) $result['uid'];
                $this->groups = array_map('intval', (array) ($result['groups'] ?? []));
                $user_vars = (array) ($result['user'] ?? []);
                //僅保留必要欄位，不回傳 email 等全部 user vars
                $this->user = [
                    'uid' => $this->uid,
                    'uname' => (string) ($user_vars['uname'] ?? ''),
                    'name' => (string) ($user_vars['name'] ?? ''),
                ];
                $this->user['tad_signup_adm'] = $_SESSION['tad_signup_adm'] = (bool) $this->isAdmin('tad_signup');
                $_SESSION['can_add'] = $this->user['can_add'] = (bool) $this->powerChk('tad_signup', '1');
                $_SESSION['tad_signup_perm_uid'] = $this->uid;
            }
        }
    }

    //不反射 Origin、不允許 credentials（覆寫 SimpleRest 的 CORS 行為，不改 tadtools）
    public function setHttpHeaders($statusCode)
    {
        if ('OPTIONS' === strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? ''))) {
            header('Allow: GET, POST, OPTIONS');
            exit(0);
        }
        header('HTTP/1.1 ' . (int) $statusCode . ' ' . $this->getHttpStatusMessage($statusCode));
        header('Content-Type: application/json; charset=utf-8');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
    }

    //傳回目前使用者資訊（白名單欄位）
    public function user()
    {
        $data = ['uid' => (int) $this->uid, 'groups' => $this->groups, 'user' => $this->user];
        return $this->encodeJson($data);
    }

    //轉成 json
    private function encodeJson($responseData)
    {
        if (empty($responseData)) {
            $statusCode = 404;
            $responseData = ['error' => _TAD_EMPTY];
        } else {
            $statusCode = 200;
        }
        $this->setHttpHeaders($statusCode);
        return json_encode($responseData, 256);
    }

    //取得所有活動（僅必要欄位，不公開 detail／setup 全文）
    public function tad_signup_actions_index($only_enable = true)
    {
        $actions = [];
        foreach (Tad_signup_actions::get_all($only_enable) as $action) {
            $actions[] = [
                'id' => (int) $action['id'],
                //get_all 的 title 已 HTML 跳脫，API 回傳還原為純文字
                'title' => (string) $action['title'],
                'action_date' => (string) $action['action_date'],
                'end_date' => (string) $action['end_date'],
                'number' => (int) $action['number'],
                'candidate' => (int) $action['candidate'],
                'enable' => (int) $action['enable'],
                'uid' => (int) $action['uid'],
                'signup_count' => (int) ($action['signup_count'] ?? 0),
            ];
        }
        return $this->encodeJson($actions);
    }

    //取得活動所有報名資料（限活動擁有者或模組管理員，白名單欄位）
    public function tad_signup_data_index($action_id)
    {
        $action = Tad_signup_actions::get((int) $action_id);
        $allowed = !empty($action) && (!empty($this->user['tad_signup_adm']) || ($this->uid > 0 && (int) $action['uid'] === $this->uid));
        if (!$allowed) {
            return $this->encodeJson([]);
        }
        $data = [];
        foreach (Tad_signup_data::get_all((int) $action_id) as $row) {
            $data[] = [
                'id' => (int) $row['id'],
                'action_id' => (int) $row['action_id'],
                'uid' => (int) $row['uid'],
                'signup_date' => (string) $row['signup_date'],
                'accept' => null === $row['accept'] ? null : (int) $row['accept'],
                'tdc' => $row['tdc'],
                'tag' => $row['tag'],
            ];
        }
        return $this->encodeJson($data);
    }
}
