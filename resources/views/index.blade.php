<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard Peminjaman Aset Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .content-wrapper {
            flex: 1 0 auto;
            display: flex;
            flex-direction: column;
        }

        .hero {
            background: linear-gradient(rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.8)),
                url('{{ asset('images/smknagrak.png') }}') center center/cover no-repeat;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: white;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.7);
            padding: 2rem;
        }
        
        .hero-content {
            max-width: 800px;
            text-align: center;
        }
        
        .hero p {
            text-align: justify;
            margin: 1.25rem 0;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero h2 {
                font-size: 1.25rem;
                margin-top: 0.5rem;
            }
            
            .hero p {
                font-size: 0.875rem;
            }
        }

        .btn-login,
        .btn-aset {
            background-color: #f8f9fa;
            color: #000000;
            font-weight: bold;
            transition: background-color 0.3s, color 0.3s;
            text-shadow: 0px 0px 0px rgba(0, 0, 0, 0);
            letter-spacing: 1px;
        }

        .btn-login:hover,
        .btn-aset:hover {
            background-color: #28a745;
            color: #ffffff;
            transform: scale(1.0);
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    @include('layouts.header')

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Hero Section -->
        <section class="hero position-relative overflow-hidden">
            <div class="hero-bg" style="
                background: linear-gradient(135deg, #2e9323 0%, #1a5612 100%);
                height: 100%;
                width: 100%;
                position: absolute;
                z-index: -1;
            ">
                <!-- Animated shapes -->
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
                <div class="shape shape-4"></div>
            </div>
            
            <div class="container py-5">
                <div class="row align-items-center min-vh-75">
                    <div class="col-lg-6 mb-5 mb-lg-0">
                        <div class="hero-content text-center text-lg-start">
                            <div class="badge bg-white text-success px-3 py-2 mb-3 fw-bold">SMK NAGRAK PURWAKARTA</div>
                            <h1 class="display-4 fw-bold text-white mb-3 animate__animated animate__fadeInUp">SELAMAT DATANG</h1>
                            <h2 class="h3 text-white-50 mb-4 animate__animated animate__fadeInUp animate__delay-1s">Di Sistem Manajemen Aset Sekolah</h2>
                            <p class="lead text-white-50 mb-4 animate__animated animate__fadeInUp animate__delay-2s">
                                Sistem ini menyediakan kemudahan dalam pengelolaan aset untuk mendukung kegiatan operasional sekolah secara efisien dan transparan.
                            </p>
                            <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-2 animate__animated animate__fadeInUp animate__delay-3s">
                                @guest
                                    <a href="/login" class="btn btn-light btn-lg px-4 py-2">
                                        <i class="fas fa-sign-in-alt me-2"></i>LOGIN
                                    </a>
                                    <a href="/register" class="btn btn-outline-light btn-lg px-4 py-2">
                                        <i class="fas fa-user-plus me-2"></i>DAFTAR
                                    </a>
                                @else
                                    <a href="/assets" class="btn btn-light btn-lg px-4 py-2">
                                        <i class="fas fa-box me-2"></i>LIHAT ASET
                                    </a>
                                    @if (Auth::user()->role === 'super_admin' || Auth::user()->role === 'resepsionis')
                                        <a href="/dashboard" class="btn btn-outline-light btn-lg px-4 py-2">
                                            <i class="fas fa-tachometer-alt me-2"></i>DASHBOARD
                                        </a>
                                    @endif
                                @endguest
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 d-none d-lg-block">
                        <div class="hero-image text-center animate__animated animate__fadeInRight">
                            <img src="{{ asset('images/asset-management-illustration.svg') }}" alt="Asset Management" class="img-fluid" 
                                 onerror="this.onerror=null; this.src='https://cdn-icons-png.flaticon.com/512/2897/2897785.png'; this.style.maxWidth='400px';">
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<style>
    .hero {
        position: relative;
        overflow: hidden;
    }
    
    .min-vh-75 {
        min-height: 75vh;
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
    }
    
    .hero-image {
        position: relative;
        z-index: 2;
    }
    
    .hero-image img {
        filter: drop-shadow(0 10px 15px rgba(0,0,0,0.2));
        max-width: 90%;
        transform: perspective(1000px) rotateY(-10deg);
        transition: transform 0.5s ease;
    }
    
    .hero-image img:hover {
        transform: perspective(1000px) rotateY(0deg);
    }
    
    /* Animated shapes */
    .shape {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
    }
    
    .shape-1 {
        width: 300px;
        height: 300px;
        top: -150px;
        right: -150px;
        animation: float 8s ease-in-out infinite;
    }
    
    .shape-2 {
        width: 200px;
        height: 200px;
        bottom: -100px;
        left: -100px;
        animation: float 10s ease-in-out infinite;
    }
    
    .shape-3 {
        width: 150px;
        height: 150px;
        bottom: 50%;
        right: 10%;
        animation: float 7s ease-in-out infinite;
    }
    
    .shape-4 {
        width: 80px;
        height: 80px;
        top: 30%;
        left: 10%;
        animation: float 6s ease-in-out infinite;
    }
    
    @keyframes float {
        0% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
        100% { transform: translateY(0) rotate(0deg); }
    }
</style>
@endpush
