<?php
require_once __DIR__ . '/find.php';

$periodOptions = [
    0 => '今月',
    3 => '過去3か月',
    6 => '過去半年',
    -1 => 'すべて',
];
$requestedPeriod = filter_input(
    INPUT_GET,
    'period',
    FILTER_VALIDATE_INT
);
$period = in_array($requestedPeriod, [0, 3, 6, -1], true)
    ? $requestedPeriod
    : 0;

$startDate = null;
$endDate = null;

if ($period !== -1) {
    $thisMonth = new DateTimeImmutable(
        'first day of this month midnight',
        new DateTimeZone('Asia/Tokyo')
    );
    
    $monthsBack = $period === 0 ? 0 : $period - 1;
    $startDate = $thisMonth
        ->modify('-' . $monthsBack . ' months')
        ->format('Y-m-d H:i:s');

    $endDate = $thisMonth
        ->modify('+1 month')
        ->format('Y-m-d H:i:s');
}

// ログイン中の会員の注文を取得
$orders = getMemberOrders(
    $pdo,
    (int) $memberId,
    $startDate,
    $endDate
);

// 各注文に購入商品の一覧を追加
foreach ($orders as $index => $order) {
    $orders[$index]['items'] = getMemberOrderItems(
        $pdo,
        (int) $memberId,
        (int) $order['order_id']
    );
}