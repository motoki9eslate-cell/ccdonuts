

<main class="main-content">
    <nav class="breadcrumb">
        <div class="breadcrumb-inner">
            <ol>
                <li><a href="index.php">TOP</a></li>
                <li>ログアウト</li>
            </ol>
        </div>
    </nav>

    <div class="user-greeting">
        <div class="greeting-container">
            <span class="greeting-text">ようこそ <?php echo h($_SESSION['customer']['name']); ?> 様</span>
        </div>
    </div>

    <section class="logout-section">
        <div class="content-inner">
            <h1 class="page-title">ログアウト</h1>
            
            <div class="confirm-container">
                <p class="confirm-text">ログアウトしますか？</p>
                
                <div class="button-group">
                    <a href="index.php?page=logout_action" class="btn-main">ログアウトする</a>
                    <a href="javascript:history.back();" class="btn-sub">戻る</a>
                </div>
            </div>
        </div>
    </section>
</main>