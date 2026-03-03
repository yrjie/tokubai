<?php
// 特売ショップ設定ファイル

// サイト基本情報
define('SITE_NAME', '特売ショップ');
define('SITE_SUBTITLE', '激安商品専門店');
define('SITE_URL', 'http://localhost/tokubai');

// 価格設定
define('FREE_SHIPPING_THRESHOLD', 3000); // 送料無料の閾値（円）
define('SHIPPING_COST', 500); // 通常送料（円）
define('TAX_RATE', 0.1); // 消費税率（10%）

// 商品カテゴリ
$categories = [
    '衣類' => 'clothing',
    'アクセサリー' => 'accessories', 
    '電化製品' => 'electronics',
    '生活用品' => 'household',
    '靴' => 'shoes'
];

// 割引設定
define('MIN_DISCOUNT_PERCENT', 20); // 最小割引率
define('MAX_DISCOUNT_PERCENT', 80); // 最大割引率

// 表示設定
define('ITEMS_PER_PAGE', 12); // 1ページあたりの商品数
define('CART_TIMEOUT', 3600); // カートの有効期限（秒）

// お問い合わせ情報
define('CONTACT_PHONE', '0120-123-456');
define('CONTACT_EMAIL', 'info@tokubai.shop');
define('COMPANY_ADDRESS', '〒100-0001 東京都千代田区千代田1-1-1');

// 営業時間
define('BUSINESS_HOURS_WEEKDAY', '9:00-18:00');
define('BUSINESS_HOURS_WEEKEND', '10:00-17:00');

// セッション設定
ini_set('session.cookie_lifetime', 86400); // 24時間
ini_set('session.gc_maxlifetime', 86400);

// エラー報告設定（本番環境では false に設定）
error_reporting(E_ALL);
ini_set('display_errors', true);

// タイムゾーン設定
date_default_timezone_set('Asia/Tokyo');

// 文字エンコーディング
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');

// セキュリティ設定
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');

// 関数定義
function formatPrice($price) {
    return '¥' . number_format($price);
}

function calculateDiscount($originalPrice, $salePrice) {
    return round(((($originalPrice - $salePrice) / $originalPrice) * 100));
}

function calculateShipping($totalAmount) {
    return $totalAmount >= FREE_SHIPPING_THRESHOLD ? 0 : SHIPPING_COST;
}

function calculateTax($amount) {
    return round($amount * TAX_RATE);
}

function isInStock($productId) {
    // 実際の実装では、データベースから在庫情報を取得
    return rand(0, 10) > 1; // 90%の確率で在庫あり
}

function getCurrentTime() {
    return date('Y-m-d H:i:s');
}

function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// デバッグ用関数
function debug($data) {
    if (defined('DEBUG_MODE') && DEBUG_MODE) {
        echo '<pre>';
        print_r($data);
        echo '</pre>';
    }
}

// 初期化処理
session_start();

// カートの初期化（初回アクセス時）
if (!isset($_SESSION['cart_initialized'])) {
    $_SESSION['cart'] = [];
    $_SESSION['cart_initialized'] = true;
}

?> 