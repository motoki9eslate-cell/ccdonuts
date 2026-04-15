<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>C.C.Donuts</title>
    <link rel="stylesheet" href="common/reset.css">
    <link rel="stylesheet" href="styles/style.css">
    <script src="common/jquery-3.4.1.min.js"></script>
    <script src="scripts/main.js"></script>
</head>
<body>

<?php
$cart_count = 0;

if (isset($_SESSION['product']) && !empty($_SESSION['product'])) {
    foreach ($_SESSION['product'] as $item) {
        $cart_count += (int)$item['count'];
    }
}
?>

<header class="header">
    <div class="header-upper">
        <div class="header-container">

            <button class="hamburger" id="js-hamburger" type="button" aria-label="メニューを開く">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <div class="drawer-menu" id="js-drawer">
                <div class="drawer-inner">
                    <button class="drawer-close" id="js-close" type="button" aria-label="メニューを閉じる">
                        <span></span>
                        <span></span>
                    </button>

                    <div class="drawer-logo">
                        <a href="index.php">
                            <img src="Images/header_pc/logo-pc.png" alt="C.C.Donuts">
                        </a>
                    </div>

                    <nav class="drawer-nav">
                        <ul>
                            <li><a href="index.php">TOP</a></li>
                            <li><a href="index.php?page=list">商品一覧</a></li>
                            <li><a href="#">店舗紹介</a></li>
                            <li><a href="#">当サイトのポリシー</a></li>
                            <?php if (isset($_SESSION['customer'])): ?>
                                <li><a href="index.php?page=logout">ログアウト</a></li>
                            <?php else: ?>
                                <li><a href="index.php?page=login">ログイン</a></li>
                            <?php endif; ?>
                            <li>
                                <a href="index.php?page=cart" class="header-cart-link">
                                     <div class="header-cart-icon-wrap">
                                        
                                           <?php if ($cart_count > 0): ?>
                                              <span class="cart-count-badge"><?php echo $cart_count; ?></span>
                                           <?php endif; ?>
                                     </div>
                                     <span>カート</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

            <div class="drawer-overlay" id="js-overlay"></div>

            <div class="header-logo">
                <a href="index.php">
                    <img src="Images/header_pc/logo-pc.png" alt="C.C.Donuts">
                </a>
            </div>

            <nav class="header-nav">
                <?php if (isset($_SESSION['customer'])): ?>
                    <a href="index.php?page=logout" class="nav-item">
                        <img src="Images/header_pc/icon-login.svg" alt="" class="nav-icon">
                        <span class="nav-text">ログアウト</span>
                    </a>
                <?php else: ?>
                    <a href="index.php?page=login" class="nav-item">
                        <img src="Images/header_pc/icon-login.svg" alt="" class="nav-icon">
                        <span class="nav-text">ログイン</span>
                    </a>
                <?php endif; ?>
                    <?php
                    $cart_count = 0;
                    if (!empty($_SESSION['cart'])) {
                       foreach ($_SESSION['cart'] as $item) {
                          $cart_count += (int)$item['count'];
                       }
                    }
                ?>

                <a href="index.php?page=cart" class="nav-item cart-nav-item">
                   <img src="Images/header_pc/icon-cart.svg" alt="" class="nav-icon">
                   <span class="nav-text">カート</span>
                    <?php if ($cart_count > 0): ?>
                     <span class="cart-count-badge"><?php echo $cart_count; ?></span>
                   <?php endif; ?>
                </a>
                
            </nav>

        </div>
    </div>

    <div class="header-lower">
    <div class="search-group-container">
        <form action="index.php" method="get" class="search-group">
            <input type="hidden" name="page" value="search">
            <button type="submit" class="search-icon-frame" aria-label="検索">
                <img src="Images/header_pc/icon-search.svg" alt="">
            </button>
            <input type="text" name="keyword" class="search-input" placeholder="商品検索">
        </form>
    </div>
</div>
</header>