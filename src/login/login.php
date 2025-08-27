<?php
session_start();
require_once __DIR__ . '/../common/db.php';

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';

$st = $pdo->prepare('SELECT id, name, password FROM users WHERE email=? LIMIT 1');
$st->execute([$email]);
$user = $st->fetch();

if ($user && password_verify($pass, $user['password'])) {
  $_SESSION['user'] = ['id'=>(int)$user['id'], 'name'=>$user['name'], 'email'=>$email];
  header('Location: /memo/index.php'); exit;
}
$_SESSION['flash'] = 'メールアドレスまたはパスワードが違います。';
header('Location: index.php');
