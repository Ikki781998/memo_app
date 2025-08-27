<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: /login/index.php'); exit; }
require_once __DIR__ . '/../../common/db.php';

$title   = trim($_POST['title'] ?? '');
$content = trim($_POST['content'] ?? '');
$userId  = (int)$_SESSION['user']['id'];

$st = $pdo->prepare('INSERT INTO memos (user_id,title,content) VALUES (?,?,?)');
$st->execute([$userId, $title, $content]);

$_SESSION['flash'] = 'メモを追加しました。';
header('Location: /memo/index.php');
