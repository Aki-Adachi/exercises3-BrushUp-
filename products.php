<?php
$css_file = 'styles/products.css';  // このページ専用CSS
require 'common/header.php';
?>


<nav><a href="index.php">ホーム</a> ＞ <a href="products.php">商品一覧</a></nav>
<h3>商品一覧</h3>
<section>
  <h4>メインメニュー</h4>
    <?php
    $pdo=new PDO('mysql:host=localhost;dbname=ss367069_ccdonuts;charset=utf8', 'ss367069_adachi', '12345asdfg');
    $sql = $pdo->query('SELECT * FROM products');
    echo '<div class="productList">';
    foreach ($sql as $row) {
      $name = htmlspecialchars($row['name']);
      $price = htmlspecialchars($row['price']);
      $id = htmlspecialchars($row['id']);
      $imagePath = 'images/' . $id . '.png';

      if ($id <= 6) {
        echo '<article class="product">';
        echo '<a href="detail.php?id=' . $id . '"><img src="' . $imagePath . '" alt="' . $name . 'の画像"></a>';
        echo '<p>' . $name . '</p>';
        echo '<p class="tax">税込 ￥' . $price . '円</p>';
        echo '<form action="cart.php" method="post">';
        echo '<input type="hidden" name="id" value="' . $id . '">';
        echo '<input type="hidden" name="name" value="' . $name . '">';
        echo '<input type="hidden" name="price" value="' . $price . '">';
        echo '<input type="hidden" name="count" value="1">'; // 1個追加（固定）
        echo '<input type="submit" value="カートに入れる" class="inCart">';
        echo '</form>';
        echo '</article>';
      }
    }
    echo '</div>';
    echo '</section>';
    echo '<h4>バラエティセット</h4>';
    $sql = $pdo->query('SELECT * FROM products');
    echo '<div class="productList">';
    foreach ($sql as $row) {
      $name = htmlspecialchars($row['name']);
      $price = htmlspecialchars($row['price']);
      $id = htmlspecialchars($row['id']);
      $imagePath = 'images/' . $id . '.png';

      if ($id >= 7 && $id <= 12) {
        echo '<div class="product">';
        echo    '<a href="detail.php?id=' . $id . '"><img src="' . $imagePath . '" alt="' . $name . 'の画像"></a>';
        echo    '<p>' . $name . '</p>';
        echo    '<p class="tax">税込 ￥' . $price . '円</p>';

        echo    '<form action="cart.php" method="post">';
        echo        '<input type="hidden" name="id" value="' . $id . '">';
        echo        '<input type="hidden" name="name" value="' . $name . '">';
        echo        '<input type="hidden" name="price" value="' . $price . '">';
        echo        '<input type="hidden" name="count" value="1">'; // 1個追加（固定）
        echo        '<input type="submit" value="カートに入れる" class="inCart">';
        echo    '</form>';

        echo '</div>';

        }
      }
    echo '</div>';
    ?>
<article>


<?php require 'common/footer.php'?>