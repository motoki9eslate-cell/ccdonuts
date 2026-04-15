<main class="login-page">

  <div class="login-breadcrumb-wrap">
    <div class="container">
      <nav class="login-breadcrumb">
        <ol>
          <li><a href="index.php">TOP</a></li>
          <li>ログイン</li>
        </ol>
      </nav>
    </div>
  </div>

  <div class="login-welcome-wrap">
    <div class="container">
      <p class="login-welcome">ようこそ　ゲスト様</p>
    </div>
  </div>

  <section class="login-section">
    <div class="container">

      <h1 class="login-title">ログイン</h1>

      <div class="login-box">
        <form action="index.php?page=login_complete" method="post" class="login-form">

          <div class="login-form-group">
            <label for="email">メールアドレス</label>
            <input type="email" id="email" name="email" value="123@gmail.com">
          </div>

          <div class="login-form-group">
            <label for="password">パスワード</label>
            <input type="password" id="password" name="password" value="123456">
          </div>

          <div class="login-btn-wrap">
            <button type="submit" class="login-btn">ログインする</button>
          </div>

        </form>
      </div>

      <div class="register-link-wrap">
        <a href="index.php?page=register" class="register-link">会員登録はこちら</a>
      </div>

    </div>
  </section>

</main>