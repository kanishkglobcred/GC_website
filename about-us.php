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
    background-color: #fff;
    opacity: 1;
  }

  .page-banner__video-overlay-2.about-us-page-banner::before {
    background-image: url('images/About Us Hero.png') !important;
    background-size: cover !important;
    background-position: center !important;
    width: 100% !important;
    height: 100% !important;
  }
  
  .money-text {
    background: none !important;
    -webkit-text-fill-color: black !important;
    color: black !important;
  }

  @media screen and (max-width: 768px) {
    .money-text.text-about {
      font-size: 2rem;
      line-height: 32px;
      font-weight: 600;
    }
    .page-banner__video-overlay-2.about-us-page-banner::before {
      background-image: url('images/About Us Hero2.png') !important;
      background-size: contain !important; /* or cover depending on fit preference, user asked to 'fit it' */
      background-repeat: no-repeat !important;
      background-position: top center !important;
    }
    .video-main-container {
      min-height: 380px !important;
      height: auto !important;
    }
    .page-banner__video-overlay-2 {
      background: #fff !important;
    }
    .info-section.bg-dark-2 {
      margin-bottom: 0 !important;
    }
  }
</style>

<?php include "./components/navbar.inc.php"; ?>

<div class="video-main-container full-height position-relative">
  <div class="page-banner__video-overlay-2 about-us-page-banner" style="top: -6px; background-color: #fff;"></div>
</div>

<div class="info-section bg-light  pt-100 pb-100" style="margin-top: -10px;">
    <div class="container">
      <h2 class="heading-text text-center mb-5">What We Do</h2>
      <div class="row stepsection">
        <div class="col-lg-4">
          <div class="card card-border glass-card-3 position-relative p-4 h-100 d-flex flex-column" style="background-color: rgba(9, 111, 113, 0.08);">
            <div class="effect-radial"></div>
            <div class="card-body p-0 d-flex flex-column h-100">
              <div class="row position-relative flex-grow-1">
                <div class="col-12 text-center">
                  <img src="images/refe.png" alt="logo" />
                  <h3 class="text-center">Study Finance</h3>
                  <p class="ft-sm text-center">
                    Access education loans up to <b>$100,000</b> from our network of 60+ global lenders. One application. Multiple offers. Collateral-free options available for eligible students in 25+ countries.
                  </p>
                </div>
              </div>
              <div class="mt-auto">
                <a href="lending.php" class="btn btn-warning btn-size ft-sm w-100">Check Eligibility</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card card-border glass-card-3 position-relative p-4 h-100 d-flex flex-column" style="background-color: rgba(254, 198, 79, 0.1);">
            <div class="effect-radial"></div>
            <div class="card-body p-0 d-flex flex-column h-100">
              <div class="row position-relative flex-grow-1">
                <div class="col-12 text-center">
                  <img src="images/fin.png" alt="logo" />
                  <h3 class="text-center">CrossPay - Global Remittance</h3>
                  <p class="ft-sm text-center">
                    Send money abroad securely for tuition, visa fees, GIC deposits, and living expenses. RBI-compliant transfers. Transparent FX rates. Support for 12+ currencies.
                  </p>
                </div>
              </div>
              <div class="mt-auto">
                <a href="send-money.php" class="btn btn-warning btn-size ft-sm w-100">Send Money Now</a>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card card-border glass-card-3 position-relative p-4 h-100 d-flex flex-column" style="background-color: rgba(9, 111, 113, 0.08);">
            <div class="effect-radial"></div>
            <div class="card-body p-0 d-flex flex-column h-100">
              <div class="row position-relative flex-grow-1">
                <div class="col-12 text-center">
                  <img src="images/ai.png" alt="logo"/>
                  <h3 class="text-center">Aveka AI - Smart Counsellor</h3>
                  <p class="ft-sm text-center">
                    AI-powered study abroad assistant that evaluates your profile for loan eligibility, suggests universities, guides your application, and provides visa counseling—all personalized to your profile.
                  </p>
                </div>
              </div>
              <div class="mt-auto">
                <a href="https://www.go.globcred.money/" class="btn btn-warning btn-size ft-sm w-100">Explore Aveka AI</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="container pt-100">
      <!-- Headline -->
      <div class="row">
        <div class="col-lg-8 mx-auto">
          <div class="text-center">
            <h2 class="heading-text mb-3">Our Global Lenders</h2>
            <p class="text-black mb-5">
              We partner with 60+ banks, NBFCs, and international financial institutions across India, UAE, USA, UK, Europe, and beyond. This global network ensures students get competitive rates, flexible repayment terms, and options tailored to your destination country.
            </p>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="logo-marquee">
          <div class="marquee-content" id="marquee">
            <img src="images/lenders/auxilo.png" alt="logo" />

            <img src="images/lenders/axis-bank.png" alt="logo" />
            <img src="images/lenders/Bank-baroda.png" alt="logo" />
            <img src="images/lenders/credila.gif" alt="logo" />
            <img src="images/lenders/icici-bank.png" alt="logo" />
            <img src="images/lenders/IDFC.jpg" alt="logo" />
            <img src="images/lenders/incred.png" alt="logo" />
            <img src="images/lenders/Kuhoologo.jpeg" alt="logo" />
            <img src="images/lenders/MPOWER_Logo.webp" alt="logo" />
            <img src="images/lenders/prodigy.png" alt="logo"/>
            <img src="images/lenders/propelldlogo.jpeg" alt="logo" />
            <img src="images/lenders/Punjab_National_Bank.png" alt="logo" />
            <img src="images/lenders/SBI.png" alt="logo" />
            <img src="images/lenders/tata-capital.png" alt="logo" />
            <img src="images/lenders/union-bank-of-india-logo.png" alt="logo" />
            <img src="images/lenders/Yes_Bank.png" alt="logo" />
          </div>
        </div>
      </div>
    </div>

    <div class="container pt-100">
      <!-- Headline -->
      <div class="row">
        <div class="col-lg-8 mx-auto">
          <div class="text-center">
            <h2 class="heading-text mb-3">700+ University & Channel Partners</h2>
            <p class="text-black mb-5">
              We work directly with universities and education agents worldwide to offer you guaranteed admission support, scholarship guidance, and integrated loan approvals for your chosen program.
            </p>
          </div>
        </div>
      </div>

      <div class="logo-marquee">
        <div class="marquee-content" id="marquee">
          <img src="images/uni-1.png" alt="logo" />
          <img src="images/uni-2.png" alt="logo" />
          <img src="images/uni-3.png" alt="logo" />
          <img src="images/uni-4.jpg" alt="logo" />
          <img src="images/uni-5.png" alt="logo" />
          <img src="images/uni-6.jpg" alt="logo" />
          <img src="images/uni-7.png" alt="logo" />
          <img src="images/uni-8.png" alt="logo" />
          <img src="images/uni-9.png" alt="logo" />
          <img src="images/uni-10.png" alt="logo" />
          <img src="images/uni-11.png" alt="logo" />
          <img src="images/uni-12.png" alt="logo" style="background-color: #042048;"/>
          <img src="images/uni-13.jpg" alt="logo" />
          <img src="images/uni-14.jpg" alt="logo" />
          <img src="images/uni-15.jpg" alt="logo" />
        </div>
      </div>
    </div>
    <div class="info-section pb-100 pt-100">
      
    <div class="container">
      <!-- Headline -->
      <div class="row">
        <div class="col-lg-8 mx-auto">
          <div class="text-center">
            <h2 class="heading-text mb-3">Our Team</h2>
            <p class="text-black mb-5">
              Our diverse, global team brings decades of combined experience in fintech, education, lending, and student services. We're driven by a simple mission: to remove financial barriers between ambition and opportunity.
            </p>
          </div>
        </div>
      </div>

      <div class="team-box">
        <div class="row">

          <div class="col-lg-9 mx-auto">
            <div class="row justify-content-center">
              <div class="col-lg-3 col-6 mb-4">
                <div class="avatar-circle mx-auto">
                  <img src="images/mentor-1_1.png" class="img-fluid w-100 h-100 object-fit-cover object-position-center" alt="Avatar" />
                </div>

                <div class="text-center mt-3">
                  <h5 class="mb-0">Sid Maheshwari</h5>
                  <p class="color-2">CEO & Co-Founder</p>
                </div>
              </div>

              <!-- <div class="col-lg-4 col-6 mb-4">
                <div class="avatar-circle mx-auto">
                  <img src="images/saahil.jpg" class="img-fluid w-100 h-100 object-fit-cover object-position-center" alt="Avatar" />
                </div>

                <div class="text-center mt-3">
                  <h5 class="mb-0">Saahil Deo</h5>
                  <p class="color-2">Director - Lending</p>
                </div>
              </div> -->

              <div class="col-lg-3 col-6 mb-4">
                <div class="avatar-circle mx-auto">
                  <img src="images/Kritika_Sharma.png" class="img-fluid w-100 h-100 object-fit-cover object-position-center" alt="Avatar" />
                </div>

                <div class="text-center mt-3">
                  <h5 class="mb-0">Kritika Sharma</h5>
                  <p class="color-2">Head of Growth</p>
                </div>
              </div>

              <div class="col-lg-3 col-6 mb-4">
                <div class="avatar-circle mx-auto">
                  <img src="images/Nubia.jpg" class="img-fluid w-100 h-100 object-fit-cover object-position-center" alt="Avatar" />
                </div>
                <div class="text-center mt-3">
                  <h5 class="mb-0">Tatiane</h5>
                  <p class="color-2">Head of Partnerships, Brazil</p>
                </div>
              </div>

              <div class="col-lg-3 col-6 mb-4">
                <div class="avatar-circle mx-auto">
                  <img src="images/Tatiane.jpg" class="img-fluid w-100 h-100 object-fit-cover object-position-center" alt="Avatar" />
                </div>
                <div class="text-center mt-3">
                  <h5 class="mb-0">Nubia</h5>
                  <p class="color-2">Head of Counselling, Brazil</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- <div class="text-center">
        <button class="btn btn-outline-light rounded-pill py-3 px-5 show-team">Show more</button>
      </div> -->

    </div>
  </div>
  </div>
</div>

<div class="main-content">
  <section class="info-section pt-50 bg-dark-2 position-relative">
    <div class="effect-radial"></div>
    <div class="container">
      <div class="row align-items-center">

        <div class="col-lg-6 mb-lg-0 mb-4">
          <h2 class="big-text-2 text-white">Built for Scale
          </h2>
          <p class="hero-para" style="font-weight: 600;">
            From <strong class="text-warning">India to Brazil to Africa</strong>, GlobCred operates a global infrastructure that supports students at every step—from your first application through final visa approval. Our <strong class="text-warning">700+ institutional partners</strong> ensure seamless coordination across lenders, universities, and immigration processes.
          </p>
        </div>

        <div class="col-lg-6">
          <div class="position-relative">
            <img src="images/indians_model.png" class="img-fluid" alt="waiting for loan" style="width: 110%; max-width: none;">
          </div>
        </div>

      </div>
    </div>
  </section>

  <div class="info-section pt-100 pb-100" style="background-color: #a0aca638;">
    <div class="container">
      <div class="row mb-4">
        <div class="col-lg-7 mx-auto">
          <div class="text-center">
            <h2 class="heading-text text-center">How We Work
            </h2>
            <p class="text-center">
              The GlobCred Advantage: Speed, Transparency, and Global Reach
            </p>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-10 mx-auto">
          <div class="row justify-content-center">

            <div class="col-lg-4 mb-4">
              <div class="card card-border glass-card-3 position-relative p-4 h-100" style="background-color: rgba(9, 111, 113, 0.08);" data-aos="fade-up" data-aos-duration="1000">
                <div class="effect-radial"></div>
                <div class="card-body text-center p-0">

                  <i class="bi bi-card-checklist ft-big mb-3" style="font-size: 45px; color: #042048;"></i>

                  <h3 class="text-bold">One application, 60+ lenders</h3>
                  <p class="ft-sm text-center">
                    Submit your profile once. Get matched with multiple lenders instantly. Compare interest rates, repayment terms, and loan amounts—all in your dashboard. No multiple applications. No hassle.
                    </p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 mb-4">
              <div class="card card-border glass-card-3 position-relative p-4 h-100" style="background-color: rgba(254, 198, 79, 0.1);" data-aos="fade-up" data-aos-duration="1000">
                <div class="effect-radial"></div>
                <div class="card-body text-center p-0">

                  <i class="bi bi-clipboard-data ft-big mb-3" style="font-size: 45px; color: #042048;"></i>

                  <h3 class="text-bold">100% Digital, Paperless & Mobile-First</h3>
                  <p class="ft-sm text-center">
                    Complete your entire application on your phone in under 15 minutes. No branch visits. No physical documents. Upload everything digitally. Get decisions faster.
                    </p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 mb-4">
              <div class="card card-border glass-card-3 position-relative p-4 h-100" style="background-color: rgba(9, 111, 113, 0.08);" data-aos="fade-up" data-aos-duration="1000">
                <div class="effect-radial"></div>
                <div class="card-body text-center p-0">

                  <i class="bi bi-globe-asia-australia ft-big mb-3" style="font-size: 45px; color: #042048;"></i>

                  <h3 class="text-bold">Globally Scalable & Compliant</h3>
                  <p class="ft-sm text-center">
                      RBI-compliant flows. GDPR-ready infrastructure. Bank-grade encryption. We operate across 25+ countries with full regulatory compliance at every step.
                  </p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 mb-4">
              <div class="card card-border glass-card-3 position-relative p-4 h-100" style="background-color: rgba(254, 198, 79, 0.1);" data-aos="fade-up" data-aos-duration="1000">
                <div class="effect-radial"></div>
                <div class="card-body text-center p-0">

                  <i class="bi bi-coin ft-big mb-3" style="font-size: 45px; color: #042048;"></i>

                  <h3 class="text-bold">No Hidden Charges, Ever</h3>
                  <p class="ft-sm text-center">
                    Complete transparency. Exact fees shown before you apply. No surprise processing charges. No hidden GST. What you see is what you pay.
                  </p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 mb-4">
              <div class="card card-border glass-card-3 position-relative p-4 h-100" style="background-color: rgba(9, 111, 113, 0.08);" data-aos="fade-up" data-aos-duration="1000">
                <div class="effect-radial"></div>
                <div class="card-body text-center p-0">

                  <i class="bi bi-person-lines-fill ft-big mb-3" style="font-size: 45px; color: #042048;"></i>

                  <h3 class="text-bold ">Trusted by 700+ University Partners</h3>
                  <p class="ft-sm text-center">
                      700+ universities, 60+ lenders, and 1,000+ education agents recommend GlobCred to their students. Join thousands of students who've successfully secured funding.
                  </p>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    <div class="container pt-100">
            <div class="row">
                <div class="col-lg-12 mx-auto">
                    <div class="text-center">
                        <h2 class="heading-text mb-5">Our Growth Featured in Leading Media</h2>
                    </div>
                </div>
            </div>
            <div class="row text-center">
                <div class="col-lg-4 mb-4">
                    <div class="media-card">
                        <div class="media-logo-container">
                            <img src="images/logos-01.png" alt="Aveka Logo" class="media-logo">
                        </div>
                        <p class="px-lg-4">
                            GlobCred is advancing its AI-led student ecosystem through Aveka, the company's consumer platform designed to support GenZ
                        </p>
                        <a href="https://www.tribuneindia.com/news/business/globcred-hits-usd-65m-sanctions-rate-7-countries-expands-ai-platform-for-global-talent/" class="media-link">Read more <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="media-card">
                        <div class="media-logo-container">
                            <img src="images/logos-02.png" alt="Sanctions Rate" class="media-logo">
                        </div>
                        <p class="px-lg-4">
                            GlobCred Hits USD 65M Sanctions Rate, 7 Countries -- Expands AI Platform for Global Talent. GlobCred, a fast-scaling global fintech
                        </p>
                        <a href="https://www.business-standard.com/amp/content/press-releases-ani/globcred-hits-usd-65m-sanctions-rate-7-countries-expands-ai-platform-for-global-talent-125120300845_1.html" class="media-link">Read more <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>

                <div class="col-lg-4 mb-4">
                    <div class="media-card">
                        <div class="media-logo-container">
                            <img src="images/logos 3.png" alt="Global Fintech" class="media-logo">
                        </div>
                        <p class="px-lg-4">
                            A fast-scaling global fintech headquartered in Dubai with strategic operations across Mumbai, Dubai, and London, is transforming access to international education.
                        </p>
                        <a href="https://startupnews.fyi/2025/12/03/globcred-hits-usd-65m-sanctions-rate-7-countries-expands-ai-platform-for-global-talent/" class="media-link">Read more <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
  </div>

  
  <div class="grid-section pt-100 pb-100 bg-light">
    <div class="grid-item-1 d-flex align-items-center justify-content-center h-100">
      <div class="container">
        <div class="row">
          <div class="col-lg-10 mx-auto">
            <h2 class="heading-text">Our Mission
            </h2>
            <p class="hero-para text-dark">
              We’re not here to sell loans or move money. We’re here to empower ambition.
              Every person crossing a border deserves tools that work across them. GlobCred builds those tools—so you don’t pause your dreams because of paperwork or payment delays.

            </p>
          </div>
        </div>
      </div>
    </div>

    <div class="grid-item-2 add-image-cover" style="background-image: url(./images/student-trav.jpg);"></div>
  </div>

  <!-- <div class="container-fluid mb-5">
    <div class="parallax rounded-20"></div>
  </div> -->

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


  <?php include "./components/testimonials.inc.php"; ?>

  

</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>