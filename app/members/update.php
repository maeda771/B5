<?php
// 会員情報を更新する

function updateMember(
    PDO $pdo,
    int $memberId,
    array $values
): void {
    $sql = '
        UPDATE members
        SET member_name = ?,
            email = ?,
            phone = ?,
            postal_code = ?,
            address = ?,
            building_name = ?
    ';
    $params = [
        $values['member_name'],
        $values['email'],
        $values['phone'],
        $values['postal_code'],
        $values['address'],
        $values['building_name'] === ''
            ? null
            : $values['building_name'],
    ];
    if ($values['password'] !== '') {
        $sql .= ', password_hash = ?';
        $params[] = password_hash(
            $values['password'],
            PASSWORD_DEFAULT
        );
    }

    $sql .= ' WHERE member_id = ?';
    $params[] = $memberId;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
}