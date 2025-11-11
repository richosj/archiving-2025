<?php
require_once '../../config/db.php';
require_once '../../includes/auth.php';
require_once '../admin.header.php';

// GET/POST 기본값 설정
$mode = $_GET['mode'] ?? ($_POST['mode'] ?? '');

// 삭제 처리
if ($mode === 'delete' && isset($_GET['id'])) {
  $stmt = $pdo->prepare("DELETE FROM content_categories WHERE id = ?");
  $stmt->execute([intval($_GET['id'])]);
  header('Location: categories.php'); exit;
}

// 추가 처리
if ($mode === 'add' && !empty($_POST['name'])) {
  $name = trim($_POST['name']);
  $check = $pdo->prepare("SELECT COUNT(*) FROM content_categories WHERE name = ?");
  $check->execute([$name]);
  if ($check->fetchColumn() > 0) {
    echo "<script>alert('이미 존재하는 카테고리입니다.'); history.back();</script>";
    exit;
  }
  $stmt = $pdo->prepare("INSERT INTO content_categories (name) VALUES (?)");
  $stmt->execute([$name]);
  header('Location: categories.php'); exit;
}

// 수정 처리
if ($mode === 'edit' && isset($_POST['id']) && isset($_POST['name'])) {
  $stmt = $pdo->prepare("UPDATE content_categories SET name = ? WHERE id = ?");
  $stmt->execute([trim($_POST['name']), intval($_POST['id'])]);
  header('Location: categories.php'); exit;
}

$rows = $pdo->query("SELECT * FROM content_categories ORDER BY name ASC")->fetchAll();
?>
<h2>카테고리 관리</h2>
<form method="post">
  <input type="hidden" name="mode" value="add">
  <input name="name" required placeholder="새 카테고리명">
  <button type="submit">추가</button>
</form>
<hr>
<table border="1" cellpadding="6">
<tr><th>이름</th><th>관리</th></tr>
<?php foreach ($rows as $cat): ?>
<tr>
  <td>
    <form method="post" style="display:inline-block">
      <input type="hidden" name="mode" value="edit">
      <input type="hidden" name="id" value="<?= $cat['id'] ?>">
      <input name="name" value="<?= htmlspecialchars($cat['name']) ?>" required>
      <button type="submit">수정</button>
    </form>
  </td>
  <td>
    <a href="?mode=delete&id=<?= $cat['id'] ?>" onclick="return confirm('삭제할까요?')">삭제</a>
  </td>
</tr>
<?php endforeach; ?>
</table>
<?php require_once '../admin.footer.php'; ?>