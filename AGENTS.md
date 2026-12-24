# tad_signup 開發指引

## 模組概述

- 版本：2.2（尚未釋出，上一版 2.1 於 2026-12-16 釋出）；repo：tad0616/tad_signup。部署站與同步方式尚未確認，未經使用者同意不推送、不部署。
- 用途：活動報名模組。開設活動（`tad_signup_actions`，含名額、候補、報名表單欄位設定 `setup`、附檔）→ 使用者報名（`tad_signup_data`＋TadDataCenter 自訂欄位值）→ 錄取審核、通知信、名單匯出（CSV／Excel／PDF／Word／ODT／HTML）與批次匯入（CSV／Excel 預覽後匯入）。
- 身分與權限（2026-12-16 全部 A 定案後）：活動管理/匯入/匯出限活動擁有者或模組管理員，報名限本人或活動擁有者/管理員，狀態變更改 POST＋權杖，權限 session 依目前登入者重算。`$_SESSION['can_add']` 為「可開設活動」權限（`admin/power.php` 群組權限 item 1，`interface.php` 以 `Utility::power_chk('tad_signup', '1', ...)` 判定並快取於 session）；`$_SESSION['tad_signup_adm']` 為模組管理員（`interface.php` 判定，`admin/header.php`／`admin/main.php` 進入後台時設為 true）。活動擁有者為 `tad_signup_actions.uid`，報名擁有者為 `tad_signup_data.uid`。匯出與匯入含報名者個資，權限務必在伺服器端驗證資料歸屬。
- 重要入口與目錄：
  - 前台：`index.php`（活動列表／詳情、活動與報名 CRUD、錄取、複製、CSV／Excel 匯入預覽與匯入、簽到表欄位設定 op 分派）、`my_signup.php`（我的報名紀錄）、`html.php`（產生靜態活動頁至 uploads）、`eguide_code.php`／`eguide_editor.php`（表單欄位設定說明與編輯器彈窗）。
  - 匯出：`csv.php`、`excel.php`（tad_base PhpSpreadsheet）、`pdf.php`、`pdf_signup.php`／`word_signup.php`／`odt_signup.php`（簽到表）、`word.php`（以根目錄 `signup.docx` 為範本）。
  - API：`app_api.php`＋`class/Tad_signup_api.php`（tadtools SimpleRest，token 驗證；活動列表與報名資料）。
  - 共用：`header.php`、`interface.php`（權限 session 與工具列選單）、`class/Tad_signup_actions.php`、`class/Tad_signup_data.php`（含寄信、匯入、統計）、`preloads/`（PSR-4 autoloader）、`blocks/`（可報名活動一覽、活動報名焦點）。
  - 後台：`admin/main.php`（活動管理）、`admin/power.php`（開設活動權限）、`admin/menu.php`、`admin/about.php`。
  - 樣板在 `templates/`（`tad_signup_index.tpl`／`tad_signup_admin.tpl` 以 `op_<now_op>.tpl` 動態 include）；樣式在 `css/module.css`、`css/admin.css`。
  - 資料：`sql/mysql.sql` 共 4 表（`tad_signup_actions`、`tad_signup_data`、`tad_signup_data_center`、`tad_signup_files_center`）。`include/onInstall.php`／`onUpdate.php`（建 uploads 目錄與權限群組、候補欄位檢查）、`include/search.php`（站內搜尋）。
  - 語系：`language/tchinese_utf8/` 與 `language/english/`（modinfo／main／admin／blocks，常數集合一致）。
  - 依賴：tadtools 4.1.3 以上（Utility、TadDataCenter、TadFiles、CkEditor、SweetAlert、BootstrapTable、FormValidator、My97DatePicker、TCPDF、PhpWord、SimpleRest）與 tad_base（PhpSpreadsheet，`modules/tad_base/vendor/autoload.php`；Excel 匯入匯出一律用 tad_base 的 phpoffice/phpspreadsheet，不用 tadtools 的 phpoffice/phpexcel）。

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔，模組位於網站 `modules/tad_signup/` 時）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 模組修補追蹤／稽核接手 | `MODULE-CHECK.md`（若存在，先讀問題清單與最近一筆紀錄） |
| 權限模型（can_add／tad_signup_adm／擁有者） | `interface.php`、`admin/power.php`、`index.php` op 分派 |
| 活動／報名流程 | `class/Tad_signup_actions.php`、`class/Tad_signup_data.php` |
| 表單欄位設定（setup） | `eguide_code.php`、`eguide_editor.php`、tadtools `TadDataCenter` |
| 匯入／匯出 | `csv.php`、`excel.php`、`pdf*.php`、`word*.php`、`odt_signup.php`、`class/Tad_signup_data.php`（preview／import） |
| API | `app_api.php`、`class/Tad_signup_api.php`、tadtools `SimpleRest` |
| 資料表與升級 | `sql/mysql.sql`、`xoops_version.php`、`include/onUpdate.php`、`class/Update.php` |

## 編碼慣例

- 同一程式碼須支援 XOOPS 2.5.x 與 2.7.x、PHP 8.3～8.5、Smarty 3／4／5；`xoops_version.php` 宣告 `min_php = 8.3`、`min_xoops = '2.5.11'`。
- 輸入用 `Xmf\Request`，不直接用 `$_GET`／`$_POST`／`$_REQUEST`；狀態變更操作只接受 POST 並驗證權杖（`Utility::xoops_security_check()` 或 `$GLOBALS['xoopsSecurity']->check()`），表單產生權杖，權杖放 POST body 不放 URL。刪除操作比照辦理（tadtools `SweetAlert` 設 `$SweetAlert->method = 'post'`，先確認實際版本簽章）。
- 輸出依情境跳脫：純文字用 `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` 或樣板 `|escape`；活動說明 `detail` 為富文字，儲存與顯示須經淨化（HTMLPurifier，2.5.x 無時用 `Xmf\FilterInput` 白名單），避免重複編碼。報名欄位值為純文字，一律跳脫。
- SQL 用 tadtools `Utility::query()` 綁定參數，數字用 `(int)` 轉型，表名用 `$xoopsDB->prefix()`，欄名／排序用固定允許清單；不以 `escape()` 串接處理 SQL。
- 權限判斷在伺服器端執行並驗資料歸屬（活動擁有者／模組管理員／報名本人），報名、匯入、刪除、錄取、匯出皆須先驗權限；隱藏按鈕不是權限控管。報名個資不得寄送到不相關信箱或寫入 log。
- Bootstrap 5 class only；表單以 Bootstrap 5 div 排版，不用 table 排版（資料列表 table 除外）；美化時圖片按鈕改文字按鈕、按鈕變體逐一明確定義（防白字淺底）、資料表小畫面橫向捲動、連結預設無底線而 hover／鍵盤 focus 恢復。樣板修改時一併清掉舊 Bootstrap 3／4 class，但不未經詢問整批重寫版面。
- **無障礙修正 API**：程式中凡有呼叫 `Wcag::amend()` 者，一律改用 `AccessibilityFixer::of()`；新增程式也不得再使用 `Wcag::amend()`。改寫時一併確認 `use` 匯入與命名空間正確，並核對參數與回傳值的用法與原呼叫相符。
- `class/`、`include/` 內不應直接存取的 PHP 檔開頭加 `defined('XOOPS_ROOT_PATH') || exit('Restricted access');`；回覆與程式註解用繁體中文（台灣用語），識別字用英文；UTF-8 無 BOM。

## 邊界

- 不修改 XOOPS 核心、`xoops_data/`、`uploads/`，不讀取或提交 `mainfile.php`、`.env` 與任何憑證；不直接改 tadtools／tad_base vendor，升級或移除須另行確認。
- 資料表結構變更須同步 `sql/mysql.sql`、`xoops_version.php` 版號與 onUpdate 的存在檢查式 `ALTER TABLE`（冪等、可重跑）；不擅自刪欄位或清資料。README changelog 依使用者格式維護（未釋出版本加在頂部；已釋出版本開新版號前先詢問）。
- `app_api.php` 的 token 介面可能有站外呼叫端，變更介面、回傳格式或驗證方式前先與使用者確認。

## 驗證

- 修改 PHP 後以 PHP 8.3 與 8.5 分別執行 `php -l`（本機無 PHP CLI 時在報告註明未執行）。
- 在 XOOPS 2.7.4 測試站實測：開設／編輯／複製／刪除活動、報名／修改／取消、錄取切換、CSV／Excel 匯入（合法／格式錯誤／超額）與各式匯出權限（擁有者／管理員／他人／未登入）、API token 有無；未實測項目在 `MODULE-CHECK.md` 明確標示，不得只憑 lint 宣稱通過。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若模組根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
