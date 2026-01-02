@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8 col-xl-7">
        <!-- Header Success -->
        <div class="text-center mb-5">
            <div class="success-icon mb-4">
                <div class="icon-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center rounded-circle" 
                     style="width: 100px; height: 100px;">
                    <i class="fas fa-check-circle fa-4x text-success"></i>
                </div>
            </div>
            <h1 class="display-5 fw-bold text-brown mb-3">Pesanan Berhasil Dibuat!</h1>
            <p class="lead text-muted">Terima kasih telah memesan di Cafe KOPI IN</p>
        </div>

        <!-- Kode Pesanan -->
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-brown text-white py-3">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-qrcode me-2"></i> Kode Pesanan
                </h4>
            </div>
            <div class="card-body text-center p-5">
                <div class="order-code-display mb-3">
                    <div class="d-inline-block bg-brown-lightest p-4 rounded-3">
                        <h2 class="fw-bold text-brown display-4 mb-0">{{ $order->order_code }}</h2>
                    </div>
                </div>
                <p class="text-muted mb-0">
                    <i class="fas fa-info-circle me-1"></i> 
                    Tunjukkan kode ini ke kasir untuk pembayaran
                </p>
            </div>
        </div>

        <!-- Informasi Pemesan -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-user-circle fa-3x text-brown-light"></i>
                        </div>
                        <h6 class="fw-bold text-brown mb-2">Nama Pemesan</h6>
                        <p class="card-text h4 fw-bold text-dark">{{ $order->customer_name }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="fas fa-chair fa-3x text-brown-light"></i>
                        </div>
                        <h6 class="fw-bold text-brown mb-2">Nomor Meja</h6>
                        <p class="card-text h4 fw-bold text-dark">{{ $order->table_number }}</p>
                        @if($order->table_number == 'Take Away')
                        <small class="text-muted">Take Away / Bungkus</small>
                        @elseif($order->table_number == 'Delivery')
                        <small class="text-muted">Delivery / Antar</small>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Pesanan -->
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-brown text-white py-3">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-receipt me-2"></i> Detail Pesanan
                </h4>
            </div>
            <div class="card-body p-0">
                <!-- Daftar Item -->
                <div class="p-4">
                    @foreach($order->orderItems as $item)
                    <div class="order-item mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-dark mb-1">{{ $item->menu->name }}</h6>
                                <p class="text-muted mb-0 small">
                                    <i class="fas fa-times me-1"></i>{{ $item->quantity }} × 
                                    <span class="text-brown">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </p>
                            </div>
                            <div class="text-end ms-3">
                                <h6 class="fw-bold text-brown mb-0">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </h6>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Rincian Harga -->
                <div class="p-4 bg-brown-lightest">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold text-dark">Rp {{ number_format($order->total_amount / 1.1, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">PPN (10%)</span>
                        <span class="fw-bold text-dark">Rp {{ number_format($order->total_amount / 11, 0, ',', '.') }}</span>
                    </div>
                    
                    <hr class="my-3">
                    
                    <!-- Total -->
                    <div class="d-flex justify-content-between">
                        <span class="fw-bold fs-5 text-brown">Total Pembayaran</span>
                        <span class="fw-bold fs-4 text-brown">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Langkah Selanjutnya -->
        <div class="card border-0 shadow-lg mb-4">
            <div class="card-header bg-brown text-white py-3">
                <h4 class="mb-0 fw-bold">
                    <i class="fas fa-list-ol me-2"></i> Langkah Selanjutnya
                </h4>
            </div>
            <div class="card-body p-4">
                <div class="row g-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card text-center p-3">
                            <div class="step-number mb-3">
                                <span class="d-inline-flex align-items-center justify-content-center bg-brown text-white rounded-circle" 
                                      style="width: 40px; height: 40px;">1</span>
                            </div>
                            <h6 class="fw-bold text-brown mb-2">Tunjukkan Kode</h6>
                            <p class="small text-muted mb-0">Tunjukkan kode <strong>{{ $order->order_code }}</strong> ke kasir</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card text-center p-3">
                            <div class="step-number mb-3">
                                <span class="d-inline-flex align-items-center justify-content-center bg-brown text-white rounded-circle" 
                                      style="width: 40px; height: 40px;">2</span>
                            </div>
                            <h6 class="fw-bold text-brown mb-2">Lakukan Pembayaran</h6>
                            <p class="small text-muted mb-0">Bayar sesuai total Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card text-center p-3">
                            <div class="step-number mb-3">
                                <span class="d-inline-flex align-items-center justify-content-center bg-brown text-white rounded-circle" 
                                      style="width: 40px; height: 40px;">3</span>
                            </div>
                            <h6 class="fw-bold text-brown mb-2">Tunggu Pesanan</h6>
                            <p class="small text-muted mb-0">Pesanan akan siap dalam 10-15 menit</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="step-card text-center p-3">
                            <div class="step-number mb-3">
                                <span class="d-inline-flex align-items-center justify-content-center bg-brown text-white rounded-circle" 
                                      style="width: 40px; height: 40px;">4</span>
                            </div>
                            <h6 class="fw-bold text-brown mb-2">Nikmati Pesanan</h6>
                            <p class="small text-muted mb-0">Petugas akan mengantar ke meja Anda</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Catatan (jika ada) -->
        @if($order->notes)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h6 class="fw-bold text-brown mb-3">
                    <i class="fas fa-sticky-note me-2"></i> Catatan Pesanan
                </h6>
                <div class="alert alert-brown-lightest border-brown-light">
                    <p class="mb-0">{{ $order->notes }}</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Tombol Aksi -->
        <div class="text-center mt-5">
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="{{ route('menu.index') }}" class="btn btn-brown btn-lg px-5">
                    <i class="fas fa-utensils me-2"></i> Pesan Lagi
                </a>
                <a href="{{ route('home') }}" class="btn btn-outline-brown btn-lg px-5">
                    <i class="fas fa-home me-2"></i> Kembali ke Home
                </a>
            </div>
            <div class="mt-3">
                <small class="text-muted">
                    <i class="fas fa-clock me-1"></i> Pesanan dibuat: {{ $order->created_at->format('d M Y H:i') }}
                </small>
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
    
    /* Success Icon Animation */
    .success-icon .icon-circle {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    
    /* Order Code Display */
    .order-code-display {
        animation: fadeInUp 1s ease-out;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Card Styling */
    .card {
        border-radius: 15px;
        overflow: hidden;
    }
    
    .card-header {
        border-bottom: none;
    }
    
    /* Step Cards */
    .step-card {
        transition: transform 0.3s ease;
        border: 1px solid rgba(139, 69, 19, 0.1);
        border-radius: 10px;
        height: 100%;
    }
    
    .step-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(139, 69, 19, 0.1);
    }
    
    .step-number span {
        transition: all 0.3s ease;
    }
    
    .step-card:hover .step-number span {
        background-color: var(--brown-light) !important;
        transform: scale(1.1);
    }
    
    /* Alert Custom */
    .alert-brown-lightest {
        background-color: var(--brown-lightest);
        border-radius: 10px;
        border-left: 4px solid var(--brown);
    }
    
    /* Order Items */
    .order-item {
        transition: background-color 0.3s ease;
    }
    
    .order-item:hover {
        background-color: rgba(245, 235, 220, 0.3);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .display-5 {
            font-size: 2.5rem;
        }
        
        .order-code-display h2 {
            font-size: 2.5rem;
        }
        
        .btn-lg {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
            width: 100%;
            margin-bottom: 0.5rem;
        }
        
        .step-card {
            margin-bottom: 1rem;
        }
    }
    
    @media (max-width: 576px) {
        .display-5 {
            font-size: 2rem;
        }
        
        .order-code-display h2 {
            font-size: 2rem;
        }
        
        .col-md-6 {
            margin-bottom: 1rem;
        }
        
        .card-body.p-5 {
            padding: 2rem !important;
        }
    }
</style>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Auto copy order code on click
    $('.order-code-display').on('click', function() {
        const orderCode = '{{ $order->order_code }}';
        
        // Create temporary input element
        const tempInput = document.createElement('input');
        tempInput.value = orderCode;
        document.body.appendChild(tempInput);
        
        // Select and copy text
        tempInput.select();
        tempInput.setSelectionRange(0, 99999); // For mobile devices
        document.execCommand('copy');
        
        // Remove temporary input
        document.body.removeChild(tempInput);
        
        // Show success message
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Kode Disalin!',
                text: 'Kode pesanan ' + orderCode + ' berhasil disalin',
                toast: true,
                position: 'bottom-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        } else {
            alert('Kode pesanan ' + orderCode + ' berhasil disalin ke clipboard');
        }
    });
    
    // Add animation to step cards
    $('.step-card').each(function(index) {
        $(this).css('animation-delay', (index * 0.1) + 's');
    });
});
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection