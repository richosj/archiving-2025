<?php
require_once '../../config/db.php';
require_once '../../includes/auth.php';

$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
  exit('잘못된 요청입니다.');
}

// 댓글 존재 여부 확인 (나중에 테이블명 바뀔 수 있음)
$check = $pdo->prepare("SELECT COUNT(*) FROM content_comments WHERE content_id = ?");
$check->execute([$id]);
if ($check->fetchColumn() > 0) {
  echo "<script>alert('댓글이 포함된 게시물은 삭제할 수 없습니다.'); history.back();</script>";
  exit;
}

$stmt = $pdo->prepare("DELETE FROM contents WHERE id = ?");
$stmt->execute([$id]);

header("Location: list.php");
exit;
