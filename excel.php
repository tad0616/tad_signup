<?php
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Xmf\Request;
use XoopsModules\Tad_signup\Tad_signup_actions;
use XoopsModules\Tad_signup\Tad_signup_data;
/*-----------引入檔案區--------------*/
require_once __DIR__ . '/header.php';

$id = Request::getInt('id');
$type = Request::getString('type');

//匯出含報名個資，限活動擁有者或模組管理員
$action = Tad_signup_actions::require_manage(Tad_signup_actions::get($id));

// Excel 匯出改用 tad_base 的 phpoffice/phpspreadsheet，不再使用 tadtools 的 PHPExcel
$autoload = XOOPS_ROOT_PATH . '/modules/tad_base/vendor/autoload.php';
if (!file_exists($autoload)) {
    redirect_header('index.php?id=' . (int) $action['id'], 3, _MD_TAD_SIGNUP_TAD_BASE_REQUIRED);
}
require_once $autoload;
$spreadsheet = new Spreadsheet();
//----------內容-----------//
//設定預設工作表中一個儲存格的外觀
$head_style = [
    'font' => [
        'bold' => true,
        'color' => ['argb' => 'FF000000'],
        'name' => 'PMingLiU',
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER,
    ],
    'fill' => [
        'fillType' => Fill::FILL_SOLID,
        'startColor' => ['argb' => 'FFCFCFCF'],
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => 'FF000000'],
        ],
    ],
];

$content_style = [
    'font' => [
        'bold' => false,
        'color' => ['argb' => 'FF000000'],
        'name' => 'PMingLiU',
    ],
    'alignment' => [
        'horizontal' => Alignment::HORIZONTAL_CENTER,
        'vertical' => Alignment::VERTICAL_CENTER,
    ],
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => 'FF000000'],
        ],
    ],
];

$title = $action['title'] . _MD_TAD_SIGNUP_APPLY_LIST;
$spreadsheet->setActiveSheetIndex(0); //設定預設顯示的工作表
$sheet = $spreadsheet->getActiveSheet(); //指定預設工作表為 $sheet
//工作表名稱不得含 []:*?/\ 且最長 31 字
$sheet_title = mb_substr(str_replace(['[', ']', ':', '*', '?', '/', '\\'], '_', $title), 0, 31, 'UTF-8');
$sheet->setTitle('' !== $sheet_title ? $sheet_title : 'Sheet1'); //設定標題

$widths = [];
// 抓出標題資料
$head = Tad_signup_data::get_head($action);
$row = 1;
foreach ($head as $column => $value) {
    //一律以字串寫入，避免使用者資料被當成公式執行
    $cell = Coordinate::stringFromColumnIndex($column + 1) . $row;
    $sheet->setCellValueExplicit($cell, (string) $value, DataType::TYPE_STRING);
    $sheet->getStyle($cell)->applyFromArray($head_style);
    $widths[$column] = max($widths[$column] ?? 0, mb_strwidth((string) $value, 'UTF-8') + 2);
}

// 抓出內容部份
if ($type == 'signup') {
    $signup = Tad_signup_data::get_all($action['id']);
    foreach ($signup as $signup_data) {
        $iteam = [];
        foreach ($signup_data['tdc'] as $user_data) {
            $iteam[] = implode('|', array_map(static function ($value) {
                return is_scalar($value) ? (string) $value : '';
            }, (array) $user_data));
        }

        if ($signup_data['accept'] === '1') {
            $iteam[] = _MD_TAD_SIGNUP_ACCEPT;
        } elseif ($signup_data['accept'] === '0') {
            $iteam[] = _MD_TAD_SIGNUP_NOT_ACCEPT;
        } else {
            $iteam[] = _MD_TAD_SIGNUP_ACCEPT_NOT_YET;
        }
        $iteam[] = $signup_data['signup_date'];
        $iteam[] = $signup_data['tag'];

        $row++;
        foreach ($iteam as $column => $value) {
            $cell = Coordinate::stringFromColumnIndex($column + 1) . $row;
            $sheet->setCellValueExplicit($cell, (string) $value, DataType::TYPE_STRING);
            $sheet->getStyle($cell)->applyFromArray($content_style);
            $widths[$column] = max($widths[$column] ?? 0, mb_strwidth((string) $value, 'UTF-8') + 2);
        }
    }
}

foreach ($widths as $column => $width) {
    $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($column + 1))->setWidth(min($width, 50));
}

$download_name = str_replace(['/', '\\', '"', "\r", "\n", "\0"], '_', $title) . '.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="tad_signup_' . (int) $action['id'] . '.xlsx"; filename*=UTF-8\'\'' . rawurlencode($download_name));
header('Cache-Control: private, max-age=0, must-revalidate');
header('X-Content-Type-Options: nosniff');
$objWriter = IOFactory::createWriter($spreadsheet, 'Xlsx');
$objWriter->setPreCalculateFormulas(false);

// 避免excel下載錯誤訊息
while (ob_get_level() > 0) {
    ob_end_clean();
}
$objWriter->save('php://output');
exit;
