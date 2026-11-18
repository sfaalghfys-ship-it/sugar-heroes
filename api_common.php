<?php
// =====================================================================
//  إعدادات مشتركة لملفات الـ API (ترجع JSON لصفحات الموقع)
// =====================================================================
session_start();
header('Content-Type: application/json; charset=utf-8');

function json_out($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// الاتصال بقاعدة البيانات (نفس db.php لكن بخطأ JSON بدل نص)
try {
    $pdo = new PDO("mysql:host=localhost;dbname=login;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    json_out(["success" => false, "message" => "فشل الاتصال بقاعدة البيانات"], 500);
}

// دعم الطلبات المرسلة كـ JSON (مثل صفحة الأم) إضافة للنماذج العادية
if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
    $json = json_decode(file_get_contents('php://input'), true);
    if (is_array($json)) $_POST = array_merge($_POST, $json);
}

// يرجع رقم المستخدم المسجّل دخوله، أو يوقف الطلب برسالة واضحة
function require_user() {
    if (empty($_SESSION['user_id'])) {
        json_out(["success" => false, "message" => "سجّل الدخول أولاً لحفظ البيانات"], 401);
    }
    return (int) $_SESSION['user_id'];
}

function require_post() {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        json_out(["success" => false, "message" => "طريقة غير مسموحة"], 405);
    }
}
