<?php
session_start();

require_once 'common/common.php';
$pdo = get_db_connect();

// URLのパラメータ (?page=xxx) を取得。指定がなければ 'top'
$page = $_GET['page'] ?? 'top';

include 'common/header.php';

if ($page === 'top') {
    include 'top.php';
} elseif ($page === 'list') {
    include 'list.php';
} elseif ($page === 'login') {
    include 'login.php';        // ログイン入力
} elseif ($page === 'login_process') {
    include 'login_process.php'; // ログイン実行処理
} elseif ($page === 'login_complete') {
    include 'login_complete.php'; // ログイン完了
} elseif ($page === 'logout') {
    include 'logout.php';         // ログアウト入力
} elseif ($page === 'logout_process') {
    include 'logout_process.php'; // ログアウト実行処理
} elseif ($page === 'logout_confirm') {
    include 'logout_confirm.php'; // ログアウト確認
} elseif ($page === 'logout_complete') {
    include 'logout_complete.php'; // ログアウト完了処理
} elseif ($page === 'register') {
    include 'register.php';      // 新規登録入力
} elseif ($page === 'register_confirm') {
    include 'register_confirm.php'; // 登録内容確認
} elseif ($page === 'register_complete') {
    include 'register_complete.php'; // 登録完了
} elseif ($page === 'cart') {
    include 'cart.php';          // カート画面
} elseif ($page === 'card_register') {
    include 'card_register.php'; // カード登録
} elseif ($page === 'card_register_confirm') {
    include 'card_register_confirm.php'; // カード登録内容確認
} elseif ($page === 'card_register_complete') {
    include 'card_register_complete.php'; // カード登録完了
} elseif ($page === 'purchase') {
    include 'purchase.php'; // 購入内容確認
} elseif ($page === 'purchase_confirm') {
    include 'purchase_confirm.php'; // 購入最終確認
} elseif ($page === 'purchase_complete') {
    include 'purchase_complete.php'; // 購入完了
} elseif ($page === 'detail') {
    include 'detail.php';        // 商品詳細
} elseif ($page === 'search') {
    include 'search.php';       // 商品検索結果
} else {
    include 'top.php';           // トップページ
}

include 'common/footer.php';
?>