<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: /login/index.php'); exit; }
require_once __DIR__ . '/../common/db.php';

$userId = (int)$_SESSION['user']['id'];
$flash  = $_SESSION['flash'] ?? null; $_SESSION['flash'] = null;

$st = $pdo->prepare('SELECT id,title,content,created_at,updated_at FROM memos WHERE user_id=? ORDER BY updated_at DESC, id DESC');
$st->execute([$userId]);
$memos = $st->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>SimpleMemo | メモ</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="/public/css/bootstrap.min.css">
<link rel="stylesheet" href="/public/css/main.css">
<style>
.sidebar { height: calc(100vh - 40px); overflow:auto; }
.memo-item { padding:.5rem .75rem; border-bottom:1px solid #eee; }
.memo-item a { text-decoration:none; color:#333; display:block }
.memo-item a:hover { background:#f7f9fb }
</style>
</head>
<body>
<div class="container-fluid py-3">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="m-0">SimpleMemo</h4>
    <div>
      <span class="mr-3">ユーザー：<?= htmlspecialchars($_SESSION['user']['name'], ENT_QUOTES, 'UTF-8') ?></span>
      <a class="btn btn-outline-secondary btn-sm" href="/login/logout.php">ログアウト</a>
    </div>
  </div>

  <?php if ($flash): ?><div class="alert alert-info py-2"><?= htmlspecialchars($flash, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>

  <div class="row">
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">メモ一覧</div>
        <div class="card-body p-0 sidebar">
          <?php if (!$memos): ?>
            <div class="p-3 text-muted">まだメモがありません。</div>
          <?php else: ?>
            <?php foreach($memos as $m): ?>
              <div class="memo-item">
                <a href="?v=<?= (int)$m['id'] ?>">
                  <div class="font-weight-bold text-truncate"><?= htmlspecialchars($m['title'] ?: '（無題）', ENT_QUOTES, 'UTF-8') ?></div>
                  <div class="small text-muted text-truncate"><?= htmlspecialchars(mb_substr(str_replace("\n", ' ', $m['content']), 0, 60), ENT_QUOTES, 'UTF-8') ?></div>
                </a>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <div class="col-md-8">
      <div class="card mb-3">
        <div class="card-header">新規メモ</div>
        <div class="card-body">
          <form action="/memo/action/post.php" method="post">
            <div class="form-group">
              <input type="text" name="title" class="form-control" placeholder="タイトル">
            </div>
            <div class="form-group">
              <textarea name="content" class="form-control" rows="8" placeholder="内容"></textarea>
            </div>
            <button class="btn btn-primary" type="submit">追加</button>
          </form>
        </div>
      </div>

      <?php if (isset($_GET['v'])):
          $vid=(int)$_GET['v'];
          $st=$pdo->prepare('SELECT id,title,content,updated_at FROM memos WHERE id=? AND user_id=?');
          $st->execute([$vid,$userId]); $cur=$st->fetch();
          if($cur): ?>
      <div class="card">
        <div class="card-header">選択したメモ</div>
        <div class="card-body">
          <h5><?= htmlspecialchars($cur['title'] ?: '（無題）', ENT_QUOTES, 'UTF-8') ?></h5>
          <div class="text-muted small mb-2">更新: <?= htmlspecialchars($cur['updated_at'], ENT_QUOTES, 'UTF-8') ?></div>
          <pre style="white-space:pre-wrap"><?= htmlspecialchars($cur['content'], ENT_QUOTES, 'UTF-8') ?></pre>
        </div>
      </div>
      <?php endif; endif; ?>
    </div>
  </div>
</div>
</body>
</html>
