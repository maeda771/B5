<?php
// U06 パスワード再設定画面

require_once __DIR__ . '/../../../app/csrf.php';
require_once __DIR__ . '/../../../app/password-reset/functions.php';
require_once __DIR__ . '/../../../app/views/components/password-reset.php';

header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
$errors = [];
$email = '';
$sent = !empty($_SESSION['reset_mail_sent']);
unset($_SESSION['reset_mail_sent']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sent = false;
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    if (!verifyCsrfToken($_POST['token'] ?? null)) {
        $errors[] = '画面を開き直して、もう一度お試しください。';
    } elseif (strlen($email) > 100 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'メールアドレスを正しく入力してください。';
    } elseif (time() - (int) ($_SESSION['reset_requested_at'] ?? 0) < 60) {
        $errors[] = '続けて送信する場合は、1分ほど待ってからお試しください。';
    }

    if (!$errors) {
        $_SESSION['reset_requested_at'] = time();
        try {
            require __DIR__ . '/../../../app/db.php';
            $config = require __DIR__ . '/../../../app/password-reset/config.php';
            requestPasswordReset($pdo, $email, $config);
            // 会員登録の有無は、この画面では表示しない
            $_SESSION['reset_mail_sent'] = true;
            header('Location: reset-request.php', true, 303);
            exit;
        } catch (Throwable $exception) {
            error_log('Password reset request failed: ' . $exception->getMessage());
            $errors[] = 'メールを送信できませんでした。時間をおいてもう一度お試しください。';
        }
    }
}

renderResetStart('パスワード再設定');
renderResetErrors($errors);
if ($sent):
?>
<section class="reset-notice" role="status">
        <h1>メールをご確認ください</h1>
        <p>登録済みのメールアドレスの場合、パスワード再設定のご案内を送信しました。</p>
        <p>申し込みに使った同じブラウザで、メール内のリンクを10分以内に開いてください。</p>
    </section>
<?php else: ?>
        <section class="reset-request">
        <div class="reset-request-description">
            <p>パスワード再設定のためのメールを送信します。</p>
            <p>ご登録済みのメールアドレスを入力してください。</p>
        </div>

        <form action="reset-request.php" method="post">
            <input type="hidden" name="token"
                value="<?= htmlspecialchars(
                    getCsrfToken(), ENT_QUOTES, 'UTF-8'
                ) ?>">

            <div class="form-group">
                <label for="reset-email" class="form-label">
                    メールアドレス
                    <span class="required">※必須</span>
                </label>

                <input
                    id="reset-email"
                    class="form-input"
                    type="email"
                    name="email"
                    autocomplete="email"
                    maxlength="100"
                    placeholder="メールアドレスを入力"
                    required
                    value="<?= htmlspecialchars(
                        $email, ENT_QUOTES, 'UTF-8'
                    ) ?>">
            </div>

            <button class="button" type="submit">
                送信する
            </button>
        </form>
    </section>
<?php
endif;
renderResetEnd($sent);
