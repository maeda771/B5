// お気に入りの登録・解除。
(() => {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!token) return;
    document.querySelectorAll('[data-favorite-button]').forEach(button => {
        button.addEventListener('click', async () => {
            if (button.disabled) return;
            const isFavorite = button.getAttribute('aria-pressed') === 'true';
            const data = new FormData();
            data.set('product_id', button.dataset.productId);
            data.set('action', isFavorite ? 'remove' : 'add');
            data.set('token', token);
            // 通信中の連打を防ぐ
            button.disabled = true;
            try {
                const response = await fetch(
                    '/B5/public/user/favorite-update.php',
                    {
                        method: 'POST',
                        body: data,
                    }
                );
                const result = await response.json();
                // 未ログインの場合は、ログイン画面へ移動する。
                if (response.status === 401) {
                    window.location.href = '/B5/public/user/account/login.php';
                    return;
                }

                if (!response.ok) {
                    window.alert(result.error || 'お気に入りを変更できませんでした。');
                    return;
                }
                // 保存に成功したら、同じ商品のハートを更新
                document.querySelectorAll('[data-favorite-button]').forEach(other => {
                    if (other.dataset.productId !== button.dataset.productId) {
                        return;
                    }
                    const saved = result.is_favorite;
                    other.setAttribute('aria-pressed', String(saved));
                    other.setAttribute(
                        'aria-label',
                        other.dataset.productName
                            + (saved
                                ? 'をお気に入りから解除'
                                : 'をお気に入りに登録')
                    );
                    const icon = other.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fas', saved);
                        icon.classList.toggle('far', !saved);
                    }
                });
            } catch (error) {
                window.alert(
                    '通信に失敗しました。接続を確認して、もう一度お試しください。'
                );
            } finally {
                button.disabled = false;
            }
        });
    });
})();