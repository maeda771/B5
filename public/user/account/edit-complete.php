<!-- U24 会員情報変更完了画面 -->
<!-- 実装する機能：会員情報変更完了表示、U19へ戻る共通部品の読み込み。 -->

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/member-edit-complete.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>会員情報変更完了画面</title>
</head>
<body class="has-header">
    <?php
    require_once __DIR__ . '/../../../app/views/layouts/header.php';
    renderHeader('会員情報変更');
    ?>

    <main class="member-complete-page">
        <div class="member-complete-card">
            <div class="member-complete-icon" aria-hidden="true">
                <i class="fas fa-check"></i>
            </div>

            <h2>
                会員情報の変更が<br>
                完了しました
            </h2>

            <p>変更内容を保存しました。</p>

            <a href="index.php" class="member-complete-back">
                <i class="fas fa-chevron-left" aria-hidden="true"></i>
                <span>マイページへ戻る</span>
            </a>
        </div>
    </main>
    
</body>
</html>