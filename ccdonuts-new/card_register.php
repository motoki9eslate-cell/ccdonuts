<main class="register-page">

  <div class="login-breadcrumb-wrap">
    <div class="container">
      <nav class="login-breadcrumb">
        <ol>
          <li><a href="index.php">TOP</a></li>
          <li><a href="index.php?page=cart">カート</a></li>
          <li><a href="index.php?page=purchase_confirm">購入確認</a></li>
          <li>カード情報</li>
        </ol>
      </nav>
    </div>
  </div>

  <div class="login-welcome-wrap">
    <div class="container">
      <p class="login-welcome">ドーナツ太郎　様</p>
    </div>
  </div>

  <section class="register-section">
    <div class="container">

      <h1 class="login-title">カード情報登録</h1>

      <div class="register-form-box">
        <form action="index.php?page=card_register_confirm" method="post" class="register-form">

          <div class="register-form-group">
            <label>お名前 <span>（必須）</span></label>
            <input type="text" value="ドーナツ太郎">
          </div>

          <div class="register-form-group">
            <label>カード番号 <span>（必須）</span></label>
            <input type="text" value="123456789123">
          </div>

          <div class="register-form-group">
            <label>カード会社 <span>（必須）</span></label>
            <div class="card-brand-row">
              <label class="card-brand-item">
                <input type="radio" name="brand" checked>
                <span>JCB</span>
              </label>
              <label class="card-brand-item">
                <input type="radio" name="brand">
                <span>Visa</span>
              </label>
              <label class="card-brand-item">
                <input type="radio" name="brand">
                <span>Mastercard</span>
              </label>
            </div>
          </div>

          <div class="register-form-group">
            <label>有効期限 <span>（必須）</span></label>
            <div class="card-expire-row">
              <div class="card-expire-col">
                <input type="text" value="4" class="card-expire-input">
                <span>月</span>
              </div>
              <div class="card-expire-col">
                <input type="text" value="25" class="card-expire-input">
                <span>年</span>
              </div>
            </div>
          </div>

          <div class="register-form-group">
            <label>セキュリティコード <span>（必須）</span></label>
            <input type="text" value="123456">
          </div>

          <div class="register-btn-wrap">
            <button type="submit" class="register-btn">入力確認する</button>
          </div>

        </form>
      </div>

    </div>
  </section>

</main>