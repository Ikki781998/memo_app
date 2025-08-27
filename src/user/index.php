<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>SimpleMemo | ユーザー登録</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="/public/css/bootstrap.min.css">
<link rel="stylesheet" href="/public/css/main.css">
<style>
  .page { min-height:100vh; display:flex; align-items:center; justify-content:center; background:#d6f5eb; }
  .card { background:#fff; border-radius:12px; box-shadow:0 10px 30px rgba(0,0,0,.12); padding:28px 32px; width:380px; }
  .title { text-align:center; font-weight:700; font-size:24px; margin-top:8px; margin-bottom:16px; }
</style>
</head>
<body>
<div class="page">
  <div class="card">
    <div class="text-center mb-3">
      <img src="/public/images/animal_stand_zou.png" alt="elephant" class="rounded-circle icon-circle">
    </div>
    <div class="title">SimpleMemo</div>

    <?php if(!empty($_SESSION['flash'])): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($_SESSION['flash'], ENT_QUOTES, 'UTF-8') ?></div>
      <?php $_SESSION['flash']=null; ?>
    <?php endif; ?>

    <form action="register.php" method="post" autocomplete="off">
      <div class="input-group mb-2">
        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
        <input type="text" name="name" class="form-control" placeholder="ユーザー名" required>
      </div>
      <div class="input-group mb-2">
        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
        <input type="email" name="email" class="form-control" placeholder="メールアドレス" required>
      </div>
      <div class="input-group mb-3">
        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-key"></i></span></div>
        <input type="password" name="password" class="form-control" placeholder="パスワード" required>
      </div>
      <button class="btn btn-success btn-block" type="submit">登録する</button>
    </form>
    <div class="mt-3 text-center">
      <a href="/login/index.php">ログイン</a>
    </div>
  </div>
</div>
<script src="/public/js/all.js"></script>
</body>
</html>
