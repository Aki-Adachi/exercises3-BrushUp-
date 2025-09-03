<?php
$css_file = 'styles/purchase.css';  // このページ専用CSS
require 'common/header.php';
?>

<nav><a href="index.php">ホーム</a> ＞ <a href="cart.php">カート</a> ＞ 購入確認</nav>

<section class="lowerPage">
<h3>ご購入確認</h3>
<h5>ご購入商品</h5>

<?php
if(!empty($_SESSION['products'])) {
    $totalCount = 0;
    $subtotal = 0;

    foreach ($_SESSION['products'] as $id => $product) {
        $itemTotal = $product['price'] * $product['count']; // 商品ごとの合計

        echo '<dl class="confirmItem">';
        echo '<dt>商品名</dt>';
        echo '<dd>' . htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') . '</dd>';
        echo '<dt>数量</dt>';
        echo '<dd>' . $product['count'] . ' 個</dd>';
        echo '<dt>金額</dt>';
        echo '<dd>税込 ￥' . number_format($itemTotal) . '円</dd>';
        echo '<hr>';
        echo '</dl>';

        // 合計用に加算
        $totalCount += $product['count'];
        $subtotal   += $itemTotal;
    }

    echo '</div>';

    // 合計表示
    echo '<dl class="confirmItem">';
    echo '<dt class="total">合計数量</dt>';
    echo '<dd>' . $totalCount . ' 個</dd>';
    echo '<dt class="total">合計金額</dt>';
    echo '<dd>税込 ￥' . number_format($subtotal) . '</dd>';
    echo '</dl>';


    // ====== お届け先を表示 ======
    if (isset($_SESSION['customer']['id'])) {
        $user_id = $_SESSION['customer']['id'];

        // DB接続
        $pdo=new PDO('mysql:host=localhost;dbname=ss367069_ccdonuts;charset=utf8', 'ss367069_adachi', '12345asdfg');
        $stmt = $pdo->prepare("SELECT name, postcode_a, postcode_b, address FROM customers WHERE id = ?");
        $stmt->execute([$user_id]);
        $customer = $stmt->fetch();

        if ($customer) {
            echo '<h5>お届け先</h5>';
            echo '<dl class="confirmItem">';
            echo '<dt>お名前</dt>';
            echo '<dd>' . htmlspecialchars($customer['name'], ENT_QUOTES, 'UTF-8') . '</dd>';
            echo '<dt>郵便番号</dt>'; 
            echo '<dd>' . htmlspecialchars(str_pad($customer['postcode_a'], 3, '0', STR_PAD_LEFT), ENT_QUOTES, 'UTF-8')
                . '-' 
                . htmlspecialchars(str_pad($customer['postcode_b'], 4, '0', STR_PAD_LEFT), ENT_QUOTES, 'UTF-8')
                . '</dd>';
            echo '<dt>住所</dt>'; 
            echo '<dd>' . htmlspecialchars($customer['address'], ENT_QUOTES, 'UTF-8') . '</dd>';
            echo '</dl>';
        }
    }

    // 購入確定ボタン
    echo '<form action="purchaseOutput.php" method="post">';
    echo '<input type="submit" value="購入を確定する">';
    echo '<a href="loginInput.php" class="memberRegistration">ログインがまだの方はこちら</a>';
    echo '</form>';
    echo '<a href="cart.php" class="lowerPageLink">カートへ戻る</a>';

} else {
    echo '<p>カートに商品がありません。</p>';
    echo '<a href="products.php" class="lowerPageLink">商品一覧ページへ</a>';
}
?>

</section>

<?php require 'common/footer.php'?>