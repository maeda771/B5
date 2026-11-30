<?php
// U19 マイページ画面
require_once __DIR__ . '/../../../app/auth.php';

// 未ログインならログイン画面へ移動する。
$memberId = getMemberId();

if ($memberId === false) {
    header('Location: /B5/public/user/account/login.php');
    exit;
}

require_once __DIR__ . '/../../../app/db.php';

// ログイン中の会員氏名を取得する。
$stmt = $pdo->prepare('
    SELECT members.member_name
    FROM members
    WHERE members.member_id = ?
');
$stmt->execute([(int) $memberId]);
$member = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$member) {
    http_response_code(404);
    exit('会員情報が見つかりません。');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/mypage.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>マイページ画面</title>
</head>
<body class="has-header has-footer">
        <!-- ヘッダーの表示 -->
    <?php 
    require __DIR__ . '/../../../app/views/layouts/header.php';
    renderHeader('マイページ');
     ?>

    <main class="mypage">
         <div class="mypage-member">
            <span class="mypage-member-icon" aria-hidden="true">
                <i class="far fa-user"></i>
            </span>

            <p class="mypage-member-name">
                <?= htmlspecialchars(
                    $member['member_name'], ENT_QUOTES, 'UTF-8'
                ) ?>
                <small>様</small>
            </p>
        </div>

        <!-- 各画面へのメニュー -->
        <nav class="mypage-menu" aria-label="マイページメニュー">
            <a href="../orders.php">
                <i class="fas fa-clipboard-list" aria-hidden="true"></i>
                <span>注文履歴</span>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </a>

            <a href="edit.php">
                <i class="far fa-user" aria-hidden="true"></i>
                <span>会員様情報変更</span>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </a>

            <a href="../contact.php">
                <i class="fas fa-phone-alt" aria-hidden="true"></i>
                <span>お問い合わせ</span>
                <i class="fas fa-chevron-right" aria-hidden="true"></i>
            </a>
        </nav>
     
    </main>

    <?php 
    // フッターの表示
    require_once __DIR__ . '/../../../app/views/layouts/footer.php';
    renderFooter('mypage'); 
    ?>
</body>
</html>