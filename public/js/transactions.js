(function () {
    'use strict';

    var products = window.transactionProducts || [];
    var initialItems = window.initialTransactionItems || {};
    var cart = {};
    var activeFilter = '';

    var productListEl = document.getElementById('product-list');
    var cartItemsEl = document.getElementById('cart-items');
    var cartEmptyEl = document.getElementById('cart-empty');
    var cartInputsEl = document.getElementById('cart-inputs');
    var searchInput = document.getElementById('product-search');
    var discountInput = document.getElementById('discount-input');
    var submitBtn = document.getElementById('submit-btn');
    var clearCartBtn = document.getElementById('clear-cart');
    var displaySubtotal = document.getElementById('display-subtotal');
    var displayDiscount = document.getElementById('display-discount');
    var displayTotal = document.getElementById('display-total');

    function bootInitialCart() {
        Object.keys(initialItems).forEach(function (productId) {
            var product = products.find(function (item) {
                return String(item.id) === String(productId);
            });

            if (!product) {
                return;
            }

            cart[product.id] = {
                id: product.id,
                name: product.name,
                price: parseFloat(product.price),
                unit: product.unit || 'pcs',
                qty: Math.max(1, parseInt(initialItems[productId].qty, 10) || 1),
            };
        });
    }

    function renderProductList() {
        if (!productListEl) {
            return;
        }

        var filtered = products.filter(function (product) {
            var matchesSearch = !searchInput || !searchInput.value
                || [product.name, product.sku, product.category].filter(Boolean).join(' ').toLowerCase().includes(searchInput.value.toLowerCase());
            var matchesFilter = !activeFilter || (product.category || '').toLowerCase() === activeFilter.toLowerCase();
            return matchesSearch && matchesFilter;
        });

        productListEl.innerHTML = '';

        if (!filtered.length) {
            productListEl.innerHTML = '<div class="col-span-full text-center py-10 text-sm text-gray-400">Produk tidak ditemukan.</div>';
            return;
        }

        filtered.forEach(function (product, index) {
            var inCart = Boolean(cart[product.id]);
            var card = document.createElement('button');
            card.type = 'button';
            card.className = 'text-left rounded-2xl border p-3 transition ' + (inCart
                ? 'border-primary-300 bg-primary-50 shadow-sm'
                : 'border-gray-100 hover:border-primary-200 hover:bg-gray-50');
            card.dataset.productId = product.id;
            card.dataset.firstResult = index === 0 ? '1' : '0';
            card.innerHTML = ''
                + '<div class="flex items-start justify-between gap-2">'
                + '<div>'
                + '<p class="font-semibold text-gray-800 text-sm leading-snug">' + escapeHtml(product.name) + '</p>'
                + '<p class="text-xs text-gray-400 mt-1">' + escapeHtml(product.category || 'Tanpa kategori') + '</p>'
                + '</div>'
                + '<span class="text-xs rounded-full px-2 py-1 ' + (inCart ? 'bg-primary-100 text-primary-700' : 'bg-gray-100 text-gray-500') + '">' + (inCart ? cart[product.id].qty + 'x' : escapeHtml(product.unit || 'pcs')) + '</span>'
                + '</div>'
                + '<div class="mt-3 flex items-center justify-between">'
                + '<p class="text-sm font-bold text-primary-700">' + formatRupiah(product.price) + '</p>'
                + '<p class="text-xs text-gray-400">' + escapeHtml(product.unit || 'pcs') + '</p>'
                + '</div>';
            card.addEventListener('click', function () {
                addToCart(product);
            });
            productListEl.appendChild(card);
        });
    }

    function renderCart() {
        var ids = Object.keys(cart);
        cartItemsEl.querySelectorAll('.cart-item').forEach(function (node) {
            node.remove();
        });

        if (!ids.length) {
            cartEmptyEl.style.display = 'flex';
            return;
        }

        cartEmptyEl.style.display = 'none';

        ids.forEach(function (id) {
            var item = cart[id];
            var row = document.createElement('div');
            row.className = 'cart-item rounded-2xl bg-gray-50 border border-gray-100 p-3';
            row.innerHTML = ''
                + '<div class="flex items-start gap-3">'
                + '<div class="flex-1 min-w-0">'
                + '<p class="font-semibold text-gray-800 text-sm truncate">' + escapeHtml(item.name) + '</p>'
                + '<p class="text-xs text-gray-400 mt-1">' + formatRupiah(item.price) + ' / ' + escapeHtml(item.unit) + '</p>'
                + '</div>'
                + '<button type="button" class="remove-item text-xs font-semibold text-red-500 hover:text-red-700" data-id="' + id + '">Hapus</button>'
                + '</div>'
                + '<div class="mt-3 flex items-center gap-2">'
                + '<button type="button" class="qty-btn w-9 h-9 rounded-xl bg-white border border-gray-200 text-lg text-gray-700" data-id="' + id + '" data-delta="-1">-</button>'
                + '<input type="number" min="1" class="qty-input flex-1 border border-gray-200 rounded-xl px-3 py-2 text-sm font-semibold text-center" data-id="' + id + '" value="' + item.qty + '">'
                + '<button type="button" class="qty-btn w-9 h-9 rounded-xl bg-white border border-gray-200 text-lg text-gray-700" data-id="' + id + '" data-delta="1">+</button>'
                + '</div>'
                + '<div class="mt-2 text-right text-sm font-bold text-gray-800">' + formatRupiah(item.price * item.qty) + '</div>';
            cartItemsEl.appendChild(row);
        });

        cartItemsEl.querySelectorAll('.qty-btn').forEach(function (button) {
            button.addEventListener('click', function () {
                changeQty(button.dataset.id, parseInt(button.dataset.delta, 10));
            });
        });

        cartItemsEl.querySelectorAll('.qty-input').forEach(function (input) {
            input.addEventListener('input', function () {
                updateQty(input.dataset.id, input.value);
            });
        });

        cartItemsEl.querySelectorAll('.remove-item').forEach(function (button) {
            button.addEventListener('click', function () {
                delete cart[button.dataset.id];
                syncUI();
            });
        });
    }

    function renderHiddenInputs() {
        cartInputsEl.innerHTML = '';
        Object.keys(cart).forEach(function (id, index) {
            cartInputsEl.innerHTML += '<input type="hidden" name="items[' + index + '][product_id]" value="' + escapeHtml(id) + '">';
            cartInputsEl.innerHTML += '<input type="hidden" name="items[' + index + '][quantity]" value="' + cart[id].qty + '">';
        });
    }

    function renderTotals() {
        var subtotal = Object.keys(cart).reduce(function (sum, id) {
            return sum + (cart[id].price * cart[id].qty);
        }, 0);

        var discount = parseFloat(discountInput.value || 0) || 0;
        var total = Math.max(0, subtotal - discount);

        displaySubtotal.textContent = formatRupiah(subtotal);
        displayDiscount.textContent = '- ' + formatRupiah(discount);
        displayTotal.textContent = formatRupiah(total);
        submitBtn.disabled = !Object.keys(cart).length;
    }

    function addToCart(product) {
        if (cart[product.id]) {
            cart[product.id].qty += 1;
        } else {
            cart[product.id] = {
                id: product.id,
                name: product.name,
                price: parseFloat(product.price),
                unit: product.unit || 'pcs',
                qty: 1,
            };
        }

        syncUI();
    }

    function changeQty(id, delta) {
        if (!cart[id]) {
            return;
        }

        cart[id].qty = Math.max(1, cart[id].qty + delta);
        syncUI();
    }

    function updateQty(id, value) {
        if (!cart[id]) {
            return;
        }

        cart[id].qty = Math.max(1, parseInt(value, 10) || 1);
        syncUI();
    }

    function syncUI() {
        renderProductList();
        renderCart();
        renderHiddenInputs();
        renderTotals();
    }

    function formatRupiah(number) {
        return 'Rp ' + Math.round(number).toLocaleString('id-ID');
    }

    function escapeHtml(value) {
        var div = document.createElement('div');
        div.textContent = String(value);
        return div.innerHTML;
    }

    document.addEventListener('DOMContentLoaded', function () {
        bootInitialCart();
        syncUI();

        if (searchInput) {
            searchInput.focus();
            searchInput.addEventListener('input', renderProductList);
            searchInput.addEventListener('keydown', function (event) {
                if (event.key !== 'Enter') {
                    return;
                }

                event.preventDefault();
                var firstResult = productListEl.querySelector('[data-first-result="1"]');
                if (firstResult) {
                    firstResult.click();
                }
            });
        }

        if (discountInput) {
            discountInput.addEventListener('input', renderTotals);
        }

        document.querySelectorAll('.quick-filter').forEach(function (button) {
            button.addEventListener('click', function () {
                activeFilter = button.dataset.filter || '';
                document.querySelectorAll('.quick-filter').forEach(function (chip) {
                    chip.className = 'quick-filter px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600';
                });
                button.className = 'quick-filter px-3 py-1.5 rounded-full text-xs font-semibold bg-primary-50 text-primary-700';
                renderProductList();
            });
        });

        document.querySelectorAll('.discount-chip').forEach(function (button) {
            button.addEventListener('click', function () {
                discountInput.value = button.dataset.amount;
                renderTotals();
            });
        });

        if (clearCartBtn) {
            clearCartBtn.addEventListener('click', function () {
                cart = {};
                syncUI();
            });
        }
    });
})();

