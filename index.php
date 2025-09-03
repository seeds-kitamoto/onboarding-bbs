<?php
/* ----------------------------------------
 * 必要なファイルを読み込む
 * ---------------------------------------- */
require_once 'private/bootstrap.php';
require_once 'private/database.php';
require_once 'private/twig_helper.php';

/* ----------------------------------------
 * セッション開始
 * ---------------------------------------- */
session_start();

/* ----------------------------------------
 * データベース接続
 * ---------------------------------------- */
$connection = connectDB();

/* ----------------------------------------
 * データベースから投稿されている内容を取得する
 * ---------------------------------------- */
try {
    $articles = getArticles($connection);
} catch (Exception $e) {
    $error_message = $e->getMessage();
    $articles = [];
}

/* ----------------------------------------
 * テンプレートに渡すデータを準備
 * ---------------------------------------- */
$template_data = [
    'articles' => $articles,
    'errors' => $_SESSION['errors'] ?? null,
    'session' => [
        'name' => $_SESSION['name'] ?? '',
        'content' => $_SESSION['content'] ?? ''
    ]
];

/* ----------------------------------------
 * テンプレートをレンダリング
 * ---------------------------------------- */
echo renderTemplate('index.twig', $template_data);

/* --------------------
 * Session削除
 * -------------------- */
foreach (array_keys($_SESSION ?? []) as $key) {
    unset($_SESSION[$key]);
}
