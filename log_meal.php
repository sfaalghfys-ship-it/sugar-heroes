<?php
// تسجيل وجبة من حاسبة الكربوهيدرات
require_once 'api_common.php';
require_post();
$userId = require_user();

// الأصناف تصل كـ JSON: [{food_id, name, qty, carbs}, ...]
$items = json_decode($_POST['items'] ?? '[]', true);
if (!is_array($items) || count($items) === 0) {
    json_out(["success" => false, "message" => "الوجبة فارغة"], 422);
}

// نعيد حساب الكارب من جدول الأطعمة بدل الاعتماد على الرقم القادم من المتصفح
$foodStmt = $pdo->prepare("SELECT id, name, carbs FROM foods WHERE id = ?");
$clean = [];
$total = 0;
foreach ($items as $it) {
    $qty = max(1, min(50, (int)($it['qty'] ?? 1)));
    $foodStmt->execute([(int)($it['food_id'] ?? 0)]);
    $food = $foodStmt->fetch();
    if (!$food) {
        json_out(["success" => false, "message" => "صنف غير معروف في الوجبة"], 422);
    }
    $carbs = (float)$food['carbs'] * $qty;
    $total += $carbs;
    $clean[] = [$food['id'], $food['name'], $qty, $carbs];
}

// نفس حدود الحاسبة: حتى 60 طبيعي، حتى 110 معتدل، وأكثر مرتفع
$level = $total <= 60 ? 'normal' : ($total <= 110 ? 'moderate' : 'high');

$pdo->beginTransaction();
try {
    $pdo->prepare("INSERT INTO meals (user_id, total_carbs, items_count, level) VALUES (?, ?, ?, ?)")
        ->execute([$userId, $total, count($clean), $level]);
    $mealId = (int)$pdo->lastInsertId();

    $ins = $pdo->prepare("INSERT INTO meal_items (meal_id, food_id, food_name, quantity, carbs) VALUES (?, ?, ?, ?, ?)");
    foreach ($clean as $c) {
        $ins->execute([$mealId, $c[0], $c[1], $c[2], $c[3]]);
    }
    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    json_out(["success" => false, "message" => "تعذّر حفظ الوجبة"], 500);
}

json_out(["success" => true, "meal_id" => $mealId, "total_carbs" => $total, "level" => $level]);
