<?php
require_once "db.php";

// عند الخطأ نرجع لصفحة التسجيل مع رسالة تظهر داخل البطاقة
function back_with($msg) {
    header("Location: register.html?error=" . urlencode($msg));
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.html");
    exit;
}

$username = trim($_POST["parentName"] ?? "");
$childName = trim($_POST["childName"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirm = $_POST["confirmPassword"] ?? "";

if (!$username || !$childName || !$email || !$password || !$confirm) {
    back_with("الرجاء تعبئة جميع الحقول");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    back_with("صيغة البريد الإلكتروني غير صحيحة");
}

if ($password !== $confirm) {
    back_with("كلمتا المرور غير متطابقتين");
}

// التأكد أن الإيميل غير مستخدم
$check = $pdo->prepare("SELECT Id FROM users WHERE Email = ?");
$check->execute([$email]);

if ($check->fetch()) {
    back_with("هذا البريد مسجل مسبقًا");
}

// تشفير كلمة المرور
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// إنشاء الحساب
$insert = $pdo->prepare(
    "INSERT INTO users (Username, ChildName, Password, Email)
     VALUES (?, ?, ?, ?)"
);

$insert->execute([
    $username,
    $childName,
    $passwordHash,
    $email
]);

// بعد إنشاء الحساب ننتقل لصفحة تسجيل الدخول
header("Location: login.html?registered=1");
exit;
?>
