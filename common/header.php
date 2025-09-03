<?php session_start(); ?>
<!DOCTYPE html>
<html lang = "ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="stylesheet" href="common/reset.css">
    <link rel="stylesheet" href="styles/common.css">

    <?php
    // ページ固有CSSがあれば読み込む
    if (isset($css_file)) {
        echo '<link rel="stylesheet" href="' . htmlspecialchars($css_file, ENT_QUOTES, 'UTF-8') . '">';
    }
    ?>

    <title>C.C.Donuts</title>
</head>
<body>
    <header>


            <!-- チェックボックスで制御 -->
        <input type="checkbox" id="menu-toggle">

        <!-- ハンバーガーアイコン -->
        <label for="menu-toggle" class="hamburger">
        <span></span>
        <span></span>
        <span></span>
        </label>

        <!-- メニュー -->
        <div class="slideMenu">
            <label for="menu-toggle" class="closeBtn">✕</label>
            <img src="images/logo.png">
            <ul>
                <li><a href="index.php">TOP</a></li>
                <li><a href="products.php">商品一覧</a></li>
                <li><a href="index.php">よくある質問</a></li>
                <li><a href="index.php">お問い合わせ</a></li>
                <li><a href="index.php">当サイトのポリシー</a></li>
            </ul>
        </div>


        <a href="index.php"><img src="images/logo.png" alt="シーシードーナッツのロゴ画像" class="logo"></a>
        <div class="headerMenu">
            <?php if (isset($_SESSION['customer'])): ?>
                <!-- ログインしている場合はログアウト表示 -->
                <a href="logoutInput.php">
                    <img src="images/SPlogin.png" alt="ログアウト" class="sp">
                    <img src="images/PClogin.png" alt="ログアウト" class="pc">
                    ログアウト
                </a>
            <?php else: ?>
                <!-- ログインしていない場合はログイン表示 -->
                <a href="loginInput.php">
                    <img src="images/SPlogin.png" alt="ログイン" class="sp">
                    <img src="images/PClogin.png" alt="ログイン" class="pc">
                    ログイン
                </a>
            <?php endif; ?>

            <a href="cart.php">
                <img src="images/SPcart.png" alt="カート" class="sp">
                <img src="images/PCcart.png" alt="カート" class="pc">
                カート
            </a>
        </div>
        <div class="search">
        <form action="search.php" method="post">
            <div class="searchButton"><input type="image" src="images/search.png" alt="検索"></div>
            <input type="text" name="search">
        </form>
        </div>
        </header>
    <main>
    <p class="welcome">
        <?php
        if (isset($_SESSION['customer'])) {
            echo 'ようこそ　', htmlspecialchars($_SESSION['customer']['name']) . ' 様';
        } else {
            echo 'ようこそ　ゲスト様';
        }
        ?>
    </p>