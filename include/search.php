<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Tadtools\Utility;

if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}

//搜尋程式（綁定參數、andor 允許清單、停用活動不可搜、LIKE 萬用字元跳脫）
function tad_signup_search($queryarray, $andor, $limit, $offset, $userid)
{
    global $xoopsDB;

    $andor = ('OR' === strtoupper((string) $andor)) ? 'OR' : 'AND';
    $limit = max(0, (int) $limit);
    $offset = max(0, (int) $offset);
    $userid = (int) $userid;

    $sql = 'SELECT `id`, `title`, `action_date`, `uid` FROM `' . $xoopsDB->prefix('tad_signup_actions') . "` WHERE `enable` = '1'";
    $types = '';
    $params = [];
    if ($userid > 0) {
        $sql .= ' AND `uid` = ?';
        $types .= 'i';
        $params[] = $userid;
    }
    $keywords = [];
    if (is_array($queryarray)) {
        foreach ($queryarray as $keyword) {
            $keyword = trim((string) $keyword);
            if ('' !== $keyword) {
                $keywords[] = $keyword;
            }
        }
    }
    if (!empty($keywords)) {
        $conditions = [];
        foreach ($keywords as $keyword) {
            //跳脫 LIKE 萬用字元，配合 ESCAPE 使用
            $pattern = '%' . addcslashes($keyword, '\\%_') . '%';
            $conditions[] = "(`title` LIKE ? ESCAPE '\\\\' OR `detail` LIKE ? ESCAPE '\\\\')";
            $types .= 'ss';
            $params[] = $pattern;
            $params[] = $pattern;
        }
        $sql .= ' AND (' . implode(" {$andor} ", $conditions) . ')';
    }
    $sql .= " ORDER BY `action_date` DESC LIMIT {$offset}, {$limit}";

    $result = Utility::query($sql, $types, $params);
    $ret = [];
    while ($myrow = $xoopsDB->fetchArray($result)) {
        $ret[] = [
            'image' => 'images/signup.png',
            'link' => 'index.php?id=' . (int) $myrow['id'],
            'title' => $myrow['title'],
            'time' => strtotime((string) $myrow['action_date']),
            'uid' => (int) $myrow['uid'],
        ];
    }
    return $ret;
}
