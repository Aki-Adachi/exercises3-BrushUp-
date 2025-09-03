<?php
$css_file = 'styles/index.css';  // このページ専用CSS
require 'common/header.php';

// DB接続
$pdo=new PDO('mysql:host=localhost;dbname=ss367069_ccdonuts;charset=utf8', 'ss367069_adachi', '12345asdfg');

// 人気ランキングを取得（購入数順）
$sql = $pdo->prepare("
    SELECT 
        p.id,
        p.name,
        p.price,
        p.introduction,
        COALESCE(SUM(od.quantity), 0) AS total_sold
    FROM 
        products p
    LEFT JOIN 
        order_details od ON p.id = od.product_id
    GROUP BY 
        p.id
    ORDER BY 
        total_sold DESC
    LIMIT 6
");
$sql->execute();
$rankingProducts = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<img src="images/hero.png">
<section class="section1">
  <div class="introduction">
    <a href="detail.php?id=5"><img src="images/new.png"></a>
    <a href="" class="donutsLife"><img src="images/donutsLife.png"></a>
  </div>
  <a href="products.php" class="banner"><img src="images/banner.png"></a>
</section>
<section class="section2">
  <h1>Philosophy</h1>
  <p>私たちの信念</p>
  <h2>"Creating Connections"</h2>
  <p>ドーナツでつながる</p>
</section>

<section class="section3">
<h3>人気ランキング</h3>
  <div class="productList">
    <?php 
      // 上位6件だけに絞る
      $topProducts = array_slice($rankingProducts, 0, 6); 
      foreach ($topProducts as $product): 
    ?>
    <article class="product">
        <a href="detail.php?id=<?= $product['id'] ?>"><img src="images/<?= $product['id'] ?>.png"></a>
        <p><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></p>
        <p class="tax">税込  ￥<?= number_format($product['price']) ?></p>
        <form method="post" action="cart.php">
            <input type="hidden" name="id" value="<?= $product['id'] ?>">
            <input type="hidden" name="name" value="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="price" value="<?= $product['price'] ?>">
            <input type="hidden" name="count" value="1">
            <input type="submit" value="カートに入れる" class="inCart">
        </form>
    </article>
  <?php endforeach; ?>
  </div>
</section>

<?php require 'common/footer.php'?>