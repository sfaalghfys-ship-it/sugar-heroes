<?php
require_once 'db.php';
session_start();

// عند الخطأ نرجع لصفحة الدخول مع رسالة تظهر داخل البطاقة
function back_with($msg) {
    header("Location: login.html?error=" . urlencode($msg));
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email'] ?? "");
    $password = $_POST['password'] ?? "";

    if (!$email || !$password) {
        back_with("الرجاء إدخال البريد الإلكتروني وكلمة المرور.");
    }

    $stmt = $pdo->prepare(
        "SELECT Id, Username, ChildName, Password FROM users WHERE Email = ?"
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['Password'])) {

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['Id'];
        $_SESSION['username'] = $user['Username'];
        $_SESSION['child_name'] = $user['ChildName'] ?? '';

        header("Location: interface11.html");
        exit();

    } elseif ($user) {
        back_with("كلمة المرور غير صحيحة.");
    } else {
        back_with("البريد الإلكتروني غير موجود.");
    }
}

header("Location: login.html");
exit();
?>
