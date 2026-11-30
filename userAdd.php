<?php
require_once 'function.php';
startSessionIfNeeded();

$referer = $_SERVER['HTTP_REFERER'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($referer === '' || strpos($referer, 'index.php') === false) {
        header('Location: index.php');
        exit;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($referer === '' || strpos($referer, 'userAdd.php') === false) {
        header('Location: index.php');
        exit;
    }
}

$error = "";
$viewName = "";
$userId = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $viewName = trim($_POST['viewName'] ?? '');
    $userId = trim($_POST['userId'] ?? '');
    $userPw = $_POST['userPw'] ?? '';

    if ($viewName === '' || $userId === '' || $userPw === '') {
        $error = 'すべての項目を入力してください。';
    } else if (isOnlyWhitespace($viewName)) {
        $error = '表示名を入力してください。';
    } else if (mb_strlen($userId) < 8 || mb_strlen($userId) > 10) {
        $error = 'ユーザーIDは8～10文字で入力してください。';
    } else if (mb_strlen($userPw) < 6 || mb_strlen($userPw) > 10) {
        $error = 'パスワードは6～10文字で入力してください。';
    } else if (preg_match('/[^a-zA-Z0-9]/', $userId) || preg_match('/[^a-zA-Z0-9]/', $userPw)) {
        $error = 'ユーザーIDとパスワードは半角英数字で入力してください。';
    } else if (isUserIdExists($userId)) {
        $error = 'このユーザーIDはすでに使用されています。';
    } else if (!addUser($viewName, $userId, $userPw)) {
        $error = '登録できませんでした。';
    } else {
        $_SESSION['flash_success'] = "新規登録が完了しました！\nログインしてください。";
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新規登録画面</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1><a href="questions.php">アイデア倉庫</a></h1>
        <?php if (isLoggedIn()): ?>
            <span class="user-name">ログイン中：<?= htmlspecialchars($_SESSION['user']['name'], ENT_QUOTES, 'UTF-8') ?> さん</span>
        <?php endif; ?>
        <div class="header-btn">
            <form action="questions.php" method="GET">
                <input type="submit" id="other-btn" value="質問一覧">
            </form>
            <form action="questionInput.php" method="GET">
                <input type="submit" id="other-btn" value="質問する">
            </form>
            <?php if (isLoggedIn()): ?>
                <form action="index.php" method="POST">
                    <input type="submit" id="logout-btn" name="logout" value="ログアウト">
                </form>
            <?php endif; ?>
            <?php if (!isLoggedIn()): ?>
                <form action="index.php" method="POST">
                    <input type="submit" id="other-btn" name="login" value="ログイン">
                </form>
            <?php endif; ?>
        </div>
    </header>

    <main>
        <!-- 表示名、ユーザーID、パスワードを登録 -->
        <h2>新規登録</h2>
        <?php if ($error !== ''): ?>
            <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <form action="userAdd.php" method="post" class="index-main">
            <div class="input-group"><label class="soroeru" for="viewName">表示名</label>
                <input type="text" name="viewName" value="<?= htmlspecialchars($viewName, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="input-group">
                <label class="soroeru" for="userId">ユーザーID</label>
                <input type="text" name="userId" value="<?= htmlspecialchars($userId, ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="input-group">
                <label class="soroeru" for="userPw">パスワード</label>
                <input type="password" name="userPw">
            </div>
            <div>
                <input type="submit" value="登録" id="login-btn">
            </div>
        </form>
    </main>
    <footer>
        <form action="index.php" method="get">
            <button type="submit" class="return-btn">戻る</button>
        </form>
        <div>@アイデア倉庫</div>
    </footer>
</body>

</html>