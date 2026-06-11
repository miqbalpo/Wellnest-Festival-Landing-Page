@extends('layouts.app')

@section('title')
Wellnest Festival 2026
@endsection

@section('content')
<!-- ===============  breadcrumb area start =============== -->
<!-- <div class="breadcrumb-area">
    <div class="container">
        <div class="row align-items-end">
            <div class="col-lg-12">
                <div class="breadcrumb-content">
                    <div class="page-outlined-text">
                        <h1>Event</h1>
                    </div>
                    <h2 class="page-title">Popular Event</h2>
                    <ul class="page-switcher">
                        <li><a href="index.html">Home <i class="bi bi-caret-right"></i></a></li>
                        <li>Popular Event</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div> -->
<!-- ===============  breadcrumb area end =============== -->

<!-- ===============  Event Area start  =============== -->
<div class="event-area ">
    <div class="container position-relative pt-110">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-head text-start ms-3">
                    <h3 class="text-white">Event</h3>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
              <div class="upcoming-event-section d-flex">
                <div class="container px-3 px-md-5">
                    <div class="d-flex flex-column align-items-center gap-4 mb-4">
                    @foreach ([
                        ['event-bg-1.png', 'Brand Exhibition & <br> Interactive Showcase', 'Jelajahi berbagai brand halal terkemuka dengan pameran interaktif yang menarik bagi pengunjung.'],
                        ['event-bg-2.png', 'Wellness Experience', 'Temukan rahasia hidup sehat dan seimbang melalui sesi kesehatan yang dirancang khusus untuk Anda.'],
                        ['event-bg-3.png', 'Family & Creative Zone', 'Area kreativitas yang menyenangkan untuk seluruh anggota keluarga dengan berbagai aktivitas seru.'],
                        ['event-bg-4.png', 'Content & <br> Community Arena', 'Jelajahi berbagai brand halal terkemuka dengan pameran interaktif yang menarik bagi pengunjung.'],
                        ['event-bg-5.png', 'Music & Performance Stage', 'Temukan rahasia hidup sehat dan seimbang melalui sesi kesehatan yang dirancang khusus untuk Anda.'],
                        ['event-bg-6.png', 'Insight & Talks', 'Area kreativitas yang menyenangkan untuk seluruh anggota keluarga dengan berbagai aktivitas seru.'],
                        ['event-bg-7.png', 'Nutrition & Culinary', 'Area kreativitas yang menyenangkan untuk seluruh anggota keluarga dengan berbagai aktivitas seru.'],                        ] as [$img, $title, $desc])

                    <div class="event-hover-container w-100">
                        <div class="card text-white border-0 rounded-5 shadow-lg position-relative w-100 overflow-hidden"
                            style="
                                height: 150px;
                                background: url('{{ asset('images/event/' . $img) }}') center/cover no-repeat;
                                cursor: pointer;
                            ">

                            <div class="overlay position-absolute top-0 start-0 w-100 h-100"
                                style="background: rgba(0, 0, 0, 0.4);"></div>

                            <div class="position-relative z-2 d-flex align-items-center justify-content-center h-100">
                                <h5 class="fw-bold text-center mb-0" style="color: #ffffff !important;">{!! $title !!}</h5>
                            </div>
                        </div>

                        <!-- <div class="description-collapse">
                            <div class=" bg-white rounded-4 shadow-sm border-start border-info border-4">
                                <p class="text-dark mb-0">{{ $desc }}</p>
                            </div>
                        </div> -->
                    </div>

                    @endforeach
                </div>
                </div>
              </div>
            </div>
        </div>
    </div>
</div>
<!-- ===============  Event Area end  =============== -->

<style>
    .event-area {
        background: #36AFB2 !important;
    }

    /* Menghilangkan pseudo-element bawaan tema jika ada */
    .event-area::before,
    .event-area::after {
        display: none !important;
    }

    /* Pengaturan awal penjelasan (tersembunyi) */
    .description-collapse {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); /* Transisi halus */
        transform: translateY(-10px);
    }

    /* Efek saat container di-hover */
    .event-hover-container:hover .description-collapse {
        max-height: 200px; /* Batas maksimal tinggi penjelasan */
        opacity: 1;
        transform: translateY(0);
        margin-top: 10px;
    }

    /* Opsional: Sedikit animasi zoom pada kartu saat hover */
    .event-hover-container:hover .card {
        transform: scale(1.01);
        transition: transform 0.3s ease;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.event-card');

    cards.forEach(card => {
        const targetId = card.getAttribute('data-target');
        const targetCollapse = document.getElementById(targetId);

        // Saat Mouse Masuk (Hover)
        card.addEventListener('mouseenter', () => {
            targetCollapse.classList.add('show');
        });

        // Saat Mouse Keluar
        card.addEventListener('mouseleave', () => {
            targetCollapse.classList.remove('show');
        });
    });
});
</script>

@endsection
