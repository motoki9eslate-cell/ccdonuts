<?php
/**
 * ログイン実行ロジック
 * このファイルは画面を表示せず、照合後にリダイレクトします
 */

// 1. 共通関数でDB接続（ccStaff, ccDonuts の設定を反映）
$pdo = get_db_connect();

// 2. フォームからの入力値取得
$mail = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($mail) || empty($password)) {
    $_SESSION['login_error'] = 'メールアドレスとパスワードを入力してください。';
    header('Location: index.php?page=login');
    exit();
}

// 3. SQL実行
// テーブル名はプロジェクトに合わせて 'customer' または 'customers' に調整してください
$sql = "SELECT * FROM customer WHERE mail = ? AND password = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$mail, $password]);
$customer = $stmt->fetch();

// 4. 判定
if ($customer) {
    // ログイン成功：セッションに必要な情報を格納
    $_SESSION['customer'] = [
        'id'         => $customer['id'],
        'name'       => $customer['name'],
        'postcode_a' => $customer['postcode_a'],
        'postcode_b' => $customer['postcode_b'],
        'address'    => $customer['address']
    ];
    
    // ログイン完了画面（またはTOP）へ遷移
    header('Location: index.php?page=login_complete');
    exit();

} else {
    // ログイン失敗：エラーメッセージを保持してログイン画面へ戻す
    $_SESSION['login_error'] = 'メールアドレスまたはパスワードが違います。';
    header('Location: index.php?page=login_complete');
    exit();
}