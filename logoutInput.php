<?php
$css_file = 'styles/.css';  // このページ専用CSS
require 'common/header.php';
?>

<div class="lowerPage">
<div class=frame>
<p>ログアウトしますか？</p><br>
<a href="logoutOutput.php" class=logout>ログアウト</a>
</div>
<a href="cart.php" class="lowerPageLink">購入確認ページへ進む</a></p>
<a href="index.php" class="lowerPageLink">トップページへ戻る</a>
</div>

<?php require 'common/footer.php'?>