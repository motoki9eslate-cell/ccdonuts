<?php
require_once 'common/common.php';
$pdo = get_db_connect();

$keyword = trim($_GET['keyword'] ?? '');

if ($keyword === '') {
    header('Location: index.php?page=list');
    exit;
}

/* 1. まず完全一致を探す */
$sql = "SELECT id, name FROM products WHERE name = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$keyword]);
$exact = $stmt->fetch(PDO::FETCH_ASSOC);

if ($exact) {
    header('Location: index.php?page=detail&id=' . $exact['id']);
    exit;
}

/* 2. 完全一致がなければ部分一致結果ページへ */
header('Location: index.php?page=products&keyword=' . urlencode($keyword));
exit;
?>