<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

  <title>Event Rundown</title>

  <style>
    .hide-scrollbar {
      scrollbar-width: none;
      -ms-overflow-style: none;
    }
    .hide-scrollbar::-webkit-scrollbar {
      display: none;
    }

    /* Time column styling */
    /* Time column styling */
    .time-col {
  padding-left: 8px !important;
}
.scroll-content {
  position: relative;
}

.scroll-content .container-fluid {
  position: relative;
}

.scroll-content1 {
  position: relative;
}

.scroll-content1 .container-fluid {
  position: relative;
}

@media (max-width: 576px) {
  .scroll-content .container-fluid::before {
    content: '';
    position: absolute;
    left: calc(25% + 3px);
    top: 200px;
    height: calc(100% - 200px);
    width: 2px;
    background: #d0d0d0;
    z-index: 0;
  }
  .scroll-content1 .container-fluid::before {
    content: '';
    position: absolute;
    left: calc(25% + 3px);
    top: 210px;
    height: calc(100% - 200px);
    width: 2px;
    background: #d0d0d0;
    z-index: 0;
    margin-left:6px;
  }
}

@media (max-width: 576px) {
  .time-col {
    text-align: right !important;
    padding-right: 8px !important;   /* UBAH DARI 12px JADI 8px */
    padding-left: 0 !important;
    min-width: 90px;
    font-size: 0.85rem;
    white-space: nowrap;
  }

  .time-col .text-nowrap {
    /* white-space: normal !important; */
    line-height: 1.3;
  }
}


  .row.mb-4 {
    display: flex;
    flex-wrap: nowrap;
  }

  .col-9.col-sm-9 {
  flex: 1 1 auto;
  min-width: 0;
  padding-left: 20px;  /* TAMBAH BARIS INI */
  position: relative;   /* TAMBAH BARIS INI */
  z-index: 1;          /* TAMBAH BARIS INI */
}

  .card-body p {
    word-wrap: break-word;
    white-space: normal;
    margin-bottom: 0;
  }

    .scroll-indicator {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      z-index: 10;
      transition: opacity 0.3s ease;
      cursor: pointer;
    }

    .scroll-indicator-top {
      top: 0;
      background: linear-gradient(to bottom, rgba(255,255,255,0.95), transparent);
      padding: 10px 0 30px 0;
    }

    .scroll-indicator-bottom {
      bottom: 0;
      background: linear-gradient(to top, rgba(255,255,255,0.95), transparent);
      padding: 30px 0 10px 0;
    }

    .scroll-arrow {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #7f8b95;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 8px rgba(54, 175, 178, 0.3);
      transition: transform 0.2s ease, background 0.2s ease;
    }

    .scroll-arrow:hover {
      background: #2a8a8d;
      transform: scale(1.1);
    }

    .scroll-arrow:active {
      transform: scale(0.95);
    }

    .scroll-arrow svg {
      width: 20px;
      height: 20px;
      fill: white;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(5px); }
    }

    .scroll-indicator-bottom .scroll-arrow {
      animation: bounce 2s infinite;
    }

    @keyframes bounceUp {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-5px); }
    }

    .scroll-indicator-top .scroll-arrow {
      animation: bounceUp 2s infinite;
    }

    .custom-shadow {
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3);
      border-radius: 8px;
    }

    /* Desktop */
    .time-col {
      min-width: 80px;
    }

    /* Mobile */
    @media (max-width: 576px) {
      .tab-content{
        padding: auto 10px;
        }
      .time-col {
        min-width: 55px;
        white-space: normal;   /* ⬅️ BOLEH TURUN BARIS */
        font-size: 0.75rem;
        padding-right: 6px !important;
      }

      .time-col span,
      .time-col div {
        white-space: normal;
        line-height: 1.2;
      }
    }
    .time-col {
      white-space: nowrap;
    }
  </style>
</head>

<body style="overflow-x: hidden;">

<div class="container mt-4">

  <!-- Title -->
  <h4 class="mb-4 fw-bold" style="color:#36AFB2; font-size:2rem; ">
    Event Rundown
  </h4>

  <!-- Tabs -->
  <ul
    class="nav nav-pills justify-content-center mb-4"
    role="tablist"
    style="
      --bs-nav-pills-link-active-bg:#FB953A;
      --bs-nav-pills-link-active-color:#fff;
      --bs-nav-link-color:#FB953A;
      --bs-nav-link-hover-color:#FB953A;
    "
  >
    <li class="nav-item">
      <button
        class="nav-link active px-4 custom-shadow"
        data-bs-toggle="pill"
        data-bs-target="#day1"
        type="button"
      >
        LG Main Atrium
      </button>
    </li>
    <li class="nav-item">
      <button
        class="nav-link px-4 custom-shadow ms-2"
        data-bs-toggle="pill"
        data-bs-target="#day2"
        type="button"
      >
        Ground Floor
      </button>
    </li>
  </ul>


  <!-- TAB CONTENT -->
  <div class="tab-content">

    <!-- DAY 1 -->
    <div class="tab-pane fade show active" id="day1">
      <div style="position: relative;">

        <!-- Top Scroll Indicator -->
        <div class="scroll-indicator scroll-indicator-top" id="scrollTopDay1" style="opacity: 0;">
          <div class="scroll-arrow">
            <svg viewBox="0 0 24 24">
              <path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"/>
            </svg>
          </div>
        </div>

        <!-- SCROLL AREA -->
        <div
          class="hide-scrollbar scroll-content px-3"
          id="scrollDay1"
          style="
            height: 55vh;
            overflow-y: auto;
            overflow-x: hidden;
            /* padding-right: 8px; */
            -webkit-overflow-scrolling: touch;
          "
        >
          <div class="container-fluid px-0">

            <!-- Label -->
            <div class="d-flex flex-column justify-content-center align-items-center mb-4">
              <h5 class="text-center mb-3" style="color: #36AFB2;">(Talkshow, Games, and Concert)</h5>
              <img
                src="{{ asset('images/schedule/day-1.png') }}"
                alt="Day 1"
                style="height: 150px; width: auto;"
              />
            </div>
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                <div class="fw-bold text-dark mb-3">Time Day 1</div>
                <div class="d-flex align-items-center justify-content-center" style="min-height: 100px;">
                  <span class="text-nowrap">11.00 - 11.45</sp>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Talkshow 1 - Gizi Anak untuk Masa Depan
                      <br>
                      <span class="ms-2">• Dadan Hindayana, kepala BGN</span>
                      <br>
                      <span class="ms-2">• Tasya Kamila</span>
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- BREAK -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-end text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap mb-4">11.45 - 14.30</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4px-4">
                    <p class="mb-0 fw-medium">
                      Istirahat / Games
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">14.30 - 15.15</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Talkshow 2 - Sehat Itu Pilihan: Menjadi Konsumen Pintar
                      <br>
                      <span class="ms-2">• Taruna Ikrar, kepala BPOM</span>
                      <br>
                      <span class="ms-2">• dr Rianti Maharani, M.Si,FINEM,AIFO-K/ Dokter Ahli Herbal Medik</span>
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- BREAK -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">15.15 - 16.00</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Talkshow 3 - Metabolic Longevity & Kesehatan Vaskular: Investasi Kesehatan untuk Active Professional
                      <br>
                      <span class="ms-2">• dr. Febby Astari, MD, IFMCP/ Dokter Ahli Functional Medicine</span>
                      <br>
                      <span class="ms-2">• dr. Sendi Kurnia T, Sp.BVE/ Dokter Spesialis Bedah Vaskular</span>
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100 text-wrap">
                  <div class="text-wrap">16.00 - Onwards</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Booth Activation & Games
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- Day 2 -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="fw-bold text-dark mb-3">Time Day 2</div>
                </div>
              </div>
            </div>
            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">11.00 - 13.00</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Persiapan Aktivitas Day 2
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- BREAK -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">13.00 - 14.30</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Booth Activation & Games
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">14.30 - 15.15</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Talkshow – Healthy Habit, Healthy Life
                      <br>
                      <span class="ms-2">• dr. Febby Astari, MD, IFMCP/ Dokter Ahli Functional Medicine</span>
                      <br>
                      <span class="ms-2">• dr. Sendi Kurnia T, Sp.BVE/ Dokter Spesialis Bedah Vaskular</span>
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">15.15 - 16.00</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Booth Activation & Games
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">17.30 - 18.00</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Closing Remarks: Menteri Kesehatan RI, Budi Gunadi Sadikin
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100 text-wrap">
                  <div>19.00 - 20.00</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Guest Star Performance Adrian Khalif
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Bottom Scroll Indicator -->
        <div class="scroll-indicator scroll-indicator-bottom" id="scrollBottomDay1">
          <div class="scroll-arrow">
            <svg viewBox="0 0 24 24">
              <path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- Ground Floor -->
    <div class="tab-pane fade" id="day2">
      <div style="position: relative;">
        <!-- Top Scroll Indicator -->
        <div class="scroll-indicator scroll-indicator-top" id="scrollTopDay2" style="opacity: 0;">
          <div class="scroll-arrow">
            <svg viewBox="0 0 24 24">
              <path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z"/>
            </svg>
          </div>
        </div>
        <!-- SCROLL AREA -->
        <div
          class="hide-scrollbar scroll-content1"
          id="scrollDay2"
          style="
            height: 55vh;
            overflow-y: auto;
            overflow-x: hidden;
            padding-right: 8px;
            -webkit-overflow-scrolling: touch;
          "
        >
          <div class="container-fluid px-3">

            <!-- Label -->
            <div class="d-flex flex-column justify-content-center align-items-center mb-4">
              <h5 class="text-center mb-3" style="color: #36AFB2;">(HYROX, Games, and Challenges)</h5>
              <img
                src="{{ asset('images/schedule/day-1.png') }}"
                alt="Day 1"
                style="height: 150px; width: auto;"
              />
            </div>

            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col text-end text-muted small">
                <div class="fw-bold text-dark mb-3">Time Day 1</div>
                <div class="d-flex align-items-center justify-content-end" style="min-height: 40px;">
                <div class="w-100">
                  <div class="text-nowrap">09.00 - 11.00</div>
                </div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Challenge / Games untuk pengunjung
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- BREAK -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">11.00 - 12.00</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Istirahat
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">12.00 - 14.30</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Hyrox Mini Simulation #1 Doubles Categories only
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- BREAK -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">14.30 - 16.00</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Istirahat
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">16.00 - 18.30</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Hyrox Mini Simulation #2 Doubles Categories only
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- BREAK -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">18.30 - 18.45</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Istirahat /Games
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- Day 2 -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="fw-bold text-dark mb-3">Time Day 2</div>
                </div>
              </div>
            </div>
            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">09.00 - 11.30</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Hyrox Mini Simulation #3 Doubles Categories only
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- BREAK -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100">
                  <div class="text-nowrap">11.30 - 12.00</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Challenge / Games untuk pengunjung
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <!-- ITEM -->
            <div class="row mb-4">
              <div class="col-3 col-sm-2 time-col d-flex align-items-center text-end text-muted small">
                <div class="w-100 d-flex">
                  <div class="me-1">12.00 - Onwards</div>
                </div>
              </div>
              <div class="col-9 col-sm-9">
                <div class="card border-0 text-white shadow-lg" style="background:#36AFB2; border-radius: 14px;">
                  <div class="card-body py-4 px-4">
                    <p class="mb-0 fw-medium">
                      Ishoma / Set up untuk registrasi konser
                    </p>
                  </div>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Bottom Scroll Indicator -->
        <div class="scroll-indicator scroll-indicator-bottom" id="scrollBottomDay2">
          <div class="scroll-arrow">
            <svg viewBox="0 0 24 24">
              <path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/>
            </svg>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

<script>
  function updateScrollIndicators(scrollEl, topIndicator, bottomIndicator) {
    const scrollTop = scrollEl.scrollTop;
    const scrollHeight = scrollEl.scrollHeight;
    const clientHeight = scrollEl.clientHeight;
    const scrollBottom = scrollHeight - scrollTop - clientHeight;

    // Show top indicator if not at top
    if (scrollTop > 10) {
      topIndicator.style.opacity = '1';
    } else {
      topIndicator.style.opacity = '0';
    }

    // Show bottom indicator if not at bottom
    if (scrollBottom > 10) {
      bottomIndicator.style.opacity = '1';
    } else {
      bottomIndicator.style.opacity = '0';
    }
  }

  function smoothScrollTo(element, target, duration) {
    const start = element.scrollTop;
    const change = target - start;
    const startTime = performance.now();

    function animateScroll(currentTime) {
      const elapsed = currentTime - startTime;
      const progress = Math.min(elapsed / duration, 1);

      // Easing function (easeInOutQuad)
      const easeProgress = progress < 0.5
        ? 2 * progress * progress
        : 1 - Math.pow(-2 * progress + 2, 2) / 2;

      element.scrollTop = start + change * easeProgress;

      if (progress < 1) {
        requestAnimationFrame(animateScroll);
      }
    }

    requestAnimationFrame(animateScroll);
  }

  // Day 1
  const scrollDay1 = document.getElementById('scrollDay1');
  const scrollTopDay1 = document.getElementById('scrollTopDay1');
  const scrollBottomDay1 = document.getElementById('scrollBottomDay1');

  scrollDay1.addEventListener('scroll', () => {
    updateScrollIndicators(scrollDay1, scrollTopDay1, scrollBottomDay1);
  });

  // Click handlers for Day 1
  scrollTopDay1.addEventListener('click', () => {
    smoothScrollTo(scrollDay1, 0, 500);
  });

  scrollBottomDay1.addEventListener('click', () => {
    smoothScrollTo(scrollDay1, scrollDay1.scrollHeight, 500);
  });

  // Initial check for Day 1
  setTimeout(() => {
    updateScrollIndicators(scrollDay1, scrollTopDay1, scrollBottomDay1);
  }, 100);

  // Day 2
  const scrollDay2 = document.getElementById('scrollDay2');
  const scrollTopDay2 = document.getElementById('scrollTopDay2');
  const scrollBottomDay2 = document.getElementById('scrollBottomDay2');

  scrollDay2.addEventListener('scroll', () => {
    updateScrollIndicators(scrollDay2, scrollTopDay2, scrollBottomDay2);
  });

  // Click handlers for Day 2
  scrollTopDay2.addEventListener('click', () => {
    smoothScrollTo(scrollDay2, 0, 500);
  });

  scrollBottomDay2.addEventListener('click', () => {
    smoothScrollTo(scrollDay2, scrollDay2.scrollHeight, 500);
  });

  // Check indicators when switching tabs
  document.querySelectorAll('[data-bs-toggle="pill"]').forEach(tab => {
    tab.addEventListener('shown.bs.tab', (e) => {
      if (e.target.getAttribute('data-bs-target') === '#day1') {
        setTimeout(() => {
          updateScrollIndicators(scrollDay1, scrollTopDay1, scrollBottomDay1);
        }, 100);
      } else if (e.target.getAttribute('data-bs-target') === '#day2') {
        setTimeout(() => {
          updateScrollIndicators(scrollDay2, scrollTopDay2, scrollBottomDay2);
        }, 100);
      }
    });
  });
</script>

</body>
</html>
