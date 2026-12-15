<?php
// U08 パスワード再設定完了画面

ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/../../../app/auth.php';
if (empty($_SESSION['reset_completed'])) {
    header('Location: reset-request.php');
    exit;
}
require_once __DIR__ . '/../../../app/views/components/password-reset.php';
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
renderResetStart('パスワード再設定','none');
?>
    <section class="reset-notice reset-complete">
        <div class="reset-complete-icon" aria-hidden="true"><i class="fas fa-check-circle"></i></div>
        <h1>パスワードを変更しました</h1>
        <p>新しいパスワードでログインしてください。</p>
    </section>
<?php renderResetEnd(true);
