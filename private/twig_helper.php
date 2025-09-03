<?php
/* --------------------------------------------------
 * Twigテンプレートエンジンの初期化とヘルパー関数
 * -------------------------------------------------- */

// vendorディレクトリのパスを確認
$vendorPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($vendorPath)) {
    die('Composerの依存関係がインストールされていません。docker compose exec web composer install を実行してください。');
}

require_once $vendorPath;

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

/**
 * Twigテンプレートエンジンを初期化
 */
function initTwig() {
    $loader = new FilesystemLoader(__DIR__ . '/../templates');
    $twig = new Environment($loader, [
        'cache' => false, // 開発環境ではキャッシュを無効化
        'debug' => true,
        'auto_reload' => true,
    ]);
    
    return $twig;
}

/**
 * テンプレートをレンダリング
 */
function renderTemplate($template, $data = []) {
    try {
        $twig = initTwig();
        return $twig->render($template, $data);
    } catch (Exception $e) {
        // エラーが発生した場合は元のHTMLを表示
        error_log('Twig error: ' . $e->getMessage());
        return '<div style="color: red; padding: 20px;">テンプレートの読み込みに失敗しました: ' . htmlspecialchars($e->getMessage()) . '</div>';
    }
} 