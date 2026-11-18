<?php
// تقدّم الطفل: المهام اليومية، القصص المكتملة، رسائل التشجيع
//   POST action=mission  mission=water|move|healthy
//   POST action=story    story_id=journey|heroes
//   POST action=message  message=... recipient=...
//   POST action=profile  gender=boy|girl
//   GET  (بدون action)   ملخّص التقدّم
require_once 'api_common.php';
$userId = require_user();
$action = $_POST['action'] ?? '';

// نقاط كل مهمة تُحدد هنا (السيرفر) وليس من المتصفح
$MISSIONS = ['water' => 15, 'move' => 20, 'healthy' => 25];

if ($action === 'mission') {
    require_post();
    $m = $_POST['mission'] ?? '';
    if (!isset($MISSIONS[$m])) json_out(["success" => false, "message" => "مهمة غير معروفة"], 422);
    $st = $pdo->prepare("INSERT IGNORE INTO mission_log (user_id, mission, points, done_date) VALUES (?, ?, ?, CURDATE())");
    $st->execute([$userId, $m, $MISSIONS[$m]]);
    json_out(["success" => true, "saved" => $st->rowCount() === 1]);
}

if ($action === 'story') {
    require_post();
    $id = $_POST['story_id'] ?? '';
    if (!preg_match('/^[a-z0-9_-]{1,30}$/', $id)) json_out(["success" => false, "message" => "قصة غير معروفة"], 422);
    $pdo->prepare("INSERT IGNORE INTO story_progress (user_id, story_id) VALUES (?, ?)")->execute([$userId, $id]);
    json_out(["success" => true]);
}

if ($action === 'message') {
    require_post();
    $msg = trim($_POST['message'] ?? '');
    $to  = trim($_POST['recipient'] ?? '');
    if ($msg === '' || mb_strlen($msg) > 500 || $to === '') json_out(["success" => false, "message" => "الرسالة غير صالحة"], 422);
    $pdo->prepare("INSERT INTO encouragement_messages (user_id, recipient, message) VALUES (?, ?, ?)")->execute([$userId, $to, $msg]);
    json_out(["success" => true]);
}

if ($action === 'profile') {
    require_post();
    $g = $_POST['gender'] ?? '';
    if ($g !== 'boy' && $g !== 'girl') json_out(["success" => false, "message" => "قيمة غير صالحة"], 422);
    $pdo->prepare("UPDATE users SET ChildGender = ? WHERE Id = ?")->execute([$g, $userId]);
    json_out(["success" => true]);
}

// ملخّص التقدّم
$q = function ($sql) use ($pdo, $userId) { $s = $pdo->prepare($sql); $s->execute([$userId]); return $s; };
$points   = (int)$q("SELECT COALESCE(SUM(points),0) FROM mission_log WHERE user_id = ?")->fetchColumn();
$todayM   = $q("SELECT mission FROM mission_log WHERE user_id = ? AND done_date = CURDATE()")->fetchAll(PDO::FETCH_COLUMN);
$stories  = $q("SELECT story_id FROM story_progress WHERE user_id = ?")->fetchAll(PDO::FETCH_COLUMN);
$messages = (int)$q("SELECT COUNT(*) FROM encouragement_messages WHERE user_id = ?")->fetchColumn();

json_out([
    "success" => true,
    "username" => $_SESSION['username'] ?? '',
    "points" => $points,
    "level" => intdiv($points, 100) + 1,
    "today_missions" => $todayM,
    "stories_done" => $stories,
    "messages_sent" => $messages
]);
