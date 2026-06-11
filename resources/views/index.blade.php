@extends('layouts.app')

@section('title')
Wellnest Festival 2026
@endsection

@section('content')

<!-- ================= WRAPPER PUTIH ================= -->
  <!-- KONTEN -->
  <main class="container p-0">
    <div class="main-slider-wrapper position-relative" style="overflow: hidden; border-radius: 0;">
      @include('swiper-hero-two-slider')
    </div>

     <!-- ================= Activity Section ================= -->
   <section class="pt-4 activity-section">
      <div class="container">

        <h4 class="fw-bold mb-5" style="color:#36AFB2;">Activity</h4>

        <!-- SCROLL -->
        <div class="activity-scroll d-flex flex-nowrap gap-3 pb-3" id="activityScroll">

          @foreach ([
            [
              'title' => 'HYROX MINI SIMULATION WITH PRIMAFIT ',
              'image' => 'activity2.png',
              'is_free' => false,
              'cta_label' => 'Buy Ticket',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'HYROX with Life Coach adalah area aktivitas highenergy yang menghadirkan pengalaman functional fitness modern dengan pendampingan instruktur profesional dari Life Coach South Quarter. Program ini dirancang fun, inklusif, dan beginner-friendly, sekaligus menjadi magnet engagement dan content engine yang kuat melalui aktivitas fisik terkurasi dan community challenge.',
                'sections' => [
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                ],
              ],
            ],
            [
              'title' => 'SPECIAL PERFORMANCE<br>ADRIAN KHALIF',
              'image' => 'activity1.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Menutup serangkaian acara dengan menyaksikan konser Adrian Khalif dengan lagu-lagu hits yang di bawakan, 
                  datang dan saksikan !!',
                'sections' => [
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                ],
              ],
            ],
            [
              'title' => 'COLOR ANALYSIS BOOTH',
              'image' => 'activity3.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Color Analysis Booth menghadirkan pengalaman personalisasi yang menghubungkan estetika, kepercayaan diri, dan lifestyle wellness. Melalui analisis warna yang aplikatif, pengunjung mendapatkan insight tentang palet warna yang paling sesuai dengan karakter dan tampilan mereka—menciptakan momen “self-discovery” yang kuat dan relevan secara emosional.',
                'sections' => [
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                ],
              ],
            ],
            [
              'title' => 'WELLNESS MASSAGE',
              'image' => 'activity4.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Wellness Massage adalah zona relaksasi dengan sesi singkat namun impactful, dirancang untuk membantu pengunjung meredakan stres dan memulihkan energi di tengah aktivitas festival. Pengalaman ini memperkuat positioning Wellnest Festival sebagai ruang yang tidak hanya aktif, tetapi juga mindful dan restorative.',
                'sections' => [
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                ],
              ],
            ],
            [
              'title' => 'PHOTO BOOTH',
              'image' => 'activity5.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Photo Booth menjadi titik konten paling viral dalam Wellnest Festival—menghadirkan visual branded yang aesthetic, fun, dan siap dibagikan. Dengan output instan untuk media sosial, zona ini berfungsi sebagai amplification engine yang memperluas jangkauan brand secara organik.',
                'sections' => [
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                ],
              ],
            ],
            [
              'title' => 'FREE MEDICAL CHECK UP',
              'image' => 'activity6.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Free Medical Check Up menghadirkan layanan pemeriksaan kesehatan dasar dan konsultasi singkat sebagai bentuk edukasi kesehatan preventif bagi pengunjung. Aktivasi ini memperkuat positioning Wellnest Festival sebagai platform wellness yang kredibel, berdampak, dan berorientasi pada kesehatan jangka panjang.',
                'sections' => [
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                ],
              ],
            ],
            [
              'title' => 'PHYSIOTHERAPY',
              'image' => 'activity8.png',
              'is_free' => true,
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'content' => [
                'intro' => 'Physiotherapy Booth menghadirkan layanan recovery & pencegahan cedera yang terasa langsung relevan.',
                'sections' => [
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                  [
                    'heading' => '',
                    'bullets' => [],
                  ],
                ],
              ],
            ],
          ] as $index => $item)

          <!-- CARD -->
          <div class="card border-1 shadow-sm rounded-5 flex-shrink-0 activity-card">

              <!-- IMAGE -->
              <img
                src="{{ asset('images/' . $item['image']) }}"
                class="w-100 rounded-top-only"
                style="height:190px; object-fit:cover;"
              >

              <!-- BODY FLEX -->
              <div class="card-body-flex px-4 pt-3 pb-3">

                <h6 class="fw-bold text-center mb-3" style="color:#36AFB2;">
                 {!! $item['title'] !!}
                </h6>

                <!-- BUTTON PALING BAWAH -->
                <button
                  type="button"
                  class="btn activity-more-btn mt-auto"
                  onclick="openModal('activityModal{{ $index }}')">
                  Read More
                </button>
              </div>
            </div>

          <!-- MODAL -->
          <div class="custom-modal" id="activityModal{{ $index }}">
              <div class="custom-modal-backdrop" onclick="closeModal('activityModal{{ $index }}')"></div>

              <div class="custom-modal-content">
                <button class="custom-modal-close"
                  onclick="closeModal('activityModal{{ $index }}')">✕</button>

                  <h5 class="text-center fw-bold" style="color:#36AFB2;">
                     {!! $item['title'] !!}
                  </h5>

                <p style="line-height:1.8;text-align:justify;">
                  {{ $item['content']['intro'] }}
                </p>

                @foreach($item['content']['sections'] as $sec)
                  <p style="color:#36AFB2;font-weight:600;">
                    {{ $sec['heading'] }}
                  </p>
                  <ul>
                    @foreach($sec['bullets'] as $b)
                      <li>{{ $b }}</li>
                    @endforeach
                  </ul>
                @endforeach

                <a href="{{ $item['is_free'] ? 'https://event-registration.cnn.co.id/' : 'https://event.detik.com/1060/cnn-indonesia-wellnest-festival' }}"
                  class="btn text-white fw-semibold py-2 mt-3 d-block"
                  style="background:#5A55EA;border-radius:12px;">
                  {{ $item['is_free'] ? 'Free Registration' : 'Buy Ticket' }}
                </a>
              </div>
            </div>


          @endforeach
        </div>

        <!-- DOTS -->
        <div class="activity-dots d-flex justify-content-center gap-2 mt-3"
             id="activityDots"></div>

      </div>
    </section>
    <!-- ================= End Activity Section ================= -->



    <!-- ================= TalkShow Section ================= -->
    <section class="pt-2" style="background-color:#FFFFFF">
      <div class="container">

        <h4 class="fw-bold mb-3" style="color:#36AFB2;">Talkshow</h4>

        <!-- SCROLL -->
        <div class="activity-scroll d-flex flex-nowrap gap-3 pb-3" id="talkshowScroll">

          @foreach ([
            [
              'title' => 'GIZI ANAK UNTUK <br> MASA DEPAN',
              'image' => 'talkshow2.png',
              'is_free' => true,
               'show_more' => true,  
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'speakers' => [
                'DADAN HINDAYANA, KEPALA BGN',
                'TASYA KAMILA, AKTRIS & PENYANYI',
              ],
              'speaker_image' => 'talkshow2.2.png',
              'content' => [
                'intro' => 'Sesi talkshow yang membahas peran gizi optimal dalam mendukung tumbuh kembang anak dan kesehatan jangka panjang. Bersama BGN, dokter gizi RS Brawijaya, dan Tasya Kamila, audiens diajak memahami kebutuhan nutrisi anak, pola makan seimbang, serta peran orang tua dalam membangun fondasi kesehatan sejak dini.',
              ],
            ],
            [
              'title' => 'SEHAT ITU PILIHAN: MENJADI KONSUMEN PINTAR',
              'image' => 'talkshow3.png',
              'is_free' => true,
               'show_more' => true,  
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'speakers' => [
                'TARUNA IKRAR, KEPALA BPOM',
                'SIDOMUNCUL NATURAL',
              ],
             'speaker_image' => 'talkshow3.2.png',
              'content' => [
                'intro' => 'Sehat Itu Pilihan: Menjadi Konsumen Pintar adalah talkshow yang membekali audiens cara memilih produk kesehatan dan perawatan diri secara bijak—aman, legal, dan bertanggung jawab. Dari perspektif regulasi dan industri, sesi ini menyorot cara membaca informasi produk serta menghindari klaim berlebihan, agar wellness routine lebih tenang dan terpercaya.',
              ],
            ],
            [
              'title' => 'CLOSING REMARK BY: <br> BUDI GUNAWAN SADIKIN MENTERI KESEHATAN',
              'image' => 'talkshow1.png',
              'is_free' => true,
               'show_more' => false,  
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
              'speakers' => [
              ],
              'speaker_image' => 'talkshow1.2.png',
              'content' => [
                'intro' => '',
              ],
            ],
            [
              'title' => 'METABOLIC LONGEVITY & KESEHATAN VASKULAR: INVESTASI KESEHATAN UNTUK ACTIVE PROFESSIONAL',
              'image' => 'talkshow8.png',
              'is_free' => true,
               'show_more' => true,  
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
               'speakers' => [
                'DR. FEBBY ASTARI, MD, IFMCP/ DOKTER AHLI FUNCTIONAL MEDICINE',
                'DR. SENDI KURNIA T, SP.BVE/ DOKTER SPESIALIS BEDAH VASKULAR',
              ],
             'speaker_image' => 'talkshow8.2.png',
              'content' => [
                'intro' => 'Sesi talkshow yang mengulas metabolic longevity dan kesehatan vaskular sebagai investasi strategis bagi active professional. Diskusi berfokus pada pencegahan dini, optimalisasi metabolisme, serta peran gaya hidup dan manajemen risiko kardiovaskular untuk menjaga performa, produktivitas, dan kualitas hidup jangka panjang di tengah tuntutan kehidupan urban modern.',
              ],
            ],
            [
              'title' => 'HEALTHY HABIT, <br> HEALTHY LIFE',
              'image' => 'talkshow7.png',
              'is_free' => true,
               'show_more' => true,  
              'cta_label' => 'Free',
              'cta_url' => null, // kalau free bisa null
               'speakers' => [
                'BRIAN BILDT – FOUNDER & PRESIDENT OF PRIMA FIT GROUP MEDICAL EXPERT',
              ],
             'speaker_image' => 'talkshow7.png',
              'content' => [
                'intro' => 'Sesi talkshow yang membahas cara menjaga kebugaran tubuh agar tetap kuat dan produktif di tahun baru. Bersama Brian Bildt (Prima Fit Life Coach) , Medical expert, audiens mendapatkan panduan praktis tentang latihan fisik, pencegahan cedera, dan kebiasaan sehat sebagai resolusi berkelanjutan.',
              ],
            ],
          ] as $index => $item)

          <!-- CARD -->
          <div class="card border-1 shadow-sm flex-shrink-0 talkshow-card rounded-5" style="background-color:#36AFB2">

             <img
              src="{{ asset('images/' . $item['image']) }}"
              class="w-100 talkshow-img"
              style="height:200px; object-fit:cover;"
            >

            <div class="px-4 pb-4 card-body-flex pt-3 ">
              <h6 class="fw-bold mt-2 text-center title-limit" style="color:#FFFFFF;">
               {!! $item['title'] !!}
              </h6>

              <!-- DESKRIPSI -->
              <p class="small mt-3 mb-1 activity-desc"
                style="color:#FFFFFF; text-align: justify;">
                {{ $item['content']['intro'] }}
              </p>

              <!-- SELENGKAPNYA (KANAN) -->
              <div class="d-flex justify-content-end">
                @if(!empty($item['show_more']) && $item['show_more'])
                  <button
                  type="button"
                  class="btn p-0 activity-more"
                  style="color:#FFFFFF !important; font-size:12px; font-weight:600;"
                  data-bs-toggle="modal"
                  data-bs-target="#talkshowModal{{ $index }}">
                  More
                 </button>
                @endif
              </div>
            </div>
          </div>

          <!-- MODAL -->
          <div class="modal fade" id="talkshowModal{{ $index }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"
                 style="
                    max-width: 420px;
                    width: calc(100% - 48px);
                    margin-left: auto;
                    margin-right: auto;
                  ">

              <div class="modal-content talkshow-modal position-relative">

                <!-- TOMBOL TUTUP (POJOK KANAN ATAS) -->
                <button
                  type="button"
                  class="btn-close talkshow-close"
                  data-bs-dismiss="modal"
                  aria-label="Close">
                </button>

                <!-- HEADER -->
                <div class="modal-header border-0 pb-2">
                  <div>
                    <h5 class="fw-bold" style="color:#36AFB2;">BY:</h5>

                    @foreach($item['speakers'] as $speaker)
                      <h6 class="mb-2 talkshow-speaker" style="color:#36AFB2;">
                        {{ strtoupper($speaker) }}
                      </h6>
                    @endforeach
                  </div>
                </div>

                <!-- BODY -->
                <div class="modal-body pt-2">

                  {{-- FOTO SPEAKER --}}
                  @if(!empty($item['speaker_image']))
                    <div class="talkshow-image-wrap mb-3 text-center">
                      <img
                        src="{{ asset('images/' . $item['speaker_image']) }}"
                        alt="Speaker"
                        style="
                          width: 100%;
                          max-width: 500px;
                          border-radius: 20px;
                          object-fit: cover;
                        ">
                    </div>
                  @endif

                  <p class="talkshow-desc fw-bold" style="text-align: justify;">
                    {{ $item['content']['intro'] }}
                  </p>

                </div>

              </div>
            </div>
          </div>

          @endforeach
        </div>

        <!-- DOTS -->
        <div class="activity-dots d-flex justify-content-center gap-2 mt-3"
             id="activityDots"></div>

      </div>
    </section>
    <!-- ================= End TalkShow Section ================= -->

  </main>

  @include('recent-schedule')
  @include('speaker-area')
  @include('venue-area')
  @include('sponsors')

@endsection


<!-- ================= SCRIPT ================= -->
<script>
document.addEventListener("DOMContentLoaded", () => {

  document.querySelectorAll(".activity-scroll").forEach(slider => {

    let isDown = false;
    let startX = 0;
    let scrollLeft = 0;
    let velocity = 0;
    let rafId = null;

    const momentum = () => {
      slider.scrollLeft += velocity;
      velocity *= 0.92;

      if (Math.abs(velocity) > 0.5) {
        rafId = requestAnimationFrame(momentum);
      }
    };

    slider.addEventListener("mousedown", (e) => {
      isDown = true;
      slider.classList.add("dragging");
      startX = e.pageX;
      scrollLeft = slider.scrollLeft;
      velocity = 0;
      cancelAnimationFrame(rafId);
    });

    slider.addEventListener("mousemove", (e) => {
      if (!isDown) return;
      e.preventDefault();

      const dx = e.pageX - startX;
      slider.scrollLeft = scrollLeft - dx;
      velocity = -dx * 0.25;
    });

    const stopDrag = () => {
      if (!isDown) return;
      isDown = false;
      slider.classList.remove("dragging");
      rafId = requestAnimationFrame(momentum);
    };

    slider.addEventListener("mouseup", stopDrag);
    slider.addEventListener("mouseleave", stopDrag);
  });

});

function openModal(id) {
  document.getElementById(id).classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeModal(id) {
  document.getElementById(id).classList.remove('active');
  document.body.style.overflow = '';
}
</script>


<style>
.activity-scroll {
  overflow-x: auto;
  overflow-y: hidden;
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;
  cursor: grab;
}

.activity-scroll.dragging {
  cursor: grabbing;
  scroll-snap-type: none; /* 🔥 MATIKAN SNAP SAAT DRAG */
}

.activity-scroll::-webkit-scrollbar {
  display: none;
}
.activity-scroll::-webkit-scrollbar{display:none;}
/* CLAMP */
.activity-desc{
  display:-webkit-box;
  -webkit-line-clamp:3;
  -webkit-box-orient:vertical;
  overflow:hidden;
}

.activity-more{display:none;}

/* DOTS */
.activity-dots .dot{
  width:8px;
  height:8px;
  border-radius:50%;
  background:#cfcfcf;
  cursor:pointer;
}
.activity-dots .dot.active{
  background:#000;
}

/* MODAL BLUR */
.modal {
  z-index: 1055 !important;
}

.modal-backdrop {
  z-index: 1050 !important;
}

.modal-backdrop.show {
  opacity: 0.1 !important;
}

@supports not (-webkit-touch-callout: none) {
  .modal-backdrop {
    backdrop-filter: blur(8px);
  }
}

/* HOVER EFFECT */
.upcoming-card:hover {
  transform: scale(1.03);
}

.upcoming-card:hover .upcoming-img {
  transform: scale(1.1);
}

.upcoming-card:hover .upcoming-overlay {
  background: rgba(0,0,0,0.6);
}

.upcoming-card:hover .upcoming-text {
  transform: translateY(-4px);
}

.modal-body ul {
  margin-bottom: 12px;
}

.modal-body li {
  font-size: 14px;
}

.modal-body p {
  font-size: 14px;
}

.modal-body ul {
  list-style-type: disc !important;
  padding-left: 20px !important;
}

.modal-body li {
  display: list-item !important;
}
#activityScroll {
  cursor: grab;              /* tampil tangan saat hover */
}

#activityScroll:active {
  cursor: grabbing;          /* saat drag/klik tahan */
}


.card-body-flex {
  display: flex;
  flex-direction: column;
  height: 100%;
}

.title-limit {
  max-width: 250px;   /* atur sesuai kebutuhan */
  margin: 0 auto;     /* supaya tetap center */
}

.talkshow-close {
  position: absolute;
  top: 14px;
  right: 14px;
  z-index: 10;
}

.rounded-top-only {
  border-top-left-radius: 1.5rem;   /* sesuaikan dengan rounded card */
  border-top-right-radius: 1.5rem;
  border-bottom-left-radius: 0;
  border-bottom-right-radius: 0;
}

.activity-section {
  position: relative;
  padding: 40px 0 5px;
  /* background-image: url("/images/LOGO-WELLNEST-BIG.png"); */
  background-repeat: no-repeat;
  background-position: center;
  background-size: 450px auto; /* ⬅️ INI YANG MENGECILKAN */
}

/* overlay agar teks & card tetap kebaca */
.activity-section::before {
  content: "";
  /* position: absolute; */
  inset: 0;
  background: rgba(255, 255, 255, 0.7); putih transparan
  z-index: 1;
}

.activity-card {
  width: 300px;
  height: 350px;
  display: flex;
  flex-direction: column;
  background-color: #FFFFFF;
}
.talkshow-card {
  width: 300px;
  height: 320px;
  display: flex;
  flex-direction: column;
  background-color: #36AFB2;
  border-radius: 40px;   /* 🔥 ROUNDED CARD */
}

.talkshow-img {
  border-top-left-radius: 32.5px;
  border-top-right-radius: 32.5px;
}

/* BODY FLEX */
.card-body-flex {
  flex: 1;                 /* 🔥 KUNCI */
  display: flex;
  flex-direction: column;
}

/* BUTTON MORE */
.activity-more-btn {
  width: 100%;
  background-color: #ffffff !important; /* HIJAU */
  color: #2c8f92 !important;            /* TEKS PUTIH */
  font-weight: 600;
  font-size: 14px;
  padding: 12px 0;
  border-radius: 12px;
  border: none;
  touch-action: manipulation;
}

/* hover */
.activity-more-btn:hover {
  background-color: #2c8f92 !important;
  color: #FFFFFF !important;
}

/* Rounded hanya atas */
.rounded-top-only {
  border-top-left-radius: 1.5rem;
  border-top-right-radius: 1.5rem;
  border-bottom-left-radius: 0;
  border-bottom-right-radius: 0;
}


/* ===== CUSTOM MODAL (IOS SAFE) ===== */
.custom-modal {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: none;
}

.custom-modal.active {
  display: block;
}

/* BACKDROP */
.custom-modal-backdrop {
  position: absolute;
  inset: 0;
  background: rgba(0,0,0,0.45);
}

/* CONTENT */
.custom-modal-content {
  position: relative;
  background: #fff;
  border-radius: 16px;
  max-width: 420px;
  margin: 10vh auto;
  padding: 20px;
  max-height: 80vh;
  overflow-y: auto;                /* tetap scrollable */
  overscroll-behavior: contain;
  touch-action: manipulation;
  -webkit-overflow-scrolling: touch;
  scrollbar-width: none;           /* Firefox */
}

/* HILANGKAN SCROLLBAR */
.custom-modal-content::-webkit-scrollbar {
  display: none;                   /* Chrome, Edge, Safari */
}

/* TOMBOL CLOSE TETAP DI KANAN */
.custom-modal-close {
  position: absolute;
  top: 12px;
  right: 12px;
  background: none;
  border: none;
  font-size: 20px;
  z-index: 10;                     /* pastikan di atas konten */
}
</style>

