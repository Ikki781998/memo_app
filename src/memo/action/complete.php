<?php
session_start();
if (!isset($_SESSION['user'])) { header('Location: ../../login/index.php'); exit; }
require_once __DIR__ . '/../../common/db.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: ../index.php'); exit; }

// 自分のメモのみ完了可能
$st = $pdo->prepare('UPDATE memos SET is_complete = 1 WHERE id = ? AND user_id = ?');
$st->execute([$id, (int)$_SESSION['user']['id']]);

$_SESSION['flash'] = '完了にしました。';
header('Location: ../index.php');
