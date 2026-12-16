<?php
namespace XoopsModules\Tad_signup;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/**
 * 模組更新時的資料表遷移（冪等、可重跑）。
 *
 * 2.1 遷移（MC-010）：4 表 MyISAM／utf8 改 InnoDB／utf8mb4，
 * id／外鍵／uid 改 int unsigned、移除整數顯示寬度、補查詢索引。
 * 順序固定為「先改欄位型別、再轉 InnoDB、最後 CONVERT utf8mb4、最後加索引」，
 * 避免 MyISAM 索引長度上限（1000 bytes）在含 varchar 欄位的索引上先轉字元集而失敗。
 * utf8mb4 定序取站台資料庫預設（INFORMATION_SCHEMA.SCHEMATA.DEFAULT_COLLATION_NAME
 * 的 utf8mb4_*），與站台一致，不寫死 unicode_ci／general_ci；資料庫預設不是
 * utf8mb4 時才退回 utf8mb4_unicode_ci 並記錄。
 * 逐表逐欄以 INFORMATION_SCHEMA 檢查，已完成部分自動略過；單一步驟失敗只記錄
 * （error_log）並繼續後續步驟與其他表，不刪欄位、不清資料。
 * 小表優先（依 INFORMATION_SCHEMA.TABLES.TABLE_ROWS 估計列數排序），
 * 單次更新約 15 秒預算：超過預算時在開始下一張表前停下並記錄，
 * 管理員再執行一次模組更新即可續跑未完成部分（已完成部分會自動略過）。
 * 注意：單一 ALTER 本身無法中斷，大表轉換仍可能超過預算，執行前請先備份。
 */
class Update
{
    // 單次更新的時間預算（秒），超過後留待下次模組更新續跑
    private const TIME_BUDGET = 15;

    // 進行有無候補欄位檢查（回傳 true 表示尚無此欄位、需要新增）
    public static function chk_candidate()
    {
        global $xoopsDB;
        $sql = 'SELECT COUNT(*) AS `cnt` FROM INFORMATION_SCHEMA.COLUMNS'
            . ' WHERE TABLE_SCHEMA = DATABASE()'
            . ' AND TABLE_NAME = ' . $xoopsDB->quoteString($xoopsDB->prefix('tad_signup_actions'))
            . " AND COLUMN_NAME = 'candidate'";
        $result = $xoopsDB->query($sql);
        if (!$result) {
            // 查不到資訊時保守回傳 false，避免重複 ADD 欄位造成錯誤中斷更新
            error_log('[tad_signup] 候補欄位檢查失敗：' . $xoopsDB->error());
            return false;
        }
        $row = $xoopsDB->fetchArray($result);

        return empty($row['cnt']);
    }

    // 執行新增候補欄位（失敗只記錄，不中斷模組更新）
    public static function go_candidate()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE `' . $xoopsDB->prefix('tad_signup_actions') . '` ADD `candidate` tinyint unsigned NOT NULL';
        if (!$xoopsDB->queryF($sql)) {
            error_log('[tad_signup] 新增候補欄位失敗：' . $xoopsDB->error());
            return false;
        }

        return true;
    }

    /**
     * 2.1 資料表遷移：回傳訊息陣列（同時寫入 error_log）。
     * 任一步驟失敗都不中斷其他表；未完成部分可重跑模組更新續跑。
     */
    public static function migrate_2_1()
    {
        global $xoopsDB;
        $messages = [];
        $start = microtime(true);
        $collation = self::utf8mb4_collation($messages);
        $tables = self::table_definitions();

        // 小表優先：依估計列數由小到大排序；查不到的表記錄後略過
        $order = [];
        foreach (array_keys($tables) as $name) {
            $info = self::table_info($xoopsDB->prefix($name));
            if (null === $info) {
                self::log($messages, "資料表 {$name} 不存在或無法讀取資訊，略過遷移");
                continue;
            }
            $order[$name] = (int) ($info['TABLE_ROWS'] ?? 0);
        }
        asort($order);

        $processed = 0;
        foreach (array_keys($order) as $name) {
            if ($processed > 0 && (microtime(true) - $start) > self::TIME_BUDGET) {
                $remaining = implode('、', array_slice(array_keys($order), $processed));
                self::log($messages, "已超過單次更新時間預算（" . self::TIME_BUDGET . " 秒），其餘資料表（{$remaining}）留待再次執行模組更新時續跑");
                break;
            }
            self::migrate_table($name, $tables[$name], $collation, $messages);
            $processed++;
        }

        return $messages;
    }

    // 各表目標欄位型別與索引定義（欄位定義須含 NOT NULL／DEFAULT／COMMENT，避免 MODIFY 時遺失）
    private static function table_definitions()
    {
        return [
            'tad_signup_actions' => [
                'columns' => [
                    'id' => ['int unsigned', '`id` int unsigned NOT NULL AUTO_INCREMENT'],
                    'number' => ['smallint unsigned', '`number` smallint unsigned NOT NULL'],
                    'uid' => ['int unsigned', '`uid` int unsigned NOT NULL'],
                    'candidate' => ['tinyint unsigned', '`candidate` tinyint unsigned NOT NULL'],
                ],
                'indexes' => [
                    // 擁有者活動查詢（uid）＋啟用與截止日篩選
                    'idx_uid_enable_end_date' => 'KEY `idx_uid_enable_end_date` (`uid`, `enable`, `end_date`)',
                    // 活動列表 get_all：enable='1' AND end_date >= now() ORDER BY enable, action_date
                    'idx_enable_end_date_action_date' => 'KEY `idx_enable_end_date_action_date` (`enable`, `end_date`, `action_date`)',
                ],
            ],
            'tad_signup_data' => [
                'columns' => [
                    'id' => ['int unsigned', '`id` int unsigned NOT NULL AUTO_INCREMENT'],
                    'action_id' => ['int unsigned', '`action_id` int unsigned NOT NULL'],
                    'uid' => ['int unsigned', '`uid` int unsigned NOT NULL'],
                ],
                'indexes' => [
                    // 我的報名 get_all：uid = ? AND accept = '1' ORDER BY signup_date
                    'idx_uid_accept_signup_date' => 'KEY `idx_uid_accept_signup_date` (`uid`, `accept`, `signup_date`)',
                ],
                // 重複報名最後防線，另以條件式邏輯處理（見 add_action_uid_index）
                'action_uid_index' => true,
            ],
            'tad_signup_data_center' => [
                'columns' => [
                    'mid' => ['int unsigned', "`mid` int unsigned NOT NULL AUTO_INCREMENT COMMENT '模組編號'"],
                    'col_sn' => ['int unsigned', "`col_sn` int unsigned NOT NULL DEFAULT 0 COMMENT '欄位編號'"],
                    'data_sort' => ['int unsigned', "`data_sort` int unsigned NOT NULL DEFAULT 0 COMMENT '排序'"],
                    'sort' => ['int unsigned', "`sort` int unsigned DEFAULT NULL COMMENT '顯示順序'"],
                ],
                'indexes' => [
                    // TadDataCenter 以 set_col(col_name, col_sn) 查詢（如 id／data_id／pdf_setup_id）
                    'idx_col_name_col_sn' => 'KEY `idx_col_name_col_sn` (`col_name`, `col_sn`)',
                ],
            ],
            'tad_signup_files_center' => [
                'columns' => [
                    'files_sn' => ['int unsigned', "`files_sn` int unsigned NOT NULL AUTO_INCREMENT COMMENT '檔案流水號'"],
                    'col_sn' => ['int unsigned', "`col_sn` int unsigned NOT NULL DEFAULT 0 COMMENT '欄位編號'"],
                    'sort' => ['int unsigned', "`sort` int unsigned NOT NULL DEFAULT 0 COMMENT '排序'"],
                    'file_size' => ['int unsigned', "`file_size` int unsigned NOT NULL DEFAULT 0 COMMENT '檔案大小'"],
                    'counter' => ['int unsigned', "`counter` int unsigned NOT NULL DEFAULT 0 COMMENT '下載人次'"],
                    'uid' => ['int unsigned', "`uid` int unsigned NOT NULL DEFAULT 0 COMMENT '上傳者'"],
                ],
                'indexes' => [
                    // TadUpFiles 以 set_col('action_id', id) 查詢並依 sort 排序
                    'idx_col_name_col_sn_sort' => 'KEY `idx_col_name_col_sn_sort` (`col_name`, `col_sn`, `sort`)',
                ],
            ],
        ];
    }

    // 單表遷移：型別 → InnoDB → utf8mb4 → 索引，每步失敗只記錄並繼續
    private static function migrate_table($name, $definition, $collation, array &$messages)
    {
        global $xoopsDB;
        $table = $xoopsDB->prefix($name);

        // 1. 欄位型別（逐欄檢查 COLUMN_TYPE；含顯示寬度如 smallint(5) unsigned 亦視為待改）
        foreach ($definition['columns'] as $column => [$type, $column_definition]) {
            $current = self::column_type($table, $column);
            if (null === $current) {
                self::log($messages, "{$name}.{$column} 欄位不存在，略過型別調整");
                continue;
            }
            if (strtolower(trim($current)) === $type) {
                continue;
            }
            self::alter($messages, $name, "MODIFY COLUMN {$column_definition}", "欄位 {$column} 型別 {$current} 改 {$type}");
        }

        // 2. 引擎改 InnoDB
        $info = self::table_info($table);
        if (null !== $info && 'innodb' !== strtolower((string) ($info['ENGINE'] ?? ''))) {
            self::alter($messages, $name, 'ENGINE=InnoDB', '引擎改 InnoDB');
        }

        // 3. 字元集轉 utf8mb4（表定序或任一字串欄位不是 utf8mb4 時才轉）
        $info = self::table_info($table);
        $table_collation = strtolower((string) ($info['TABLE_COLLATION'] ?? ''));
        if (0 !== strpos($table_collation, 'utf8mb4') || self::has_non_utf8mb4_column($table)) {
            self::alter($messages, $name, "CONVERT TO CHARACTER SET utf8mb4 COLLATE {$collation}", "字元集轉 utf8mb4（定序 {$collation}）");
        }

        // 4. 查詢索引（已存在則略過）
        foreach ($definition['indexes'] as $index => $index_definition) {
            if (!self::index_exists($table, $index)) {
                self::alter($messages, $name, "ADD {$index_definition}", "新增索引 {$index}");
            }
        }
        if (!empty($definition['action_uid_index'])) {
            self::add_action_uid_index($name, $table, $messages);
        }
    }

    /**
     * 報名表 (action_id, uid) 一般索引。
     * 不用唯一索引：批次匯入以匯入者 uid 寫入每一列，唯一鍵會使第二列起匯入失敗；
     * 重複報名改由應用層檢查擋下（MC-003）。
     */
    private static function add_action_uid_index($name, $table, array &$messages)
    {
        if (self::index_exists($table, 'idx_action_uid') || self::index_exists($table, 'uq_action_uid')) {
            return;
        }
        self::alter($messages, $name, 'ADD KEY `idx_action_uid` (`action_id`, `uid`)', '新增索引 idx_action_uid');
    }

    // 執行單一 ALTER；失敗記錄後回傳 false，不中斷後續步驟
    private static function alter(array &$messages, $name, $clause, $description)
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE `' . $xoopsDB->prefix($name) . '` ' . $clause;
        if (!$xoopsDB->queryF($sql)) {
            self::log($messages, "{$name} {$description}失敗：" . $xoopsDB->error());
            return false;
        }
        self::log($messages, "{$name} {$description}完成");

        return true;
    }

    // 站台資料庫預設 utf8mb4 定序；預設不是 utf8mb4 時退回 utf8mb4_unicode_ci 並記錄
    private static function utf8mb4_collation(array &$messages)
    {
        global $xoopsDB;
        $sql = 'SELECT DEFAULT_COLLATION_NAME AS `collation` FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = DATABASE()';
        $result = $xoopsDB->query($sql);
        $row = $result ? $xoopsDB->fetchArray($result) : null;
        $collation = strtolower((string) ($row['collation'] ?? ''));
        if (preg_match('/^utf8mb4_[a-z0-9_]+$/', $collation)) {
            return $collation;
        }
        self::log($messages, '站台資料庫預設定序不是 utf8mb4，遷移改用 utf8mb4_unicode_ci');

        return 'utf8mb4_unicode_ci';
    }

    private static function table_info($table)
    {
        global $xoopsDB;
        $sql = 'SELECT ENGINE, TABLE_COLLATION, TABLE_ROWS FROM INFORMATION_SCHEMA.TABLES'
            . ' WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ' . $xoopsDB->quoteString($table);
        $result = $xoopsDB->query($sql);
        if (!$result) {
            return null;
        }
        $row = $xoopsDB->fetchArray($result);

        return $row ?: null;
    }

    private static function column_type($table, $column)
    {
        global $xoopsDB;
        $sql = 'SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS'
            . ' WHERE TABLE_SCHEMA = DATABASE()'
            . ' AND TABLE_NAME = ' . $xoopsDB->quoteString($table)
            . ' AND COLUMN_NAME = ' . $xoopsDB->quoteString($column);
        $result = $xoopsDB->query($sql);
        if (!$result) {
            return null;
        }
        $row = $xoopsDB->fetchArray($result);

        return $row ? (string) $row['COLUMN_TYPE'] : null;
    }

    private static function has_non_utf8mb4_column($table)
    {
        global $xoopsDB;
        $sql = 'SELECT COUNT(*) AS `cnt` FROM INFORMATION_SCHEMA.COLUMNS'
            . ' WHERE TABLE_SCHEMA = DATABASE()'
            . ' AND TABLE_NAME = ' . $xoopsDB->quoteString($table)
            . " AND CHARACTER_SET_NAME IS NOT NULL AND CHARACTER_SET_NAME <> 'utf8mb4'";
        $result = $xoopsDB->query($sql);
        if (!$result) {
            return false;
        }
        $row = $xoopsDB->fetchArray($result);

        return !empty($row['cnt']);
    }

    private static function index_exists($table, $index)
    {
        global $xoopsDB;
        $sql = 'SELECT COUNT(*) AS `cnt` FROM INFORMATION_SCHEMA.STATISTICS'
            . ' WHERE TABLE_SCHEMA = DATABASE()'
            . ' AND TABLE_NAME = ' . $xoopsDB->quoteString($table)
            . ' AND INDEX_NAME = ' . $xoopsDB->quoteString($index);
        $result = $xoopsDB->query($sql);
        if (!$result) {
            return false;
        }
        $row = $xoopsDB->fetchArray($result);

        return !empty($row['cnt']);
    }

    private static function log(array &$messages, $message)
    {
        $messages[] = $message;
        error_log('[tad_signup] ' . $message);
    }
}
