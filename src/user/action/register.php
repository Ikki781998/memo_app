<?php
require '../../common/database.php';

// パラメータ取得
$user_name = $_POST['user_name'];
$user_email = $_POST['user_email'];
$user_password = $_POST['user_password'];

// DB接続
$database_handler = getDatabaseConnection();

try {
    // SQL準備
    if ($statement = $database_handler->prepare(
        'INSERT INTO users (name, email, password) VALUES (:name, :email, :password)'
    )) {
        // パスワードをハッシュ化
        $password = password_hash($user_password, PASSWORD_DEFAULT);

        // 値バインド
        $statement->bindParam(':name', htmlspecialchars($user_name));
        $statement->bindParam(':email', $user_email);
        $statement->bindParam(':password', $password);
        $statement->execute();
    }
} catch (Throwable $e) {
    echo $e->getMessage();
    exit;
}

// メモ投稿画面にリダイレクト
header('Location: ../../memo/');
exit;
