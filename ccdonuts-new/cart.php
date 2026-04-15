<?php
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    $id = (int)($_POST['id'] ?? 0);
    $count = (int)($_POST['count'] ?? 1);

    if (isset($_SESSION['cart'][$id])) {
        if ($count <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id]['count'] = $count;
        }
    }

    header('Location: index.php?page=cart');
    exit;
}

$cart_items = $_SESSION['cart'];
$total_count = 0;
$total_price = 0;

foreach ($cart_items as $item) {
    $total_count += (int)$item['count'];
    $total_price += (int)$item['price'] * (int)$item['count'];
}
?>

<main class="cart-page">

  <div class="cart-breadcrumb-wrap">
    <div class="container">
      <nav class="cart-breadcrumb">
        <ol>
          <li><a href="index.php">TOP</a></li>
          <li>カート</li>
        </ol>
      </nav>
    </div>
  </div>

  <div class="cart-welcome-wrap">
    <div class="container">
      <p class="cart-welcome">
        <?php echo htmlspecialchars($_SESSION['customer']['name'] ?? 'ドーナツ太郎', ENT_QUOTES, 'UTF-8'); ?>　様
      </p>
    </div>
  </div>

  <section class="cart-section">
    <div class="container">

      <div class="cart-summary-box">
        <p class="cart-summary-count">現在　商品<?php echo $total_count; ?>点</p>
        <p class="cart-summary-price">ご注文小計：税込 <span>¥<?php echo number_format($total_price); ?></span></p>
        <a href="index.php?page=purchase" class="cart-confirm-btn">購入確認へ進む</a>
      </div>

      <?php foreach ($cart_items as $item): ?>
        <div class="cart-item">
          <div class="cart-item-image">
            <img src="Images/list_pc/<?php echo htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
          </div>

          <div class="cart-item-info">
            <h2 class="cart-item-title"><?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <div class="cart-item-line"></div>

            <div class="cart-item-row">
              <p class="cart-item-price">税込 ￥<?php echo number_format($item['price'] * $item['count']); ?></p>

              <form action="index.php?page=cart" method="post" class="cart-update-form">
                <input type="hidden" name="update_cart" value="1">
                <input type="hidden" name="id" value="<?php echo $item['id']; ?>">

                <div class="cart-quantity-area">
                  <label>数量</label>
                  <input type="number" name="count" value="<?php echo (int)$item['count']; ?>" min="1">
                  <span>個</span>
                </div>

                <div class="cart-recalc-wrap">
                  <button type="submit" class="cart-recalc-btn">再計算</button>
                </div>
              </form>
            </div>

            <div class="cart-delete-wrap">
              <a href="cart_delete.php?id=<?php echo $item['id']; ?>" class="cart-delete-link">削除する</a>
            </div>

            <div class="cart-item-line bottom-line"></div>
          </div>
        </div>
      <?php endforeach; ?>

      <div class="cart-summary-box bottom-summary">
        <p class="cart-summary-count">現在　商品<?php echo $total_count; ?>点</p>
        <p class="cart-summary-price">ご注文小計：税込 <span>¥<?php echo number_format($total_price); ?></span></p>
        <a href="index.php?page=purchase" class="cart-confirm-btn">購入確認へ進む</a>
      </div>

      <div class="cart-continue-wrap">
        <a href="index.php" class="cart-continue-btn">買い物を続ける</a>
      </div>

    </div>
  </section>

</main>