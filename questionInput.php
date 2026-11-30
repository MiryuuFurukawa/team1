<?php
require_once 'function.php';
startSessionIfNeeded();

$referer = $_SERVER['HTTP_REFERER'] ?? '';
if (
    $referer === '' ||
    (strpos($referer, 'index.php') === false &&
        strpos($referer, 'questions.php') === false &&
        strpos($referer, 'questionInput.php') === false &&
        strpos($referer, 'detail.php') === false &&
        strpos($referer, 'answer.php') === false &&
        strpos($referer, 'answerEdit.php') === false &&
        strpos($referer, 'questionEdit.php') === false &&
        strpos($referer, 'userAdd.php') === false)
) {
    header('Location: index.php');
    exit;
}

requireLogin('questionInput');

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['question'])) {
    $questionText = trim($_POST['question']);

    if (isOnlyWhitespace($_POST['question'])) {
        $err = '質問内容を入力してください。';
    } elseif (mb_strlen($questionText, 'UTF-8') > 256) {
        $err = '質問内容は256文字以内で入力してください。';
    } else {
        $userId = $_SESSION['user']['id'];

        if (addQuestion($userId, $questionText)) {
            header('Location: questions.php');
            exit;
        } else {
            $err = '質問の登録に失敗しました。';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>質問入力画面</title>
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
                <input type="submit" id="current-btn" value="質問する">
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
        <form action="questionInput.php" method="POST">
            <div class="edit-form">
                <h2 id="question-h2">質問を投稿する</h2>
                <textarea name="question" rows="5" cols="40"
                    maxlength="256"><?php echo isset($_POST['question']) ? htmlspecialchars($_POST['question'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea>
            </div>

            <?php if (!empty($err)): ?>
                <span id="error"><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></span>
            <?php endif; ?>

            <input type="submit" value="投稿" id="entry-btn">
        </form>
    </main>

    <footer>
        <form action="questions.php" method="GET">
            <button type="submit" class="return-btn">戻る</button>
        </form>
        <div>@アイデア倉庫</div>
    </footer>
</body>

</html>