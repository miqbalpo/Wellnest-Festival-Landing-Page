  <header id="mainHeader" class="bg-white shadow-sm position-sticky top-0" style="z-index: 100;">
    <nav class="navbar navbar-light d-flex justify-content-between align-items-center px-3">
      <a class="navbar-brand d-flex" href="{{ route('home') }}">
        <img src="{{ asset('images/wellnest-logo.png') }}" alt="Logo" style="max-height: 70px;">
      </a>
      <button class="navbar-toggler border-0" type="button" id="menuToggle">
        <span class="navbar-toggler-icon"></span>
      </button>
    </nav>

   <!-- ✅ MENU DROPDOWN MUNCUL DI BAWAH HEADER -->
    <div id="dropdownMenu"
        class="bg-white shadow-sm w-100 text-start position-fixed mt-3"
        style="
        display: none;
        transition: all 0.3s ease;
        overflow: hidden;
        top: 70px; /* tinggi header */
        left: 50%;
        transform: translateX(-50%);
        max-width: 700px; /* sesuai lebar wrapper */
        z-index: 999; /* pastikan muncul di atas */
        ">
    <ul class="navbar-nav px-4 py-3">
        <li class="nav-item"><a class="nav-link fw-semibold" style="color:#36AFB2" href="{{ route('home') }}">HOME</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" style="color:#36AFB2" href="{{ route('about') }}">ABOUT</a></li>
        {{-- <li class="nav-item"><a class="nav-link fw-semibold" style="color:#36AFB2" href="{{ route('event') }}">EVENTS</a></li> --}}
        <li class="nav-item"><a class="nav-link fw-semibold" style="color:#36AFB2" href="{{ route('contact') }}">CONTACT</a></li>
        <li class="nav-item mt-3">
        <!-- <a class="btn text-white fw-semibold px-3 py-2 w-100"
            href="{{ route('exhibitor.login') }}"
            style="background-color: #1AA7A1; border-radius: 10px;">
            Exhibitor
        </a> -->
        </li>
    </ul>
    </div>

  </header>

<script>
document.addEventListener("DOMContentLoaded", () => {

  /* ================= MENU TOGGLE ================= */
  const menuToggle = document.getElementById("menuToggle");
  const dropdownMenu = document.getElementById("dropdownMenu");
  let menuOpen = false;

  if (menuToggle && dropdownMenu) {
    menuToggle.addEventListener("click", () => {
      menuOpen = !menuOpen;

      if (menuOpen) {
        dropdownMenu.style.display = "block";
        dropdownMenu.style.maxHeight = dropdownMenu.scrollHeight + "px";
      } else {
        dropdownMenu.style.maxHeight = "0";
        setTimeout(() => {
          dropdownMenu.style.display = "none";
        }, 300);
      }
    });

    dropdownMenu.querySelectorAll("a").forEach(link => {
      link.addEventListener("click", () => {
        menuOpen = false;
        dropdownMenu.style.maxHeight = "0";
        setTimeout(() => dropdownMenu.style.display = "none", 300);
      });
    });
  }
});
</script>

