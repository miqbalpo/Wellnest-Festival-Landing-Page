@extends('layouts.app')
@section('content')
<div class="about-wrapper">
    <!-- Section 1: About Wellnest Festival -->
    <div class="about-section section-teal">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="content-box">
                        <div class="section-header fade-in">
                            <h4 class="section-subtitle">About</h4>
                            <h2 class="section-title mb-4 mb-md-5">Wellnest Festival</h2>
                        </div>
                        
                        <div class="image-container mb-4 mb-md-5">
                            <div class="image-wrapper">
                                <img 
                                    src="{{ asset('asset/about.png') }}" 
                                    alt="Wellnest Festival" 
                                    class="main-image"
                                >
                            </div>
                        </div>
                        
                        <div class="text-content">
                            <p class="description-text text-white">
                                CNN Indonesia Wellnest Festival adalah platform wellness publik yang menghadirkan edukasi kesehatan holistik — tubuh,
                                pikiran, nutrisi, dan gaya hidup. Menggabungkan aktivitas interaktif, pengalaman inspiratif, dan konten edukatif
                                dalam satu ruang bersama. Inisiatif ini menjadi wujud komitmen CNN Indonesia dalam memperluas literasi kesehatan
                                keluarga melalui event engagement dan penguatan multi-platform content.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Decorative Elements -->
        <div class="decoration-circle circle-1"></div>
        <div class="decoration-circle circle-2"></div>
    </div>
    
    <!-- Section 2: Why Does This Festival Matter -->
    <div class="about-section section-white">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-10">
                    <div class="content-box">
                        <div class="section-header fade-in">
                            <h4 class="section-subtitle text-teal">Why Does This Festival</h4>
                            <h2 class="section-title text-teal mb-4 mb-md-5">Matter Now?</h2>
                        </div>
                        
                        <div class="image-container mb-4 mb-md-5">
                            <div class="image-wrapper">
                                <img 
                                    src="{{ asset('asset/wellnest.png') }}" 
                                    alt="Why Wellnest Festival Matters" 
                                    class="main-image"
                                >
                            </div>
                        </div>
                        
                        <div class="text-content">
                            <p class="description-text text-teal">
                                Masyarakat kini menuntut kesehatan yang lebih holistik: fisik, mental, nutrisi, hingga gaya hidup. 
                                Keluarga muda dan perempuan urban mencari ruang publik yang memberi panduan dan pengalaman wellness yang relevan. 
                                Di saat yang sama, brand membutuhkan platform kredibel untuk edukasi dan engagement. Wellnest Festival hadir 
                                menjawab kebutuhan publik dan brand pada momentum ketika wellness menjadi kebutuhan utama.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Decorative Elements -->
        <div class="decoration-circle circle-3"></div>
        <div class="decoration-circle circle-4"></div>
    </div>
</div>

<style>
    /* Global Styles */
    .about-wrapper {
        overflow: hidden;
    }
    
    .about-section {
        position: relative;
        width: 100%;
        padding: 4rem 0;
        transition: all 0.3s ease;
    }
    
    .section-teal {
        background: linear-gradient(135deg, #36AFB2 0%, #2d9599 100%);
    }
    
    .section-white {
        background: #FFFFFF;
    }
    
    .content-box {
        padding: 2rem 1rem;
    }
    
    /* Header Styles */
    .section-header {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .section-subtitle {
        font-size: clamp(18px, 3vw, 24px);
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 0.5rem;
        opacity: 0.9;
    }
    
    .section-title {
        font-size: clamp(32px, 6vw, 56px);
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -0.5px;
    }
    
    /* Image Styles */
    .image-container {
        display: flex;
        justify-content: center;
        align-items: center;
    }
    
    .image-wrapper {
        position: relative;
        width: 100%;
        max-width: 700px;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .image-wrapper:hover {
        transform: translateY(-8px);
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.2);
    }
    
    .main-image {
        width: 100%;
        height: auto;
        display: block;
        transition: transform 0.3s ease;
    }
    
    .image-wrapper:hover .main-image {
        transform: scale(1.05);
    }
    
    /* Text Styles */
    .text-content {
        max-width: 900px;
        margin: 0 auto;
    }
    
    .description-text {
        font-size: clamp(16px, 2.2vw, 22px);
        line-height: 1.8;
        text-align: justify;
        font-weight: 400;
    }
    
    .text-teal {
        color: #36AFB2;
    }
    
    /* Decorative Elements */
    .decoration-circle {
        position: absolute;
        border-radius: 50%;
        opacity: 0.1;
        pointer-events: none;
    }
    
    .circle-1 {
        width: 300px;
        height: 300px;
        background: #ffffff;
        top: -100px;
        left: -100px;
    }
    
    .circle-2 {
        width: 200px;
        height: 200px;
        background: #ffffff;
        bottom: -50px;
        right: -50px;
    }
    
    .circle-3 {
        width: 250px;
        height: 250px;
        background: #36AFB2;
        top: -80px;
        right: -80px;
    }
    
    .circle-4 {
        width: 180px;
        height: 180px;
        background: #36AFB2;
        bottom: -60px;
        left: -60px;
    }
    
    /* Animation */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .fade-in {
        animation: fadeIn 0.8s ease-out;
    }
    
    /* Tablet Styles */
    @media (min-width: 768px) {
        .about-section {
            padding: 5rem 0;
        }
        
        .content-box {
            padding: 3rem 2rem;
        }
        
        .description-text {
            line-height: 2;
        }
    }
    
    /* Desktop Styles */
    @media (min-width: 992px) {
        .about-section {
            padding: 6rem 0;
        }
        
        .content-box {
            padding: 4rem 2rem;
        }
        
        .description-text {
            line-height: 2.2;
        }
    }
    
    /* Mobile Specific */
    @media (max-width: 767px) {
        .about-section {
            padding: 3rem 0;
        }
        
        .content-box {
            padding: 1.5rem 1rem;
        }
        
        .description-text {
            text-align: left;
            line-height: 1.7;
        }
        
        .section-header {
            margin-bottom: 1.5rem;
        }
        
        .decoration-circle {
            opacity: 0.05;
        }
    }
    
    /* Extra Small Mobile */
    @media (max-width: 576px) {
        .image-wrapper {
            border-radius: 16px;
        }
    }
</style>
@endsection