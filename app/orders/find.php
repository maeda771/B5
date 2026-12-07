<?php
// 指定期間の、自分の注文を取得。期間がnullなら全取得
function getMemberOrders(
    PDO $pdo,
    int $memberId,
    ?string $startDate,
    ?string $endDate
): array {
    $conditions = ['orders.member_id = ?'];
    $params = [$memberId];

    if ($startDate !== null) {
        $conditions[] = 'orders.order_datetime >= ?';
        $params[] = $startDate;
    }

    if ($endDate !== null) {
        $conditions[] = 'orders.order_datetime < ?';
        $params[] = $endDate;
    }

    $stmt = $pdo->prepare('
        SELECT
            orders.order_id,
            orders.order_datetime,
            orders.billing_amount,
            orders.order_status
        FROM orders
        WHERE ' . implode(' AND ', $conditions) . '
        ORDER BY
            orders.order_datetime DESC,
            orders.order_id DESC
    ');
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getMemberOrderItems(
    PDO $pdo,
    int $memberId,
    int $orderId
): array {
    $stmt = $pdo->prepare('
        SELECT
            order_details.order_detail_id,
            order_details.quantity,
            order_details.unit_price,
            product_details.product_details_id,
            product_details.product_id,
            product_details.size,
            colors.color_name,
            colors.color_code,
            products.product_name,
            products.image,
            reviews.rating AS review_rating
        FROM order_details
        INNER JOIN orders
            ON orders.order_id = order_details.order_id
        INNER JOIN product_details
            ON product_details.product_details_id
                = order_details.product_details_id
        INNER JOIN products
            ON products.product_id = product_details.product_id
        INNER JOIN colors
            ON colors.color_id = product_details.color_id
        LEFT JOIN reviews
            ON reviews.order_id = order_details.order_id
           AND reviews.product_id = product_details.product_id
        WHERE orders.member_id = ?
          AND orders.order_id = ?
        ORDER BY order_details.order_detail_id ASC
    ');
    $stmt->execute([$memberId, $orderId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}