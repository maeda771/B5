<?php
// 再設定画面の共通部分
function renderResetStart(
    string $title,
    string $icon = 'back'
): void {
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="referrer" content="no-referrer">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/password-reset.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../../js/password-toggle.js" defer></script>
</head>
<body class="has-header">
<?php
    require_once __DIR__ . '/../layouts/header.php';
    renderHeader($title, $icon, 'login.php', false);
?>
<main class="reset-page">
<?php
}

function renderResetEnd(bool $button = false): void
{
?>
    <?php if ($button): ?>
        <button type="button"
            class="button"
            onclick="location.href='login.php'">
            ログイン画面に戻る
        </button>
    <?php else: ?>
        <a href="login.php" class="reset-back">
            ログイン画面に戻る
        </a>
    <?php endif; ?>
</main>
</body>
</html>
<?php
}

function renderResetErrors(array $errors): void
{
    if (!$errors) {
        return;
    }
?>
    <div class="form-error" role="alert">
        <?php foreach ($errors as $error): ?>
            <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>
    </div>
<?php
}