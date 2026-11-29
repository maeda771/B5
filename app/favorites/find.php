<?php
// 会員がお気に入り登録している商品番号を取得
function getFavoriteProductIds(PDO $pdo, int $memberId): array
{
    $stmt = $pdo->prepare('
        SELECT favorites.product_id
        FROM favorites
        WHERE favorites.member_id = ?
    ');
    $stmt->execute([$memberId]);

    return array_map(
        'intval',
        $stmt->fetchAll(PDO::FETCH_COLUMN)
    );
}

// お気に入りに登録した商品の情報を取得
function getFavoriteProducts(PDO $pdo, int $memberId): array
{
    $stmt = $pdo->prepare('
        SELECT
            products.product_id,
            products.product_name,
            products.product_price,
            products.image
        FROM favorites
        INNER JOIN products
            ON products.product_id = favorites.product_id
        WHERE favorites.member_id = ?
          AND products.is_deleted = FALSE
        ORDER BY products.product_id DESC
    ');
    $stmt->execute([$memberId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}