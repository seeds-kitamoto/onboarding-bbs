<?php
/* --------------------------------------------------
 * 必要なファイルを読み込む
 * -------------------------------------------------- */
require_once 'private/bootstrap.php';
require_once 'private/database.php';
require_once 'private/twig_helper.php';

/* --------------------------------------------------
 * セッション開始
 * -------------------------------------------------- */
session_start();

/* --------------------------------------------------
 * 送られてきた値を取得する
 * セッションにも保存しておく
 * -------------------------------------------------- */
$id = $_POST['id'] ?? '';

/* --------------------------------------------------
 * 値のバリデーションを行う
 *
 * 1.値が入力されているか
 * 2.データベースに対象IDのレコードが存在するか
 * -------------------------------------------------- */
// 1.値が入力されているか
if(empty($id)) {
    redirect('/index.php');
}

// 2.データベースに対象IDのレコードが存在するか
try {
    $connection = connectDB();
    if (!$connection) {
        redirect('/index.php');
    }
    
    $stmt = $connection->prepare("SELECT id, name, content FROM articles WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $article = $result->fetch_assoc();
    
    if (!$article) {
        redirect('/index.php');
    }
} catch (Exception $e) {
    redirect('/index.php');
}

/* --------------------------------------------------
 * 削除する投稿のデータ
 * -------------------------------------------------- */
$name = $article['name'];
$content = $article['content'];

/* --------------------------------------------------
 * 確認画面と削除画面で利用するトークンを発行する
 * 今回は時刻をトークンとする
 * -------------------------------------------------- */
$token = strval(time());
$_SESSION['token'] = $token;

/* ----------------------------------------
 * テンプレートに渡すデータを準備
 * ---------------------------------------- */
$template_data = [
    'id' => $id,
    'name' => $name,
    'content' => $content,
    'token' => $token
];

/* ----------------------------------------
 * テンプレートをレンダリング
 * ---------------------------------------- */
echo renderTemplate('delete_confirm.twig', $template_data);
