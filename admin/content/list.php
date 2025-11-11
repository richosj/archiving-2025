<?php
require_once '../../config/db.php';
require_once '../../includes/auth.php';
require_once '../admin.header.php';

// 검색 파라미터
$keyword = $_GET['keyword'] ?? '';
$category = $_GET['category'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

// 카테고리 목록 (검색 select용)
$catList = $pdo->query("SELECT * FROM content_categories ORDER BY name ASC")->fetchAll();

// 조건절 준비
$where = "1";
$params = [];

if ($keyword) {
  $where .= " AND c.title LIKE ?";
  $params[] = "%$keyword%";
}
if ($category) {
  $where .= " AND c.category_id = ?";
  $params[] = $category;
}

// 총 개수
$stmt = $pdo->prepare("SELECT COUNT(*) FROM contents c WHERE $where");
$stmt->execute($params);
$total = $stmt->fetchColumn();
$pages = ceil($total / $limit);

// 목록 불러오기
$stmt = $pdo->prepare("
  SELECT c.*, cat.name AS category_name
  FROM contents c
  LEFT JOIN content_categories cat ON c.category_id = cat.id
  WHERE $where
  ORDER BY c.id DESC
  LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>

<h2>콘텐츠 목록</h2>

<form method="get" style="margin-bottom: 15px;">
  제목 <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" />
  카테고리
  <select name="category">
    <option value="">-- 전체 --</option>
    <?php foreach ($catList as $cat): ?>
      <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $category ? 'selected' : '' ?>>
        <?= htmlspecialchars($cat['name']) ?>
      </option>
    <?php endforeach; ?>
  </select>
  <button type="submit">검색</button>
</form>

<table border="1" cellpadding="6" cellspacing="0" width="100%">
  <tr>
    <th>번호</th>
    <th>카테고리</th>
    <th>제목</th>
    <th>작성일</th>
    <th>관리</th>
  </tr>
  <?php foreach ($rows as $row): ?>
  <tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['category_name'] ?? '-') ?></td>
    <td><a href="read.php?id=<?= $row['id'] ?>"><?= htmlspecialchars($row['title']) ?></a></td>
    <td><?= substr($row['created_at'], 0, 10) ?></td>
    <td>
      <a href="write.php?id=<?= $row['id'] ?>">수정</a> |
      <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('삭제할까요?')">삭제</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<!-- 페이지네이션 -->
<div style="margin-top: 20px;">
  <?php for ($i = 1; $i <= $pages; $i++): ?>
    <a href="?keyword=<?= urlencode($keyword) ?>&category=<?= $category ?>&page=<?= $i ?>"
       style="margin-right:5px;<?= $i == $page ? 'font-weight:bold;text-decoration:underline' : '' ?>">
       <?= $i ?>
    </a>
  <?php endfor; ?>
</div>

<?php require_once '../admin.footer.php'; ?>
