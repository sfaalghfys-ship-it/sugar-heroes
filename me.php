<?php
// بيانات المستخدم الحالي: اسم الطفل (اللي كتبه ولي الأمر عند التسجيل) وجنس الشخصية
require_once 'api_common.php';
$userId = require_user();
try {
    $st = $pdo->prepare("SELECT Username, ChildName, ChildGender FROM users WHERE Id = ?");
    $st->execute([$userId]);
} catch (PDOException $e) {
    // قاعدة قديمة بدون عمود ChildGender
    $st = $pdo->prepare("SELECT Username, ChildName, NULL AS ChildGender FROM users WHERE Id = ?");
    $st->execute([$userId]);
}
$u = $st->fetch(PDO::FETCH_ASSOC) ?: [];
json_out([
    "success"    => true,
    "username"   => $u['Username'] ?? '',
    "child_name" => $u['ChildName'] ?? '',
    "gender"     => $u['ChildGender'] ?? null
]);
