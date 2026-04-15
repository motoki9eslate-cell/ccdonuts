<?php
/**
 * ログアウト実行ロジック
 * index.php?page=logout_process で呼び出されます
 */

// 1. ログイン中であれば、セッションからユーザー情報を消去する
// index.php で session_start() 済みなので、ここでは書きません。
if (isset($_SESSION['customer'])) {
    unset($_SESSION['customer']);
}

// 2. カートの中身をどうするか（仕様に合わせて選択）
// ログアウトしてもカートを残したい場合は、下の行はコメントアウトのままでOKです。
// unset($_SESSION['cart']); 

// 3. ログアウト完了画面へリダイレクト
// 司令塔を通すため、index.php?page=... の形式で指定します。
header('Location: index.php?page=logout_complete');
exit();