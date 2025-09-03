<?php
$css_file = 'styles/detail.css';  
require 'common/header.php';

$pdo=new PDO('mysql:host=localhost;dbname=ss367069_ccdonuts;charset=utf8', 'ss367069_adachi', '12345asdfg');

$sql = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$sql->execute([$_REQUEST['id']]);

foreach ($sql as $row) {
    echo '<nav>';
    echo '<a href="index.php">ホーム</a> ＞ ';
    echo '<a href="products.php">商品一覧</a> ＞ ';
    echo htmlspecialchars($row['name']);
    echo '</nav>';

    echo '<div class="detail">';
    echo '<p><img alt="', htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'), 
         '" src="images/', $row['id'], '.png" class="detailImg"></p>';
    echo '<div class="productTool">';
    
    echo '<form action="cart.php" method="post">';
    echo '<p class="productName">', htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'), '</p>';
    echo '<hr style="color:#E6CCB2;">';
    echo '<p class="productDetail">', nl2br(htmlspecialchars($row['introduction'], ENT_QUOTES, 'UTF-8')), '</p>';
    echo '<hr style="color:#E6CCB2;">';
    echo '<p class="tax">税込 ￥', number_format($row['price']), '円</p>';

    echo '<div class="operation">';
    echo '<p><input type="number" name="count" value="1" min="1" max="99"> 個</p>';
    echo '<input type="hidden" name="id" value="', $row['id'], '">';
    echo '<input type="hidden" name="name" value="', htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'), '">';
    echo '<input type="hidden" name="introduction" value="', htmlspecialchars($row['introduction'], ENT_QUOTES, 'UTF-8'), '">';
    echo '<input type="hidden" name="price" value="', $row['price'], '">';
    echo '<input type="submit" value="カートに入れる">';
    echo '</form>';

    // お気に入りボタン例
    echo '<a href="index.php?id=', $row['id'], '"><img src="images/favorite.png" alt="お気に入り"></a>';

    echo '</div>'; // .operation
    echo '</div>'; // .productTool
    echo '</div>'; // .detail
}

require 'common/footer.php';
?>