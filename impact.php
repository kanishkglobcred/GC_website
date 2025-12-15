<?php include "./components/head.inc.php"; ?>

<style>
  .custom-about-height {
    min-height: 500px;
  }

  .page-banner__video-overlay-2 {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    /* background-color: var(--main-text-custom); */
    /* background-image: linear-gradient(270deg, #00262b38, rgb(18 27 50)); */
    background-image: linear-gradient(180deg, #00262b38, rgba(0, 0, 0, 1));
    opacity: 1;
  }

  @media screen and (max-width: 768px) {
    .money-text.text-about {
      font-size: 2rem;
      line-height: 32px;
      font-weight: 600;
    }
    /* Shift hero image upwards */
    img[src="images/impact_hero.png"] {
        bottom: -0px !important;
    }
    /* Remove white strip (gap) between sections */
    .info-section.pt-0 {
        margin-top: -42px !important;
    }
    /* Restore padding for Hero section */
    .info-section.pt-100.bg-dark-2 {
        padding-top: 50px !important;
    }
    /* Fix overlap with next section */
    .info-section.bg-dark-2 {
        margin-bottom: 0px !important;
    }
  }
</style>

<?php include "./components/navbar.inc.php"; ?>



<div class="main-content">

  <section class="info-section pt-100 pb-10 bg-dark-2 position-relative">
    <div class="effect-radial"></div>
    <div class="container position-relative py-5">
      <div class="row align-items-center">

        <div class="col-lg-7 mb-lg-0 mb-4">
          <div class="mb-4">
            <h1 class="big-text-4 text-white">$72M+ in Dreams Funded.</h1>
            <h1 class="big-text-4 text-white">13,000+ Students Empowered.</h1>
            <h1 class="big-text-4 text-white">One Platform. Global Impact.</h1>
          </div>
          <p class="hero-para mb-4">At GlobCred, we don't just help students apply - we help them succeed.
          </p>

          <div class="row">
            <div class="col-lg-6">
              <a href="http://www.go.globcred.money/" class="btn btn-warning btn-size-2 w-100">
                <span style="font-weight: bold; font-size: 1.2em;">Check Eligibility</span>
              </a>
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="position-relative">
            <img src="images/impact_hero.png" class="img-fluid rounded-3" alt="waiting for loan" style="width: 150%; max-width: none; position: relative; left: -80px; bottom: -48px;">
          </div>
        </div>

      </div>
    </div>
  </section>

   <div class="info-section pt-0 mt-lg-0 mt-4 pb-0 bg-dark-2 position-relative">
    <div class="effect-radial"></div>
    <div class="container py-5">
      <div class="row">
        <div class="col-lg-4 mx-auto text-center position-relative statimg">
          <img src="images/new_girl.png" alt="logo" style="width: 160%; max-width: none; left: -40%; bottom: -42px;" />
        </div>
        <div class="col-lg-8 mx-auto ps-lg-5">
          <div class="text-center">
            <h2 class="heading-text text-white mb-3">Trusted by 13,000+ Students</h2>
            <div class="flag-marquee-container mb-5">
              <div class="flag-marquee-content">
                  <!-- Set 1 -->
                  <img src="images/flag-1.png" class="flag-item" alt="Flag">
                  <img src="images/flag-2.png" class="flag-item" alt="Flag">
                  <img src="images/flag-3.png" class="flag-item" alt="Flag">
                  <img src="images/flag-4.png" class="flag-item" alt="Flag">
                  <img src="images/flag-5.png" class="flag-item" alt="Flag">
                  <img src="images/flag-6.png" class="flag-item" alt="Flag">
                  <img src="images/flag-7.png" class="flag-item" alt="Flag">
                  <!-- Set 2 (Duplicate for Loop) -->
                  <img src="images/flag-1.png" class="flag-item" alt="Flag">
                  <img src="images/flag-2.png" class="flag-item" alt="Flag">
                  <img src="images/flag-3.png" class="flag-item" alt="Flag">
                  <img src="images/flag-4.png" class="flag-item" alt="Flag">
                  <img src="images/flag-5.png" class="flag-item" alt="Flag">
                  <img src="images/flag-6.png" class="flag-item" alt="Flag">
                  <img src="images/flag-7.png" class="flag-item" alt="Flag">
              </div>
            </div>

            <!-- <button class="btn btn-main-primary btn-size-2">Get started</button> -->
          </div>

          <div class="row justify-content-center gx-4" style="--bs-gutter-x: 6rem;">
            <div class="col-lg-4 col-12 mb-lg-0 mb-4">
              <div class="text-white bg_gredent d-flex align-items-center justify-content-center gap-0">
                <img src="images/icons-04_new.png" alt="icon" style="width: 150px;">
                <div class="text-start">
                   <h3 class="heading-text mb-0 lh-1" style="font-size: 3.5rem !important;">$72M+</h3>
                   <p class="fw-semibold mb-0 lh-sm">Loan<br>Sanctioned</p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-12 mb-lg-0 mb-4">
              <div class="text-white bg_gredent d-flex align-items-center justify-content-center gap-0">
                <img src="images/icons-05.png" alt="icon" style="width: 150px;">
                <div class="text-start">
                   <h3 class="heading-text mb-0 lh-1" style="font-size: 3.5rem !important;">700+</h3>
                   <p class="fw-semibold mb-0 lh-sm">Partnered<br>Universities</p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 col-12 mb-lg-0 mb-4">
              <div class="text-white bg_gredent d-flex align-items-center justify-content-center gap-0">
                <img src="images/icons-06.png" alt="icon" style="width: 150px;">
                <div class="text-start">
                   <h3 class="heading-text mb-0 lh-1" style="font-size: 3.5rem !important;">60+</h3>
                   <p class="fw-semibold mb-0 lh-sm">Global<br>Lenders</p>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

  </div>


  <div class="grid-section pt-100 bg-light">
    <div class="grid-item-1 d-flex align-items-center justify-content-center h-100">
      <div class="container">
        <div class="row">
          <div class="col-lg-8 mx-auto ps-lg-5">
            <h2 class="heading-text">Backed by Loan + Visa success, powered by GlobCred's full-stack support.
            </h2>
            <p class="hero-para text-dark">
              Simplifying financing and talent mobility, ensuring every approved loan and granted visa moves talent forward, faster.
            </p>

            <div class="row mt-5">

              <div class="col-lg-6 mb-lg-0 mb-4">
                <a class="btn btn-warning btn-size-2 w-100" href="#success-stories">
                  Explore Success Stories
                </a>
              </div>

              <div class="col-lg-6">
                <a href="http://www.go.globcred.money/" class="btn btn-light btn-size-2 w-100">
                  Check Eligibility
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="grid-item-2 add-image-cover" style="background-image: url(./images/image_impact.png);"></div>
  </div>

  <div class="testimonial-sect pt-100 pb-100 arrow-circle infopart text-dark">
    <div class="container">
      <div class="row">
        <div class="col-lg-8 mx-auto">
          <div class="mb-5 text-center">
            <h2 class="heading-text">Loans Approved. Documented. Delivered.
            </h2>
            <p>Every sanction letter here represents a student who moved closer to their dream.
            </p>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-10 mx-auto" data-aos="fade-up" data-aos-duration="1000">
          <!-- Set up your HTML -->
          <div class="owl-carousel certificate-carousel owl-theme">

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-7.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-11.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-12.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-13.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-14.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-15.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-16.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-17.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-18.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="testimonial-sect pt-100 pb-100 arrow-circle bg-light text-dark">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 mx-auto">
          <div class="mb-5 text-center">
            <h2 class="heading-text">Dreams Turned Into Offer Letters
            </h2>
            <p>From top universities to top outcomes.
              These admits marked the start of thousands of student journeys we’ve powered.</p>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-10 mx-auto" data-aos="fade-up" data-aos-duration="1000">
          <!-- Set up your HTML -->
          <div class="owl-carousel certificate-carousel owl-theme">

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-1.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-2.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-3.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-4.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-5.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-6.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-8.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-9.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 shadow-sm card-border">
              <div class="card-body">
                <div class="certificate-card">
                  <img src="images/offer-10.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="offer letter">
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include "./components/testimonials.inc.php"; ?>

</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>