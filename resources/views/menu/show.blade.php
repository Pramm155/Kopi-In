@extends('layouts.app')

@section('title', $menu->name)

@section('content')
<div class="row">
    <div class="col-lg-10 offset-lg-1">
        <div class="card border-0 shadow-lg">
            <div class="row g-0">
                <!-- Gambar Produk -->
                <div class="col-md-6">
                    <div class="image-container" style="height: 500px;">
                        @if($menu->image)
                            <img src="{{ asset('images/products/' . $menu->image) }}" 
                                 class="img-fluid w-100 h-100 object-fit-cover rounded-start" 
                                 alt="{{ $menu->name }}"
                                 onerror="this.onerror=null; this.src='{{ asset('images/default-menu.jpg') }}'">
                        @else
                            <div class="w-100 h-100 bg-brown-lightest d-flex align-items-center justify-content-center rounded-start">
                                <i class="fas fa-coffee fa-5x text-brown-light"></i>
                            </div>
                        @endif
                        <!-- Category Badge -->
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-brown text-white py-2 px-3">
                                <i class="fas fa-tag me-1"></i> {{ $menu->category->name }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Informasi Produk -->
                <div class="col-md-6">
                    <div class="card-body p-4 p-md-5">
                        <!-- Nama Produk -->
                        <h1 class="card-title fw-bold text-brown mb-3">{{ $menu->name }}</h1>
                        
                        <!-- Harga -->
                        <div class="mb-4">
                            <h2 class="fw-bold text-brown">Rp {{ number_format($menu->price, 0, ',', '.') }}</h2>
                        </div>
                        
                        <!-- Deskripsi -->
                        <div class="mb-4">
                            <h5 class="fw-bold text-brown mb-3">Deskripsi</h5>
                            <p class="card-text text-dark">{{ $menu->description }}</p>
                        </div>
                        
                        <!-- Ketersediaan -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center">
                                <span class="fw-bold text-brown me-3">Ketersediaan:</span>
                                @if($menu->is_available)
                                <span class="badge bg-success py-2 px-3">
                                    <i class="fas fa-check-circle me-1"></i> Tersedia
                                </span>
                                @else
                                <span class="badge bg-danger py-2 px-3">
                                    <i class="fas fa-times-circle me-1"></i> Habis
                                </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Tombol Aksi -->
                        <!-- Tombol Aksi dengan Gap -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-5 pt-3 gap-3">
                            <a href="{{ route('menu.index') }}" class="btn btn-outline-brown btn-lg">
                                <i class="fas fa-arrow-left me-2"></i> Kembali ke Menu
                            </a>
                            
                            @if($menu->is_available)
                            <button type="button" class="btn btn-brown btn-lg px-4 add-to-cart" 
                                    data-id="{{ $menu->id }}"
                                    data-name="{{ $menu->name }}">
                                <i class="fas fa-cart-plus me-2"></i> Tambah ke Keranjang
                            </button>
                            @else
                            <button class="btn btn-secondary btn-lg px-4" disabled>
                                <i class="fas fa-times me-2"></i> Stok Habis
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Menu Terkait -->
@if($relatedMenus = $menu->category->menus->where('id', '!=', $menu->id)->take(3))
@if($relatedMenus->count() > 0)
<div class="row mt-5">
    <div class="col-12">
        <h3 class="fw-bold text-brown mb-4">Menu Lainnya dari {{ $menu->category->name }}</h3>
        <div class="row">
            @foreach($relatedMenus as $relatedMenu)
            <div class="col-md-4 mb-4">
                <div class="card menu-card h-100 border-0 shadow-sm">
                    <!-- Gambar -->
                    <div class="position-relative" style="height: 200px;">
                        @if($relatedMenu->image)
                            <img src="{{ asset('images/products/' . $relatedMenu->image) }}" 
                                 class="img-fluid w-100 h-100 object-fit-cover" 
                                 alt="{{ $relatedMenu->name }}"
                                 onerror="this.onerror=null; this.src='{{ asset('images/default-menu.jpg') }}'">
                        @else
                            <div class="w-100 h-100 bg-brown-lightest d-flex align-items-center justify-content-center">
                                <i class="fas fa-coffee fa-3x text-brown-light"></i>
                            </div>
                        @endif
                        <!-- Badge Ketersediaan -->
                        <div class="position-absolute top-0 end-0 m-2">
                            @if($relatedMenu->is_available)
                            <span class="badge bg-success">
                                <i class="fas fa-check"></i>
                            </span>
                            @else
                            <span class="badge bg-danger">
                                <i class="fas fa-times"></i>
                            </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark">{{ $relatedMenu->name }}</h5>
                        <p class="card-text small text-muted">{{ Str::limit($relatedMenu->description, 80) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-brown">Rp {{ number_format($relatedMenu->price, 0, ',', '.') }}</span>
                            <div>
                                <a href="{{ route('menu.show', $relatedMenu->slug) }}" class="btn btn-sm btn-outline-brown">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                                @if($relatedMenu->is_available)
                                <button type="button" class="btn btn-sm btn-brown ms-2 add-to-cart" 
                                        data-id="{{ $relatedMenu->id }}"
                                        data-name="{{ $relatedMenu->name }}">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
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
    .menu-card {
        transition: all 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid rgba(139, 69, 19, 0.1);

    }
    
    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(139, 69, 19, 0.1) !important;
    }
    
    /* Image Container */
    .image-container {
        position: relative;
        overflow: hidden;
    }
    
    .object-fit-cover {
        object-fit: cover;
    }
    
    /* Badge Styling */
    .badge {
        font-size: 0.85rem;
        font-weight: 500;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .image-container {
            height: 300px !important;
        }
        
        .card-body {
            padding: 1.5rem !important;
        }
        
        .btn-lg {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    }
    
    @media (max-width: 576px) {
        .col-lg-10 {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        
        .card {
            border-radius: 0 !important;
        }
        
        .rounded-start {
            border-radius: 0 !important;
        }
    }
</style>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // SweetAlert2 Configuration
    const Toast = Swal.mixin({
        toast: true,
        position: 'bottom-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
        }
    });

    // Update cart count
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

    // Add to cart handler
    $(document).on('click', '.add-to-cart', function(e) {
        e.preventDefault();
        
        const button = $(this);
        const menuId = button.data('id');
        const menuName = button.data('name');
        const originalText = button.html();
        
        // Show loading
        button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Menambahkan...');
        
        // AJAX request
        $.ajax({
            url: '{{ route("cart.add", ":id") }}'.replace(':id', menuId),
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                quantity: 1
            },
            success: function(response) {
                if (response.success) {
                    // Update cart count
                    updateCartCount();
                    
                    // Show success toast
                    Toast.fire({
                        icon: 'success',
                        title: menuName + ' berhasil ditambahkan!'
                    });
                    
                    // Reset button after 1 second
                    setTimeout(() => {
                        button.prop('disabled', false).html(originalText);
                    }, 1000);
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: response.message || 'Gagal menambahkan ke keranjang'
                    });
                    button.prop('disabled', false).html(originalText);
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr.responseText);
                Toast.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan. Silakan coba lagi.'
                });
                button.prop('disabled', false).html(originalText);
            }
        });
    });
    
    // Auto update cart count every 30 seconds
    setInterval(updateCartCount, 30000);
});
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection