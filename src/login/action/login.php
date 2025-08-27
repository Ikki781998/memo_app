<?php
session_start();
require '../../common/validation.php';
require '../../common/database.php';

$user_email = $_POST['user_email'] ?? '';
$user_password = $_POST['user_password'] ?? '';

$_SESSION['login_errors'] = [];

// Validation
emptyCheck($_SESSION['login_errors'], $user_email, "メールアドレスを入力してください。");
emptyCheck($_SESSION['login_errors'], $user_password, "パスワードを入力してください。");

stringMaxSizeCheck($_SESSION['login_errors'], $user_email, "メールアドレスは255文字以内で入力してください。");
stringMaxSizeCheck($_SESSION['login_errors'], $user_password, "パスワードは255文字以内で入力してください。");
stringMinSizeCheck($_SESSION['login_errors'], $user_password, "パスワードは8文字以上で入力してください。");

if (!$_SESSION['login_errors']) {
    mailAddressCheck($_SESSION['login_errors'], $user_email, "正しいメールアドレスを入力してください。");
    halfAlphanumericCheck($_SESSION['login_errors'], $user_password, "パスワードは半角英数字で入力してください。");
}

if ($_SESSION['login_errors']) {
    header('Location: ../');
    exit;
}

// Login DB Check
$pdo = getDatabaseConnection();
if ($stmt = $pdo->prepare('SELECT id, name, password FROM users WHERE email = :email')) {
    $stmt->bindParam(':email', $user_email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($user_password, $user['password'])) {
        $_SESSION['login_errors'] = ['メールアドレスまたはパスワードが間違っています。'];
        header('Location: ../');
        exit;
    }

    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name']
    ];

    header('Location: ../../memo/');
    exit;
}
