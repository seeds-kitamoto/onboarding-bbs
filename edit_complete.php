<?php
/* --------------------------------------------------
 * 必要なファイルを読み込む
 * -------------------------------------------------- */
require_once 'private/bootstrap.php';
require_once 'private/database.php';

/* --------------------------------------------------
 * 送られてきた値を取得する
 * -------------------------------------------------- */
$token = $_POST['token'] ?? '';
$name = $_POST['name'] ?? '';
$content = $_POST['content'] ?? '';

/* --------------------------------------------------
 * 送られてきたトークンのバリデーション
 *
 * セッションに保存されているトークンと比較し、
 * 一致していなかった場合はトップ画面にリダイレクトする
 * -------------------------------------------------- */
if(!validateToken($token)) {
    redirect('/index.php');
}

/* --------------------------------------------------
 * 値のバリデーションを行う
 * -------------------------------------------------- */
if(empty($name) || empty($content)) {
    redirect('/editing.php');
}

/* --------------------------------------------------
 * セッション内に保存したIDを取得する
 * -------------------------------------------------- */
$id = $_POST['id'] ?? '';

/* --------------------------------------------------
 * データの更新処理
 * -------------------------------------------------- */
try {
    $connection = connectDB();
    if (!$connection) {
        redirect('/index.php');
    }
    
    $stmt = $connection->prepare("UPDATE articles SET name = ?, content = ?, updated_at = NOW() WHERE id = ?");
    $stmt->bind_param('ssi', $name, $content, $id);
    $stmt->execute();
} catch (Exception $e) {
    redirect('/index.php');
}

/* --------------------------------------------------
 * セッション内のデータを削除する
 * -------------------------------------------------- */
unset($_SESSION['csrf_token']);

?>

<!-- 描画するHTML -->
<!doctype html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>編集成功</title>
</head>
<body>
    <header>
        <h1>編集成功</h1>
    </header>
    <main>
        <a href="index.php">戻る</a>
    </main>
    <footer>
        <hr>
        <div>＿d(・ω・　)</div>
    </footer>
</body>
</html>
