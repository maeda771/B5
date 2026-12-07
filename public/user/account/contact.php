<!-- U25 お問い合わせ画面 -->
<!-- 実装する機能：問い合わせ先電話番号の表示、電話ボタンからの発信。 -->
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/common.css">
    <link rel="stylesheet" href="../../css/contact.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>お問い合わせ画面</title>
</head>
<body class="has-header">
    <?php
    require_once __DIR__ . '/../../../app/views/layouts/header.php';
    renderHeader('お問い合わせ', 'back', 'index.php');
    ?>

    <main class="contact-page">
        <div class="contact-icon" aria-hidden="true">
            <i class="fas fa-phone-alt"></i>
        </div>

        <h1>お電話でのお問い合わせ</h1>

        <p class="contact-message">
            ご不明な点やお困りのことがございましたら、<br>
            下記の電話番号までご連絡ください。
        </p>

        <p class="contact-number">0120-000-000</p>

        <a href="tel:0120000000" class="common-button contact-call">
            <i class="fas fa-phone-alt" aria-hidden="true"></i>
            <span>電話する</span>
        </a>

        <p class="contact-note">
            ボタンを押すと、電話の発信画面が開きます。
        </p>
    </main>
    
</body>
</html>