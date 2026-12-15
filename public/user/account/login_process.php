<?php
session_start();

require_once __DIR__ . '/../../../app/db.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'];

$sql = "
SELECT
    member_id,
    member_name,
    email,
    password_hash
FROM members
WHERE email = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$email]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);

if (
    $member &&
    password_verify(
        $password,
        $member['password_hash']
    )
) {
    session_regenerate_id(true);

    $_SESSION['member_id'] = $member['member_id'];
    $_SESSION['member_name'] = $member['member_name'];

    // 戻り先が保存されてなければホームへ
    $returnTo = $_SESSION['login_return_to']?? '/B5/public/user/index.php';

    unset($_SESSION['login_return_to']);

    header('Location: ' . $returnTo);
    exit();

} else {
    if (!$member) {
        $_SESSION['login_error'] =
            'このメールアドレスは登録されていません。下の「新規会員登録」ボタンから会員登録をお願いします。';
    } else {
        $_SESSION['login_error'] =
            'メールアドレスまたはパスワードが違います';
    }

    require __DIR__ . '/login.php';
    exit();
}