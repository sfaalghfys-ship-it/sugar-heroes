<?php
// آخر الوجبات المسجّلة + مجموع كارب اليوم (للحاسبة وصفحة الأم)
require_once 'api_common.php';
$userId = require_user();

$meals = $pdo->prepare(
    "SELECT m.id, m.total_carbs, m.items_count, m.level, m.created_at,
            GROUP_CONCAT(CONCAT(i.food_name, IF(i.quantity > 1, CONCAT(' × ', i.quantity), '')) SEPARATOR '، ') AS items
     FROM meals m
     LEFT JOIN meal_items i ON i.meal_id = m.id
     WHERE m.user_id = ?
     GROUP BY m.id
     ORDER BY m.created_at DESC, m.id DESC
     LIMIT 5"
);
$meals->execute([$userId]);
$list = $meals->fetchAll();
foreach ($list as &$m) { $m['total_carbs'] = (float)$m['total_carbs']; $m['items_count'] = (int)$m['items_count']; }

$today = $pdo->prepare("SELECT COALESCE(SUM(total_carbs),0) AS total, COUNT(*) AS cnt FROM meals WHERE user_id = ? AND DATE(created_at) = CURDATE()");
$today->execute([$userId]);
$t = $today->fetch();

json_out([
    "success" => true,
    "today_total" => (float)$t['total'],
    "today_meals" => (int)$t['cnt'],
    "meals" => $list
]);
