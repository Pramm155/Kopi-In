<div class="offcanvas offcanvas-end" tabindex="-1" id="cartSidebar">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Keranjang Belanja</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div id="cart-items">
            @if(session('cart') && count(session('cart')) > 0)
                @foreach(session('cart') as $id => $item)
                <div class="cart-item">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h6>{{ $item['name'] }}</h6>
                            <small>Rp {{ number_format($item['price'], 0, ',', '.') }} x {{ $item['quantity'] }}</small>
                        </div>
                        <div>
                            <span class="badge bg-primary">Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                            <button class="btn btn-sm btn-danger remove-from-cart" data-id="{{ $id }}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <p class="text-center">Keranjang kosong</p>
            @endif
        </div>
        <div class="mt-3">
            <a href="{{ route('cart.index') }}" class="btn btn-primary w-100">Lihat Keranjang</a>
        </div>
    </div>
</div>