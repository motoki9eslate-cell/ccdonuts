<main class="register-page">

  <div class="login-breadcrumb-wrap">
    <div class="container">
      <nav class="login-breadcrumb">
        <ol>
          <li><a href="index.php">TOP</a></li>
          <li><a href="index.php?page=login">ログイン</a></li>
          <li>会員登録</li>
        </ol>
      </nav>
    </div>
  </div>

  <div class="login-welcome-wrap">
    <div class="container">
      <p class="login-welcome">ようこそ　ゲスト様</p>
    </div>
  </div>

  <section class="register-section">
    <div class="container">

      <h1 class="login-title">会員登録</h1>

      <div class="register-form-box">
        <form action="index.php?page=register_confirm" method="post" class="register-form">

          <div class="register-form-group">
            <label>お名前 <span>（必須）</span></label>
            <input type="text" value="ドーナツ太郎">
          </div>

          <div class="register-form-group">
            <label>お名前（フリガナ） <span>（必須）</span></label>
            <input type="text" value="ドーナツタロウ">
          </div>

          <div class="register-form-group">
            <label>郵便番号 <span>（必須）</span></label>
            <div class="register-zip-row">
              <input type="text" value="123" class="zip-input zip-first">
              <input type="text" value="4567" class="zip-input zip-second">
            </div>
          </div>

          <div class="register-form-group">
            <label>住所 <span>（必須）</span></label>
            <input type="text" value="千葉県〇〇市中央1-1-1">
          </div>

          <div class="register-form-group">
            <label>メールアドレス <span>（必須）</span></label>
            <input type="email" value="123@gmail.com">
          </div>

          <div class="register-form-group">
            <label>メールアドレス確認用 <span>（必須）</span></label>
            <input type="email" value="123@gmail.com">
          </div>

          <div class="register-form-group">
            <label>パスワード <span>（必須）</span></label>
            <p class="register-note">半角英数字8文字以上20文字以内で入力してください。※記号の使用はできません</p>
            <input type="password" value="123456abcd">
          </div>

          <div class="register-form-group">
            <label>パスワード確認用 <span>（必須）</span></label>
            <input type="password" value="123456abcd">
          </div>

          <div class="register-btn-wrap">
            <button type="submit" class="register-btn">入力確認する</button>
          </div>

        </form>
      </div>

    </div>
  </section>

</main>