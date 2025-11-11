<?php
require_once '../config/db.php';
session_start();

$email = trim($_POST['email'] ?? '');
$pw = $_POST['password'] ?? '';

if (!$email || !$pw) {
  exit(json_encode(['success'=>false, 'message'=>'이메일과 비밀번호를 입력하세요.']));
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($pw, $user['password'])) {
  exit(json_encode(['success'=>false, 'message'=>'로그인 정보가 올바르지 않습니다.']));
}

// 세션 저장
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['name'];
$_SESSION['role'] = $user['role'];

echo json_encode(['success'=>true, 'message'=>'로그인 성공!']);
