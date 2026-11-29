// 商品詳細の色・サイズ・数量を連動させる
(() => {
    const form = document.querySelector('#product-cart-form');
    const stockData = document.querySelector('#product-stock-data');
    if (!form || !stockData) return;

    const colors = JSON.parse(stockData.textContent);
    const colorInputs = [...form.querySelectorAll('[name="color_id"]')];
    const sizeInputs = [...form.querySelectorAll('[name="size"]')];
    const quantity = form.querySelector('#product-quantity');
    const minus = form.querySelector('[data-quantity-minus]');
    const plus = form.querySelector('[data-quantity-plus]');
    if (!quantity || !minus || !plus) return;
    // 選択中の色の、サイズ別在庫を取得
    function getStocks() {
        const color = colorInputs.find(input => input.checked);
        return color ? colors[color.value]?.stocks ?? {} : {};
    }

    // 選択中の色・サイズに応じて数量の上限を設定
    function updateQuantity() {
        const size = sizeInputs.find(input => input.checked);
        const stock = size ? Number(getStocks()[size.value] ?? 0) : 0;
        const available = stock > 0;
        quantity.disabled = !available;
        quantity.min = '1';
        if (available) {
            quantity.max = String(stock);
            const current = quantity.valueAsNumber;
            // 色・サイズ変更時は、数量を在庫数以内に収める
            if (Number.isInteger(current)) {
                quantity.value = String(
                    Math.max(1, Math.min(stock, current))
                );
            } else {
                quantity.value = '1';
            }
        } else {
            quantity.removeAttribute('max');
            quantity.value = '1';
        }
        updateQuantityButtons();
    }

    // 数量の下限・上限では、対応するボタンを無効に
    function updateQuantityButtons() {
        const current = quantity.valueAsNumber;
        const valid = Number.isInteger(current);
        minus.disabled = quantity.disabled || (valid && current <= 1);
        plus.disabled = quantity.disabled
            || (valid && current >= Number(quantity.max));
    }

    // 色・サイズ・数量が有効な場合だけ、カートへ追加できる
    function updateCartButton() {
        const color = colorInputs.find(input => input.checked);
        const size = sizeInputs.find(input => input.checked);
        const button = form.querySelector('[type="submit"]');
        if (!button) return;
        const stock = color && size
            ? Number(getStocks()[size.value] ?? 0)
            : 0;
        const count = quantity.valueAsNumber;
        button.disabled = !color
            || !size
            || size.disabled
            || !Number.isInteger(count)
            || count < 1
            || count > stock;
    }

    form.addEventListener('change', updateCartButton);
    quantity.addEventListener('input', updateCartButton);
    // 送信中の連打を防ぐ
    form.addEventListener('submit', () => {
        const button = form.querySelector('[type="submit"]');
        if (button) {
            button.disabled = true;
        }
    });

    // 選択した色の在庫を反映する。
    function updateSizes() {
        const selectedColor = colorInputs.find(input => input.checked);
        const stocks = getStocks();

        sizeInputs.forEach(input => {
            const hasStock = Number(stocks[input.value] ?? 0) > 0;
            const outOfStock = Boolean(selectedColor) && !hasStock;

            input.closest('.user-product-size-choice')
                .classList.toggle('is-out-of-stock', outOfStock);

            input.disabled = !selectedColor || !hasStock;

            if (input.disabled) {
                input.checked = false;
            }
        });

        // 選択中のサイズに在庫がなければ、最初の在庫ありサイズを選ぶ
        if (!sizeInputs.some(input => input.checked)) {
            const firstSize = sizeInputs.find(input => !input.disabled);

            if (firstSize) {
                firstSize.checked = true;
            }
        }
        updateQuantity();
    }

    colorInputs.forEach(input => {
        input.addEventListener('change', updateSizes);
    });
    sizeInputs.forEach(input => {
        input.addEventListener('change', updateQuantity);
    });

    // 共通の数量ボタンから発生するinputイベントにも対応する
    quantity.addEventListener('input', updateQuantityButtons);

    // 未選択なら、在庫がある最初の色を選ぶ
    function initializeSelection() {
        if (!colorInputs.some(input => input.checked)) {
            const firstColor = colorInputs.find(input => {
                const stocks = colors[input.value]?.stocks ?? {};
                return Object.values(stocks).some(stock => Number(stock) > 0);
            });
            if (firstColor) {
                firstColor.checked = true;
            }
        }
        updateSizes();
    }
    
    initializeSelection();
    updateCartButton();

    window.addEventListener('pageshow', () => {
        initializeSelection();
        updateCartButton();
    });
})();