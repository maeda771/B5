<!-- U18 お気に入り画面 -->
<!-- 実装する機能：ログイン中の会員のお気に入り一覧、商品詳細への遷移、お気に入り解除。 -->

<?php
require_once __DIR__ . '/../../app/auth.php';

// 未ログインならログイン画面へ遷移
$memberId = getMemberId();
if ($memberId === false) {
    header('Location: /B5/public/user/account/login.php');
    exit;
}

require_once __DIR__ . '/../../app/db.php';
require_once __DIR__ . '/../../app/csrf.php';
require_once __DIR__ . '/../../app/favorites/find.php';

// 表示に使う共通部品
require_once __DIR__ . '/../../app/views/components/product-cards.php';
require_once __DIR__ . '/../../app/views/components/list/pagination.php';
require_once __DIR__ . '/../../app/views/components/list/helpers.php';

// お気に入りボタンに使うトークンと登録済みの商品番号
$token = getCsrfToken();
$favoriteProductIds = getFavoriteProductIds($pdo, (int) $memberId);

// お気に入りの商品情報を取得
$products = getFavoriteProducts($pdo, (int) $memberId);

// 1ページに4件表示
$perPage = 4;
$totalCount = count($products);
$totalPages = max(1, (int) ceil($totalCount / $perPage));
// 表示するページ番号を受け取る
$requestedPage = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = min($totalPages, max(1, $requestedPage ?: 1));
// 今のページに表示する商品だけ取り出し
$offset = ($page - 1) * $perPage;
$products = array_slice($products, $offset, $perPage);
// ページ切り替えのリンク作成
$pageUrl = createListPageUrl('favorites.php', []);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="stylesheet" href="../css/common.css">
    <link rel="stylesheet" href="../css/common-list.css">
    <link rel="stylesheet" href="../css/product-cards.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="../js/favorite.js" defer></script>
    <title></title>
</head>
<body class="has-header has-footer">
    <!-- ヘッダーの表示 -->
    <?php 
    require __DIR__ . '/../../app/views/layouts/header.php';
    renderHeader('お気に入り');
     ?>

     <main class="c-list-page">
        <p>全 <?= number_format($totalCount) ?> 件</p>

        <?php if (!$totalCount): ?>
            <p>お気に入りに登録した商品はありません。</p>
        <?php else: ?>
            <!-- 商品カードの表示 -->
            <?php renderProductCards($products,$favoriteProductIds,$pageUrl($page)); ?>

            <?php
            renderListPagination($page, $totalPages, $pageUrl);
            ?>
        <?php endif; ?>
    
     </main>

    <?php 
    // フッターの表示
    require_once __DIR__ . '/../../app/views/layouts/footer.php';
    renderFooter('favorites'); 
    ?>
</body>