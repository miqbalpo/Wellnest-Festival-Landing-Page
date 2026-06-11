<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <!-- Bootstrap -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

  <title>Venue</title>

  <style>
    .venue-section {
      padding-bottom: 32px;
    }

    .venue-wrapper {
      width: 100%;
      height: 420px;

      display: flex;
      justify-content: center;
      align-items: center;
    }

    .venue-image {
      max-width: 95%;
      max-height: 95%;
      object-fit: contain;
      display: block;
    }

    /* MOBILE */
    @media (max-width: 576px) {
      .venue-wrapper {
        height: 260px;
      }

      .venue-image {
        max-width: 90%;
        max-height: 90%;
      }
    }
  </style>
</head>

<body style="overflow-x:hidden;">

  <section class="venue-section">

    <h4 class="fw-bold pt-4 pb-3 ps-4" style="color:#36AFB2; font-size:2rem;">
      Venue
    </h4>

    <div class="venue-wrapper">
      <img
        src="/images/v2/vanue.png"
        alt="Venue Layout"
        class="venue-image"
      />
    </div>

  </section>

</body>
</html>
