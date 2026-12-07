<?php
require_once __DIR__ . '/validate.php';
require_once __DIR__ . '/find.php';
require_once __DIR__ . '/update.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    return;
}

$values = getMemberFormValues($_POST);

// CSRFトークンを確認
if (!verifyCsrfToken($_POST['token'] ?? null)) {
    $errors[] = '画面を開き直してから操作してください。';
    return;
}

// 基本情報・パスワードを共通処理でチェック
$errors = array_merge(
    $errors,
    validateMemberDetails($values),
    validateMemberPassword($values, false)
);
if ($errors) {
    return;
}

try {
    // メールアドレスが重複していないかチェック
    if (isMemberEmailRegistered(
        $pdo,
        $values['email'],
        (int) $memberId
    )) {
        $errors[] = 'このメールアドレスは既に登録されています。';
        return;
    }

    updateMember(
        $pdo,
        (int) $memberId,
        $values
    );

    header('Location: edit-complete.php', true, 303);
    exit;
} catch (PDOException $exception) {
    if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
        $errors[] = 'このメールアドレスは既に登録されています。';
    } else {
        error_log((string) $exception);
        $errors[] = '会員情報を変更できませんでした。もう一度お試しください。';
    }
}