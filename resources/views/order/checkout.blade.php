@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <h1 class="display-5 fw-bold text-brown">Checkout Pesanan</h1>
        <p class="text-muted">Lengkapi data pemesan untuk melanjutkan</p>
    </div>
</div>

<div class="row">
    <!-- Form Pemesanan -->
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-lg">
            <div class="card-header bg-brown text-white py-3">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-user-circle me-2"></i> Data Pemesan
                </h4>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('order.store') }}" method="POST" id="checkoutForm">
                    @csrf
                    
                    <div class="row">
                        <!-- Nama Lengkap -->
                        <div class="col-md-6 mb-4">
                            <label for="customer_name" class="form-label fw-bold text-brown">
                                <i class="fas fa-user me-1"></i> Nama Lengkap *
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg border-brown-light" 
                                   id="customer_name" 
                                   name="customer_name" 
                                   placeholder="Masukkan nama lengkap"
                                   required
                                   autofocus>
                            <div class="form-text text-muted">
                                Nama yang akan ditampilkan di struk
                            </div>
                        </div>
                        
                        <!-- Nomor Meja -->
                        <div class="col-md-6 mb-4">
                            <label for="table_number" class="form-label fw-bold text-brown">
                                <i class="fas fa-chair me-1"></i> Nomor Meja *
                            </label>
                            <select class="form-select form-select-lg border-brown-light" 
                                    id="table_number" 
                                    name="table_number" 
                                    required>
                                <option value="" selected disabled>Pilih Nomor Meja</option>
                                @for($i = 1; $i <= 10; $i++)
                                <option value="Meja {{ $i }}">Meja {{ $i }}</option>
                                @endfor
                                <option value="Take Away">Take Away / Bungkus</option>
                                <option value="Delivery">Delivery / Antar</option>
                            </select>
                            <div class="form-text text-muted">
                                Pilih sesuai tempat duduk Anda
                            </div>
                        </div>
                    </div>
                    
                    <!-- Catatan Tambahan -->
                    <div class="mb-4">
                        <label for="notes" class="form-label fw-bold text-brown">
                            <i class="fas fa-sticky-note me-1"></i> Catatan Tambahan
                        </label>
                        <textarea class="form-control border-brown-light" 
                                  id="notes" 
                                  name="notes" 
                                  rows="4" 
                                  placeholder="Contoh: Kurangi gula, tambah es, pedas level sedang, tanpa bawang, dll."></textarea>
                        <div class="form-text text-muted">
                            Opsional: Berikan instruksi khusus untuk pesanan Anda
                        </div>
                    </div>
                    
                    <!-- Informasi Penting -->
                    <div class="alert alert-brown-lightest border-brown-light mb-4">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-info-circle text-brown fs-4 me-3 mt-1"></i>
                            <div>
                                <h6 class="fw-bold text-brown mb-2">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Informasi Penting
                                </h6>
                                <ul class="mb-0 ps-3">
                                    <li class="mb-2">
                                        <strong>Pembayaran:</strong> Lakukan pembayaran di kasir dengan menunjukkan kode pesanan
                                    </li>
                                    <li class="mb-2">
                                        <strong>Waktu Penyajian:</strong> Pesanan akan siap dalam 10-15 menit setelah pembayaran
                                    </li>
                                    <li class="mb-0">
                                        <strong>Konfirmasi:</strong> Notifikasi akan muncul di layar ketika pesanan siap
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tombol Aksi -->
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3">
                        <a href="{{ route('cart.index') }}" class="btn btn-outline-brown btn-lg">
                            <i class="fas fa-arrow-left me-2"></i> Kembali ke Keranjang
                        </a>
                        <button type="submit" class="btn btn-brown btn-lg px-5">
                            <i class="fas fa-check-circle me-2"></i> Buat Pesanan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Ringkasan Pesanan -->
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-lg sticky-top" style="top: 20px;">
            <div class="card-header bg-brown text-white py-3">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-receipt me-2"></i> Detail Pesanan
                </h4>
            </div>
            <div class="card-body p-0">
                <!-- Daftar Item -->
                <div class="p-4 border-bottom">
                    @foreach($cart as $id => $item)
                    <div class="mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1">{{ $item['name'] }}</h6>
                                <p class="text-muted mb-0 small">
                                    {{ $item['quantity'] }} × Rp {{ number_format($item['price'], 0, ',', '.') }}
                                </p>
                            </div>
                            <div class="text-end ms-3">
                                <h6 class="fw-bold text-brown mb-0">
                                    Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}
                                </h6>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Rincian Harga -->
                <div class="p-4">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold text-dark">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">PPN (10%)</span>
                        <span class="fw-bold text-dark">Rp {{ number_format($total * 0.1, 0, ',', '.') }}</span>
                    </div>
                    
                    <hr class="my-3">
                    
                    <!-- Total -->
                    <div class="d-flex justify-content-between mb-4">
                        <span class="fw-bold fs-5 text-brown">Total Pembayaran</span>
                        <span class="fw-bold fs-4 text-brown">Rp {{ number_format($total * 1.1, 0, ',', '.') }}</span>
                    </div>
                    
                    <!-- Informasi Jumlah Item -->
                    <div class="alert alert-brown-lightest border-brown-light mb-0">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-shopping-bag text-brown me-3"></i>
                            <div>
                                <small class="text-brown">
                                    <strong>{{ count($cart) }} item</strong> dalam pesanan
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer Card -->
            <div class="card-footer bg-transparent border-top-0 pt-0">
                <div class="text-center">
                    <small class="text-muted">
                        <i class="fas fa-coffee me-1"></i> Cafe KOPI IN - Terima kasih atas pesanan Anda
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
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
    
    /* Form Styling */
    .form-control:focus,
    .form-select:focus {
        border-color: var(--brown-light);
        box-shadow: 0 0 0 0.25rem rgba(139, 69, 19, 0.25);
    }
    
    .form-control-lg {
        padding: 0.75rem 1rem;
        border-radius: 10px;
    }
    
    .form-label {
        font-weight: 600;
    }
    
    /* Card Styling */
    .card {
        border-radius: 15px;
        overflow: hidden;
    }
    
    .card-header {
        border-bottom: none;
    }
    
    /* Alert Custom */
    .alert-brown-lightest {
        background-color: var(--brown-lightest);
        border-radius: 10px;
        border-left: 4px solid var(--brown);
    }
    
    /* Sticky Summary */
    .sticky-top {
        position: sticky;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .card-body {
            padding: 1.5rem !important;
        }
        
        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }
        
        .display-5 {
            font-size: 2rem;
        }
        
        .form-control-lg,
        .form-select-lg {
            font-size: 1rem;
            padding: 0.5rem 0.75rem;
        }
    }
    
    @media (max-width: 576px) {
        .row > div {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        
        .card {
            border-radius: 0 !important;
            margin-bottom: 1rem;
        }
        
        .card-header {
            padding: 1rem !important;
        }
    }
</style>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Form validation
    $('#checkoutForm').on('submit', function(e) {
        const name = $('#customer_name').val().trim();
        const table = $('#table_number').val();
        
        if (!name) {
            e.preventDefault();
            showError('Nama lengkap harus diisi');
            $('#customer_name').focus();
            return false;
        }
        
        if (!table) {
            e.preventDefault();
            showError('Nomor meja harus dipilih');
            $('#table_number').focus();
            return false;
        }
        
        // Show loading
        $('button[type="submit"]').html('<i class="fas fa-spinner fa-spin me-2"></i>Memproses...');
        $('button[type="submit"]').prop('disabled', true);
    });
    
    // Auto capitalize name
    $('#customer_name').on('input', function() {
        this.value = this.value.replace(/\b\w/g, l => l.toUpperCase());
    });
    
    // Character counter for notes
    $('#notes').on('input', function() {
        const maxLength = 200;
        const currentLength = $(this).val().length;
        
        if (!$(this).next('.char-count').length) {
            $(this).after('<div class="char-count text-end small text-muted mt-1"></div>');
        }
        
        const charCount = $(this).next('.char-count');
        charCount.text(`${currentLength}/${maxLength} karakter`);
        
        if (currentLength > maxLength) {
            charCount.addClass('text-danger');
        } else {
            charCount.removeClass('text-danger');
        }
    });
    
    // Helper function to show error
    function showError(message) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: message,
                confirmButtonColor: '#8B4513'
            });
        } else {
            alert(message);
        }
    }
    
    // Auto focus on name field
    $('#customer_name').focus();
});
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection