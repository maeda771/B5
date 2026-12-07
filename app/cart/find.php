<?php
// 会員番号を指定してカートの情報を取得
function findCartItems(PDO $pdo, int $memberId): array
{
    $stmt = $pdo->prepare('
        SELECT
            carts.product_details_id,
            carts.cart_quantity AS quantity,
            products.product_id,
            products.product_name,
            products.product_price AS unit_price,
            products.image,
            products.is_deleted,
            colors.color_name,
            product_details.size,
            product_details.stock_quantity
        FROM carts
        INNER JOIN product_details
            ON product_details.product_details_id
                = carts.product_details_id
        INNER JOIN products
            ON products.product_id = product_details.product_id
        INNER JOIN colors
            ON colors.color_id = product_details.color_id
        WHERE carts.member_id = ?
        ORDER BY carts.product_details_id DESC
    ');

    $stmt->execute([$memberId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}