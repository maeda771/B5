<?php
// 会員番号から、表示・編集に必要な情報を取得

function findMemberById(PDO $pdo, int $memberId): ?array
{
    $stmt = $pdo->prepare('
        SELECT
            members.member_id,
            members.member_name,
            members.email,
            members.phone,
            members.postal_code,
            members.address,
            members.building_name
        FROM members
        WHERE members.member_id = ?
    ');
    $stmt->execute([$memberId]);

    $member = $stmt->fetch(PDO::FETCH_ASSOC);

    return $member === false ? null : $member;
}

// メールアドレスが登録済みか確認
function isMemberEmailRegistered(
    PDO $pdo,
    string $email,
    ?int $excludeMemberId = null
): bool {
    $sql = '
        SELECT 1
        FROM members
        WHERE members.email = ?
    ';
    $params = [$email];

    if ($excludeMemberId !== null) {
        $sql .= ' AND members.member_id <> ?';
        $params[] = $excludeMemberId;
    }

    $sql .= ' LIMIT 1';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchColumn() !== false;
}