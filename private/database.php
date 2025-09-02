<?php
/* ----------------------------------------------------------------------
 * データベースの設定定義
 *
 * DB_HOST: データベースサーバのホスト名
 * DB_PORT: データベースサーバのポート
 * DB_NAME: データベース名
 * DB_USER: データベースにアクセスする際に利用するユーザ
 * DB_PASSWORD: データベースにアクセスする際に利用するユーザのパスワード
 * ---------------------------------------------------------------------- */
define('DB_HOST', 'db');
define('DB_PORT', 3306);
define('DB_NAME', 'bbs');
define('DB_USER', 'user');
define('DB_PASSWORD', 'password');

/* ----------------------------------------------------------------------
 * データベースへの接続を行う
 * ---------------------------------------------------------------------- */
function connectDB()
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // 問題があった場合に例外を出す
    
    try {
        $connection = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME, DB_PORT);
        $connection->set_charset('utf8mb4');
        return $connection;
    } catch (Exception $e) {
        throw new Exception('データベース接続に失敗しました: ' . $e->getMessage());
    }
}

/* ----------------------------------------------------------------------
 * 投稿一覧を取得する
 * ---------------------------------------------------------------------- */
function getArticles($connection)
{
    try {
        $stmt = $connection->prepare("SELECT id, name, content, created_at, updated_at FROM articles ORDER BY created_at DESC");
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    } catch (Exception $e) {
        throw new Exception('投稿一覧の取得に失敗しました: ' . $e->getMessage());
    }
}
