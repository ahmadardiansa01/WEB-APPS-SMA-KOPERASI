@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h5 class="fw-bold mb-0">Transaksi Baru</h5>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Pilih Produk</div>
            <div class="card-body">
                <div class="mb-3">
                    <input type="text" id="searchProduct" class="form-control"
                           placeholder="Cari nama produk...">
                </div>
                <div class="table-responsive" style="max-height:340px;overflow-y:auto;">
                    <table class="table table-sm table-hover">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>Nama Produk</th><th>Kategori</th>
                                <th>Harga Jual</th><th>Stok</th><th></th>
                            </tr>
                        </thead>
                        <tbody id="productTable">
                            @foreach($products as $p)
                            <tr data-name="{{ strtolower($p->name) }}">
                                <td>{{ $p->name }}</td>
                                <td><span class="badge bg-secondary">{{ $p->category->name }}</span></td>
                                <td>Rp {{ number_format($p->sell_price, 0, ',', '.') }}</td>
                                <td>{{ $p->stock }} {{ $p->unit }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary btn-add"
                                        data-id="{{ $p->id }}"
                                        data-name="{{ $p->name }}"
                                        data-price="{{ $p->sell_price }}"
                                        data-stock="{{ $p->stock }}"
                                        data-unit="{{ $p->unit }}">
                                        + Tambah
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Keranjang Transaksi</div>
            <div class="card-body">
                <form action="{{ route('transactions.store') }}" method="POST" id="transactionForm">
                    @csrf
                    <div id="cartItems">
                        <p class="text-muted text-center small py-2" id="emptyCart">
                            Belum ada produk dipilih.
                        </p>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold mb-3">
                        <span>Total:</span>
                        <span id="grandTotal">Rp 0</span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Catatan (opsional)</label>
                        <textarea name="note" class="form-control form-control-sm" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100" id="btnSubmit" disabled>
                        <i class="bi bi-check-circle me-1"></i>Simpan Transaksi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let cart = {};

document.getElementById('searchProduct').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('#productTable tr').forEach(tr => {
        tr.style.display = tr.dataset.name.includes(q) ? '' : 'none';
    });
});

document.querySelectorAll('.btn-add').forEach(btn => {
    btn.addEventListener('click', function () {
        const id    = this.dataset.id;
        const name  = this.dataset.name;
        const price = parseFloat(this.dataset.price);
        const stock = parseInt(this.dataset.stock);
        const unit  = this.dataset.unit;

        if (cart[id]) {
            if (cart[id].qty < stock) cart[id].qty++;
        } else {
            cart[id] = { name, price, stock, unit, qty: 1 };
        }
        renderCart();
    });
});

function renderCart() {
    const container = document.getElementById('cartItems');
    const emptyMsg  = document.getElementById('emptyCart');
    const btnSubmit = document.getElementById('btnSubmit');

    if (Object.keys(cart).length === 0) {
        container.innerHTML = '<p class="text-muted text-center small py-2" id="emptyCart">Belum ada produk dipilih.</p>';
        document.getElementById('grandTotal').textContent = 'Rp 0';
        btnSubmit.disabled = true;
        return;
    }

    let html = '', total = 0, inputsHidden = '';
    let i = 0;
    for (const [id, item] of Object.entries(cart)) {
        const sub = item.price * item.qty;
        total += sub;
        inputsHidden += `<input type="hidden" name="items[${i}][product_id]" value="${id}">`;
        inputsHidden += `<input type="hidden" name="items[${i}][qty]" value="${item.qty}" id="qty_hidden_${id}">`;
        html += `
        <div class="d-flex align-items-center justify-content-between mb-2 border-bottom pb-1">
            <div class="small">
                <div class="fw-semibold">${item.name}</div>
                <div class="text-muted">Rp ${item.price.toLocaleString('id-ID')}</div>
            </div>
            <div class="d-flex align-items-center gap-1">
                <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-0"
                        onclick="changeQty('${id}',-1)">-</button>
                <span class="small fw-bold">${item.qty}</span>
                <button type="button" class="btn btn-sm btn-outline-secondary px-2 py-0"
                        onclick="changeQty('${id}',1)">+</button>
                <button type="button" class="btn btn-sm btn-outline-danger px-2 py-0"
                        onclick="removeItem('${id}')">x</button>
            </div>
        </div>`;
        i++;
    }

    container.innerHTML = html + inputsHidden;
    document.getElementById('grandTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
    btnSubmit.disabled = false;
}

function changeQty(id, delta) {
    if (!cart[id]) return;
    const newQty = cart[id].qty + delta;
    if (newQty <= 0) { removeItem(id); return; }
    if (newQty > cart[id].stock) return;
    cart[id].qty = newQty;
    renderCart();
}

function removeItem(id) {
    delete cart[id];
    renderCart();
}
</script>
@endpush