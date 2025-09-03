<?php
$css_file = 'styles/.css';  // このページ専用CSS
require 'common/header.php';
?>

<section class="lowerPage">
<?php
  unset($_SESSION['products'][$_REQUEST['id']]);
  echo '<div class=frame>';
  echo 'カートから商品を削除しました。';
  echo '</div>';
  echo '<a href="cart.php" class="lowerPageLink">カートへ戻る</a>';
  echo '<a href="index.php" class="lowerPageLink">トップページへ戻る</a>';
?>
</section>

<?php require 'common/footer.php'?>