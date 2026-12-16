<?php
use Xmf\Request;
use XoopsModules\Tad_signup\Tad_signup_actions;
use XoopsModules\Tad_signup\Tad_signup_data;

require_once __DIR__ . '/header.php';

//匯出含報名個資，限活動擁有者或模組管理員
$id = Request::getInt('id');
$type = Request::getString('type');
$action = Tad_signup_actions::require_manage(Tad_signup_actions::get($id));

//公式注入防護：以 = + - @ 或 tab/CR 開頭的儲存格加上單引號前綴
$csv_cell = static function ($value) {
    $value = (string) ($value ?? '');
    if ('' !== $value && preg_match('/^[=+\-@\t\r]/', $value)) {
        $value = "'" . $value;
    }
    return $value;
};

$rows = [];
$rows[] = array_map($csv_cell, Tad_signup_data::get_head($action));

if ('signup' === $type) {
    $signup = Tad_signup_data::get_all($action['id']);
    foreach ($signup as $signup_data) {
        $item = [];
        foreach ((array) $signup_data['tdc'] as $user_data) {
            $values = array_map(static function ($value) {
                return is_scalar($value) ? (string) $value : '';
            }, (array) $user_data);
            $item[] = $csv_cell(implode('|', $values));
        }
        if ('1' === (string) $signup_data['accept']) {
            $item[] = _MD_TAD_SIGNUP_ACCEPT;
        } elseif ('0' === (string) $signup_data['accept']) {
            $item[] = _MD_TAD_SIGNUP_NOT_ACCEPT;
        } else {
            $item[] = _MD_TAD_SIGNUP_ACCEPT_NOT_YET;
        }
        $item[] = (string) $signup_data['signup_date'];
        $item[] = $csv_cell($signup_data['tag'] ?? '');
        $rows[] = $item;
    }
}

//以 fputcsv 正確處理引號與逗號
$stream = fopen('php://temp', 'r+');
foreach ($rows as $row) {
    fputcsv($stream, $row);
}
rewind($stream);
$content = stream_get_contents($stream);
fclose($stream);
$content = mb_convert_encoding((string) $content, 'Big5', 'UTF-8');

$filename = Tad_signup_actions::safe_filename($action['title'] . _MD_TAD_SIGNUP_APPLY_LIST) . '.csv';
header('Content-Type: text/csv; charset=Big5');
header('Content-Disposition: attachment; filename="tad_signup_' . (int) $action['id'] . '.csv"; filename*=UTF-8\'\'' . rawurlencode($filename));
header('X-Content-Type-Options: nosniff');
echo $content;
exit;
