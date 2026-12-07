(() => {
    const page = document.querySelector('.cart-page');
    const summary = page?.querySelector('.cart-summary');
    if (!summary) return;

    const message = document.createElement('p');
    message.className = 'form-error';
    message.setAttribute('role', 'alert');
    message.hidden = true;
    page.prepend(message);

    const rows = () => [...page.querySelectorAll('.cart-item')];
    const number = value => Number(value).toLocaleString('ja-JP');

    rows().forEach(row => {
        const input = row.querySelector('.cart-quantity input');
        input.readOnly = true;
        row.savedQuantity = Number(input.value);
    });

    // 選択状態・操作ボタン・小計を更新
    function refresh() {
        let count = 0;
        let total = 0;

        rows().forEach(row => {
            const busy = row.busy === true;
            const quantity = row.savedQuantity;
            const stock = Number(row.dataset.stock);
            const active = row.dataset.active === '1';

            const check = row.querySelector('.cart-check');
            const input = row.querySelector('.cart-quantity input');
            const [minus, plus] = row.querySelectorAll(
                '.cart-quantity button'
            );

            const available = active
                && quantity > 0
                && quantity <= stock;

            if (!available) check.checked = false;

            check.disabled = busy || !available;
            input.disabled = busy || !active || stock < 1;

            minus.disabled = busy
                || !active
                || stock < 1
                || quantity <= 1;

            plus.disabled = busy
                || !active
                || quantity >= stock;

            row.querySelector('.cart-delete').disabled = busy;

            // 在庫や販売状態の案内
            let warning = row.querySelector('.cart-warning');

            if (!warning) {
                warning = document.createElement('p');
                warning.className = 'cart-warning';
                row.append(warning);
            }

            warning.textContent = !active
                ? 'この商品は販売を終了しています。'
                : stock < 1
                    ? 'この商品は現在、在庫がありません。'
                    : quantity > stock
                        ? `在庫が不足しています。現在の在庫は${number(stock)}点です。`
                        : '';

            warning.hidden = warning.textContent === '';

            if (check.checked && available) {
                count += quantity;
                total += Number(row.dataset.price) * quantity;
            }
        });

        summary.querySelector('span').textContent =`（${number(count)}点）`;
        summary.querySelector('strong').textContent =`¥${number(total)}`;

        // 商品を選択していて、数量変更・削除の通信中でなければ進める
        const checkoutButton = page.querySelector('#checkout-button');
        if (checkoutButton) {
            checkoutButton.disabled = count === 0
                || rows().some(row => row.busy === true);
        }
    }

    page.addEventListener('change', event => {
        if (event.target.matches('.cart-check')) refresh();
    });

    // 数量変更・削除をサーバーに送信
    page.addEventListener('click', async event => {
        const button = event.target.closest('button');
        const row = button?.closest('.cart-item');

        if (!row || row.busy || button.disabled) return;

        const deleting = button.matches('.cart-delete');

        if (!deleting && !button.closest('.cart-quantity')) return;

        const input = row.querySelector('.cart-quantity input');
        const minus = row.querySelector('.cart-quantity button');

        const quantity = Math.min(
            Number(row.dataset.stock),
            Math.max(
                1,
                row.savedQuantity + (button === minus ? -1 : 1)
            )
        );

        const body = new FormData();
        body.set('token', page.dataset.token);
        body.set('action', deleting ? 'delete' : 'update');
        body.set('product_details_id', row.dataset.id);
        body.set('quantity', quantity);

        row.busy = true;
        message.textContent = '';
        message.hidden = true;
        refresh();

        try {
            const response = await fetch('cart.php', {
                method: 'POST',
                body,
            });

            const result = await response.json();

            if (!response.ok || !result.ok) {
                throw new Error(
                    result.message || 'カートを更新できませんでした。'
                );
            }

            if (deleting) {
                row.remove();

                // 最後の商品を削除したら、空のカート表示へ
                if (rows().length === 0) window.location.reload();
            } else {
                row.savedQuantity = result.quantity;
                row.dataset.stock = String(result.stock);
                input.value = result.quantity;
            }
        } catch (error) {
            message.hidden = false;

            message.textContent = error instanceof SyntaxError
                || error instanceof TypeError
                ? '通信結果を確認できません。画面を再読み込みして確認してください。'
                : error.message;
        } finally {
            row.busy = false;
            refresh();
        }
    });

    refresh();
})();