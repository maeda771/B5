<?php
require_once __DIR__ . '/../../app/auth.php';
?>
<!-- U10 ホーム画面 -->
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/common.css">
    <link rel="stylesheet" href="../css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <title>ホーム画面</title>
</head>
<body class="has-header has-footer">
<?php
require __DIR__ . '/../../app/views/layouts/header.php';
renderHeader('ポチっと商店', 'leaf');
?>
<main>
    <div class="pc-layout">
        <!-- 左側：バナー -->
        <img src="../images/products/home.png"
             alt="ホーム"
             class="home-image">
        <!-- 右側：カテゴリ -->
        <div class="category-list">
            <a href="products.php?category=トップス">
                <img src="../images/products/tops.png" alt="トップス">
            </a>
            <a href="products.php?category=ボトムス">
                <img src="../images/products/bottoms.png" alt="ボトムス">
            </a>
            <a href="products.php?category=アウター">
                <img src="../images/products/outer.png" alt="アウター">
            </a>
            <a href="products.php?category=シューズ">
                <img src="../images/products/shoes.png" alt="シューズ">
            </a>
            <a href="products.php?category=その他・小物">
                <img src="../images/products/others.png" alt="その他・小物">
            </a>
        </div>
    </div>
</main>
<?php
require_once __DIR__ . '/../../app/views/layouts/footer.php';
renderFooter('home');
?>
</body>
</html>