<?php
// パスワード再設定のリンク発行・確認・保存

function findPasswordReset(PDO $pdo, string $tokenHash): ?array
{
    $reset = $_SESSION['password_reset'] ?? null;
    if (!is_array($reset) || !is_string($reset['token_hash'] ?? null)) {
        return null;
    }
    if ((int) ($reset['expires_at'] ?? 0) <= time()) {
        unset($_SESSION['password_reset']);
        return null;
    }
    if (!hash_equals($reset['token_hash'], $tokenHash)) {
        return null;
    }

    // 発行後にメールアドレスやパスワードが変わっていたら無効にする
    $stmt = $pdo->prepare('
        SELECT member_id FROM members
        WHERE member_id = ? AND email = ? AND BINARY password_hash = ?
    ');
    $stmt->execute([
        $reset['member_id'],
        $reset['email'],
        $reset['password_hash'],
    ]);
    return $stmt->fetchColumn() !== false ? $reset : null;
}

function sendPasswordResetMail(string $email, string $url, string $from): bool
{
    $subject = '=?UTF-8?B?' . base64_encode('【B5】パスワード再設定') . '?=';
    $body = "パスワード再設定を受け付けました。\n\n"
        . "以下のリンクから、新しいパスワードを設定してください。\n"
        . $url . "\n\n"
        . "リンクの有効期限は10分です。使用できるのは1回のみです。\n"
        . "心当たりがない場合は、このメールを破棄してください。\n"
        . "申し込みに使用したブラウザでリンクを開いてください。\n"
        . "別のブラウザが開いた場合は、URLをコピーして元のブラウザに貼り付けてください。\n"
        . "リンクを開くだけでは、パスワードは変更されません。\n";

    return @mail(
        $email,
        $subject,
        chunk_split(base64_encode($body)),
        [
            'From' => $from,
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => 'base64',
        ],
        '-f' . escapeshellarg($from)
    );
}

function requestPasswordReset(PDO $pdo, string $email, array $config): void
{
    $from = $config['from_email'] ?? '';
    $baseUrl = $config['account_url'] ?? '';
    if (
        !is_string($from)
        || filter_var($from, FILTER_VALIDATE_EMAIL) === false
        || preg_match('/[\r\n]/', $from)
        || !is_string($baseUrl)
        || filter_var($baseUrl, FILTER_VALIDATE_URL) === false
        || !in_array(parse_url($baseUrl, PHP_URL_SCHEME), ['http', 'https'], true)
    ) {
        throw new RuntimeException('再設定メールの送信元・URLを設定してください。');
    }

    // 再送した場合は、同じブラウザで発行した前のリンクを使えなくする
    unset($_SESSION['password_reset'], $_SESSION['password_reset_hash']);
    $stmt = $pdo->prepare('SELECT member_id, email, password_hash FROM members WHERE email = ?');
    $stmt->execute([$email]);
    $member = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$member) {
        return;
    }

    $token = bin2hex(random_bytes(32));
    $_SESSION['password_reset'] = [
        'member_id' => (int) $member['member_id'],
        'email' => $member['email'],
        'password_hash' => $member['password_hash'],
        'token_hash' => hash('sha256', $token),
        'expires_at' => time() + 600,
    ];

    $url = rtrim($baseUrl, '/') . '/reset-password.php?token=' . $token;
    try {
        if (!sendPasswordResetMail($member['email'], $url, $from)) {
            throw new RuntimeException('再設定メールの送信受付に失敗しました。');
        }
    } catch (Throwable $exception) {
        unset($_SESSION['password_reset']);
        throw $exception;
    }
}

function saveResetPassword(PDO $pdo, string $tokenHash, string $password): bool
{
    $reset = findPasswordReset($pdo, $tokenHash);
    if ($reset === null) {
        return false;
    }

    // 元のパスワードが一致する場合のみ更新する
    $stmt = $pdo->prepare('
        UPDATE members SET password_hash = ?
        WHERE member_id = ? AND email = ? AND BINARY password_hash = ?
    ');
    $stmt->execute([
        password_hash($password, PASSWORD_DEFAULT),
        $reset['member_id'],
        $reset['email'],
        $reset['password_hash'],
    ]);
    unset($_SESSION['password_reset'], $_SESSION['password_reset_hash']);
    return $stmt->rowCount() === 1;
}
