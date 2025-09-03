<?php
$css_file = 'styles/purchase.css';  // このページ専用CSS
require 'common/header.php';

// カートが空なら戻す
if (empty($_SESSION['products']) || !isset($_SESSION['customer']['id'])) {
    header('Location: products.php');
    exit();
}

try {
    // DB接続
    $pdo=new PDO('mysql:host=localhost;dbname=ss367069_ccdonuts;charset=utf8', 'ss367069_adachi', '12345asdfg');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // トランザクション開始（途中で失敗したら全部戻す）
    $pdo->beginTransaction();

    // ====== orders テーブルに注文情報を追加 ======
    $customer_id = $_SESSION['customer']['id'];
    $stmt = $pdo->prepare("INSERT INTO orders (customer_id, order_date) VALUES (?, NOW())");
    $stmt->execute([$customer_id]);

    // 最後に挿入された orders の ID を取得
    $order_id = $pdo->lastInsertId();

    // ====== order_details テーブルに商品情報を追加 ======
    foreach ($_SESSION['products'] as $product_id => $product) {
        $quantity = $product['count'];
        $stmt = $pdo->prepare("INSERT INTO order_details (order_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$order_id, $product_id, $quantity]);
    }

    // トランザクションを確定
    $pdo->commit();

    // カートを空にする
    unset($_SESSION['products']);

    // 完了メッセージ
    echo "<section class='lowerPage'>";
    echo "<h2>ご購入完了</h2>";
    echo "<div class='frame'>";
    echo '<p>ご購入ありがとうございました。</p>';
    echo '<p>注文番号：' . htmlspecialchars($order_id) . '</p>';
    echo '</div>';
    echo '<a href="index.php" class="lowerPageLink">ホームへ戻る</a>';
    echo "</section>";


} catch (Exception $e) {
    // エラー時はロールバック
    $pdo->rollBack();
    echo '<p>購入処理中にエラーが発生しました。</p>';
    echo '<p>' . htmlspecialchars($e->getMessage()) . '</p>';
    echo '<a href="cart.php" class="lowerPageLink">カートに戻る</a>';
}
?>

<?php require 'common/footer.php'?>