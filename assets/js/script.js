/* =========================================================
   CRUD Startup App - Client-side script
   Handles: live table search, delete confirmation,
   and auto-calculating totals on sell/buy forms.
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {

    /* ---------- 1. Live search/filter on Product List table ---------- */
    const searchInput = document.getElementById('searchProducts');
    const productRows = document.querySelectorAll('#productTable tbody tr');

    if (searchInput) {
        searchInput.addEventListener('keyup', function () {
            const term = this.value.trim().toLowerCase();

            productRows.forEach(function (row) {
                const name = row.dataset.name || '';
                const category = row.dataset.category || '';
                const match = name.includes(term) || category.includes(term);
                row.style.display = match ? '' : 'none';
            });
        });
    }

    /* ---------- 2. Delete confirmation ---------- */
    document.querySelectorAll('.js-delete-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            const productName = form.dataset.name || 'this product';
            const confirmed = window.confirm(
                'Delete "' + productName + '"?\nThis action cannot be undone.'
            );
            if (!confirmed) {
                e.preventDefault();
            }
        });
    });

    /* ---------- 3. Auto-calculate total on Sell / Buy forms ---------- */
    const qtyInput   = document.getElementById('quantityInput');
    const priceField = document.getElementById('unitPriceField');
    const totalOut   = document.getElementById('totalOutput');
    const stockHint  = document.getElementById('stockHint');

    function recalcTotal() {
        if (!qtyInput || !priceField || !totalOut) return;
        const qty   = parseFloat(qtyInput.value) || 0;
        const price = parseFloat(priceField.value) || 0;
        const total = qty * price;
        totalOut.textContent = '₱' + total.toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    if (qtyInput) {
        qtyInput.addEventListener('input', recalcTotal);
        recalcTotal();
    }

    /* When product dropdown changes, update stock hint (and unit price only
       on the Sell form, where the price field is read-only/non-editable) */
    const productSelect = document.getElementById('productSelect');
    if (productSelect) {
        productSelect.addEventListener('change', function () {
            const opt = productSelect.options[productSelect.selectedIndex];
            const price = opt.dataset.price || 0;
            const stock = opt.dataset.stock || 0;

            if (priceField && priceField.hasAttribute('readonly')) {
                priceField.value = price;
            }
            if (qtyInput) qtyInput.max = stock;
            if (stockHint) stockHint.textContent = 'Available stock: ' + stock;
            recalcTotal();
        });
        // trigger once on load in case a product is already selected
        productSelect.dispatchEvent(new Event('change'));
    }

    /* ---------- 4. Auto-dismiss alert banners after 4s ---------- */
    document.querySelectorAll('.alert-auto-dismiss').forEach(function (alertEl) {
        setTimeout(function () {
            alertEl.classList.remove('show');
            alertEl.classList.add('fade');
            setTimeout(() => alertEl.remove(), 400);
        }, 4000);
    });

});
