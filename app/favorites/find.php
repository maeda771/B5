<?php
// 会員がお気に入り登録している商品番号を取得する。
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