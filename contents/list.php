<?php
require_once '../config/db.php';

// 카테고리 및 검색어 처리
$category = $_GET['category'] ?? '';
$keyword = $_GET['keyword'] ?? '';

// 카테고리 목록
$catList = $pdo->query("SELECT * FROM content_categories ORDER BY id ASC")->fetchAll();

// 조건절
$where = "1";
$params = [];
if ($category) {
  $where .= " AND c.category_id = ?";
  $params[] = $category;
}
if ($keyword) {
  $where .= " AND c.title LIKE ?";
  $params[] = "%$keyword%";
}

// 데이터 조회
$stmt = $pdo->prepare("
  SELECT c.*, cat.name AS cat_name
  FROM contents c
  LEFT JOIN content_categories cat ON c.category_id = cat.id
  WHERE $where
  ORDER BY c.id DESC
");
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title>콘텐츠 목록</title>
<style>
body { font-family: sans-serif; max-width: 900px; margin: 0 auto; padding: 20px; }
.category-bar { margin-bottom: 20px; }
.category-bar button { margin-right: 8px; padding: 6px 10px; cursor: pointer; }
.search-bar { margin-bottom: 20px; }
.list-item { display: flex; align-items: center; margin-bottom: 16px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
.list-item img { width: 120px; height: 80px; object-fit: cover; margin-right: 12px; border-radius: 6px; }
.list-item a { text-decoration: none; color: #222; }
.list-item a:hover { text-decoration: underline; }
</style>
</head>
<body>

<h2>콘텐츠 목록</h2>

<!-- 카테고리 버튼 -->
<div class="category-bar">
  <button onclick="location.href='list.php'">전체</button>
  <?php foreach ($catList as $cat): ?>
    <button onclick="location.href='list.php?category=<?= $cat['id'] ?>'">
      <?= htmlspecialchars($cat['name']) ?>
    </button>
  <?php endforeach; ?>
</div>

<!-- 검색 -->
<form class="search-bar" method="get" action="list.php">
  <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
  <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" placeholder="제목 검색...">
  <button type="submit">검색</button>
</form>

<!-- 목록 -->
<?php if (empty($rows)): ?>
  <p>등록된 콘텐츠가 없습니다.</p>
<?php else: ?>
  <?php foreach ($rows as $row): ?>
    <div class="list-item">
      <?php if ($row['thumbnail']): ?>
        <img src="<?= $row['thumbnail'] ?>" alt="thumbnail">
      <?php else: ?>
        <img src="/images/no-thumb.png" alt="no thumb">
      <?php endif; ?>
      <div>
        <a href="view.php?id=<?= $row['id'] ?>">
          <strong><?= htmlspecialchars($row['title']) ?></strong>
        </a><br>
        <small><?= htmlspecialchars($row['cat_name']) ?> · <?= substr($row['created_at'], 0, 10) ?></small>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
