@extends('layouts.app')

@section('title', 'Menu - Cafe KOPI IN')

@section('content')
<div class="container py-5">
    <!-- Hero Section dengan Animasi -->
    <div class="text-center mb-5 animate__animated animate__fadeInDown">
        <div class="menu-badge mb-3">
            <span class="badge bg-brown text-white px-4 py-2 rounded-pill fs-6">
                <i class="fas fa-utensils me-2"></i>Katalog Menu
            </span>
        </div>
        <h1 class="display-4 fw-bold text-brown mb-3">
            <span class="menu-title">Menu Cafe KOPI IN</span>
        </h1>
        <p class="lead text-muted animate__animated animate__fadeIn animate__delay-1s">
            <i class="fas fa-mug-hot me-2 text-brown-light"></i>
            Pilih menu favorit Anda dan pesan secara online
        </p>
        
        <!-- Navigation Indicator -->
        <div class="menu-indicator mt-4 animate__animated animate__fadeIn animate__delay-2s">
            <div class="d-flex justify-content-center align-items-center">
                <span class="indicator-dot active"></span>
                <span class="indicator-line"></span>
                <span class="indicator-dot"></span>
                <span class="indicator-line"></span>
                <span class="indicator-dot"></span>
            </div>
            <p class="small text-muted mt-2">Anda berada di: <strong class="text-brown">Menu Utama</strong></p>
        </div>
    </div>

    <!-- Category Navigation -->
    <div class="category-navigation mb-4 animate__animated animate__fadeInUp">
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
            <a href="#all" class="btn btn-sm btn-brown active" data-category="all">
                <i class="fas fa-list me-1"></i> Semua Menu
            </a>
            @foreach($categories as $category)
            @if($category->menus->count() > 0)
            <a href="#{{ Str::slug($category->name) }}" 
               class="btn btn-sm btn-outline-brown" 
               data-category="{{ Str::slug($category->name) }}">
                <i class="fas fa-tag me-1"></i> {{ $category->name }}
            </a>
            @endif
            @endforeach
        </div>
    </div>

    @foreach($categories as $category)
    @if($category->menus->count() > 0)
    <!-- Category Section dengan ID untuk Navigation -->
    <section class="mb-5 category-section animate__animated animate__fadeInUp" 
             id="{{ Str::slug($category->name) }}"
             data-category="{{ Str::slug($category->name) }}">
        <div class="category-header mb-4">
            <div class="d-flex align-items-center mb-2">
                <div class="category-icon me-3">
                    <i class="fas fa-{{ $category->icon ?? 'tag' }} fa-2x text-brown-light"></i>
                </div>
                <div>
                    <h2 class="fw-bold text-brown mb-1">{{ $category->name }}</h2>
                    <p class="text-muted mb-0">{{ $category->description }}</p>
                    <small class="text-brown-light">
                        <i class="fas fa-mug-hot me-1"></i>
                        {{ $category->menus->count() }} menu tersedia
                    </small>
                </div>
            </div>
        </div>
        
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach($category->menus as $menu)
            <!-- Menu Item Card -->
            <div class="col">
                <div class="card menu-card h-100 border-0 shadow-sm overflow-hidden animate__animated animate__fadeInUp">
                    <!-- Product Image dengan Overlay -->
                    <div class="position-relative overflow-hidden" style="height: 200px;">
                        @if($menu->image)
                            <img src="{{ asset('images/products/' . $menu->image) }}" 
                                 alt="{{ $menu->name }}" 
                                 class="img-fluid w-100 h-100 object-fit-cover">
                            <div class="image-overlay"></div>
                        @else
                            <div class="w-100 h-100 bg-brown-lightest d-flex align-items-center justify-content-center">
                                <i class="fas fa-coffee fa-3x text-brown-light"></i>
                            </div>
                        @endif
                        <!-- Category Badge -->
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-brown text-white py-2 px-3">
                                <i class="fas fa-tag me-1"></i>{{ $category->name }}
                            </span>
                        </div>
                        
                        <!-- Quick View Button -->
                        <div class="position-absolute bottom-0 start-0 end-0 p-3">
                            <a href="{{ route('menu.show', $menu->slug) }}" 
                               class="btn btn-sm btn-brown w-100 quick-view-btn">
                                <i class="fas fa-eye me-1"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <h5 class="card-title fw-bold text-dark mb-1">{{ $menu->name }}</h5>
                                <p class="card-text text-muted small">{{ $menu->description }}</p>
                            </div>
                            <!-- Favorite Button -->
                            <button class="btn btn-sm btn-outline-brown favorite-btn" 
                                    data-id="{{ $menu->id }}"
                                    title="Tambahkan ke favorit">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="h5 fw-bold text-brown">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                @if($menu->is_available)
                                    <span class="badge bg-success ms-2">
                                        <i class="fas fa-check-circle me-1"></i>Tersedia
                                    </span>
                                @else
                                    <span class="badge bg-danger ms-2">
                                        <i class="fas fa-times-circle me-1"></i>Habis
                                    </span>
                                @endif
                            </div>
                            <!-- Popular Badge -->
                            @if($menu->is_popular)
                            <span class="badge bg-warning text-dark">
                                <i class="fas fa-star me-1"></i>Populer
                            </span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Card Footer -->
                    <div class="card-footer bg-transparent border-top-0 pt-0">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('menu.show', $menu->slug) }}" 
                               class="btn btn-outline-brown btn-sm">
                                <i class="fas fa-info-circle me-1"></i> Detail
                            </a>
                            <button class="btn btn-brown btn-sm add-to-cart {{ !$menu->is_available ? 'disabled' : '' }}" 
                                    data-id="{{ $menu->id }}"
                                    data-name="{{ $menu->name }}"
                                    {{ !$menu->is_available ? 'disabled' : '' }}>
                                <i class="fas fa-cart-plus me-1"></i> 
                                <span class="btn-text">Tambah</span>
                                <span class="loading-spinner d-none">
                                    <i class="fas fa-spinner fa-spin"></i>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Menu Item Card -->
            @endforeach
        </div>
        
        <!-- Category Footer -->
        <div class="text-center mt-4">
            <div class="category-separator">
                <i class="fas fa-coffee text-brown-light me-2"></i>
                <span class="text-muted small">--- {{ $category->name }} ---</span>
                <i class="fas fa-coffee text-brown-light ms-2"></i>
            </div>
        </div>
    </section>
    <!-- End Category Section -->
    @endif
    @endforeach
    
    <!-- Floating Menu Indicator -->
    <div class="floating-menu-indicator">
        <div class="floating-indicator bg-brown text-white p-3 rounded-circle shadow-lg">
            <i class="fas fa-utensils fa-lg"></i>
        </div>
        <div class="floating-text bg-brown text-white px-3 py-2 rounded-pill shadow-sm">
            Menu Cafe KOPI IN
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed bottom-0 end-0 p-3"></div>

<!-- Back to Top Button -->
<button class="btn btn-brown back-to-top">
    <i class="fas fa-arrow-up"></i>
</button>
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
    
    /* Menu Title Animation */
    .menu-title {
        position: relative;
        display: inline-block;
    }
    
    .menu-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background: linear-gradient(90deg, transparent, var(--brown), transparent);
        animation: underline 2s ease-in-out infinite;
    }
    
    @keyframes underline {
        0%, 100% { width: 100px; opacity: 0.7; }
        50% { width: 150px; opacity: 1; }
    }
    
    /* Navigation Indicator */
    .menu-indicator {
        position: relative;
    }
    
    .indicator-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: #dee2e6;
        margin: 0 5px;
    }
    
    .indicator-dot.active {
        background-color: var(--brown);
        transform: scale(1.2);
        box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.2);
    }
    
    .indicator-line {
        width: 30px;
        height: 2px;
        background-color: #dee2e6;
    }
    
    /* Category Navigation */
    .category-navigation .btn {
        transition: all 0.3s ease;
    }
    
    .category-navigation .btn.active {
        box-shadow: 0 4px 10px rgba(139, 69, 19, 0.3);
        transform: translateY(-2px);
    }
    
    /* Category Header */
    .category-header {
        border-left: 4px solid var(--brown);
        padding-left: 20px;
        background: linear-gradient(to right, rgba(139, 69, 19, 0.1), transparent);
        padding: 15px 20px;
        border-radius: 10px;
    }
    
    /* Menu Card Styling */
    .menu-card {
        transition: all 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid rgba(139, 69, 19, 0.1);
    }
    
    .menu-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(139, 69, 19, 0.15) !important;
    }
    
    .menu-card img {
        transition: transform 0.5s ease;
    }
    
    .menu-card:hover img {
        transform: scale(1.1);
    }
    
    /* Image Overlay */
    .image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.3), transparent 50%);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .menu-card:hover .image-overlay {
        opacity: 1;
    }
    
    /* Quick View Button */
    .quick-view-btn {
        transform: translateY(100%);
        transition: transform 0.3s ease;
    }
    
    .menu-card:hover .quick-view-btn {
        transform: translateY(0);
    }
    
    /* Favorite Button */
    .favorite-btn:hover {
        color: #dc3545 !important;
        border-color: #dc3545 !important;
    }
    
    .favorite-btn.active {
        color: #dc3545 !important;
        border-color: #dc3545 !important;
        background-color: rgba(220, 53, 69, 0.1);
    }
    
    /* Category Separator */
    .category-separator {
        position: relative;
        padding: 20px 0;
    }
    
    .category-separator::before,
    .category-separator::after {
        content: '';
        position: absolute;
        top: 50%;
        width: 40%;
        height: 1px;
        background: linear-gradient(90deg, transparent, var(--brown-light), transparent);
    }
    
    .category-separator::before {
        left: 0;
    }
    
    .category-separator::after {
        right: 0;
    }
    
    /* Floating Menu Indicator */
    .floating-menu-indicator {
        position: fixed;
        bottom: 100px;
        right: 20px;
        z-index: 1000;
        display: flex;
        align-items: center;
        opacity: 0;
        transform: translateX(100px);
        transition: all 0.5s ease;
    }
    
    .floating-menu-indicator.visible {
        opacity: 1;
        transform: translateX(0);
    }
    
    .floating-indicator {
        animation: float 3s ease-in-out infinite;
    }
    
    .floating-text {
        margin-left: 10px;
        white-space: nowrap;
        font-weight: bold;
        transform: translateX(-10px);
        opacity: 0;
        transition: all 0.3s ease;
    }
    
    .floating-menu-indicator:hover .floating-text {
        transform: translateX(0);
        opacity: 1;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    /* Back to Top Button */
    .back-to-top {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        box-shadow: 0 5px 15px rgba(139, 69, 19, 0.3);
    }
    
    .back-to-top.show {
        display: flex;
        animation: bounce 2s infinite;
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    /* Scroll Animation untuk Category */
    .category-section {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    }
    
    .category-section.visible {
        opacity: 1;
        transform: translateY(0);
    }
    
    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .display-4 {
            font-size: 2.5rem;
        }
        
        .category-navigation {
            overflow-x: auto;
            padding-bottom: 10px;
        }
        
        .category-navigation .d-flex {
            flex-wrap: nowrap;
            justify-content: flex-start;
        }
        
        .floating-menu-indicator {
            bottom: 80px;
            right: 15px;
        }
        
        .back-to-top {
            bottom: 20px;
            right: 20px;
            width: 45px;
            height: 45px;
        }
    }
    
    @media (max-width: 576px) {
        .display-4 {
            font-size: 2rem;
        }
        
        .menu-title::after {
            width: 80px;
        }
        
        @keyframes underline {
            0%, 100% { width: 80px; }
            50% { width: 120px; }
        }
        
        .floating-text {
            display: none;
        }
    }
    
    .object-fit-cover {
        object-fit: cover;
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
                    $('#cart-count').text(response.count).removeClass('invisible').removeClass('d-none');
                } else {
                    $('#cart-count').addClass('invisible');
                }
            }
        });
    }

    // Initialize cart count
    updateCartCount();

    // Add to cart handler
    $(document).on('click', '.add-to-cart', function(e) {
        e.preventDefault();
        
        if ($(this).hasClass('disabled') || $(this).prop('disabled')) {
            return;
        }
        
        const button = $(this);
        const menuId = button.data('id');
        const menuName = button.data('name');
        const btnText = button.find('.btn-text');
        const loadingSpinner = button.find('.loading-spinner');
        
        // Show loading
        btnText.addClass('d-none');
        loadingSpinner.removeClass('d-none');
        button.prop('disabled', true);
        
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
                        title: menuName + ' berhasil ditambahkan!',
                        background: '#F5EBDC',
                        color: '#8B4513'
                    });
                    
                    // Add cart animation
                    const cartIcon = $('#cart-count').closest('.nav-link');
                    cartIcon.addClass('cart-pulse');
                    setTimeout(() => {
                        cartIcon.removeClass('cart-pulse');
                    }, 1000);
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: response.message || 'Gagal menambahkan ke keranjang'
                    });
                }
            },
            error: function(xhr) {
                console.error('Error:', xhr.responseText);
                Toast.fire({
                    icon: 'error',
                    title: 'Terjadi kesalahan. Silakan coba lagi.'
                });
            },
            complete: function() {
                // Reset button after 1 second
                setTimeout(() => {
                    btnText.removeClass('d-none');
                    loadingSpinner.addClass('d-none');
                    button.prop('disabled', false);
                }, 1000);
            }
        });
    });
    
    // Category Navigation
    $('.category-navigation a').on('click', function(e) {
        e.preventDefault();
        const category = $(this).data('category');
        
        // Update active button
        $('.category-navigation a').removeClass('active');
        $(this).addClass('active');
        
        if (category === 'all') {
            // Show all categories
            $('.category-section').addClass('visible');
        } else {
            // Show specific category
            $('.category-section').removeClass('visible');
            $(`#${category}`).addClass('visible');
            
            // Smooth scroll to category
            $('html, body').animate({
                scrollTop: $(`#${category}`).offset().top - 100
            }, 800);
        }
    });
    
    // Favorite button handler
    $(document).on('click', '.favorite-btn', function() {
        $(this).toggleClass('active');
        const isActive = $(this).hasClass('active');
        $(this).html(isActive ? '<i class="fas fa-heart"></i>' : '<i class="far fa-heart"></i>');
        
        Toast.fire({
            icon: isActive ? 'success' : 'info',
            title: isActive ? 'Ditambahkan ke favorit' : 'Dihapus dari favorit',
            background: '#F5EBDC',
            color: '#8B4513'
        });
    });
    
    // Scroll animations
    function checkVisibility() {
        $('.category-section').each(function() {
            const elementTop = $(this).offset().top;
            const elementBottom = elementTop + $(this).outerHeight();
            const viewportTop = $(window).scrollTop();
            const viewportBottom = viewportTop + $(window).height();
            
            if (elementBottom > viewportTop && elementTop < viewportBottom) {
                $(this).addClass('visible');
            }
        });
        
        // Show/hide floating indicator
        if ($(window).scrollTop() > 300) {
            $('.floating-menu-indicator').addClass('visible');
            $('.back-to-top').addClass('show');
        } else {
            $('.floating-menu-indicator').removeClass('visible');
            $('.back-to-top').removeClass('show');
        }
    }
    
    // Back to top
    $('.back-to-top').on('click', function() {
        $('html, body').animate({ scrollTop: 0 }, 800);
    });
    
    // Initial check
    checkVisibility();
    
    // Check on scroll
    $(window).on('scroll', checkVisibility);
    
    // Auto update cart count every 30 seconds
    setInterval(updateCartCount, 30000);
});

// Add CSS for cart pulse animation
const style = document.createElement('style');
style.textContent = `
    .cart-pulse {
        animation: pulse 0.5s ease-in-out 3;
    }
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
`;
document.head.appendChild(style);
</script>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection