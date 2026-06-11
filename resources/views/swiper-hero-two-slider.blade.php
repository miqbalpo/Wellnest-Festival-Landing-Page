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

  <title>Wellnest Festival</title>

  <style>
    .hero-section {
      min-height: 350px;
    }
  </style>
</head>

<body style="overflow-x: hidden;">

<!-- =============== Hero with Video Background =============== -->
<div class="hero-section position-relative w-100" style="overflow: hidden;">

  <!-- VIDEO BACKGROUND -->
  <video
    autoplay
    muted
    loop
    playsinline
    class="position-absolute top-0 start-0 w-100 h-100"
    style="object-fit: cover; z-index: 1;"
  >
    <source src="{{ asset('images/cover-video.mp4') }}" type="video/mp4">
    Your browser does not support the video tag.
  </video>

  <!-- OVERLAY -->
  <div
    class="position-absolute top-0 start-0 w-100 h-100"
    style="background: rgba(0,0,0,0.45); z-index: 2;"
  ></div>

  <!-- CONTENT -->
  <div
    class="d-flex flex-column justify-content-center
       align-items-start text-start
       align-items-md-start text-md-start
       position-relative"
    style="min-height: 350px; z-index: 3;"
  >
    <div class="container py-3 px-3 text-white">

      <h1 class="fw-bold mb-2">Wellnest Festival</h1>

      <div class="text-uppercase small">
        SOUTH QUARTER – DOME AREA
      </div>

      <div class="fw-semibold mb-4">
        29 – 30 JANUARI 2026
      </div>

      <!-- COUNTDOWN -->
      <div class="d-flex justify-content-start gap-4 mb-4">
        <div>
          <div class="fs-2 fw-bold" id="days_h2">00</div>
          <div class="small opacity-75">Days</div>
        </div>
        <div>
          <div class="fs-2 fw-bold" id="hours_h2">00</div>
          <div class="small opacity-75">Hours</div>
        </div>
        <div>
          <div class="fs-2 fw-bold" id="minutes_h2">00</div>
          <div class="small opacity-75">Minutes</div>
        </div>
      </div>

      <div class="row g-2">
        <!-- <div class="col-auto">
          <a
            href="{{ route('visitor.index') }}"
            class="btn btn-primary rounded-2 px-3 py-1 fw-semibold"
            style="font-size: 0.9rem;">
            Buy Ticket
          </a>
        </div> -->

        <div class="col-auto">
          <a
            href="https://event-registration.cnn.co.id"
            class="btn btn-primary rounded-2 px-3 py-1 fw-semibold"
            style="font-size: 0.9rem;">
            Activity Registration
          </a>
        </div>
      </div>


    </div>
  </div>

</div>
<!-- =============== Hero with Video Background end =============== -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- COUNTDOWN SCRIPT -->
<script>
  document.addEventListener("DOMContentLoaded", function () {
    // Target: 29 January 2026, 00:00 WIB
    const eventDate = new Date("2026-01-29T00:00:00+07:00").getTime();

    const daysEl = document.getElementById("days_h2");
    const hoursEl = document.getElementById("hours_h2");
    const minutesEl = document.getElementById("minutes_h2");

    function updateCountdown() {
      const now = new Date().getTime();
      const distance = eventDate - now;

      if (distance <= 0) {
        daysEl.innerText = "00";
        hoursEl.innerText = "00";
        minutesEl.innerText = "00";
        return;
      }

      const days = Math.floor(distance / (1000 * 60 * 60 * 24));
      const hours = Math.floor(
        (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
      );
      const minutes = Math.floor(
        (distance % (1000 * 60 * 60)) / (1000 * 60)
      );

      daysEl.innerText = days.toString().padStart(2, "0");
      hoursEl.innerText = hours.toString().padStart(2, "0");
      minutesEl.innerText = minutes.toString().padStart(2, "0");
    }

    // Initial run
    updateCountdown();

    // Update every minute (hemat performa)
    setInterval(updateCountdown, 60000);
  });
</script>

</body>
</html>
