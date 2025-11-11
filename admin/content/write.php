<?php
require_once '../../config/db.php';
require_once '../../includes/auth.php';

// 수정 모드인지 확인
$id = $_GET['id'] ?? '';

$row = [
  'title' => '',
  'body' => '',
  'thumbnail' => '',
  'category_id' => ''
];

if ($id) {
  $stmt = $pdo->prepare("SELECT * FROM contents WHERE id=?");
  $stmt->execute([$id]);
  $row = $stmt->fetch();
}

// 카테고리 목록
$categories = $pdo->query("SELECT * FROM content_categories ORDER BY id DESC")->fetchAll();

// 선택된 카테고리 초기값 (수정 또는 POST 유지용)
$category_id = $_POST['category_id'] ?? $row['category_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title']);
  $body = trim($_POST['body']);

  // 외래키 안정성 체크
  if ($category_id === '' || !is_numeric($category_id)) {
    exit('⚠ 카테고리를 선택해주세요.');
  }

  // 썸네일 처리
  $thumbPath = $row['thumbnail'];
  if (!empty($_FILES['thumbnail']['name'])) {
    $dateDir = date('Ymd');
    $uploadBase = __DIR__ . '/../../uploads/contents/' . $dateDir;
    if (!is_dir($uploadBase)) mkdir($uploadBase, 0777, true);

    $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
    $rand = bin2hex(random_bytes(8));
    $saveName = $rand . '.' . $ext;
    move_uploaded_file($_FILES['thumbnail']['tmp_name'], "$uploadBase/$saveName");

    $thumbPath = "/uploads/contents/$dateDir/$saveName";
  }

  // 저장 처리
  if ($id) {
    $stmt = $pdo->prepare("UPDATE contents SET title=?, body=?, thumbnail=?, category_id=? WHERE id=?");
    $stmt->execute([$title, $body, $thumbPath, $category_id, $id]);
  } else {
    $stmt = $pdo->prepare("INSERT INTO contents (title, body, thumbnail, category_id, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$title, $body, $thumbPath, $category_id]);
  }

  header('Location: list.php');
  exit;
}

require_once '../admin.header.php';
?>

<h2><?= $id ? '글 수정' : '글 작성' ?></h2>

<form method="post" enctype="multipart/form-data">
  제목: <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required><br><br>

  썸네일: <input type="file" name="thumbnail"><br>
  <?php if ($row['thumbnail']): ?>
    <img src="<?= $row['thumbnail'] ?>" width="120"><br>
  <?php endif; ?>
  <br>

  <h3>카테고리 선택</h3>
  <select name="category_id" required>
    <option value="">-- 카테고리 선택 --</option>
    <?php foreach ($categories as $cat): ?>
      <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $category_id) ? 'selected' : '' ?>>
        <?= htmlspecialchars($cat['name']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <br><br>

  본문:<br>
  <textarea name="body" rows="10" cols="80"><?= htmlspecialchars($row['body']) ?></textarea><br><br>

  <button type="submit">저장</button>
</form>

<?php require_once '../admin.footer.php'; ?>
