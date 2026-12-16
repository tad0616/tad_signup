-- 活動報名模組資料表（2.1）
-- 引擎 InnoDB，字元集 utf8mb4；不寫死 COLLATE，採站台資料庫預設 utf8mb4 定序，與站台其他資料表一致
-- id 與外鍵、uid 一律 int unsigned，整數欄位不寫顯示寬度

CREATE TABLE `tad_signup_actions` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `detail` text NOT NULL,
  `action_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `number` smallint unsigned NOT NULL,
  `setup` text NOT NULL,
  `uid` int unsigned NOT NULL,
  `enable` enum('1','0') NOT NULL,
  `candidate` tinyint unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_uid_enable_end_date` (`uid`, `enable`, `end_date`),
  KEY `idx_enable_end_date_action_date` (`enable`, `end_date`, `action_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tad_signup_data` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `action_id` int unsigned NOT NULL,
  `uid` int unsigned NOT NULL,
  `signup_date` datetime NOT NULL,
  `accept` enum('1','0') DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_action_uid` (`action_id`, `uid`),
  KEY `idx_uid_accept_signup_date` (`uid`, `accept`, `signup_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tad_signup_data_center` (
  `mid` int unsigned NOT NULL AUTO_INCREMENT COMMENT '模組編號',
  `col_name` varchar(100) NOT NULL DEFAULT '' COMMENT '欄位名稱',
  `col_sn` int unsigned NOT NULL DEFAULT 0 COMMENT '欄位編號',
  `data_name` varchar(100) NOT NULL DEFAULT '' COMMENT '資料名稱',
  `data_value` text NOT NULL COMMENT '儲存值',
  `data_sort` int unsigned NOT NULL DEFAULT 0 COMMENT '排序',
  `col_id` varchar(100) NOT NULL COMMENT '辨識字串',
  `sort` int unsigned DEFAULT NULL COMMENT '顯示順序',
  `update_time` datetime NOT NULL COMMENT '更新時間',
  PRIMARY KEY (`mid`,`col_name`,`col_sn`,`data_name`,`data_sort`),
  KEY `idx_col_name_col_sn` (`col_name`, `col_sn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tad_signup_files_center` (
  `files_sn` int unsigned NOT NULL AUTO_INCREMENT COMMENT '檔案流水號',
  `col_name` varchar(255) NOT NULL DEFAULT '' COMMENT '欄位名稱',
  `col_sn` int unsigned NOT NULL DEFAULT 0 COMMENT '欄位編號',
  `sort` int unsigned NOT NULL DEFAULT 0 COMMENT '排序',
  `kind` enum('img','file') NOT NULL DEFAULT 'img' COMMENT '檔案種類',
  `file_name` varchar(255) NOT NULL DEFAULT '' COMMENT '檔案名稱',
  `file_type` varchar(255) NOT NULL DEFAULT '' COMMENT '檔案類型',
  `file_size` int unsigned NOT NULL DEFAULT 0 COMMENT '檔案大小',
  `description` text NOT NULL COMMENT '檔案說明',
  `counter` int unsigned NOT NULL DEFAULT 0 COMMENT '下載人次',
  `original_filename` varchar(255) NOT NULL DEFAULT '' COMMENT '檔案名稱',
  `hash_filename` varchar(255) NOT NULL DEFAULT '' COMMENT '加密檔案名稱',
  `sub_dir` varchar(255) NOT NULL DEFAULT '' COMMENT '檔案子路徑',
  `upload_date` datetime NOT NULL COMMENT '上傳時間',
  `uid` int unsigned NOT NULL DEFAULT 0 COMMENT '上傳者',
  `tag` varchar(255) NOT NULL DEFAULT '' COMMENT '註記',
  PRIMARY KEY (`files_sn`),
  KEY `idx_col_name_col_sn_sort` (`col_name`, `col_sn`, `sort`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
