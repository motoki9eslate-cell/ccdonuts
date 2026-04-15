<?php
require_once 'common.php';

$pdo = get_db_connect();

$keyword = trim($_GET['keyword'] ?? '');

/* まず完全一致を探す */
if ($keyword !== '') {
    $exact_sql = "SELECT * FROM products WHERE name = ?";
    $exact_stmt = $pdo->prepare($exact_sql);
    $exact_stmt->execute([$keyword]);
    $exact_product = $exact_stmt->fetch();

    /* 完全一致したら商品詳細ページへ飛ばす */
    if ($exact_product) {
        header('Location: index.php?page=detail&id=' . (int)$exact_product['id']);
        exit;
    }

    /* 完全一致しなければ部分一致で一覧表示 */
    $sql = "SELECT * FROM products WHERE name LIKE ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['%' . $keyword . '%']);
} else {
    $stmt = $pdo->query("SELECT * FROM products");
}

$products = $stmt->fetchAll();
?>

<main class="product-page">
    <div class="product-page-header">
        <div class="container">
            <nav class="breadcrumb-wrapper">
                <div class="breadcrumb-flex">
                    <ul class="breadcrumb">
                        <li><a href="index.php">TOP</a></li>
                        <li>商品一覧</li>
                    </ul>
                    <div class="user-welcome">
                        ようこそ
                        <?php echo isset($_SESSION['customer']['name']) ? h($_SESSION['customer']['name']) : 'ゲスト'; ?>
                        様
                    </div>
                </div>
            </nav>

            <section class="page-header">
                <p class="page-en-title">Product List</p>
                <h1 class="page-main-title">
                    <?php echo $keyword !== '' ? '「' . h($keyword) . '」の検索結果' : '商品一覧'; ?>
                </h1>
            </section>
        </div>
    </div>

    <div class="container">
        <div class="product-list-container">

            <form action="index.php" method="get" class="search-form">
              <input type="hidden" name="page" value="products">
              <input type="text" name="keyword" value="<?php echo h($keyword); ?>" placeholder="商品名で検索">
              <button type="submit">検索</button>
            </form>

            <?php if (empty($products)): ?>
                <p class="no-results">該当する商品が見つかりませんでした。</p>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $row): ?>
                        <div class="product-card">
                            <a href="index.php?page=detail&id=<?php echo (int)$row['id']; ?>" class="product-link">
                                <div class="product-image">
                                    <img src="Images/list_pc/<?php echo h($row['image']); ?>" alt="<?php echo h($row['name']); ?>">
                                </div>
                                <div class="product-info">
                                    <h3 class="product-name"><?php echo h($row['name']); ?></h3>
                                    <p class="product-price">税込 ￥<?php echo number_format($row['price']); ?></p>
                                </div>
                            </a>

                            <form action="cart_insert.php" method="post" class="cart-form js-cart-form">
    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
    <input type="hidden" name="count" value="1">
    <button type="submit" class="btn-cart">カートに入れる</button>
</form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</main>