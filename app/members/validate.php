<?php
// 新規登録・会員情報変更で共通のバリデーションチェック

function validateMemberDetails(
    array $values,
    bool $includeAddress = true
): array
{
    $errors = [];

    $name = $values['member_name'] ?? '';
    $email = $values['email'] ?? '';
    $phone = $values['phone'] ?? '';
    $postalCode = $values['postal_code'] ?? '';
    $address = $values['address'] ?? '';
    $buildingName = $values['building_name'] ?? '';

    if ($name === '' || mb_strlen($name) > 30) {
        $errors[] = 'お名前は30文字以内で入力してください。';
    }

    if (
        $email === ''
        || mb_strlen($email) > 100
        || filter_var($email, FILTER_VALIDATE_EMAIL) === false
    ) {
        $errors[] = 'メールアドレスを正しく入力してください。';
    }

    if (!preg_match('/\A[0-9]{10,11}\z/', $phone)) {
        $errors[] = '電話番号はハイフンなしの10〜11桁で入力してください。';
    }
    if (!$includeAddress) {
        return $errors;
    }
    if (!preg_match('/\A[0-9]{7}\z/', $postalCode)) {
        $errors[] = '郵便番号はハイフンなしの7桁で入力してください。';
    }

    if ($address === '' || mb_strlen($address) > 255) {
        $errors[] = '住所は255文字以内で入力してください。';
    }

    if (mb_strlen($buildingName) > 255) {
        $errors[] = '建物名・部屋番号は255文字以内で入力してください。';
    }

    return $errors;
}

// 新規登録・会員情報変更の入力値を取得
function getMemberFormValues(array $input): array
{
    $values = [];

    foreach ([
        'member_name',
        'email',
        'phone',
        'postal_code',
        'address',
        'building_name',
    ] as $name) {
        $values[$name] = is_string($input[$name] ?? null)
            ? trim($input[$name])
            : '';
    }
    
    foreach (['password', 'password_confirm'] as $name) {
        $values[$name] = is_string($input[$name] ?? null)
            ? $input[$name]
            : '';
    }

    return $values;
}

// パスワードと確認用入力をチェック
// $required：新規登録はtrue、会員情報変更はfalse。
function validateMemberPassword(
    array $values,
    bool $required = true
): array {
    $errors = [];
    $password = $values['password'] ?? '';
    $confirmation = $values['password_confirm'] ?? '';
    if (!$required && $password === '' && $confirmation === '') {
        return [];
    }

    if ($password === '') {
        $errors[] = 'パスワードを入力してください。';
    } elseif (!preg_match('/\A[\x20-\x7E]{1,50}\z/', $password)) {
        $errors[] = 'パスワードは半角文字50文字以内で入力してください。';
    }

    if ($confirmation === '') {
        $errors[] = '確認用パスワードを入力してください。';
    } elseif ($password !== $confirmation) {
        $errors[] = 'パスワードと確認用パスワードが一致しません。';
    }

    return $errors;
}