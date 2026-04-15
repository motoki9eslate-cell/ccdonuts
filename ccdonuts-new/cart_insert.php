<?php
session_start();

$products = [
    1 => ['name' => 'CCドーナツ 当店オリジナル（5個入り）', 'price' => 1500, 'image' => 'list1.jpg'],
    2 => ['name' => 'チョコレートデライト（5個入り）', 'price' => 1600, 'image' => 'list2.jpg'],
    3 => ['name' => 'キャラメルクリーム（5個入り）', 'price' => 1600, 'image' => 'list3.jpg'],
    4 => ['name' => 'プレーンクラシック（5個入り）', 'price' => 1500, 'image' => 'list4.jpg'],
    5 => ['name' => '【新作】サマーシトラス（5個入り）', 'price' => 1600, 'image' => 'list5.jpg'],
    6 => ['name' => 'ストロベリークラッシュ（5個入り）', 'price' => 1800, 'image' => 'list6.jpg'],
    7 => ['name' => 'フルーツドーナツセット（12個入り）', 'price' => 3500, 'image' => 'list7.jpg'],
    8 => ['name' => 'フルーツドーナツセット（14個入り）', 'price' => 4000, 'image' => 'list8.jpg'],
    9 => ['name' => 'ベストセレクションボックス（4個入り）', 'price' => 1200, 'image' => 'list9.jpg'],
    10 => ['name' => 'クラッシュボックス（7個入り）', 'price' => 2400, 'image' => 'list10.jpg'],
    11 => ['name' => 'クリームボックス（4個入り）', 'price' => 1400, 'image' => 'list11.jpg'],
    12 => ['name' => 'クリームボックス（9個入り）', 'price' => 2800, 'image' => 'list12.jpg'],
];

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$count = isset($_POST['count']) ? (int)$_POST['count'] : 1;

if (!isset($products[$id])) {
    header('Location: index.php?page=list');
    exit;
}

if ($count < 1) {
    $count = 1;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['count'] += $count;
} else {
    $_SESSION['cart'][$id] = [
        'id' => $id,
        'name' => $products[$id]['name'],
        'price' => $products[$id]['price'],
        'image' => $products[$id]['image'],
        'count' => $count,
    ];
}

/* 直前のページへ戻す */
$back = $_SERVER['HTTP_REFERER'] ?? 'index.php?page=list';
header('Location: ' . $back);
exit;
?>