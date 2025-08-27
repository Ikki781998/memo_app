<?php
session_start();
require_once __DIR__ . '/../common/db.php';

$name  = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $pass === '') {
  $_SESSION['flash'] = 'すべて入力してください。';
  header('Location: index.php'); exit;
}

// 重複メール確認
$st = $pdo->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
$st->execute([$email]);
if ($st->fetch()) {
  $_SESSION['flash'] = 'このメールアドレスは既に登録されています。';
  header('Location: index.php'); exit;
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
$st = $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
$st->execute([$name, $email, $hash]);

$_SESSION['flash'] = '登録成功！ログインしてください。';
header('Location: /login/index.php');
