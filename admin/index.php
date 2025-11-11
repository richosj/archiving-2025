<?php
require_once '../config/db.php';
require_once '../includes/auth.php';
require_once 'admin.header.php';
?>
<h2>관리자 대시보드</h2>
<p>안녕하세요, <?= htmlspecialchars($_SESSION['admin_name']) ?> (<?= $_SESSION['admin_role'] ?>)</p>
<p><a href="logout.php">로그아웃</a></p>
<?php require_once 'admin.footer.php'; ?>
