<?php
$css_file = 'styles/customer.css';  // このページ専用CSS
require 'common/header.php';

// セッションにデータが無ければ入力ページに戻す
if (!isset($_SESSION['customer'])) {
    header('Location: customerInput.php');
    exit;
}

$customer = $_SESSION['customer'];
?>

<nav><a href="index.php">ホーム</a> ＞ <a href="customerInput.php">会員登録</a> ＞ 入力確認</nav>

<section class="lowerPage">
<h3>入力確認</h3>

<form action="customerOutput.php" method="post" class="customers">
    <p>お名前<br>
        <div class="confirm"><?= htmlspecialchars($customer['name'], ENT_QUOTES, 'UTF-8') ?></div>
    </p>
    <input type="hidden" name="name" value="<?= htmlspecialchars($customer['name'], ENT_QUOTES, 'UTF-8') ?>">

    <p>お名前(フリガナ)<br>
        <div class="confirm"><?= htmlspecialchars($customer['furigana'], ENT_QUOTES, 'UTF-8') ?></div>
    </p>
    <input type="hidden" name="furigana" value="<?= htmlspecialchars($customer['furigana'], ENT_QUOTES, 'UTF-8') ?>">

    <p>郵便番号<br>
        <div class="confirm"><?= htmlspecialchars($customer['postcode_a'], ENT_QUOTES, 'UTF-8') ?> - <?= htmlspecialchars($customer['postcode_b'], ENT_QUOTES, 'UTF-8') ?></div>
    </p>
    <input type="hidden" name="postcode_a" value="<?= htmlspecialchars($customer['postcode_a'], ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="postcode_b" value="<?= htmlspecialchars($customer['postcode_b'], ENT_QUOTES, 'UTF-8') ?>">

    <p>住所<br>
        <div class="confirm"><?= htmlspecialchars($customer['address'], ENT_QUOTES, 'UTF-8') ?></div>
    </p>
    <input type="hidden" name="address" value="<?= htmlspecialchars($customer['address'], ENT_QUOTES, 'UTF-8') ?>">

    <p>メールアドレス<br>
        <div class="confirm"><?= htmlspecialchars($customer['mail'], ENT_QUOTES, 'UTF-8') ?></div>
    </p>
    <input type="hidden" name="mail" value="<?= htmlspecialchars($customer['mail'], ENT_QUOTES, 'UTF-8') ?>">

    <p>パスワード<br>
        <div class="confirm"><?= htmlspecialchars($customer['password'], ENT_QUOTES, 'UTF-8') ?></div>
    </p>
    <input type="hidden" name="password" value="<?= htmlspecialchars($customer['password'], ENT_QUOTES, 'UTF-8') ?>">

    <input type="submit" value="登録する">
</form>

<a href="customerInput.php" class="lowerPageLink">会員登録画面へ戻る</a>
<a href="index.php" class="lowerPageLink">トップページへ戻る</a>

</section>

<?php require 'common/footer.php'; ?>