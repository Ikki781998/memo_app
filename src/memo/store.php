<?php
include_once('../common/header.php');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $content = $_POST['content'] ?? '';

    if ($content === '') {
        echo "<p>メモ内容を入力してください。</p>";
    } else {
        echo "<h2>メモ投稿完了</h2>";
        echo "<p>投稿されたメモ:</p>";
        echo "<div style='border:1px solid #ccc; padding:10px;'>" . htmlspecialchars($content) . "</div>";
    }
}

include_once('../common/footer.php');
?>
