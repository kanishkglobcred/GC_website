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
  }
</style>

<?php include "./components/navbar.inc.php"; ?>

<div class="video-main-container custom-about-height position-relative add-image-cover vh-100 hide_before" style="background-image: url(./images/about-banner-v2.png);">
  <div class="page-banner__video-overlay-2"></div>
  <div
    class="overlay-text-slider intro-content-absolute text-white z-index-1">
    <div class="container z-index-1 position-relative">
      <div class="row">
        <div class="col-lg-9 mx-auto text-center mb-lg-0 mb-5">
          <!-- <p data-aos="fade-up" data-aos-duration="1000">
            API Enabled Credit Infrastructure For Your Border-less Movement
          </p> -->
          <h1 class="money-text money-text-responsive text-about text-bolder" data-aos="fade-up" data-aos-duration="3000">
            <span class="d-block">Empowering Global Talent With Smarter Financial Solutions
            </span>
          </h1>
          <div class="row">
            <div class="col-lg-9 mx-auto">
              <p class="hero-para text-center text-white">
                At GlobCred, we empower ambitious students and professionals to pursue education and opportunities anywhere in the world—without the financial barriers. With access to 60+ global lenders, transparent pricing, and AI-powered guidance, your location should never limit your ambition.

              </p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<div class="info-section bg-light  pt-100 pb-100" style="margin-top: -10px;">
    <div class="container">
      <h2 class="heading-text text-center mb-5">What We Do</h2>
      <div class="row stepsection">
        <div class="col-lg-4">
          <div
            class="card position-relative p-3 h-100  border">
            <div class="effect-radial"></div>
            <div class="card-body p-0">
              <div class="row position-relative">
                <div class="col-12 text-center">
                  <img src="images/refe.png" alt="logo" />
                  <h3 class="text-center">Study Finance</h3>
                  <p class="ft-sm text-center">
                    Access education loans up to <b>$100,000</b> from our network of 60+ global lenders. One application. Multiple offers. Collateral-free options available for eligible students in 25+ countries.
                  </p>
                  <a href="lending.php" class="btn btn-light btn-size ft-sm">Check Eligibility</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div
            class="card position-relative shadow-lg p-3 h-100">
            <div class="effect-radial"></div>
            <div class="card-body p-0 px-lg-4">
              <div class="row position-relative">
                <div class="col-12 text-center">
                  <img src="images/fin.png" alt="logo" />
                  <h3 class="text-center">CrossPay - Global Remittance</h3>
                  <p class="ft-sm text-center">
                    Send money abroad securely for tuition, visa fees, GIC deposits, and living expenses. RBI-compliant transfers. Transparent FX rates. Support for 12+ currencies.
                  </p>
                  <a href="send-money.php" class="btn btn-light btn-size ft-sm">Send Money Now</a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card p-lg-4 p-3 h-100">
            <div class="effect-radial"></div>
            <div class="card-body p-0">
              <div class="row position-relative">
                <div class="col-12 text-center">
                  <img src="images/ai.png" alt="logo"/>
                  <h3 class="text-center">Aveka AI - Smart Guidance</h3>
                  <p class="ft-sm text-center">
                    AI-powered study abroad assistant that evaluates your profile for loan eligibility, suggests universities, guides your application, and provides visa counseling—all personalized to your profile.
                  </p>

                  <a href="send-money.php" class="btn btn-light btn-size ft-sm">Explore Aveka AI</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="container pt-100">
      <!-- Headline -->
      <div class="row">
        <div class="col-lg-6 mx-auto">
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
  </div>
</div>

<div class="main-content">
  <section class="info-section pt-100 bg-dark-2 position-relative">
    <div class="effect-radial"></div>
    <div class="container">
      <div class="row align-items-center">

        <div class="col-lg-6 mb-lg-0 mb-4">
          <h2 class="big-text-2 text-white">Built for Scale
          </h2>
          <p class="hero-para">
            From <strong class="text-warning">India to Brazil to Africa</strong>, GlobCred operates a global infrastructure that supports students at every step—from your first application through final visa approval. Our <strong class="text-warning">700+ institutional partners</strong> ensure seamless coordination across lenders, universities, and immigration processes.
          </p>
        </div>

        <div class="col-lg-6">
          <div class="position-relative">
            <img src="images/indian-model.png" class="img-fluid" alt="waiting for loan">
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
              <div class="card border-0 p-lg-2 h-100 aos-init" data-aos="flip-up" data-aos-duration="3000">
                <div class="card-body text-center">

                  <i class="bi bi-card-checklist ft-big text-black mb-3" style="font-size: 45px;"></i>

                  <h3 class="text-bold">One application, 60+ lenders</h3>
                  <p class="ft-sm text-left">
                    Submit your profile once. Get matched with multiple lenders instantly. Compare interest rates, repayment terms, and loan amounts—all in your dashboard. No multiple applications. No hassle.
                    </p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 mb-4">
              <div class="card border-0 p-lg-2 h-100 aos-init" data-aos="flip-up" data-aos-duration="3000">
                <div class="card-body text-center">

                  <i class="bi bi-clipboard-data ft-big text-black mb-3" style="font-size: 45px;"></i>

                  <h3 class="text-bold">100% Digital, Paperless & Mobile-First</h3>
                  <p class="ft-sm text-left">
                    Complete your entire application on your phone in under 15 minutes. No branch visits. No physical documents. Upload everything digitally. Get decisions faster.
                    </p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 mb-4">
              <div class="card border-0 p-lg-4 h-100 aos-init" data-aos="flip-up" data-aos-duration="3000">
                <div class="card-body text-center">

                  <i class="bi bi-globe-asia-australia ft-big text-black mb-3" style="font-size: 45px;"></i>

                  <h3 class="text-bold">Globally Scalable & Compliant</h3>
                  <p class="ft-sm text-left">
                      RBI-compliant flows. GDPR-ready infrastructure. Bank-grade encryption. We operate across 25+ countries with full regulatory compliance at every step.
                  </p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 mb-4">
              <div class="card border-0 p-lg-4 h-100 aos-init" data-aos="flip-up" data-aos-duration="3000">
                <div class="card-body text-center">

                  <i class="bi bi-coin ft-big text-black mb-3" style="font-size: 45px;"></i>

                  <h3 class="text-bold">No Hidden Charges, Ever</h3>
                  <p class="ft-sm text-left">
                    Complete transparency. Exact fees shown before you apply. No surprise processing charges. No hidden GST. What you see is what you pay.
                  </p>
                </div>
              </div>
            </div>

            <div class="col-lg-4 mb-4">
              <div class="card border-0 p-lg-4 h-100 aos-init" data-aos="flip-up" data-aos-duration="3000">
                <div class="card-body text-center">

                  <i class="bi bi-person-lines-fill ft-big text-black mb-3" style="font-size: 45px;"></i>

                  <h3 class="text-bold ">Trusted by 1,000+ Study Abroad Partners</h3>
                  <p class="ft-sm text-left">
                      700+ universities, 60+ lenders, and 1,000+ education agents recommend GlobCred to their students. Join thousands of students who've successfully secured funding.
                  </p>
                </div>
              </div>
            </div>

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

   <div class="info-section pt-100 mt-lg-0 mt-4 pb-100 bg-dark-2 position-relative">
    <div class="effect-radial"></div>
    <div class="container py-5">
      <div class="row">
        <div class="col-lg-4 mx-auto text-center position-relative statimg">
          <img src="images/courses-box.png" alt="logo"/>
        </div>
        <div class="col-lg-8 mx-auto ps-lg-5">
          <div class="text-center">
            <h2 class="heading-text text-white mb-3">Trusted by 13,000+ Students</h2>
            <p class="text-white mb-5">
             From India to Africa to Brazil — 13,000+ ambitious students have chosen GlobCred to finance their global education. Together, we've approved $72M+ in loans and partnered with 700+ universities across 25+ countries. This is what empowerment looks like.

            </p>

            <!-- <button class="btn btn-main-primary btn-size-2">Get started</button> -->
          </div>

          <div class="row justify-content-center">
            <div class="col-lg-3 col-6 mb-lg-0 mb-4">
              <div class="text-black bg_gredent text-center">
                <h3 class="heading-text">$<span class="counter" data-count="72">0</span>M+</h3>
                <p>Loans Sanctioned</p>
              </div>
            </div>

            <div class="col-lg-3 col-6 mb-lg-0 mb-4">
              <div class="text-black bg_gredent text-center">
                <h3 class="heading-text"><span class="counter" data-count="700">0</span>+</h3>
                <p>Partnered Universities </p>
              </div>
            </div>

            <div class="col-lg-3 col-6 mb-lg-0 mb-4">
              <div class="text-black bg_gredent text-center">
                <h3 class="heading-text"><span class="counter" data-count="60">0</span>+</h3>
                <p>Global Lenders</p>
              </div>
            </div>

            <div class="col-lg-3 col-6 mb-lg-0 mb-4">
              <div class="text-black bg_gredent text-center">
                <h3 class="heading-text"><span class="counter" data-count="13">0</span>K+</h3>
                <p>Students Empowered</p>
              </div>
            </div>

            <!-- <div class="col-lg-6 mb-4">
              <div class="text-white text-center">
                <h3>USD, GBP, INR, EUR, AED, AUD and more</h3>
                <p>Currencies we deal with</p>
              </div>
            </div>

            <div class="col-lg-6 mb-4">
              <div class="text-white text-center">
                <h3>USA, UK, Canada, EU, Australia, UAE</h3>
                <p>Countries we serve</p>
              </div>
            </div> -->

          </div>
        </div>
        
      </div>

      


    </div>

  </div>

  <?php include "./components/testimonials.inc.php"; ?>

  <div class="info-section pb-100 pt-100">

    <div class="container">
      <!-- Headline -->
      <div class="row">
        <div class="col-lg-6 mx-auto">
          <div class="text-center">
            <h2 class="heading-text mb-3">University Partners</h2>
            <p class="text-black mb-5">
              We work directly with 700+ universities, pathway colleges, and education agents worldwide. This means direct admission coordination, integrated loan approvals, scholarship guidance, and guaranteed support from application to enrollment.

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

    <div class="container pt-100">
      <!-- Headline -->
      <div class="row">
        <div class="col-lg-6 mx-auto">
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
                  <img src="images/Tatiane.jpg" class="img-fluid w-100 h-100 object-fit-cover object-position-center" alt="Avatar" />
                </div>
                <div class="text-center mt-3">
                  <h5 class="mb-0">Tatiane</h5>
                  <p class="color-2">Head of Partnerships, Brazil</p>
                </div>
              </div>

              <div class="col-lg-3 col-6 mb-4">
                <div class="avatar-circle mx-auto">
                  <img src="images/Nubia.jpg" class="img-fluid w-100 h-100 object-fit-cover object-position-center" alt="Avatar" />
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

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>