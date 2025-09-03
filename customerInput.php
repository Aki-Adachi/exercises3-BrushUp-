<?php
$css_file = 'styles/customer.css';  // このページ専用CSS
require 'common/header.php';
?>

<nav><a href="index.php">ホーム</a> ＞ <a href="customerInput.php">会員登録</a></nav>

<section class="lowerPage">
<h3>会員登録</h3>

<?php
// 入力値を初期化
$id = $name = $furigana = $postcode_a = $postcode_b = $address = $mail = $mail_confirm = $password = $password_confirm = '';
$errorMessage = '';

// 既にセッションに情報があればセット
if (isset($_SESSION['customer'])) {
    $id = $_SESSION['customer']['id'] ?? '';
    $name = $_SESSION['customer']['name'] ?? '';
    $furigana = $_SESSION['customer']['furigana'] ?? '';
    $postcode_a = $_SESSION['customer']['postcode_a'] ?? '';
    $postcode_b = $_SESSION['customer']['postcode_b'] ?? '';
    $address = $_SESSION['customer']['address'] ?? '';
    $mail = $_SESSION['customer']['mail'] ?? '';
    $password = $_SESSION['customer']['password'] ?? '';
}

// POST送信時の処理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $furigana = $_POST['furigana'];
    $postcode_a = $_POST['postcode_a'];
    $postcode_b = $_POST['postcode_b'];
    $address = $_POST['address'];
    $mail = $_POST['mail'];
    $mail_confirm = $_POST['mail_confirm'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // メールアドレス一致確認
    if ($mail !== $mail_confirm) {
        $errorMessage = 'メールアドレスが一致しません。';
    }
    // パスワード一致確認
    elseif ($password !== $password_confirm) {
        $errorMessage = 'パスワードが一致しません。';
    }

    // エラーがなければセッションに保存して確認ページへ
    if ($errorMessage === '') {
        $_SESSION['customer'] = [
            'name' => $name,
            'furigana' => $furigana,
            'postcode_a' => $postcode_a,
            'postcode_b' => $postcode_b,
            'address' => $address,
            'mail' => $mail,
            'password' => $password
        ];
        header('Location: customerConfirm.php');
        exit;
    }
}

// エラーメッセージ表示
if ($errorMessage !== '') {
    echo '<p class="erroeMessage">' . htmlspecialchars($errorMessage) . '</p>';
}

// フォーム表示
echo '<form action="" method="post" class="customers">';

echo '<p>お名前<span class="label">(必須)</span></p>';
echo '<input type="text" name="name" value="' . htmlspecialchars($name) . '" placeholder="山田　太郎" required>';

echo '<p>お名前(フリガナ)<span class="label">(必須)</span></p>';
echo '<input type="text" name="furigana" value="' . htmlspecialchars($furigana) . '" placeholder="ヤマダ　タロウ" required>';

echo '<p>郵便番号<span class="label">(必須)</span></p>';
echo '<div class="postcode">';
echo '<input type="text" name="postcode_a" value="' . htmlspecialchars($postcode_a) . '" pattern="^[0-9]{3}$" title="3桁の数字を入力してください" style="width: 60px;" placeholder="123" required>';
echo '<input type="text" name="postcode_b" value="' . htmlspecialchars($postcode_b) . '" pattern="^[0-9]{4}$" title="4桁の数字を入力してください" style="width: 100px; margin-left:4px;" placeholder="4567" required>';
echo '</div>';

echo '<p>住所<span class="label">(必須)</span></p>';
echo '<input type="text" name="address" value="' . htmlspecialchars($address) . '" required>';

echo '<p>メールアドレス<span class="label">(必須)</span></p>';
echo '<input type="text" name="mail" value="' . htmlspecialchars($mail) . '" pattern="^[^@]+@[^@]+\.[^@]+$" required title="正しいメールアドレス形式で入力してください（例: ○○○@○○○）">';

echo '<p>メールアドレス確認用<span class="label">(必須)</span></p>';
echo '<input type="text" name="mail_confirm" value="' . htmlspecialchars($mail_confirm) . '" pattern="^[^@]+@[^@]+\.[^@]+$" required title="正しいメールアドレス形式で入力してください（例: ○○○@○○○）">';

echo '<p>パスワード<span class="label">(必須)</span></p>';
echo '<div class="caution">半角英数字8文字以上20文字以内で入力してください。<br>※記号の使用はできません</div>';
echo '<input type="password" name="password" value="' . htmlspecialchars($password) . '" pattern="^[a-zA-Z0-9]{8,20}$" required title="半角英数字8～20文字で入力してください（記号不可）">';

echo '<p>パスワード確認用<span class="label">(必須)</span></p>';
echo '<input type="password" name="password_confirm" value="' . htmlspecialchars($password_confirm) . '" pattern="^[a-zA-Z0-9]{8,20}$" required title="半角英数字8～20文字で入力してください（記号不可）">';

echo '<input type="submit" value="入力確認する">';
echo '</form>';
echo '<a href="index.php" class="lowerPageLink">トップページへ戻る</a>';
?>


</section>

<?php require 'common/footer.php'?>