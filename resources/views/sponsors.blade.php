<!-- Swiper CSS -->
<link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
/>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
  new Swiper(".sponsorSwiper", {
    loop: true,
    speed: 4000,
    slidesPerView: "auto",
    spaceBetween: 40,

    autoplay: {
      delay: 0,
      disableOnInteraction: false,
    },

    freeMode: true,
    freeModeMomentum: false,
    grabCursor: true,

    breakpoints: {
      0: {
        spaceBetween: 20,
      },
      768: {
        spaceBetween: 30,
      },
      992: {
        spaceBetween: 40,
      }
    }
  });
});
</script>

<!-- ===============  Official Sponsor Section =============== -->
<div class="upcoming-event-section">
  <div class="container">

    <h4 class="fw-bold" style="color:#36AFB2; font-size:2rem;">
       Partner By
    </h4>
    <!-- SWIPER -->
    <div class="swiper sponsorSwiper">
        <div class="swiper-wrapper">

          <div class="swiper-slide sponsor-box">
            <img src="{{ asset('images/sponsor/sq-logo.png') }}" class="sponsor-img sponsor-md">
          </div>

          <div class="swiper-slide sponsor-box">
            <img src="{{ asset('images/sponsor/primfit-logo.png') }}" class="sponsor-img sponsor-md">
          </div>

          <div class="swiper-slide sponsor-box">
            <img src="{{ asset('images/sponsor/detik-logo.png') }}" class="sponsor-img sponsor-md">
          </div>

          <div class="swiper-slide sponsor-box">
            <img src="{{ asset('images/sponsor/lifecoach-logo.png') }}" class="sponsor-img sponsor-md">
          </div>

          <div class="swiper-slide sponsor-box">
            <img src="{{ asset('images/sponsor/physiofix-logo.png') }}" class="sponsor-img sponsor-md">
          </div>

          <div class="swiper-slide sponsor-box">
            <img src="{{ asset('images/sponsor/coca-logo.png') }}" class="sponsor-img sponsor-sm">
          </div>

          
          <div class="swiper-slide sponsor-box">
            <img src="{{ asset('images/sponsor/betsaidha-logo.png') }}" class="sponsor-img sponsor-sm">
          </div>
          
          <div class="swiper-slide sponsor-box">
            <img src="{{ asset('images/sponsor/sidomuncul-logo.png') }}" class="sponsor-img sponsor-md">
          </div>

          <div class="swiper-slide sponsor-box">
            <img src="{{ asset('images/sponsor/SQDome-black-logo.jpeg') }}" class="sponsor-img sponsor-md">
          </div>
        </div>
      </div>

  </div>
</div>
<!-- ===============  Official Sponsor Section End =============== -->

<style>
  .sponsor-box {
  display: flex;
  justify-content: center;
  align-items: center;
}

/* BASE */
.sponsor-img {
  width: auto;
  max-width: 100%;
  object-fit: contain;
}

/* SIZE VARIANT */
.sponsor-lg { max-height: 90px; }
.sponsor-md { max-height: 70px; }
.sponsor-sm { max-height: 55px; }
.sponsor-xs { max-height: 40px; }

/* MOBILE */
@media (max-width: 576px) {
  .sponsor-lg { max-height: 70px; }
  .sponsor-md { max-height: 55px; }
  .sponsor-sm { max-height: 45px; }
  .sponsor-xs { max-height: 35px; }
}

/* SWIPER FIX */
.sponsorSwiper {
  width: 100%;
  overflow: hidden;
  height: 120px;          /* ⬅️ KUNCI UTAMA */
  display: flex;
  align-items: center;
}
.swiper-wrapper {
  transition-timing-function: linear !important;
}

.swiper-slide {
  width: auto;
  display: flex;
  justify-content: center;
  align-items: center;
}
</style>