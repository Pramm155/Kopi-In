@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="row mb-5">
    <div class="col-12">
        <div class="hero-section text-center p-5 rounded animate__animated animate__fadeIn" 
             style="background: linear-gradient(rgba(62, 39, 35, 0.9), rgba(94, 44, 11, 0.9)), url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80'); background-size: cover; background-position: center; color: white;">
            
            <!-- Badge Hero -->
            <div class="hero-badge mb-4 animate__animated animate__bounceIn animate__delay-1s">
                <span class="badge bg-brown-light text-white px-4 py-2 rounded-pill fs-6">
                    <i class="fas fa-home me-2"></i>Halaman Utama
                </span>
            </div>
            
            <!-- Judul dengan Typing Animation -->
            <h1 class="display-3 fw-bold mb-3 text-brown-lightest">
                <span class="typed-text"></span><span class="cursor">&nbsp;</span>
            </h1>
            
            <p class="lead mb-4 animate__animated animate__fadeInUp animate__delay-2s">
                <i class="fas fa-star text-warning me-2"></i>
                Rasakan Kenikmatan Kopi Terbaik dengan Pelayanan Tercepat
                <i class="fas fa-star text-warning ms-2"></i>
            </p>
            
            <!-- Hero Actions -->
            <div class="hero-actions mt-4 animate__animated animate__fadeInUp animate__delay-3s">
                <a href="{{ route('menu.index') }}" class="btn btn-brown-light btn-lg px-5 me-3">
                    <i class="fas fa-coffee me-2"></i> Lihat Menu
                </a>
                <a href="#featured" class="btn btn-outline-brown-light btn-lg px-5">
                    <i class="fas fa-star me-2"></i> Produk Unggulan
                </a>
            </div>
            
            <!-- Scroll Indicator -->
            <div class="scroll-indicator mt-5 animate__animated animate__fadeIn animate__delay-4s">
                <div class="d-flex flex-column align-items-center">
                    <span class="text-brown-lightest mb-2">Scroll untuk melanjutkan</span>
                    <div class="mouse">
                        <div class="wheel"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="row mb-5">
    <div class="col-12">
        <div class="stats-section text-center animate__animated animate__fadeInUp">
            <div class="row justify-content-center">
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card p-4">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-mug-hot fa-3x text-brown"></i>
                        </div>
                        <h3 class="fw-bold text-brown">50+</h3>
                        <p class="text-muted mb-0">Jenis Kopi</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card p-4">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-users fa-3x text-brown"></i>
                        </div>
                        <h3 class="fw-bold text-brown">1000+</h3>
                        <p class="text-muted mb-0">Pelanggan Puas</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card p-4">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-clock fa-3x text-brown"></i>
                        </div>
                        <h3 class="fw-bold text-brown">15</h3>
                        <p class="text-muted mb-0">Menit Penyajian</p>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4">
                    <div class="stat-card p-4">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-trophy fa-3x text-brown"></i>
                        </div>
                        <h3 class="fw-bold text-brown">24/7</h3>
                        <p class="text-muted mb-0">Layanan Online</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Featured Products Section -->
<div class="row mb-5" id="featured">
    <div class="col-12">
        <!-- Section Header -->
        <div class="section-header text-center mb-5 animate__animated animate__fadeInUp">
            <div class="featured-badge mb-3">
                <span class="badge bg-warning text-dark px-4 py-2 rounded-pill fs-6">
                    <i class="fas fa-crown me-2"></i>Produk Unggulan
                </span>
            </div>
            <h2 class="fw-bold text-brown mb-3">
                <span class="section-title">Menu Rekomendasi</span>
            </h2>
            <p class="text-muted lead mb-0">
                Pilihan terbaik dari Cafe KOPI IN yang paling banyak disukai
            </p>
            
            <!-- Featured Indicator -->
            <div class="featured-indicator mt-4">
                <div class="d-flex justify-content-center align-items-center">
                    <i class="fas fa-star text-warning me-2"></i>
                    <span class="text-brown fw-bold">REKOMENDASI HARI INI</span>
                    <i class="fas fa-star text-warning ms-2"></i>
                </div>
            </div>
        </div>
        
        <!-- Featured Products -->
        <div class="row">
            @foreach($featuredMenus as $index => $menu)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card menu-card h-100 border-0 shadow-lg animate__animated animate__fadeInUp" 
                     data-animation-delay="{{ $index * 0.2 }}s">
                    
                    <!-- Featured Ribbon -->
                    <div class="featured-ribbon">
                        <span class="ribbon bg-warning text-dark">
                            <i class="fas fa-fire me-1"></i> Terpopuler
                        </span>
                    </div>
                    
                    <!-- Product Image -->
                    <div class="image-container-4-3">
                        @if($menu->image)
                            <img src="{{ asset('images/products/' . $menu->image) }}" 
                                 class="card-img-top" 
                                 alt="{{ $menu->name }}"
                                 onerror="this.onerror=null; this.src='{{ asset('images/default-menu.jpg') }}'">
                        @else
                            <div class="placeholder-image d-flex align-items-center justify-content-center">
                                <i class="fas fa-coffee fa-3x text-brown-light"></i>
                            </div>
                        @endif
                        
                        <!-- Quick Actions Overlay -->
                        <div class="quick-actions">
                            <button class="btn btn-sm btn-brown quick-view" data-id="{{ $menu->id }}">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-brown favorite-btn" data-id="{{ $menu->id }}">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="card-body">
                        <div class="menu-header mb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title fw-bold text-dark mb-0">{{ $menu->name }}</h5>
                                @if($menu->is_popular)
                                <span class="badge bg-brown text-white">
                                    <i class="fas fa-bolt me-1"></i> Hot
                                </span>
                                @endif
                            </div>
                            <p class="card-text text-muted small mt-2">{{ Str::limit($menu->description, 100) }}</p>
                        </div>
                        
                        <div class="menu-footer">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="h4 fw-bold text-brown">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                    @if($menu->is_available)
                                        <span class="badge bg-success ms-2">
                                            <i class="fas fa-check me-1"></i> Tersedia
                                        </span>
                                    @else
                                        <span class="badge bg-danger ms-2">
                                            <i class="fas fa-times me-1"></i> Habis
                                        </span>
                                    @endif
                                </div>
                                <button class="btn btn-brown add-to-cart" 
                                        data-id="{{ $menu->id }}"
                                        data-name="{{ $menu->name }}">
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
            </div>
            @endforeach
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-4 animate__animated animate__fadeInUp">
            <a href="{{ route('menu.index') }}" class="btn btn-outline-brown btn-lg px-5">
                <i class="fas fa-list me-2"></i> Lihat Semua Menu
            </a>
        </div>
    </div>
</div>


<!-- Floating Home Indicator -->
<div class="floating-home-indicator">
    <div class="floating-indicator bg-brown text-white p-3 rounded-circle shadow-lg">
        <i class="fas fa-home fa-lg"></i>
    </div>
    <div class="floating-text bg-brown text-white px-3 py-2 rounded-pill shadow-sm">
        Halaman Utama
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
    .text-brown-lighter { color: var(--brown-lighter) !important; }
    .text-brown-lightest { color: var(--brown-lightest) !important; }
    .bg-brown { background-color: var(--brown) !important; }
    .bg-brown-light { background-color: var(--brown-light) !important; }
    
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
    
    .btn-brown-light {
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
    
    .btn-outline-brown-light {
        color: var(--brown-lightest);
        border-color: var(--brown-lightest);
    }
    
    .btn-outline-brown-light:hover {
        background-color: var(--brown-lightest);
        border-color: var(--brown-lightest);
        color: var(--brown);
    }
    
    /* Hero Typing Animation */
    .typed-text {
        display: inline-block;
    }
    
    .cursor {
        display: inline-block;
        width: 3px;
        background-color: var(--brown-lightest);
        animation: blink 1s infinite;
    }
    
    @keyframes blink {
        0%, 100% { opacity: 1; }
        50% { opacity: 0; }
    }
    
    /* Scroll Indicator */
    .mouse {
        width: 26px;
        height: 40px;
        border: 2px solid var(--brown-lightest);
        border-radius: 13px;
        position: relative;
    }
    
    .wheel {
        width: 4px;
        height: 8px;
        background-color: var(--brown-lightest);
        border-radius: 2px;
        position: absolute;
        top: 8px;
        left: 50%;
        transform: translateX(-50%);
        animation: scroll 2s infinite;
    }
    
    @keyframes scroll {
        0% { transform: translate(-50%, 0); opacity: 1; }
        100% { transform: translate(-50%, 15px); opacity: 0; }
    }
    
    /* Stats Cards */
    .stat-card {
        border: 2px solid rgba(139, 69, 19, 0.1);
        border-radius: 15px;
        transition: all 0.3s ease;
        background: white;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(139, 69, 19, 0.1);
        border-color: var(--brown-light);
    }
    
    /* Featured Ribbon */
    .featured-ribbon {
        position: absolute;
        top: 10px;
        right: -10px;
        z-index: 1;
    }
    
    .ribbon {
        display: block;
        padding: 5px 15px;
        font-weight: bold;
        font-size: 0.8rem;
        box-shadow: 0 3px 10px rgba(0,0,0,0.2);
        clip-path: polygon(0 0, 100% 0, 100% 100%, 0 100%, 10px 50%);
    }
    
    /* Section Title */
    .section-title {
        position: relative;
        display: inline-block;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, transparent, var(--brown), transparent);
        animation: underline 2s ease-in-out infinite;
    }
    
    @keyframes underline {
        0%, 100% { width: 80px; opacity: 0.7; }
        50% { width: 120px; opacity: 1; }
    }
    
    /* Image Container */
    .image-container-4-3 {
        position: relative;
        width: 100%;
        padding-top: 75%; 
        overflow: hidden;
        border-radius: 10px 10px 0 0;
    }
    
    .image-container-4-3 img,
    .image-container-4-3 .placeholder-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .menu-card:hover .image-container-4-3 img {
        transform: scale(1.05);
    }
    
    .placeholder-image {
        background-color: var(--brown-lightest);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Quick Actions */
    .quick-actions {
        position: absolute;
        top: 10px;
        left: 10px;
        display: flex;
        gap: 5px;
        opacity: 0;
        transform: translateX(-20px);
        transition: all 0.3s ease;
    }
    
    .menu-card:hover .quick-actions {
        opacity: 1;
        transform: translateX(0);
    }
    
    /* Menu Card */
    .menu-card {
        transition: all 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid rgba(139, 69, 19, 0.1);
        position: relative;
    }
    
    .menu-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(139, 69, 19, 0.15) !important;
    }
    
    /* Floating Home Indicator */
    .floating-home-indicator {
        position: fixed;
        bottom: 100px;
        left: 20px;
        z-index: 1000;
        display: flex;
        align-items: center;
        opacity: 0;
        transform: translateX(-100px);
        transition: all 0.5s ease;
    }
    
    .floating-home-indicator.visible {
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
    
    .floating-home-indicator:hover .floating-text {
        transform: translateX(0);
        opacity: 1;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    /* CTA Section */
    .cta-section {
        position: relative;
        overflow: hidden;
    }
    
    .cta-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: 
            radial-gradient(circle at 20% 80%, rgba(255,255,255,0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .hero-section {
            padding: 3rem 1rem !important;
        }
        
        .hero-section h1 {
            font-size: 2.5rem;
        }
        
        .hero-section p.lead {
            font-size: 1.1rem;
        }
        
        .hero-actions .btn {
            margin-bottom: 10px;
            width: 100%;
        }
        
        .stat-card {
            padding: 2rem 1rem !important;
        }
        
        .floating-text {
            display: none;
        }
    }
    
    @media (max-width: 576px) {
        .display-3 {
            font-size: 2.2rem;
        }
        
        .section-title::after {
            width: 60px;
        }
        
        @keyframes underline {
            0%, 100% { width: 60px; }
            50% { width: 100px; }
        }
    }
</style>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Typing Animation
    const typedTextSpan = document.querySelector(".typed-text");
    const cursorSpan = document.querySelector(".cursor");
    
    const textArray = ["Selamat Datang di Cafe KOPI IN", "Rasakan Kenikmatan Kopi Terbaik", "Pesan Online, Nikmati di Tempat"];
    const typingDelay = 100;
    const erasingDelay = 50;
    const newTextDelay = 2000; // Delay between current and next text
    let textArrayIndex = 0;
    let charIndex = 0;
    
    function type() {
        if (charIndex < textArray[textArrayIndex].length) {
            if(!cursorSpan.classList.contains("typing")) cursorSpan.classList.add("typing");
            typedTextSpan.textContent += textArray[textArrayIndex].charAt(charIndex);
            charIndex++;
            setTimeout(type, typingDelay);
        } 
        else {
            cursorSpan.classList.remove("typing");
            setTimeout(erase, newTextDelay);
        }
    }
    
    function erase() {
        if (charIndex > 0) {
            if(!cursorSpan.classList.contains("typing")) cursorSpan.classList.add("typing");
            typedTextSpan.textContent = textArray[textArrayIndex].substring(0, charIndex-1);
            charIndex--;
            setTimeout(erase, erasingDelay);
        } 
        else {
            cursorSpan.classList.remove("typing");
            textArrayIndex++;
            if(textArrayIndex>=textArray.length) textArrayIndex=0;
            setTimeout(type, typingDelay + 1100);
        }
    }
    
    // Start animation on load
    if (textArray.length) setTimeout(type, newTextDelay + 250);
    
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
    
    // Favorite button handler
    $(document).on('click', '.favorite-btn', function() {
        $(this).toggleClass('active');
        const isActive = $(this).hasClass('active');
        $(this).html(isActive ? '<i class="fas fa-heart text-danger"></i>' : '<i class="far fa-heart"></i>');
        
        Toast.fire({
            icon: isActive ? 'success' : 'info',
            title: isActive ? 'Ditambahkan ke favorit' : 'Dihapus dari favorit',
            background: '#F5EBDC',
            color: '#8B4513'
        });
    });
    
    // Quick view handler
    $(document).on('click', '.quick-view', function(e) {
        e.preventDefault();
        const menuId = $(this).data('id');
        window.location.href = '/menu/' + menuId;
    });
    
    // Staggered animation for featured products
    $('.menu-card[data-animation-delay]').each(function() {
        const delay = $(this).data('animation-delay');
        $(this).css('animation-delay', delay);
    });
    
    // Scroll animations
    function checkVisibility() {
        // Show/hide floating indicator
        if ($(window).scrollTop() > 300) {
            $('.floating-home-indicator').addClass('visible');
        } else {
            $('.floating-home-indicator').removeClass('visible');
        }
    }
    
    // Initial check
    checkVisibility();
    
    // Check on scroll
    $(window).on('scroll', checkVisibility);
    
    // Smooth scroll to featured section
    $('a[href="#featured"]').on('click', function(e) {
        e.preventDefault();
        $('html, body').animate({
            scrollTop: $('#featured').offset().top - 100
        }, 800);
    });
    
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