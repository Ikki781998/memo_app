<?php
require_once(__DIR__ . '/../common/database.php');

// Connect DB
$pdo = getDatabaseConnection();

// Prepare and insert user data
$sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':name', $_POST["user_name"], PDO::PARAM_STR);
$stmt->bindValue(':email', $_POST["user_email"], PDO::PARAM_STR);
$stmt->bindValue(':password', $_POST["user_password"], PDO::PARAM_STR);
$stmt->execute();

// Redirect to login
header("Location: ../login/");
exit();
