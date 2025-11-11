<?php
require_once '../config/db.php';
session_start();

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pw = $_POST['password'] ?? '';
$pw2 = $_POST['password_confirm'] ?? '';

if (!$name || !$email || !$pw || !$pw2) {
  exit(json_encode(['success'=>false, 'message'=>'모든 필드를 입력하세요.']));
}
if ($pw !== $pw2) {
  exit(json_encode(['success'=>false, 'message'=>'비밀번호가 일치하지 않습니다.']));
}

// 이메일 중복 검사
$stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
  exit(json_encode(['success'=>false, 'message'=>'이미 가입된 이메일입니다.']));
}

// 등록
$hash = password_hash($pw, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
$stmt->execute([$name, $email, $hash]);

// 자동 로그인
$_SESSION['user_id'] = $pdo->lastInsertId();
$_SESSION['user_name'] = $name;
$_SESSION['role'] = 'user';

echo json_encode(['success'=>true, 'message'=>'회원가입 완료!']);
