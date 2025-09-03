<?php
$css_file = 'styles/login.css';  // このページ専用CSS
require 'common/header.php';
?>

<nav><a href="index.php">ホーム</a> ＞ <a href="products.php">ログイン</a></nav>

<section class="lowerPage">
  <h3>ログイン</h3>
  <form action="loginOutput.php" method="post" class="frame login">
  <span>メールアドレス</span><br><input type="mail" name="mail"><br>
  <span>パスワード</span><br><input type="password" name="password"><br>
  <input type="submit" value="ログインする">
  </form>
  <a href="customerInput.php" class="lowerPageLink memberRegistration">会員登録がまだの方はこちら</a>
  <a href="index.php" class="lowerPageLink">トップページへ戻る</a>
</section>

<?php require 'common/footer.php'?>