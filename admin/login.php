<?php
require_once '../config/db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE email = ?");

    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    //if ($user && password_verify($pass, $user['password'])) { 배포시 이걸로 변경해야함
    if ($user && ($pass === $user['password'] || password_verify($pass, $user['password']))) { // 온니 테스트용
        $_SESSION['admin_id']   = $user['id'];
        $_SESSION['admin_name'] = $user['name'];
        $_SESSION['admin_role'] = $user['role'];
        header('Location: index.php');
        exit;
    } else {
        $msg = '이메일 또는 비밀번호가 올바르지 않습니다.';
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>관리자 로그인</title>
<style>
body{font-family:sans-serif;background:#f6f6f6;}
.login-box{width:320px;margin:100px auto;padding:25px;background:#fff;
           border:1px solid #ccc;border-radius:10px;}
input,button{width:100%;padding:10px;margin:5px 0;}
button{background:#333;color:#fff;border:none;cursor:pointer;}
</style>
</head>
<body>
<div class="login-box">
  <h2>Admin Login</h2>
  <form method="post">
    <input type="email" name="email" placeholder="이메일" required>
    <input type="password" name="password" placeholder="비밀번호" required>
    <button type="submit">로그인</button>
  </form>
  <p style="color:red;"><?= $msg ?></p>
</div>
</body>
</html>
