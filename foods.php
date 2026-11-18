<?php
// قائمة الأطعمة لحاسبة الكربوهيدرات (لا تحتاج تسجيل دخول)
require_once 'api_common.php';

$rows = $pdo->query("SELECT id, name, carbs, sugar_level FROM foods WHERE is_active = 1 ORDER BY id")->fetchAll();
foreach ($rows as &$r) { $r['id'] = (int)$r['id']; $r['carbs'] = (float)$r['carbs']; }
json_out(["success" => true, "foods" => $rows]);
