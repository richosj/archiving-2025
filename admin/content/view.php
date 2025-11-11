require_once '../../config/db.php';
require_once '../../includes/auth.php';
require_once '../admin.header.php';


$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT c.*, cat.name AS cat_name FROM contents c LEFT JOIN content_categories cat ON c.category_id = cat.id WHERE c.id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();
if (!$row) {
echo "<p>글이 존재하지 않습니다.</p>";
exit;
}
?>
<h2><?= htmlspecialchars($row['title']) ?></h2>
<p><strong>카테고리:</strong> <?= htmlspecialchars($row['cat_name']) ?></p>
<?php if ($row['thumbnail']): ?>
<img src="<?= $row['thumbnail'] ?>" width="200"><br>
<?php endif; ?>
<div><?= nl2br(htmlspecialchars($row['body'])) ?></div>
<p>
<a href="write.php?id=<?= $row['id'] ?>">수정</a> |
<a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('삭제할까요?')">삭제</a> |
<a href="list.php">← 목록으로</a>
</p>


<hr>
<h3>댓글 목록</h3>
<?php
$comments = $pdo->prepare("SELECT * FROM comments WHERE type='content' AND target_id=? ORDER BY id DESC");
$comments->execute([$id]);
foreach ($comments as $c): ?>
<div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
<strong><?= htmlspecialchars($c['name']) ?></strong> (<?= $c['created_at'] ?>)<br>
<?= nl2br(htmlspecialchars($c['body'])) ?><br>
<?php if ($c['image']): ?><img src="<?= $c['image'] ?>" width="100"><br><?php endif; ?>
<form method="post" action="comment_update.php" enctype="multipart/form-data" style="margin-top:10px;">
<input type="hidden" name="id" value="<?= $c['id'] ?>">
이름: <input name="name" value="<?= htmlspecialchars($c['name']) ?>">
비번: <input name="password" type="password">
<br>내용: <textarea name="body"><?= htmlspecialchars($c['body']) ?></textarea>
<br>이미지: <input type="file" name="image">
<br>
<button type="submit">수정</button>
<a href="comment_delete.php?id=<?= $c['id'] ?>&post_id=<?= $id ?>" onclick="return confirm('댓글 삭제할까요?')">삭제</a>
</form>
</div>
<?php endforeach; ?>


<?php require_once '../admin.footer.php'; ?>