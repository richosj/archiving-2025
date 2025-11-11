<?php
require_once '../config/db.php';
require_once '../includes/auth.php'; // 로그인 세션 확인용

$id = intval($_GET['id'] ?? 0);

// 콘텐츠 불러오기
$stmt = $pdo->prepare("
  SELECT c.*, cat.name AS cat_name 
  FROM contents c 
  LEFT JOIN content_categories cat ON c.category_id = cat.id 
  WHERE c.id = ?
");
$stmt->execute([$id]);
$content = $stmt->fetch();

if (!$content) {
  exit('존재하지 않는 게시물입니다.');
}

// 댓글 목록 불러오기
$stmt = $pdo->prepare("
  SELECT cm.*, u.name AS user_name
  FROM comments cm
  LEFT JOIN users u ON cm.user_id = u.id
  WHERE cm.type='content' AND cm.target_id=?
  ORDER BY cm.id DESC
");
$stmt->execute([$id]);
$comments = $stmt->fetchAll();

// 로그인 상태 (auth.php에서 세션에 저장)
$isLoggedIn = isset($_SESSION['user_id']);
$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? null;
?>

<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="utf-8">
<title><?= htmlspecialchars($content['title']) ?></title>
<style>
body { font-family: sans-serif; max-width: 900px; margin: 0 auto; padding: 20px; }
.comment-box { border-top: 1px solid #ddd; margin-top: 30px; padding-top: 20px; }
.comment-item { border-bottom: 1px solid #eee; padding: 10px 0; }
.comment-secret { color: #999; font-style: italic; }
textarea { width: 100%; height: 80px; }
</style>
</head>
<body>

<h2><?= htmlspecialchars($content['title']) ?></h2>
<p><strong>카테고리:</strong> <?= htmlspecialchars($content['cat_name']) ?></p>

<?php if ($content['thumbnail']): ?>
  <img src="<?= $content['thumbnail'] ?>" width="300"><br><br>
<?php endif; ?>

<div><?= nl2br(htmlspecialchars($content['body'])) ?></div>

<hr>
<a href="list.php">← 목록으로</a>

<div class="comment-box">
  <h3>댓글</h3>

  <?php if (empty($comments)): ?>
    <p>아직 댓글이 없습니다.</p>
  <?php else: ?>
    <?php foreach ($comments as $c): ?>
      <div class="comment-item">
        <strong><?= htmlspecialchars($c['user_name'] ?: $c['name']) ?></strong>
        <small><?= $c['created_at'] ?></small><br>

        <?php if ($c['is_secret']): ?>
          <?php if ($isLoggedIn && ($user_id == $c['user_id'] || $_SESSION['role'] == 'admin')): ?>
            <?= nl2br(htmlspecialchars($c['body'])) ?> <span class="comment-secret">(비밀글)</span>
          <?php else: ?>
            <span class="comment-secret">🔒 비밀글입니다.</span>
          <?php endif; ?>
        <?php else: ?>
          <?= nl2br(htmlspecialchars($c['body'])) ?>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <?php if ($isLoggedIn): ?>
    <form action="../api/comment_add.php" method="post">
      <input type="hidden" name="type" value="content">
      <input type="hidden" name="target_id" value="<?= $id ?>">
      <textarea name="body" required placeholder="댓글 내용을 입력하세요."></textarea><br>
      <label><input type="checkbox" name="is_secret" value="1"> 비밀글로 등록</label><br>
      <button type="submit">댓글 등록</button>
    </form>
  <?php else: ?>
    <p style="color:#999;">댓글을 작성하려면 로그인하세요.</p>
  <?php endif; ?>
</div>

</body>
</html>
