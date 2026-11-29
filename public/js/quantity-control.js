// 在庫変更(管理者)と商品詳細(利用者)で利用する数量の増減
// 入力欄のmin・maxで変更可能な範囲を指定
(() => {
    document.querySelectorAll('[data-quantity-control]').forEach(control => {
        const input = control.querySelector('input[type="number"]');
        const minus = control.querySelector('[data-quantity-minus]');
        const plus = control.querySelector('[data-quantity-plus]');

        if (!input || !minus || !plus) return;

        function changeQuantity(amount) {
            if (input.disabled || input.readOnly) return;

            const current = Number(input.value);
            const base = Number.isInteger(current) ? current : 0;
            let next = base + amount;

            if (input.min !== '') {
                next = Math.max(Number(input.min), next);
            }

            if (input.max !== '') {
                next = Math.min(Number(input.max), next);
            }

            input.value = next;

            // 在庫確認など、画面側の処理にも変更を知らせる
            input.dispatchEvent(new Event('input', { bubbles: true }));
        }

        minus.addEventListener('click', () => changeQuantity(-1));
        plus.addEventListener('click', () => changeQuantity(1));
    });
})();