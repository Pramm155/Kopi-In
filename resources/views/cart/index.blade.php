@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <h1 class="display-5 fw-bold text-brown">Keranjang Belanja</h1>
        <p class="text-muted">Review dan kelola pesanan Anda</p>
    </div>
</div>

@if(count($cart) > 0)
<div class="row">
    <!-- Daftar Item -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-brown text-white py-3">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-shopping-cart me-2"></i> Items dalam Keranjang
                </h4>
            </div>
            <div class="card-body p-0">
                @foreach($cart as $id => $item)
                <div class="cart-item p-4 border-bottom">
                    <div class="row align-items-center">
                        <!-- Nama dan Harga -->
                        <div class="col-md-5 mb-3 mb-md-0">
                            <h5 class="fw-bold text-dark mb-2">{{ $item['name'] }}</h5>
                            <p class="text-muted mb-0">
                                <i class="fas fa-tag me-1"></i> 
                                Rp {{ number_format($item['price'], 0, ',', '.') }} per item
                            </p>
                        </div>
                        
                        <!-- Quantity Control -->
                        <div class="col-md-3 mb-3 mb-md-0">
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="quantity-form">
                                @csrf
                                <div class="input-group">
                                    <button type="button" class="btn btn-outline-brown btn-sm decrement">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" 
                                           name="quantity" 
                                           value="{{ $item['quantity'] }}" 
                                           min="1" 
                                           max="99"
                                           class="form-control text-center quantity-input"
                                           data-id="{{ $id }}"
                                           style="max-width: 70px;">
                                    <button type="button" class="btn btn-outline-brown btn-sm increment">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Total Harga -->
                        <div class="col-md-3 mb-3 mb-md-0">
                            <div class="text-md-end">
                                <p class="text-muted mb-1">Subtotal</p>
                                <h5 class="fw-bold text-brown mb-0">
                                    Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </h5>
                            </div>
                        </div>
                        
                        <!-- Tombol Hapus -->
                        <div class="col-md-1">
                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="text-end">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                        onclick="return confirm('Hapus item ini dari keranjang?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Tombol Aksi -->
            <div class="card-footer bg-transparent border-top-0">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <a href="{{ route('menu.index') }}" class="btn btn-outline-brown btn-lg">
                        <i class="fas fa-arrow-left me-2"></i> Lanjut Belanja
                    </a>
                    <form action="{{ route('cart.clear') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-lg" 
                                onclick="return confirm('Kosongkan seluruh keranjang?')">
                            <i class="fas fa-trash me-2"></i> Kosongkan Keranjang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Ringkasan Pesanan -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-lg sticky-top" style="top: 20px;">
            <div class="card-header bg-brown text-white py-3">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-receipt me-2"></i> Ringkasan Pesanan
                </h4>
            </div>
            <div class="card-body">
                <!-- Detail Harga -->
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-bold text-dark">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">PPN (10%)</span>
                    <span class="fw-bold text-dark">Rp {{ number_format($total * 0.1, 0, ',', '.') }}</span>
                </div>
                
                <hr class="my-4">
                
                <!-- Total -->
                <div class="d-flex justify-content-between mb-4">
                    <span class="fw-bold fs-5 text-brown">Total</span>
                    <span class="fw-bold fs-4 text-brown">Rp {{ number_format($total * 1.1, 0, ',', '.') }}</span>
                </div>
                
                <!-- Informasi -->
                <div class="alert alert-brown-lightest border-brown-light mb-4">
                    <div class="d-flex">
                        <i class="fas fa-info-circle text-brown me-3 mt-1"></i>
                        <div>
                            <small class="text-brown">
                                <strong>Informasi Pembayaran:</strong><br>
                                Pembayaran dilakukan langsung di kasir setelah memesan melalui sistem.
                            </small>
                        </div>
                    </div>
                </div>
                
                <!-- Tombol Checkout -->
                <a href="{{ route('order.checkout') }}" class="btn btn-brown btn-lg w-100 py-3">
                    <i class="fas fa-shopping-bag me-2"></i> Lanjut ke Checkout
                </a>
                
                <!-- Tambahan Info -->
                <div class="mt-4 text-center">
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i> Pesanan akan diproses dalam 15-30 menit
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@else
<!-- Keranjang Kosong -->
<div class="row">
    <div class="col-lg-6 offset-lg-3">
        <div class="card border-0 shadow-lg text-center py-5">
            <div class="card-body">
                <div class="empty-cart-icon mb-4">
                    <i class="fas fa-shopping-cart fa-5x text-brown-light"></i>
                </div>
                <h3 class="fw-bold text-brown mb-3">Keranjang Anda Kosong</h3>
                <p class="text-muted mb-4">Tambahkan beberapa item favorit dari menu kami</p>
                <a href="{{ route('menu.index') }}" class="btn btn-brown btn-lg px-5">
                    <i class="fas fa-coffee me-2"></i> Lihat Menu
                </a>
                <div class="mt-4">
                    <small class="text-muted">
                        <i class="fas fa-star text-warning me-1"></i> Coba menu rekomendasi kami
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('styles')
<style>
    /* Warna Tema Coklat */
    :root {
        --brown: #8B4513;
        --brown-light: #A0522D;
        --brown-lighter: #D2691E;
        --brown-lightest: #F5EBDC;
        --dark: #3E2723;
    }
    
    .text-brown { color: var(--brown) !important; }
    .text-brown-light { color: var(--brown-light) !important; }
    .bg-brown { background-color: var(--brown) !important; }
    .bg-brown-light { background-color: var(--brown-light) !important; }
    .bg-brown-lightest { background-color: var(--brown-lightest) !important; }
    .border-brown-light { border-color: var(--brown-light) !important; }
    
    .btn-brown {
        background-color: var(--brown);
        border-color: var(--brown);
        color: white;
    }
    
    .btn-brown:hover {
        background-color: var(--brown-light);
        border-color: var(--brown-light);
        color: white;
    }
    
    .btn-outline-brown {
        color: var(--brown);
        border-color: var(--brown);
    }
    
    .btn-outline-brown:hover {
        background-color: var(--brown);
        border-color: var(--brown);
        color: white;
    }
    
    /* Card Styling */
    .card {
        border-radius: 15px;
        overflow: hidden;
    }
    
    .card-header {
        border-bottom: none;
    }
    
    .cart-item {
        transition: background-color 0.3s ease;
    }
    
    .cart-item:hover {
        background-color: #f8f9fa;
    }
    
    /* Quantity Input */
    .input-group .btn-outline-brown {
        border-color: #dee2e6;
    }
    
    .input-group .btn-outline-brown:hover {
        background-color: var(--brown-lightest);
    }
    
    .quantity-input {
        border-left: none;
        border-right: none;
    }
    
    .quantity-input:focus {
        box-shadow: none;
        border-color: #dee2e6;
    }
    
    /* Empty Cart Icon */
    .empty-cart-icon {
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    /* Sticky Summary */
    .sticky-top {
        position: sticky;
    }
    
    /* Alert Custom */
    .alert-brown-lightest {
        background-color: var(--brown-lightest);
        border-radius: 10px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .cart-item {
            padding: 1.5rem !important;
        }
        
        .cart-item .row > div {
            margin-bottom: 1rem;
        }
        
        .cart-item .text-md-end {
            text-align: left !important;
        }
        
        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }
    }
    
    @media (max-width: 576px) {
        .display-5 {
            font-size: 2rem;
        }
        
        .input-group {
            justify-content: center;
        }
        
        .cart-item {
            text-align: center;
        }
    }
</style>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Update cart count in navbar
    function updateCartCount() {
        $.ajax({
            url: '{{ route("cart.count") }}',
            type: 'GET',
            success: function(response) {
                if (response.count > 0) {
                    $('#cart-count').text(response.count).removeClass('d-none');
                } else {
                    $('#cart-count').addClass('d-none');
                }
            }
        });
    }
    
    // Quantity increment
    $(document).on('click', '.increment', function() {
        var input = $(this).closest('.input-group').find('.quantity-input');
        var currentValue = parseInt(input.val());
        if (currentValue < 99) {
            input.val(currentValue + 1);
            updateQuantity(input);
        }
    });
    
    // Quantity decrement
    $(document).on('click', '.decrement', function() {
        var input = $(this).closest('.input-group').find('.quantity-input');
        var currentValue = parseInt(input.val());
        if (currentValue > 1) {
            input.val(currentValue - 1);
            updateQuantity(input);
        }
    });
    
    // Update quantity via AJAX
    function updateQuantity(input) {
        var id = input.data('id');
        var quantity = input.val();
        
        $.ajax({
            url: '{{ route("cart.update", ":id") }}'.replace(':id', id),
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                quantity: quantity
            },
            success: function(response) {
                if (response.success) {
                    // Reload page to update totals
                    location.reload();
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr.responseText);
                alert('Terjadi kesalahan saat memperbarui kuantitas');
            }
        });
    }
    
    // Auto-update on input change with debounce
    var timeout;
    $(document).on('change', '.quantity-input', function() {
        clearTimeout(timeout);
        timeout = setTimeout(() => {
            updateQuantity($(this));
        }, 500);
    });
    
    // Initial cart count
    updateCartCount();
});
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection