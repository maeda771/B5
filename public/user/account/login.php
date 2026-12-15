<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Cache-Control: no-store');
// 戻り先をセッションへ保存
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $returnTo = $_GET['return_to'] ?? '';

    $_SESSION['login_return_to'] =
        is_string($returnTo)
        && preg_match(
            '~\A/B5/public/user/(?!account/)[a-zA-Z0-9/_-]+\.php(?:\?[^\x00-\x20\x7F]*)?\z~',
            $returnTo
        )
        ? $returnTo
        : '/B5/public/user/index.php';
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ログイン</title>


    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="../../js/password-toggle.js" defer></script>
</head>
<body>

<div class="login-container">

    <h1>ログイン</h1>
    <div class="title-line"></div>

    <form action="login_process.php" method="post">

        <div class="form-group">
            <label class="form-label">
                メールアドレス
                <span class="required">※必須</span>
            </label>

            <input class="form-input"
                type="email"
                name="email"
                placeholder="メールアドレスを入力"
                value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>"
                required>
        </div>

        <div class="form-group">
            <label class="form-label">
                パスワード
                <span class="required">※必須</span>
            </label>

            <div class="password-area">
                <input
                    class="form-input"
                    type="password"
                    id="password"
                    name="password"
                    placeholder="パスワードを入力"
                    value="<?= htmlspecialchars($password ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required>

                <button
                    type="button"
                    id="eyeBtn"
                    class="eye-btn"
                    onclick="togglePassword()">
                <i id="eyeIcon" class="fas fa-eye-slash"></i>
                </button>            
            </div>
        </div>
        <div class="forgot-password">
            <a href="reset-request.php">パスワードをお忘れの方</a>
        </div>

        <?php if (!empty($_SESSION['login_error'])) : ?>
        <p class="form-error">
            <?= htmlspecialchars($_SESSION['login_error']) ?>
        </p>
        <?php unset($_SESSION['login_error']); ?>
        <?php endif; ?>

        <button type="submit" class="button">
            ログイン
        </button>

        <button
            type="button"
            class="register-btn"
            onclick="location.href='register.php'">
            新規会員登録
        </button>

        <a href="../index.php" class="home-link">
            <i class="fas fa-home" aria-hidden="true"></i>
            <span>ホームに戻る</span>
        </a>

    </form>
</div>