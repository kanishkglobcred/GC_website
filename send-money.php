<?php include "./components/head.inc.php"; ?>
<style>
  @media screen and (max-width: 768px) {
    /* Target the first row with mt-5 inside the hero content to shift button and subsequent content down */
    .video-main-container .col-lg-9 > .row.mt-5:nth-of-type(1) {
        margin-top: 17.5rem !important;
        margin-bottom: 0rem !important; /* Reduce space below button / above partnership */
    }
    /* Target the second row (partnership section) to reduce spacing */
    .video-main-container .col-lg-9 > .row.mt-5:nth-of-type(2) {
        margin-top: 0 !important; /* Reduce top spacing for partnership section */
        margin-bottom: -60px !important; /* Reduce bottom spacing after logos */
    }
  }
</style>

<?php include "./components/navbar.inc.php"; ?>

<div class="video-main-container full-height position-relative">
  <div class="page-banner__video-overlay-2 remit-page-banner" style="top: -6px"></div>
  <div
    class="overlay-text-slider intro-content-absolute text-white z-index-1">
    <div class="container z-index-1 position-relative">
      <div class="row">
        <div class="col-lg-8 mb-lg-0 mb-5">
          <!-- <p data-aos="fade-up" data-aos-duration="1000">
            API Enabled Credit Infrastructure For Your Border-less Movement
          </p> -->
          <h1 class="money-text text-bolder" data-aos="fade-up" data-aos-duration="1000">
            <span class="d-block">Move Money Globally.</span> <span class="d-block">Instantly. Intelligently.</span>

          </h1>
          <div class="row">
            <div class="col-lg-9">
              <p class="hero-para">
                Your international education is an investment. Don’t let outdated banking slow you down.
              </p>

              <div class="row mt-5">
                <div class="col-lg-5 mb-lg-0 mb-4">
                  <a href="https://globcred.fairexpay.com/" class="btn btn-warning btn-size-2 w-100">
                    <span style="font-weight: bold; font-size: 1.2em;">Send Money Now</span>
                  </a>
                </div>
              </div>
              <div class="row mt-5">
                  <p class="hero-para">In partnership with</p>
                  <div class="d-flex gap-3">
                      <div class="bg-white p-3 rounded-3 partner-size">
                        <img src="images/in-partnership.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="logo" />
                      </div>
                      <div class="bg-white p-3 rounded-3 partner-size">
                        <img src="images/Verto_Partner_logo.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="logo" />
                      </div>
                  </div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<div class="main-content">


  <div class="info-section pt-100 pb-100 infopart" style="margin-top: -10px;">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 mx-auto">
          <div class="text-center">
            <h2 class="heading-text text-center mb-3">Globcred Remit Highlights</h2>

            <p class="text-center mb-5">GlobCred enables fast, secure, and fully digital cross-border remittance for students. Pay tuition, rent, or visa fees in USD, CAD, GBP, EUR, AED and more
            </p>

          </div>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-lg-4 mb-4">
          <div
            class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-2 add-image h-100" style="background-color: rgba(9, 111, 113, 0.08);">
            <div class="effect-radial"></div>
            <div class="card-body">
              <div class="row position-relative">
                <div class="col-12">
                  <h3>Save up to $350</h3>
                  <p class="ft-sm">
                    on forex markups vs. traditional banks
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-4">
          <div
            class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-2 add-image h-100" style="background-color: rgba(254, 198, 79, 0.1);">
            <div class="effect-radial"></div>
            <div class="card-body">
              <div class="row position-relative">
                <div class="col-12">
                  <h3>Same-day transfers</h3>
                  <p class="ft-sm">
                    to 50+ countries
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-4">
          <div
            class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-2 add-image h-100" style="background-color: rgba(9, 111, 113, 0.08);">
            <div class="effect-radial"></div>
            <div class="card-body">
              <div class="row position-relative">
                <div class="col-12">
                  <h3>100% paperless process</h3>
                  <p class="ft-sm">
                    no bank branch visits
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 mb-4">
          <div
            class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-2 add-image h-100" style="background-color: rgba(254, 198, 79, 0.1);">
            <div class="effect-radial"></div>
            <div class="card-body">
              <div class="row position-relative">
                <div class="col-12">
                  <h3>Guaranteed compliance</h3>
                  <p class="ft-sm">
                    with RBI & FEMA guidelines
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-4 mb-4">
          <div
            class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-2 add-image h-100" style="background-color: rgba(9, 111, 113, 0.08);">
            <div class="effect-radial"></div>
            <div class="card-body">
              <div class="row position-relative">
                <div class="col-12">
                  <h3>Partners earn upto</h3>
                  <p class="ft-sm">
                    1% commission instantly
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="info-section pt-100 pb-100 bg-light position-relative ">
    <div class="effect-radial"></div>
    <div class="container py-5">
      <div class="row">
        <div class="col-lg-12 mx-auto">
          <div class="text-center">
            <h2 class="heading-text mb-5">Move Money, Safely but Easily</h2>

            <div class="row justify-content-center">
              <div class="col-lg mb-4">
                <div
                  class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-2 add-image h-100" style="background-color: rgba(9, 111, 113, 0.08);">
                  <div class="effect-radial"></div>
                  <div class="card-body">
                    <div class="d-flex flex-column h-100">
                      <h3>Made for Students & Parents
                      </h3>
                      <p class="ft-sm">
                        Fees, deposits, monthly support in a few taps.
                      </p>

                      <div class="mt-auto">
                        <img src="images/iconsss-01.png" class="img-fluid" style="width: 100px;" alt="flag" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg mb-4">
                <div
                  class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-2 add-image h-100" style="background-color: rgba(254, 198, 79, 0.1);">
                  <div class="effect-radial"></div>
                  <div class="card-body">
                    <div class="d-flex flex-column h-100">
                      <h3>Fair FX
                      </h3>
                      <p class="ft-sm flex-grow-1">
                        Mid-market rates, zero hidden fees.
                      </p>

                      <div class="mt-auto">
                        <img src="images/iconsss-02.png" class="img-fluid" style="width: 100px;" alt="flag" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg mb-4">
                <div
                  class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-2 add-image h-100" style="background-color: rgba(9, 111, 113, 0.08);">
                  <div class="effect-radial"></div>
                  <div class="card-body">
                    <div class="d-flex flex-column h-100">
                      <h3>Fast
                      </h3>
                      <p class="ft-sm flex-grow-1">
                        Most transfers land in under 24 hours with tracking.
                      </p>

                      <div class="mt-auto">
                        <img src="images/iconsss-03.png" class="img-fluid" style="width: 100px;" alt="flag" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg mb-4">
                <div
                  class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-2 add-image h-100" style="background-color: rgba(254, 198, 79, 0.1);">
                  <div class="effect-radial"></div>
                  <div class="card-body">
                    <div class="d-flex flex-column h-100">
                      <h3>All-digital, RBI-compliant
                      </h3>
                      <p class="ft-sm flex-grow-1">
                        Online KYC, no branches.
                      </p>

                      <div class="mt-auto">
                        <img src="images/iconsss-04.png" class="img-fluid" style="width: 100px;" alt="flag" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="col-lg mb-4">
                <div
                  class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-2 add-image h-100" style="background-color: rgba(9, 111, 113, 0.08);">
                  <div class="effect-radial"></div>
                  <div class="card-body">
                    <div class="d-flex flex-column h-100">
                      <h3>Multi-Currency
                      </h3>
                      <p class="ft-sm flex-grow-1">
                        USD, CAD, GBP, EUR, AED, SGD, AUD and more.
                      </p>

                      <div class="mt-auto">
                        <img src="images/iconsss-05.png" class="img-fluid" style="width: 100px;" alt="flag" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

            </div>
          </div>
        </div>
      </div>

    </div>

  </div>

  <div class="info-sect pt-100 pb-5 infopart">
    <div class="container">
      <h2 class="heading-text text-center mb-3">GlobCred vs. Traditional Banks</h2>

      <div class="row">
        <div class="col-lg-8 mx-auto">
          <table class="table table-striped fs-5 fw-bold align-middle">
            <thead>
              <tr class="fs-4 fw-bolder">
                <th>Feature</th>
                <th>GlobCred</th>
                <th>Traditional Bank</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Exchange Rates</td>
                <td><i class="bi bi-check-circle-fill text-success me-2"></i> Mid-market</td>
                <td><i class="bi bi-x-circle-fill text-danger me-2"></i> Inflated</td>
              </tr>
              <tr>
                <td>Transfer Speed</td>
                <td><i class="bi bi-check-circle-fill text-success me-2"></i> Same-day to 48 hrs</td>
                <td><i class="bi bi-x-circle-fill text-danger me-2"></i> 3–5 days</td>
              </tr>
              <tr>
                <td>Commission</td>
                <td><i class="bi bi-check-circle-fill text-success me-2"></i> Up to 1% for Partners</td>
                <td><i class="bi bi-x-circle-fill text-danger me-2"></i> None</td>
              </tr>
              <tr>
                <td>Onboarding</td>
                <td><i class="bi bi-check-circle-fill text-success me-2"></i> Fully Digital</td>
                <td><i class="bi bi-x-circle-fill text-danger me-2"></i> Manual & Offline</td>
              </tr>
              <tr>
                <td>Compliance</td>
                <td><i class="bi bi-check-circle-fill text-success me-2"></i> 100% RBI/FEMA</td>
                <td><i class="bi bi-check-circle-fill text-success me-2"></i> But Complex</td>
              </tr>
              <tr>
                <td>Customer Support</td>
                <td><i class="bi bi-check-circle-fill text-success me-2"></i> 24x7</td>
                <td><i class="bi bi-x-circle-fill text-danger me-2"></i> Limited Hours</td>
              </tr>
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>

  <section class="info-section pt-100 pb-100">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 offset-lg-1 order-lg-2 order-2">
          <div class="position-relative">
            <!-- <img src="images/loan-alert.svg" class="img-fluid transfer-2" alt="waiting for loan"> -->
            <div class="uni-box card-border">
              <img src="images/university-box.jpg" class="img-fluid object-fit-cover object-position-center w-100 h-100" alt="waiting for loan">
            </div>
          </div>
        </div>
        <div class="col-lg-5 order-lg-1 order-1 mb-lg-0 mb-4">
          <h2 class="heading-text mb-3">Who Can You Pay?
          </h2>

          <div>
            <div class="mb-4">
              <div class="card card-border glass-card-3 position-relative p-3 rotate-1 add-image h-100 overflow-hidden">
                <div class="effect-radial"></div>
                <div class="card-body">
                  <h4 class="mb-0">Universities & Colleges
                  </h4>
                  <p class="mb-0">Tuition, application, or deposit fees
                  </p>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <div class="card card-border glass-card-3 position-relative p-3 rotate-2 add-image h-100 overflow-hidden">
                <div class="effect-radial"></div>
                <div class="card-body">
                  <h4 class="mb-0">Student Housing
                  </h4>
                  <p class="mb-0">Hostels, rentals, or co-living spaces</p>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <div class="card card-border glass-card-3 position-relative p-3 rotate-3 add-image h-100 overflow-hidden">
                <div class="effect-radial"></div>
                <div class="card-body">
                  <h4 class="mb-0">Visa & Insurance
                  </h4>
                  <p class="mb-0">Embassy payments, health insurance premiums
                  </p>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <div class="card card-border glass-card-3 position-relative p-3 rotate-3 add-image h-100 overflow-hidden">
                <div class="effect-radial"></div>
                <div class="card-body">
                  <h4 class="mb-0">Bank Accounts Abroad
                  </h4>
                  <p class="mb-0">Regular expenses for family or friends
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="container-fluid">
    <section class="w-100 py-5 px-3 px-md-5 position-relative" style="border: unset;">
      <div class="row">
          <div class="col-lg-7 mb-4 mb-lg-0">
             <div class="card card-border overflow-hidden position-relative text-white bg-dark-2 h-100 p-4">
                <div class="position-relative z-1">
                  <h2 class="fw-bold display-4">Supported Currencies & Countries
                  </h2>
                  <p class="mt-3 fs-5">Send INR from India to over 50+ countries in currencies like:
                  </p>
    
                  <div class="mt-5 d-flex flex-wrap gap-3">
                    <!-- Country Badge Example -->
                    <div class="bg-white px-3 py-2 rounded-pill d-flex align-items-center">
                      <img src="images/usa.svg" alt="USA" class="me-2" style="width: 30px; height: 30px;">
                      <span class="text-uppercase fw-bold text-dark">USD</span>
                    </div>
    
                    <div class="bg-white px-3 py-2 rounded-pill d-flex align-items-center">
                      <img src="images/canada.svg" alt="Canada" class="me-2" style="width: 30px; height: 30px;">
                      <span class="text-uppercase fw-bold text-dark">CAD</span>
                    </div>
    
                    <div class="bg-white px-3 py-2 rounded-pill d-flex align-items-center">
                      <img src="images/uk.svg" alt="UK" class="me-2" style="width: 30px; height: 30px;">
                      <span class="text-uppercase fw-bold text-dark">GBP</span>
                    </div>
    
                    <div class="bg-white px-3 py-2 rounded-pill d-flex align-items-center">
                      <img src="images/round.png" alt="eur" class="me-2" style="width: 30px; height: 30px;">
                      <span class="text-uppercase fw-bold text-dark">EUR</span>
                    </div>
    
                    <div class="bg-white px-3 py-2 rounded-pill d-flex align-items-center">
                      <img src="images/united-arab-emirate.png" alt="aed" class="me-2" style="width: 30px; height: 30px;">
                      <span class="text-uppercase fw-bold text-dark">AED</span>
                    </div>
    
                    <div class="bg-white px-3 py-2 rounded-pill d-flex align-items-center">
                      <img src="images/australia__1.png" alt="AUD" class="me-2" style="width: 30px; height: 30px;">
                      <span class="text-uppercase fw-bold text-dark">AUD</span>
                    </div>
    
                    <div class="bg-white px-3 py-2 rounded-pill d-flex align-items-center">
                      <img src="images/singapore.png" alt="AUD" class="me-2" style="width: 30px; height: 30px;">
                      <span class="text-uppercase fw-bold text-dark">SGD</span>
                    </div>
    
                    <div class="text-white text-decoration-none border border-white px-3 py-2 rounded-pill d-flex align-items-center bg-opacity-25" style="background-color: rgba(255, 255, 255, 0.2);">
                      <span class="fw-bold text-uppercase">Many more currencies</span>
                    </div>
    
                  </div>
    
                  <p class="mt-4">Serving top student destinations: USA, Canada, UK, Germany, UAE, Australia, Singapore, and beyond.
                  </p>
                </div>
                 <!-- Background Images -->
                <img src="images/seamless-pay-bg.png" alt="" class="position-absolute start-0 bottom-0 w-100 d-none d-sm-block">
                <img src="images/mini-seamless-pay-bg.png" alt="" class="position-absolute start-0 bottom-0 w-100 d-block d-sm-none">
             </div>
          </div>
          
          <div class="col-lg-5">
              <div class="card card-border bg-dark-2 position-relative p-lg-4 p-3 text-white rotate-1 remove-bg add-image h-100">
                <div class="effect-radial"></div>
                <div class="card-body">
                  <div class="row position-relative">
                    <div class="col-12 text-center">
                      <h1 class="text-white fw-bold mb-4 display-4">Get Started Today</h1>
                      <p class="ft-sm">
                        Whether you’re sending money for your child’s education or helping hundreds of students do it, GlobCred is your go-to platform for foreign remittance.
                      </p>
    
                      <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap mt-5">
                        <div class="text-center">
                          <p>Students & Parents</p>
                          <a href="https://globcred.fairexpay.com/" class="btn btn-warning btn-size ft-sm">Send Your First Transfer</a>
                        </div>
    
                        <div class="text-center">
                          <p>Partners & Consultants</p>
                          <a href="https://www.go.globcred.money/partner-registration" class="btn btn-warning btn-size ft-sm">Start Earning with Us</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
          </div>
      </div>
    </section>
  </div>

  <section class="info-section pt-100">
    <div class="container">
      <div class="row align-items-end">
        <div class="col-lg-7 order-lg-2 order-2">
          <div class="position-relative">
            <!-- <img src="images/loan-alert.svg" class="img-fluid transfer-2" alt="waiting for loan"> -->
            <img src="images/new_remit_img.png" class="img-fluid object-fit-cover object-position-center" style="width: 180%; max-width: none; margin-left: -40%;" alt="waiting for loan">
          </div>
        </div>
        <div class="col-lg-5 order-lg-1 order-1 mb-lg-0 mb-4">
          <h2 class="heading-text mb-3">For Our Partners: Earn As You Help
          </h2>

          <p>Are you an education consultant, study abroad agent, or university rep?
            GlobCred’s partner program lets you earn instantly while helping students remit funds the smart way.
          </p>
          <div>
            <div class="mb-4">
              <div class="card card-border glass-card-3 position-relative p-3 rotate-1 add-image h-100">
                <div class="effect-radial"></div>
                <div class="card-body">
                  <h4 class="mb-0">Earn up to 1% commission instantly on every transaction
                  </h4>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <div class="card card-border glass-card-3 position-relative p-3 rotate-2 add-image h-100">
                <div class="effect-radial"></div>
                <div class="card-body">
                  <h4 class="mb-0">Track all transfers & earnings in real time
                  </h4>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <div class="card card-border glass-card-3 position-relative p-3 rotate-3 add-image h-100">
                <div class="effect-radial"></div>
                <div class="card-body">
                  <h4 class="mb-0">Offer RBI-compliant services to your students
                  </h4>
                </div>
              </div>
            </div>
            <div class="mb-4">
              <div class="card card-border glass-card-3 position-relative p-3 rotate-3 add-image h-100">
                <div class="effect-radial"></div>
                <div class="card-body">
                  <h4 class="mb-0">Zero paperwork. Fully automated process
                  </h4>
                </div>
              </div>
            </div>
          </div>

          <div class="mb-5">
            <a href="https://www.go.globcred.money/partner-registration" class="btn btn-warning btn-size-2">Join Our Partner Program</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="container mb-5">
    <section class="w-100 card-border overflow-hidden py-5 px-3 px-md-5 position-relative text-white bg-dark-2" style="border: unset;">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 mx-auto">
            <div class="position-relative z-1">
              <h3 class="fw-bold display-4 text-center">Secure, Regulated, Trusted
              </h3>

              <div class="mt-5 d-flex justify-content-center align-items-center flex-wrap gap-3">
                <!-- Country Badge Example -->
                <div class="bg-white px-3 py-2 rounded-pill d-flex align-items-center">
                  <span class="text-dark ft-big">Powered by licensed AD-II category forex providers
                  </span>
                </div>

                <div class="bg-white px-3 py-2 rounded-pill d-flex align-items-center">
                  <span class="text-dark ft-big">End-to-end encryption & secure banking rails
                  </span>
                </div>

                <div class="bg-white px-3 py-2 rounded-pill d-flex align-items-center">
                  <span class="text-dark ft-big">RBI & FEMA compliant</span>
                </div>

                <div class="bg-white px-3 py-2 rounded-pill d-flex align-items-center">
                  <span class="text-dark ft-big">Real-time status updates, audit trail, and receipts for every transfer</span>
                </div>

              </div>

            </div>
          </div>
        </div>

        <!-- Background Images -->
        <img src="images/seamless-pay-bg.png" alt="" class="position-absolute start-0 bottom-0 w-100 d-none d-sm-block">
        <img src="images/mini-seamless-pay-bg.png" alt="" class="position-absolute start-0 bottom-0 w-100 d-block d-sm-none">
      </div>
    </section>
  </div>

  <div class="testimonial-sect pt-100 pb-100 arrow-circle bg-light text-dark">
    <div class="container">
      <div class="row">
        <div class="col-lg-6 mx-auto">
          <div class="mb-5 text-center">
            <h2 class="heading-text">What Our Users Say</h2>
            <p>Real stories. Real impact. Hear how GlobCred has helped students and families navigate their study-abroad journey with confidence and ease.</p>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-8 mx-auto" data-aos="fade-up" data-aos-duration="1000">
          <!-- Set up your HTML -->
          <div class="owl-carousel testimonial-carousel-2 owl-theme">

            <div class="card item border-0 h-100 p-lg-4 shadow-sm card-border">
              <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center justify-content-center mb-3">
                  <div class="flex-shrink-0">
                    <div class="profile-img-size me-2">
                      <img src="https://globcred.org/images/ruben.jpg" class="object-fit-cover object-position-center w-100 h-100 img-fluid" alt="Avatar">
                    </div>
                  </div>
                </div>

                <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                </div>
                <p>GlobCred made my tuition payment to Canada seamless. I got the best rate, paid online in minutes, and had a confirmation the same day.</p>

                <div>
                  <em>
                    <h6 class="text-bold mb-0">Vikram M.,</h6>
                    <small class="mb-0">Concordia University</small>
                  </em>
                </div>
              </div>
            </div>

            <div class="card item border-0 h-100 p-lg-4 shadow-sm card-border">
              <div class="card-body d-flex flex-column">

                <div class="d-flex align-items-center justify-content-center mb-3">
                  <div class="flex-shrink-0">
                    <div class="profile-img-size me-2">
                      <img src="https://globcred.org/images/placeholder.jpg" class="object-fit-cover object-position-center w-100 h-100 img-fluid" alt="Avatar">
                    </div>
                  </div>
                </div>

                <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                  <i class="bi bi-star-fill text-warning"></i>
                </div>

                <p>As a study abroad consultant, I now earn commission for helping students send money the right way. GlobCred is a game-changer.</p>

                <div>
                  <em>
                    <h6 class="text-bold mb-0">Nikita Shah,</h6>
                    <small class="mb-0">Overseas Ed Partner</small>
                  </em>
                </div>

              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>




</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

<script>
  const myCarouselElement = document.querySelector("#carouselExample")

  const carousel = new bootstrap.Carousel(myCarouselElement, {
    interval: 1000,
    pause: false
  })
</script>

</body>

</html>