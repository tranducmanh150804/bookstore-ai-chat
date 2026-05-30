<div class="container mt-3">
    <h1 class="section-title"><i class="fas fa-shopping-cart"></i> Giỏ hàng</h1>
    <?php if (empty($cart)): ?>
        <div class="text-center" style="padding:48px 0">
            <i class="fas fa-shopping-cart" style="font-size:3rem;color:var(--text-light);margin-bottom:16px;display:block"></i>
            <p style="color:var(--text-secondary)">Giỏ hàng trống</p>
            <a href="<?= url('book', 'search') ?>" class="btn btn-primary mt-2">Mua sắm ngay</a>
        </div>
    <?php else: ?>
        <div class="card" style="overflow:visible">
            <div class="table-responsive">
                <table class="cart-table">
                    <thead><tr>
                        <th style="width:40px">
                            <input type="checkbox" id="select-all" checked title="Chọn tất cả" style="width:18px;height:18px;cursor:pointer;accent-color:var(--primary)">
                        </th>
                        <th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th><th></th>
                    </tr></thead>
                    <tbody>
                    <?php foreach ($cart as $item): ?>
                        <tr id="cart-item-<?= $item['book_id'] ?>">
                            <td>
                                <input type="checkbox" class="cart-item-check" value="<?= $item['book_id'] ?>" checked
                                       data-price="<?= $item['price'] ?>" data-qty="<?= $item['quantity'] ?>"
                                       style="width:18px;height:18px;cursor:pointer;accent-color:var(--primary)">
                            </td>
                            <td>
                                <div class="d-flex gap-1 align-center">
                                    <img class="cart-item-img" src="<?= BASE_URL ?>public/uploads/<?= $item['image'] ?>" onerror="this.onerror=null;this.src='<?= BASE_URL ?>public/images/no-image.svg'">
                                    <div>
                                        <div style="font-weight:600;font-size:.9rem"><?= sanitize($item['title']) ?></div>
                                        <div style="font-size:.8rem;color:var(--text-secondary)"><?= sanitize($item['author']) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= formatPrice($item['price']) ?></td>
                            <td>
                                <div class="qty-control">
                                    <button onclick="updateQty(<?= $item['book_id'] ?>, -1)">−</button>
                                    <input type="text" value="<?= $item['quantity'] ?>" id="qty-<?= $item['book_id'] ?>" readonly>
                                    <button onclick="updateQty(<?= $item['book_id'] ?>, 1)">+</button>
                                </div>
                            </td>
                            <td><strong id="subtotal-<?= $item['book_id'] ?>"><?= formatPrice($item['price'] * $item['quantity']) ?></strong></td>
                            <td><a href="<?= url('order', 'removeCart', ['book_id' => $item['book_id']]) ?>" class="btn btn-danger btn-sm" data-confirm="Xóa sách này khỏi giỏ?"><i class="fas fa-trash"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-flex justify-between align-center mt-3 flex-wrap gap-1">
            <div class="d-flex align-center gap-1">
                <a href="<?= url('book', 'search') ?>" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Tiếp tục mua</a>
                <span id="selected-count" style="font-size:.88rem;color:var(--text-secondary)">Đã chọn: <strong><?= count($cart) ?></strong> sản phẩm</span>
            </div>
            <div style="text-align:right">
                <div style="font-size:1.3rem;font-weight:700;color:var(--text)">Tổng cộng: <span id="cart-total"><?= formatPrice(getCartTotal()) ?></span></div>
                <button type="button" id="btn-checkout" class="btn btn-primary btn-lg mt-1" onclick="proceedCheckout()"><i class="fas fa-credit-card"></i> Tiến hành thanh toán</button>
            </div>
        </div>

        <!-- Hidden form để gửi danh sách sản phẩm đã chọn -->
        <form id="checkout-form" method="POST" action="<?= url('order', 'prepareCheckout') ?>" style="display:none">
            <input type="hidden" name="selected_items" id="selected-items-input">
        </form>
    <?php endif; ?>
</div>
<script>
// === CHECKBOX LOGIC ===
const selectAll = document.getElementById('select-all');
const checkboxes = document.querySelectorAll('.cart-item-check');

// Chọn/bỏ chọn tất cả
if (selectAll) {
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => { cb.checked = this.checked; });
        recalcTotal();
    });
}

// Khi tick/bỏ tick từng sản phẩm
checkboxes.forEach(cb => {
    cb.addEventListener('change', function() {
        // Cập nhật "Chọn tất cả"
        const allChecked = [...checkboxes].every(c => c.checked);
        const someChecked = [...checkboxes].some(c => c.checked);
        if (selectAll) {
            selectAll.checked = allChecked;
            selectAll.indeterminate = !allChecked && someChecked;
        }
        recalcTotal();
    });
});

// Tính lại tổng tiền chỉ cho sản phẩm đã chọn
function recalcTotal() {
    let total = 0;
    let count = 0;
    checkboxes.forEach(cb => {
        if (cb.checked) {
            const bookId = cb.value;
            const qtyInput = document.getElementById('qty-' + bookId);
            const price = parseFloat(cb.dataset.price);
            const qty = parseInt(qtyInput ? qtyInput.value : cb.dataset.qty);
            total += price * qty;
            count++;
        }
    });
    document.getElementById('cart-total').textContent = formatPrice(total);
    document.getElementById('selected-count').innerHTML = 'Đã chọn: <strong>' + count + '</strong> sản phẩm';

    // Disable nút thanh toán nếu chưa chọn gì
    const btn = document.getElementById('btn-checkout');
    if (btn) {
        btn.disabled = count === 0;
        btn.style.opacity = count === 0 ? '0.5' : '1';
    }
}

// Tiến hành thanh toán → gửi danh sách item đã chọn
function proceedCheckout() {
    const selected = [...checkboxes].filter(cb => cb.checked).map(cb => cb.value);
    if (selected.length === 0) {
        showToast('Vui lòng chọn ít nhất 1 sản phẩm để thanh toán!', 'warning');
        return;
    }
    document.getElementById('selected-items-input').value = JSON.stringify(selected);
    document.getElementById('checkout-form').submit();
}

// === SỐ LƯỢNG ===
function updateQty(bookId, change) {
    const input = document.getElementById('qty-' + bookId);
    let newQty = parseInt(input.value) + change;
    if (newQty < 1) { if(confirm('Xóa sách này khỏi giỏ?')) newQty = 0; else return; }
    const fd = new FormData();
    fd.append('book_id', bookId);
    fd.append('quantity', newQty);
    fetch(BASE_URL + 'index.php?controller=order&action=updateCart', {method:'POST',body:fd})
    .then(r=>r.json()).then(data => {
        if (data.status === 'success') {
            if (newQty === 0) {
                document.getElementById('cart-item-'+bookId).remove();
            } else {
                input.value = newQty;
                // Cập nhật subtotal
                const cb = document.querySelector('.cart-item-check[value="'+bookId+'"]');
                if (cb) {
                    cb.dataset.qty = newQty;
                    const subtotal = parseFloat(cb.dataset.price) * newQty;
                    document.getElementById('subtotal-'+bookId).textContent = formatPrice(subtotal);
                }
            }
            // Cập nhật cart count header
            const cc = document.querySelector('.cart-count');
            if(cc) cc.textContent = data.cartCount;
            // Tính lại tổng theo sản phẩm đã chọn
            recalcTotal();
        } else {
            showToast(data.message, 'danger');
        }
    });
}
</script>
