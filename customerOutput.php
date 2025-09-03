<?php
$css_file = 'styles/customer.css';  // このページ専用CSS
require 'common/header.php';

// セッションにデータがなければ入力ページへ戻す
if (!isset($_SESSION['customer'])) {
    header('Location: customerInput.php');
    exit;
}

// DB接続
try {
    $pdo=new PDO('mysql:host=localhost;dbname=ss367069_ccdonuts;charset=utf8', 'ss367069_adachi', '12345asdfg');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "DB接続エラー: " . htmlspecialchars($e->getMessage());
    exit;
}

// セッションからデータを取得
$customer = $_SESSION['customer'];
$name       = $customer['name']       ?? '';
$furigana   = $customer['furigana']   ?? '';
$postcode_a = $customer['postcode_a'] ?? '';
$postcode_b = $customer['postcode_b'] ?? '';
$address    = $customer['address']    ?? '';
$mail       = $customer['mail']       ?? '';
$password   = $customer['password']   ?? '';

// 簡単なバリデーション
$errors = [];
if ($name === '')       $errors[] = "お名前を入力してください。";
if ($furigana === '')   $errors[] = "フリガナを入力してください。";
if ($postcode_a === '' || $postcode_b === '') $errors[] = "郵便番号を入力してください。";
if ($address === '')    $errors[] = "住所を入力してください。";
if ($mail === '')       $errors[] = "メールアドレスを入力してください。";
if ($password === '')   $errors[] = "パスワードを入力してください。";

// エラーがあれば表示して終了
if (!empty($errors)) {
	echo "<section class='lowerPage'>";
	echo "<h3>入力エラー</h3>";
	echo "<div class='frame'>";
    foreach ($errors as $e) {
        echo htmlspecialchars($e, ENT_QUOTES, 'UTF-8');
    }
	echo "</div>";
    echo "<a href='customerInput.php'>入力画面に戻る</a>";
	echo "</section>";
    exit;
}

// メールアドレス重複チェック
$stmt = $pdo->prepare("SELECT id FROM customers WHERE mail = ?");
$stmt->execute([$mail]);
if ($stmt->fetch()) {
	echo "<section class='lowerPage'>";
	echo "<h2>登録エラー</h2>";
	echo "<div class='frame'>";
    echo "<p>このメールアドレスは既に登録されています。</p>";
	echo "</div>";
	echo '<a href="index.php" class="lowerPageLink">会員登録画面へ戻る</a>';
	echo "</section>";
    exit;
}

// 登録処理（パスワードはハッシュ化）
$sql = $pdo->prepare("
    INSERT INTO customers(name, furigana, postcode_a, postcode_b, address, mail, password)
    VALUES(?, ?, ?, ?, ?, ?, ?)
");
$sql->execute([
    $name,
    $furigana,
    $postcode_a,
    $postcode_b,
    $address,
    $mail,
    $password
]);

// 登録完了メッセージ
echo "<section class='lowerPage'>";
echo "<h2>会員登録完了</h2>";
echo "<div class='frame'>";
echo "会員登録が完了しました。<br>";
echo "<a href='loginInput.php' class='lowerPageLink' style='text-decoration: underline;'>ログインページ</a>へお進みください<br>";
echo "</div>";
echo "<a href='loginInput.php' class='lowerPageLink'>ログインページへ進む</a>";
echo "<a href='index.php' class='lowerPageLink'>トップページへ戻る</a>";
echo "</section>";

// 登録完了後はセッションをクリア
unset($_SESSION['customer']);

require 'common/footer.php';
?>