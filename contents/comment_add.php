<?php
require_once '../config/db.php';
require_once '../includes/auth.php';

if (!isset($_SESSION['user_id'])) {
  exit('로그인이 필요합니다.');
}

$type = $_POST['type'] ?? 'content';
$target_id = intval($_POST['target_id']);
$body = trim($_POST['body']);
$is_secret = isset($_POST['is_secret']) ? 1 : 0;

if ($body === '') {
  exit('내용을 입력해주세요.');
}

$stmt = $pdo->prepare("
  INSERT INTO comments (type, target_id, user_id, body, is_secret, created_at)
  VALUES (?, ?, ?, ?, ?, NOW())
");
$stmt->execute([$type, $target_id, $_SESSION['user_id'], $body, $is_secret]);

header("Location: ../contents/view.php?id=$target_id");
exit;
?
>