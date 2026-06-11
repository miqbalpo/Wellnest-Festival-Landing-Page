<!-- ================= FOOTER ================= -->
<footer class="wellnest-footer">
  <div class="container">
    <div class="row footer-row">

      <!-- 1️⃣ ORGANIZED BY -->
      <div class="col-12 col-md-4 footer-left order-1 order-md-1">
        <p class="footer-title">Organized by :</p>

        <img
          src="{{ asset('images/cnn-logo-black.png') }}"
          alt="CNN Indonesia"
          class="footer-cnn-logo"
        >

        <div class="footer-social">
            <a href="https://www.facebook.com/cnnindonesia"><i class="bi bi-facebook"></i></a>
            <a href="https://www.youtube.com/user/CNNindonesia"><i class="bi bi-youtube"></i></a>
            <a href="https://www.instagram.com/cnnindonesia"><i class="bi bi-instagram"></i></a>
            <a href="https://x.com/cnnindonesia"><i class="bi bi-twitter-x"></i></a>
        </div>
      </div>

      <!-- 2️⃣ WELLNEST LOGO -->
      <div class="col-12 col-md-4 footer-center order-2 order-md-2 mt-4">
        <img
          src="{{ asset('images/logoFooter.png') }}"
          alt="Wellnest Festival"
          class="footer-wellnest-logo"
        >
      </div>

      <!-- 3️⃣ CONTACT -->
      <div class="col-12 col-md-4 footer-right order-3 order-md-3">
        <p class="footer-title">Contact us :</p>

        <div class="contact-item">
          <i class="bi bi-telephone"></i>
          <span>62 823 0823 6757</span>
        </div>

        <div class="contact-item">
          <i class="bi bi-envelope"></i>
          <span>wellnestfestival@cnn.id</span>
        </div>

        <div class="contact-item">
          <i class="bi bi-geo-alt"></i>
          <span>
            Gedung Trans Media,<br>
            Jalan Kapten Tendean Kav 12–14 A,<br>
            Jakarta Selatan
          </span>
        </div>
      </div>

    </div>
  </div>
</footer>
<!-- ================= FOOTER END ================= -->

<style>
/* ===== BASE ===== */
.wellnest-footer {
  background: #000;
  color: #fff;
  padding: 20px 0;
}

.footer-row {
  align-items: flex-start;
}

/* TITLE */
.footer-title {
  font-size: 16px;
  font-weight: 600;
  margin-bottom: 12px;
}

/* LEFT & RIGHT */
.footer-left,
.footer-right {
  display: flex;
  flex-direction: column;
  justify-content: flex-start;
}

/* CNN LOGO */
.footer-cnn-logo {
  max-width: 75px;
  margin-bottom: 10px;
}

/* SOCIAL */
.footer-social a {
  color: #fff;
  font-size: 16px;
  margin-right: 10px;
}

/* CENTER */
.footer-center {
  display: flex;
  justify-content: center;
  align-items: center;
}

.footer-wellnest-logo {
  max-width: 120px;
}

/* RIGHT */
.footer-right {
  position: relative;
  padding-left: 22px;
}

.footer-right::before {
  content: "";
  position: absolute;
  left: 6px;
  top: 37.5px;
  height: 75px;
  width: 2px;
  background: #fff;
}

/* CONTACT */
.contact-item {
  display: flex;
  gap: 10px;
  font-size: 13px;
  margin-bottom: 10px;
}

/* ===== MOBILE FIX ===== */
@media (max-width: 768px) {

  .footer-left,
  .footer-center,
  .footer-right {
    margin-bottom: 24px;
  }

  /* 🔥 LOGO WELLNEST KE KIRI */
  .footer-center {
    justify-content: flex-start;
  }

  /* 🔥 GARIS TETAP MUNCUL */
  .footer-right::before {
    display: block;
    top: 24px;
    height: 70px;
  }
}

</style>
