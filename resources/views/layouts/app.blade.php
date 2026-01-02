<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Cafe KOPI IN</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS Native untuk Navbar dan Header */
        body {
            background-color: #F3E8DF;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            min-height: 100vh;
        }
        
        /* Background dengan icon kopi */
        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                /* Icon kopi di berbagai posisi dengan opacity rendah */
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cpath fill='%23a0522d' opacity='0.1' d='M432 96h-48V48c0-8.8-7.2-16-16-16H48C39.2 32 32 39.2 32 48v320c0 44.2 35.8 80 80 80h258.9c36.5 0 69.2-24.7 78.4-60.2l33.4-138.9c3.5-14.5-8.5-28.9-23.5-28.9H432c8.8 0 16-7.2 16-16v-64c0-8.8-7.2-16-16-16zm-32 80v32h34.2l-25.1 104.5c-1.9 7.8-8.5 13.5-16.5 13.5H112c-17.6 0-32-14.4-32-32s14.4-32 32-32h288V176zM112 384c-8.8 0-16-7.2-16-16s7.2-16 16-16 16 7.2 16 16-7.2 16-16 16z'/%3E%3C/svg%3E"),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cpath fill='%238b4513' opacity='0.08' d='M432 96h-48V48c0-8.8-7.2-16-16-16H48C39.2 32 32 39.2 32 48v320c0 44.2 35.8 80 80 80h258.9c36.5 0 69.2-24.7 78.4-60.2l33.4-138.9c3.5-14.5-8.5-28.9-23.5-28.9H432c8.8 0 16-7.2 16-16v-64c0-8.8-7.2-16-16-16zm-32 80v32h34.2l-25.1 104.5c-1.9 7.8-8.5 13.5-16.5 13.5H112c-17.6 0-32-14.4-32-32s14.4-32 32-32h288V176zM112 384c-8.8 0-16-7.2-16-16s7.2-16 16-16 16 7.2 16 16-7.2 16-16 16z'/%3E%3C/svg%3E"),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512'%3E%3Cpath fill='%23d2691e' opacity='0.05' d='M432 96h-48V48c0-8.8-7.2-16-16-16H48C39.2 32 32 39.2 32 48v320c0 44.2 35.8 80 80 80h258.9c36.5 0 69.2-24.7 78.4-60.2l33.4-138.9c3.5-14.5-8.5-28.9-23.5-28.9H432c8.8 0 16-7.2 16-16v-64c0-8.8-7.2-16-16-16zm-32 80v32h34.2l-25.1 104.5c-1.9 7.8-8.5 13.5-16.5 13.5H112c-17.6 0-32-14.4-32-32s14.4-32 32-32h288V176zM112 384c-8.8 0-16-7.2-16-16s7.2-16 16-16 16 7.2 16 16-7.2 16-16 16z'/%3E%3C/svg%3E");
            background-size: 
                80px 80px, /* Ukuran pertama */
                120px 120px, /* Ukuran kedua */
                150px 150px; /* Ukuran ketiga */
            background-position: 
                10% 20%,  /* Posisi pertama */
                85% 60%,  /* Posisi kedua */
                20% 85%,  /* Posisi ketiga */
                90% 10%,  /* Posisi keempat */
                60% 40%;  /* Posisi kelima */
            background-repeat: no-repeat;
            z-index: -1;
            pointer-events: none;
        }
        
        /* Tambahkan lebih banyak variasi icon kopi */
        body::after {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 640 512'%3E%3Cpath fill='%235D4037' opacity='0.07' d='M192 384h192c53 0 96-43 96-96h32c70.6 0 128-57.4 128-128S582.6 32 512 32H120c-13.3 0-24 10.7-24 24v232c0 53 43 96 96 96zM512 96c35.3 0 64 28.7 64 64s-28.7 64-64 64h-32V96h32zm47.7 384H48.3c-47.6 0-61-64-36-64h583.3c25 0 11.8 64-35.9 64z'/%3E%3C/svg%3E"),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 576 512'%3E%3Cpath fill='%233E2723' opacity='0.06' d='M192 384h192c53 0 96-43 96-96h32c70.6 0 128-57.4 128-128S582.6 32 512 32H120c-13.3 0-24 10.7-24 24v232c0 53 43 96 96 96zM512 96c35.3 0 64 28.7 64 64s-28.7 64-64 64h-32V96h32zM96 240c0-8.8-7.2-16-16-16s-16 7.2-16 16 7.2 16 16 16 16-7.2 16-16zm64 0c0-8.8-7.2-16-16-16s-16 7.2-16 16 7.2 16 16 16 16-7.2 16-16zm64 0c0-8.8-7.2-16-16-16s-16 7.2-16 16 7.2 16 16 16 16-7.2 16-16z'/%3E%3C/svg%3E");
            background-size: 
                100px 100px,
                90px 90px;
            background-position: 
                5% 75%,
                95% 30%;
            background-repeat: no-repeat;
            z-index: -1;
            pointer-events: none;
        }
        
        /* Overlay untuk meningkatkan keterbacaan konten */
        body::before {
            background-color: rgba(243, 232, 223, 0.95);
        }
        
        /* Navbar Styling */
        .navbar {
            background-color: #452829 !important;
            padding: 0.8rem 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1000;
        }
        
        .navbar-brand {
            font-weight: bold;
            color: #721c24 !important;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .navbar-brand:hover {
            color: #721c24 !important;
            transform: translateY(-1px);
        }
        
        .navbar-nav .nav-link {
            color: #721c24 !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
            border-radius: 4px;
            margin: 0 2px;
        }
        
        .navbar-nav .nav-link:hover {
            color: #452829 !important;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .navbar-nav .nav-link i {
            margin-right: 8px;
            color: #721c24;
        }
        
        /* Cart Badge */
        #cart-count {
            font-size: 0.7rem;
            padding: 0.25em 0.6em;
            min-width: 1.5em;
            background-color: #D2691E !important;
            color: white !important;
            border: 2px solid #721c24;
            font-weight: bold;
        }
        
        /* Navbar Toggler */
        .navbar-toggler {
            border-color: #721c24;
            color: #721c24;
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='%23721c24' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        .navbar-toggler:focus {
            box-shadow: 0 0 0 2px rgba(114, 28, 36, 0.5);
        }
        
        /* Footer Styling */
        .footer {
            background-color: #3E2723 !important;
            color: #5e2c0bff !important; 
            padding: 2rem 0;
            margin-top: 3rem;
            border-top: 3px solid #5e2c0bff;
            position: relative;
            z-index: 1000;
        }
        
        .footer h5 {
            color: #721c24 !important;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .footer p {
            color: #721c24 !important;
            opacity: 0.9;
        }
        
        .footer i {
            color: #721c24 !important;
            margin-right: 10px;
        }
        
        .footer hr {
            background-color: rgba(222, 184, 135, 0.3);
            margin: 1.5rem 0;
            opacity: 0.5;
        }
        
        /* Main Content Area */
        .container {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 10px;
            padding: 2rem;
            margin-top: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 1;
            backdrop-filter: blur(2px);
        }
        
        /* Alert Styling */
        .alert {
            border-radius: 8px;
            border: none;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            position: relative;
            z-index: 2;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            border-radius: 10px;
            padding: 4rem 2rem;
            position: relative;
            z-index: 2;
        }
        
        /* Card Styling */
        .menu-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            background-color: rgba(255, 255, 255, 0.95);
            position: relative;
            z-index: 2;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(139, 69, 19, 0.1);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body::before,
            body::after {
                background-size: 
                    60px 60px,
                    80px 80px,
                    100px 100px;
                opacity: 0.8;
            }
            
            .navbar-brand {
                font-size: 1.3rem;
            }
            
            .navbar-nav .nav-link {
                padding: 0.5rem !important;
                margin: 2px 0;
            }
            
            .container {
                padding: 1.5rem;
                margin: 1rem;
            }
            
            .hero-section {
                padding: 3rem 1rem;
            }
        }
        
        @media (max-width: 576px) {
            body::before,
            body::after {
                background-size: 
                    40px 40px,
                    60px 60px,
                    80px 80px;
            }
            
            .navbar-brand {
                font-size: 1.2rem;
            }
            
            .container {
                padding: 1rem;
                margin: 0.5rem;
            }
        }
        
        /* Animation untuk background icons */
        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }
        
        /* Tambahkan animasi lembut pada beberapa icon */
        body::before {
            animation: float 20s ease-in-out infinite;
        }
        
        body::after {
            animation: float 25s ease-in-out infinite reverse;
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-mug-hot"></i> Cafe KOPI IN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('menu.index') }}">
                            <i class="fas fa-utensils"></i> Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                            <i class="fas fa-shopping-cart"></i> Keranjang
                            <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill">
                                @php
                                    $cart = session('cart', []);
                                    echo count($cart);
                                @endphp
                            </span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/admin/login') }}" target="_blank">
                            <i class="fas fa-cog"></i> Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-mug-hot"></i> Cafe KOPI IN</h5>
                    <p>Rasakan Kenikmatan Kopi Terbaik</p>
                    <p class="small">"Setiap tegukan adalah cerita"</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-clock"></i> Jam Operasional</h5>
                    <p>Senin - Jumat: 08:00 - 22:00 WIB</p>
                    <p>Sabtu - Minggu: 07:00 - 23:00 WIB</p>
                    <p class="small">Setiap Hari</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5><i class="fas fa-map-marker-alt"></i> Lokasi & Kontak</h5>
                    <p>Jl. Godean KM.5, Sleman, Yogyakarta</p>
                    <p><i class="fas fa-phone"></i> (0274) 123-4567</p>
                    <p><i class="fas fa-envelope"></i> info@kopiin.com</p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-12">
                    <div class="social-links mb-3">
                        <a href="#" class="text-decoration-none mx-2">
                            <i class="fab fa-instagram fa-lg" style="color: #DEB887;"></i>
                        </a>
                        <a href="#" class="text-decoration-none mx-2">
                            <i class="fab fa-facebook fa-lg" style="color: #DEB887;"></i>
                        </a>
                        <a href="#" class="text-decoration-none mx-2">
                            <i class="fab fa-whatsapp fa-lg" style="color: #DEB887;"></i>
                        </a>
                        <a href="#" class="text-decoration-none mx-2">
                            <i class="fab fa-tiktok fa-lg" style="color: #DEB887;"></i>
                        </a>
                    </div>
                    <p class="mb-0">&copy; {{ date('Y') }} Cafe KOPI IN. Semua hak dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    @yield('scripts')
    
    <script>
        $(document).ready(function() {
            // Auto dismiss alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Update cart count
            function updateCartCount() {
                $.ajax({
                    url: '{{ route("cart.count") }}',
                    type: 'GET',
                    success: function(response) {
                        $('#cart-count').text(response.count);
                    },
                    error: function() {
                        console.log('Error updating cart count');
                    }
                });
            }
            
            // Update cart count every 10 seconds
            setInterval(updateCartCount, 10000);
        });
    </script>
</body>
</html>