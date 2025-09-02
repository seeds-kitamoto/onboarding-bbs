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
$id = $_POST['id'] ?? '';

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
if(empty($id)) {
    redirect('/index.php');
}

/* --------------------------------------------------
 * データの削除処理
 * -------------------------------------------------- */
try {
    $connection = connectDB();
    if (!$connection) {
        redirect('/index.php');
    }
    
    $stmt = $connection->prepare("DELETE FROM articles WHERE id = ?");
    $stmt->bind_param('i', $id);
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
    <title>削除成功</title>
</head>
<body>
    <header>
        <h1>削除成功</h1>
    </header>
    <main>
        <a href="index.php">戻る</a>
    </main>
    <footer>
        <hr>
        <div>(　・ω・)ノ</div>
    </footer>
</body>
</html>
