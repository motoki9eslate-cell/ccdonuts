<?php
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;

$products = [
    1 => [
        'name' => 'CCドーナツ 当店オリジナル（5個入り）',
        'price' => 1500,
        'image' => 'list1.jpg',
        'description' => '当店のオリジナル商品、CCドーナツは、サクサクの食感が特徴のプレーンタイプのドーナツです。素材にこだわり、丁寧に揚げた生地は軽やかでサクッとした食感が楽しめます。一口食べれば、口の中に広がる甘くて香ばしい香りと、口どけの良い食感が感じられます。'
    ],
    2 => [
        'name' => 'チョコレートデライト（5個入り）',
        'price' => 1600,
        'image' => 'list2.jpg',
        'description' => 'チョコレートのコクを楽しめる人気商品です。'
    ],
    3 => [
        'name' => 'キャラメルクリーム（5個入り）',
        'price' => 1600,
        'image' => 'list3.jpg',
        'description' => 'キャラメルの甘さと香ばしさが広がるドーナツです。'
    ],
    4 => [
        'name' => 'プレーンクラシック（5個入り）',
        'price' => 1500,
        'image' => 'list4.jpg',
        'description' => 'シンプルで飽きのこない定番の味わいです。'
    ],
    5 => [
        'name' => '【新作】サマーシトラス（5個入り）',
        'price' => 1600,
        'image' => 'list5.jpg',
        'description' => '爽やかなシトラス風味が楽しめる新作です。'
    ],
    6 => [
        'name' => 'ストロベリークラッシュ（5個入り）',
        'price' => 1800,
        'image' => 'list6.jpg',
        'description' => 'いちごの甘酸っぱさが魅力の人気商品です。'
    ],
    7 => [
        'name' => 'フルーツドーナツセット（12個入り）',
        'price' => 3500,
        'image' => 'list7.jpg',
        'description' => '色とりどりのフルーツドーナツを詰め合わせた人気セットです。みんなでシェアするのにもぴったりです。'
    ],
    8 => [
        'name' => 'フルーツドーナツセット（14個入り）',
        'price' => 4000,
        'image' => 'list8.jpg',
        'description' => '華やかなフルーツドーナツをたっぷり楽しめるセットです。'
    ],
    9 => [
        'name' => 'ベストセレクションボックス（4個入り）',
        'price' => 1200,
        'image' => 'list9.jpg',
        'description' => '人気の味を詰め合わせたおすすめボックスです。'
    ],
    10 => [
        'name' => 'クラッシュボックス（7個入り）',
        'price' => 2400,
        'image' => 'list10.jpg',
        'description' => '食べ応えのあるアソートセットです。'
    ],
    11 => [
        'name' => 'クリームボックス（4個入り）',
        'price' => 1400,
        'image' => 'list11.jpg',
        'description' => 'クリーム系ドーナツを楽しめるセットです。'
    ],
    12 => [
        'name' => 'クリームボックス（9個入り）',
        'price' => 2800,
        'image' => 'list12.jpg',
        'description' => 'たっぷり入ったクリーム好き向けセットです。'
    ],
];

$product = $products[$id] ?? $products[1];
?>

<main class="detail-page">

  <div class="detail-breadcrumb-wrap">
    <div class="container">
      <nav class="detail-breadcrumb">
        <ol>
          <li><a href="index.php">TOP</a></li>
          <li><a href="index.php?page=list">商品一覧</a></li>
          <li><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></li>
        </ol>
      </nav>
    </div>
  </div>

  <div class="detail-welcome-wrap">
    <div class="container">
      <p class="detail-welcome">
        ようこそ　<?php echo htmlspecialchars($_SESSION['customer']['name'] ?? 'ゲスト', ENT_QUOTES, 'UTF-8'); ?>様
      </p>
    </div>
  </div>

  <section class="detail-section">
    <div class="container">
      <div class="detail-flex">

        <div class="detail-image-area">
          <img src="Images/list_pc/<?php echo htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>

        <div class="detail-info-area">
          <h1 class="detail-title"><?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?></h1>

          <div class="detail-line"></div>

          <p class="detail-text"><?php echo htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8'); ?></p>

          <div class="detail-line"></div>

          <p class="detail-price">税込 ￥<?php echo number_format($product['price']); ?></p>

          <form action="cart_insert.php" method="post" class="detail-cart-form">
            <input type="hidden" name="id" value="<?php echo $id; ?>">

            <div class="detail-buy-row">
              <div class="detail-quantity-wrap">
                <input type="number" name="count" value="1" min="1" class="detail-quantity-input">
                <span class="detail-quantity-unit">個</span>
              </div>

              <button type="submit" class="detail-cart-btn">カートに入れる</button>

              <button type="button" class="detail-favorite-btn js-favorite-btn" aria-label="お気に入り">♡</button>
            </div>
          </form>
        </div>

      </div>
    </div>
  </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const favBtn = document.querySelector('.js-favorite-btn');
  if (favBtn) {
    favBtn.addEventListener('click', function () {
      favBtn.classList.toggle('is-active');
    });
  }
});
</script>