<?php
// U07 パスワード再設定画面

require_once __DIR__ . '/../../../app/csrf.php';
require_once __DIR__ . '/../../../app/members/validate.php';
require_once __DIR__ . '/../../../app/password-reset/functions.php';
require_once __DIR__ . '/../../../app/views/components/password-reset.php';

header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
$errors = [];
$valid = false;

try {
    require __DIR__ . '/../../../app/db.php';
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['token'])) {
        unset($_SESSION['password_reset_hash']);
        $rawToken = $_GET['token'];
        if (is_string($rawToken) && preg_match('/\A[a-f0-9]{64}\z/', $rawToken)) {
            $hash = hash('sha256', $rawToken);
            if (findPasswordReset($pdo, $hash) !== null) {
                session_regenerate_id(true);
                $_SESSION['password_reset_hash'] = $hash;
            }
        }
        // メールのトークンを画面のURLに残さない
        header('Location: reset-password.php', true, 303);
        exit;
    }

    $hash = $_SESSION['password_reset_hash'] ?? null;
    $valid = is_string($hash) && findPasswordReset($pdo, $hash) !== null;
    if ($valid && $_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifyCsrfToken($_POST['token'] ?? null)) {
            $errors[] = '画面を開き直して、もう一度お試しください。';
        } else {
            $values = getMemberFormValues($_POST);
            $errors = validateMemberPassword($values);
        }

        if (!$errors) {
            if (saveResetPassword($pdo, $hash, $values['password'])) {
                unset($_SESSION['password_reset_hash'], $_SESSION['member_id']);
                session_regenerate_id(true);
                $_SESSION['reset_completed'] = true;
                header('Location: reset-complete.php', true, 303);
                exit;
            }
            $valid = false;
        }
    }
} catch (Throwable $exception) {
    error_log('Password reset failed: ' . $exception->getMessage());
    $errors[] = '処理できませんでした。時間をおいてもう一度お試しください。';
}

renderResetStart('パスワード再設定','none');
renderResetErrors($errors);
if (!$valid):
?>
    <p class="reset-description">申し込みに使った同じブラウザで開いてください。リンクが使用済み・期限切れの場合は、メールの送信からやり直してください。</p>
    <a class="common-button" href="reset-request.php">再設定メールを送る</a>
<?php else: ?>
    <p class="reset-description" id="reset-note">新しいパスワードを入力してください。</p>
    <form action="reset-password.php" method="post" class="reset-password-form">
        <input type="hidden" name="token" value="<?= htmlspecialchars(getCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <div class="form-group">
            <label class="form-label" for="reset-password">新しいパスワード <span class="required">※必須</span></label>
            <div class="reset-password-area">
                <input
    			class="form-input"
    			id="reset-password"
    			type="password"
    			name="password"
    			autocomplete="new-password"
    			maxlength="50"
    			placeholder="パスワードを入力"
    			required>
                <button class="eye-btn" type="button" onclick="togglePassword('reset-password', 'reset-eye')" aria-label="パスワードの表示切り替え"><i id="reset-eye" class="fas fa-eye-slash" aria-hidden="true"></i></button>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label" for="reset-confirm">新しいパスワード（確認用）<span class="required">※必須</span></label>
            <div class="reset-password-area">
                <input
    			class="form-input"
   			 id="reset-confirm"
   			 type="password"
   			 name="password_confirm"
  			 autocomplete="new-password"
 		         maxlength="50"
   			 placeholder="パスワードを入力"
   	 		 required>
                <button class="eye-btn" type="button" onclick="togglePassword('reset-confirm', 'reset-eye-confirm')" aria-label="確認用パスワードの表示切り替え"><i id="reset-eye-confirm" class="fas fa-eye-slash" aria-hidden="true"></i></button>
            </div>
        </div>
        <button class="button" type="submit">パスワードを変更</button>
    </form>
<?php
endif;
renderResetEnd();
