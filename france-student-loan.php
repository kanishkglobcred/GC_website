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

<style>
  @media screen and (min-width: 991px) {
    .hero-custom-height {
      height: 400px;
    }
  }
</style>

<div class="main-content">

  <section class="info-section hero-custom-height pt-100 pb-100 bg-dark-2 position-relative add-image-cover" style="background-image: url(./images/Berlin.jpeg);">
    <div class="page-banner__video-overlay-2"></div>
    <div class="container position-relative">
      <div class="row align-items-center">

        <div class="col-lg-10 mx-auto mb-lg-0 mb-4 mt-5">
          <!-- <div class="country-flag-position mx-auto">
            <img src="images/germany-flag.png" class="object-fit-cover object-position-center w-100 h-100" alt="country" />
          </div> -->
          <div class="mb-4 text-center">
            <div class="d-flex align-items-center justify-content-center flex-lg-row flex-column">
              <div class="country-flag-position flex-shrink-0 me-lg-3">
                <img src="images/france.png" class="object-fit-cover object-position-center w-100 h-100" alt="country" />
              </div>
              <h1 class="big-text-3 text-white text-capitalize">France student loan</h1>
            </div>
            <p class="hero-para text-white">Discover top international student loan options in France
            </p>
          </div>
        </div>

        <!-- <div class="col-lg-5">
          <div class="position-relative">
            <img src="images/france-banner.png" class="img-fluid" alt="waiting for loan">
          </div>
        </div> -->

      </div>
    </div>
  </section>

  <div class="info-section pt-100 pb-5 position-relative infopart">
    <div class="container">
      <h2 class="heading-text text-center mb-5">Our Trusted Lending Partners
      </h2>

      <div class="row">
        <div class="col-lg-8">
          <div class="row">

            <!-- Avanse -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/avanse.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Avanse">
                      </div>
                    </li>
                    <li><small>Secured Loan</small> <span class="text-bold">Upto ₹1Cr</span><br>
                      <small>Processing Fee</small> <span class="text-bold">1.1% - 1.5%</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">Yes</span>
                    </li>
                    <li class="mt-2"><small>Unsecured Loan</small> <span class="text-bold">Upto ₹30Lac</span><br>
                      <small>Margin</small> <span class="text-bold">Nil</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 10 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">Yes</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

            <!-- InCred -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/incred.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="InCred">
                      </div>
                    </li>
                    <li><small>Secured Loan</small> <span class="text-bold">Upto ₹1Cr</span><br>
                      <small>Processing Fee</small> <span class="text-bold">0.75% - 1.25%</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">No</span>
                    </li>
                    <li class="mt-2"><small>Unsecured Loan</small> <span class="text-bold">Upto ₹65Lac</span><br>
                      <small>Margin</small> <span class="text-bold">Nil</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 14 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">No</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

            <!-- Credila -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/hdfc-credila.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Credila">
                      </div>
                    </li>
                    <li><small>Secured Loan</small> <span class="text-bold">Nil</span><br>
                      <small>Processing Fee</small> <span class="text-bold">1.0% - 1.2%</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">Yes</span>
                    </li>
                    <li class="mt-2"><small>Unsecured Loan</small> <span class="text-bold">Upto ₹50Lac</span><br>
                      <small>Margin</small> <span class="text-bold">Nil</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 14 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">Yes</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

            <!-- Logo (Unclear name) -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/logo.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Logo">
                      </div>
                    </li>
                    <li><small>Secured Loan</small> <span class="text-bold">Upto ₹1Cr</span><br>
                      <small>Processing Fee</small> <span class="text-bold">12K</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">No</span>
                    </li>
                    <li class="mt-2"><small>Unsecured Loan</small> <span class="text-bold">Nil</span><br>
                      <small>Margin</small> <span class="text-bold">10%</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 15 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">Yes</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

            <!-- Axis Bank -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/axis-bank.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Axis Bank">
                      </div>
                    </li>
                    <li><small>Secured Loan</small> <span class="text-bold">No Upper Limit</span><br>
                      <small>Processing Fee</small> <span class="text-bold">0.38% - 0.75%</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">No</span>
                    </li>
                    <li class="mt-2"><small>Unsecured Loan</small> <span class="text-bold">Upto ₹40Lac</span><br>
                      <small>Margin</small> <span class="text-bold">Nil</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 15 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">Yes</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

            <!-- Auxilo -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/auxilo.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Auxilo">
                      </div>
                    </li>
                    <li><small>Secured Loan</small> <span class="text-bold">Upto ₹1Cr</span><br>
                      <small>Processing Fee</small> <span class="text-bold">1.0% - 2.0%</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">Yes</span>
                    </li>
                    <li class="mt-2"><small>Unsecured Loan</small> <span class="text-bold">Upto ₹50Lac</span><br>
                      <small>Margin</small> <span class="text-bold">Nil</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 10 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">Yes</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

            <!-- ICICI Bank -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/icici-bank.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="ICICI Bank">
                      </div>
                    </li>
                    <li><small>Secured Loan</small> <span class="text-bold">Upto ₹1Cr</span><br>
                      <small>Processing Fee</small> <span class="text-bold">1.0%</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">No</span>
                    </li>
                    <li class="mt-2"><small>Unsecured Loan</small> <span class="text-bold">Upto ₹40Lac</span><br>
                      <small>Margin</small> <span class="text-bold">Nil</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 12 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">No</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

            <!-- Logo.svg -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/logo.svg" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Logo">
                      </div>
                    </li>
                    <li><small>Secured Loan</small> <span class="text-bold">Upto $10,000</span><br>
                      <small>Processing Fee</small> <span class="text-bold">1.5% - 2.0%</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">No</span>
                    </li>
                    <li class="mt-2"><small>Unsecured Loan</small> <span class="text-bold">Nil</span><br>
                      <small>Margin</small> <span class="text-bold">Nil</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 10 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">No</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

            <!-- MPOWER -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/mpower-logo.svg" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="MPOWER">
                      </div>
                    </li>
                    <li><small>Secured Loan</small> <span class="text-bold">Upto $2,001</span><br>
                      <small>Processing Fee</small> <span class="text-bold">5%</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">No</span>
                    </li>
                    <li class="mt-2"><small>Max Loan</small> <span class="text-bold">Upto $100,000</span><br>
                      <small>Margin</small> <span class="text-bold">Nil</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 10 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">Yes</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

            <!-- Credenc -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/credenc-logo.svg" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Credenc">
                      </div>
                    </li>
                    <li><small>Secured Loan</small> <span class="text-bold">Upto ₹1Cr</span><br>
                      <small>Processing Fee</small> <span class="text-bold">1.0% - 1.5%</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">No</span>
                    </li>
                    <li class="mt-2"><small>Unsecured Loan</small> <span class="text-bold">Upto ₹50Lac</span><br>
                      <small>Margin</small> <span class="text-bold">Nil</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 12 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">No</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

            <!-- IDFC -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/IDFC.jpg" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="IDFC">
                      </div>
                    </li>

                    <li><small>Secured Loan</small> <span class="text-bold">Upto ₹1Cr</span><br>
                      <small>Processing Fee</small> <span class="text-bold">1.0%</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">No</span>
                    </li>
                    <li class="mt-2"><small>Unsecured Loan</small> <span class="text-bold">Upto ₹50Lac</span><br>
                      <small>Margin</small> <span class="text-bold">Nil</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 12 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">No</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

            <!-- Union Bank of India -->
            <div class="col-lg-6 mb-4">
              <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
                <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
                  <ul class="list-unstyled p-3">
                    <li class="mb-2 text-center">
                      <div class="logo-item">
                        <img src="https://globcred.org/img/bank/union-bank-of-india.jpeg" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="Union Bank of India">
                      </div>
                    </li>
                    <li><small>Secured Loan</small> <span class="text-bold">Upto ₹75Lac</span><br>
                      <small>Processing Fee</small> <span class="text-bold">Nil</span><br>
                      <small>Prepayment Charges</small> <span class="text-bold">Nil</span><br>
                      <small>Living Cost</small> <span class="text-bold">No</span>
                    </li>
                    <li class="mt-2"><small>Unsecured Loan</small> <span class="text-bold">Upto ₹40Lac</span><br>
                      <small>Margin</small> <span class="text-bold">15%</span><br>
                      <small>Loan Tenure</small> <span class="text-bold">Upto 15 Years</span><br>
                      <small>Early Repayment</small> <span class="text-bold">No</span>
                    </li>
                  </ul>
                </a>
              </div>
            </div>

          </div>
        </div>

        <div class="col-lg-4">
          <div class="sticky-top" style="top: 100px">
            <div class="card card-border bg-dark-2 position-relative p-lg-4 p-3 text-white rotate-1 remove-bg add-image overflow-hidden">
              <div class="effect-radial"></div>
              <div class="card-body">
                <div class="row position-relative">
                  <div class="col-12">
                    <h3 class="text-capitalize">Get best lender recommendations under 60 seconds!
                    </h3>
                    <p class="ft-sm">
                      Find your ideal education loan provider in under 60 seconds with our smart lender match tool!
                    </p>

                    <a href="https://www.go.globcred.money/" target="_blank" class="btn btn-warning btn-size ft-sm">Find My Best Match</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <section class="pb-100 pt-100 bg-light">
    <div class="container otherLoan">
      <h2 class="heading-text text-center">More information
      </h2>
      <div class="row">
        <div class="col-lg-10 mx-auto">
          <div class="accordion accordionFAQ-2" id="franceLoanAccordion">

            <!-- Section 1 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="franceHeading1">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#franceCollapse1" aria-expanded="true" aria-controls="franceCollapse1">
                  Get Easy Student Loan To Study in France!
                </button>
              </h2>
              <div id="franceCollapse1" class="accordion-collapse collapse show" aria-labelledby="franceHeading1" data-bs-parent="#franceLoanAccordion">
                <div class="accordion-body">
                  <p>France offers a compelling blend of world-class education, rich cultural experiences, and an attractive post-study work landscape, making it an increasingly popular destination for Indian students. With numerous top-ranked universities and a thriving job market, France provides exceptional opportunities. While public universities offer subsidized fees, covering living expenses and other associated costs can be significant. This is where Globcred.Money steps in, simplifying your journey to secure the right education loan for your studies in France.</p>
                </div>
              </div>
            </div>

            <!-- Section 2 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="franceHeading2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#franceCollapse2" aria-expanded="false" aria-controls="franceCollapse2">
                  France Student Loans with Globcred.Money
                </button>
              </h2>
              <div id="franceCollapse2" class="accordion-collapse collapse" aria-labelledby="franceHeading2" data-bs-parent="#franceLoanAccordion">
                <div class="accordion-body">
                  <p>At Globcred.Money, we connect you with a wide network of leading Indian banks, NBFCs (Non-Banking Financial Companies), and international financial institutions that offer competitive education loans tailored for your French education dreams. We streamline the application process, ensuring you find the best financing solution with ease.</p>
                </div>
              </div>
            </div>

            <!-- Section 3 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="franceHeading3">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#franceCollapse3" aria-expanded="false" aria-controls="franceCollapse3">
                  Eligibility Criteria for a France Student Loan
                </button>
              </h2>
              <div id="franceCollapse3" class="accordion-collapse collapse" aria-labelledby="franceHeading3" data-bs-parent="#franceLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li>Are you an Indian Citizen? This loan is specifically for Indian citizens ready to embark on their French academic adventure.</li>
                    <li>Got Your Acceptance Letter? You'll need to have secured admission to a recognized university or educational institution in France.</li>
                    <li>Are You 18 or Older? Applicants should be at least 18 years old.</li>
                    <li>Is Your Program Career-Focused? The loan supports students enrolled in job-oriented or professional programs that will help you kickstart your career after graduation.</li>
                    <li>Co-Applicant: A co-applicant (e.g., parent, guardian) with a stable source of income is generally required to support the loan financially.</li>
                  </ul>
                  <p>If you meet these criteria, you're well on your way to exploring your student loan options with Globcred.Money and making your dream of studying in France a reality!</p>
                </div>
              </div>
            </div>

            <!-- Section 4 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="franceHeading4">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#franceCollapse4" aria-expanded="false" aria-controls="franceCollapse4">
                  Documents Required for Your Loan Application
                </button>
              </h2>
              <div id="franceCollapse4" class="accordion-collapse collapse" aria-labelledby="franceHeading4" data-bs-parent="#franceLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li><strong>KYC Documents:</strong> Aadhaar Card, PAN Card, Passport, Proof of Residence.</li>
                    <li><strong>Academic Documents:</strong> Mark sheets, admission letter from the French university, academic transcripts, standardized test scores (if applicable).</li>
                    <li><strong>Financial Documents:</strong> Bank statements (last 3–6 months), income proof (for co-applicant, e.g., salary slips, ITR), statement of assets & liabilities.</li>
                    <li><strong>Collateral Documents (if applicable):</strong> Property papers, Fixed Deposit receipts for secured loans.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 5 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="franceHeading5">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#franceCollapse5" aria-expanded="false" aria-controls="franceCollapse5">
                  What an Education Loan for France Covers
                </button>
              </h2>
              <div id="franceCollapse5" class="accordion-collapse collapse" aria-labelledby="franceHeading5" data-bs-parent="#franceLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li>Tuition fees (potentially up to 100% coverage by some lenders)</li>
                    <li>Accommodation costs</li>
                    <li>Caution deposit / Refundable deposit</li>
                    <li>Travel expenses (e.g., one-way flight costs)</li>
                    <li>Mandatory health insurance premiums (e.g., minimum €30,000 coverage for visa)</li>
                    <li>Study tours, project work, and thesis expenses</li>
                    <li>Books, stationery, and equipment (e.g., laptop)</li>
                    <li>Miscellaneous personal expenses</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 6 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="franceHeading6">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#franceCollapse6" aria-expanded="false" aria-controls="franceCollapse6">
                  Cost of Studying in France
                </button>
              </h2>
              <div id="franceCollapse6" class="accordion-collapse collapse" aria-labelledby="franceHeading6" data-bs-parent="#franceLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li><strong>Public Universities:</strong> Bachelor's degrees ~€2,850/year, Master's ~€3,879/year.</li>
                    <li><strong>Private Universities & Business Schools:</strong> Tuition from €6,000 to €20,000, up to €30,000+ for top schools.</li>
                    <li><strong>Living Expenses:</strong> Paris: €1,000–€1,800/month. Smaller cities: €800–€1,200/month. Visa proof: €615/month or €7,380/year.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 7 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="franceHeading7">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#franceCollapse7" aria-expanded="false" aria-controls="franceCollapse7">
                  Types Of Available Loans For Education Loan in France
                </button>
              </h2>
              <div id="franceCollapse7" class="accordion-collapse collapse" aria-labelledby="franceHeading7" data-bs-parent="#franceLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li><strong>Secured Education Loans:</strong> Require collateral; offer lower interest, higher limits (e.g., up to INR 2 Cr or more).</li>
                    <li><strong>Unsecured Education Loans:</strong> No collateral; based on academic/co-applicant profile. Up to INR 75 Lakhs or more possible.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 8 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="franceHeading8">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#franceCollapse8" aria-expanded="false" aria-controls="franceCollapse8">
                  Education Loan for France Without Collateral
                </button>
              </h2>
              <div id="franceCollapse8" class="accordion-collapse collapse" aria-labelledby="franceHeading8" data-bs-parent="#franceLoanAccordion">
                <div class="accordion-body">
                  <p>Globcred.Money empowers students to pursue their education in France even without tangible collateral. We connect you with lenders who offer unsecured loans based on your academic profile, the university's reputation, and the co-applicant's financial standing. Our streamlined process makes it easier to secure these no-collateral loans, allowing you to focus on your studies without the burden of providing assets.</p>
                </div>
              </div>
            </div>

            <!-- Section 9 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="franceHeading9">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#franceCollapse9" aria-expanded="false" aria-controls="franceCollapse9">
                  Tips To Choose The Best Education Loan
                </button>
              </h2>
              <div id="franceCollapse9" class="accordion-collapse collapse" aria-labelledby="franceHeading9" data-bs-parent="#franceLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li>Processing Costs: Compare fees (typically 0.5% to 1.5% or fixed charges).</li>
                    <li>Income Tax Exemptions: Check benefits under Section 80E.</li>
                    <li>Loan Margin: Understand what percentage is covered (some lenders offer 100%).</li>
                    <li>Processing Time: Ranges from 3–7 days with fast lenders.</li>
                    <li>Repayment Terms: Moratorium (course + 6–12 months), tenure (5–15 years), pre-payment flexibility.</li>
                    <li>Apply in Advance: Start 2–3 months before university/visa deadlines to avoid stress.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 10 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="franceHeading10">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#franceCollapse10" aria-expanded="false" aria-controls="franceCollapse10">
                  Why Choose Globcred.Money?
                </button>
              </h2>
              <div id="franceCollapse10" class="accordion-collapse collapse" aria-labelledby="franceHeading10" data-bs-parent="#franceLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li>Full Financing: Up to 100% of tuition and living costs covered.</li>
                    <li>Zero Hidden Cost: Transparent services, no hidden charges.</li>
                    <li>Immediate Sanctions: Fast loan approvals.</li>
                    <li>Customized Financing: Personalized options for your needs.</li>
                    <li>Loan Tracking: Monitor your loan status with ease.</li>
                    <li>No-Collateral Expertise: Specialists in unsecured loans.</li>
                    <li>Paperless Approval: Digital-first, efficient processing.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 11 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="franceHeading11">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#franceCollapse11" aria-expanded="false" aria-controls="franceCollapse11">
                  Best Courses To Study In France
                </button>
              </h2>
              <div id="franceCollapse11" class="accordion-collapse collapse" aria-labelledby="franceHeading11" data-bs-parent="#franceLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li>Business and Management (e.g., MBA, MIM, International Business, Luxury Brand Management)</li>
                    <li>Engineering (e.g., Mechanical, Civil, Computer Science, Aerospace)</li>
                    <li>Fashion and Luxury Management</li>
                    <li>Culinary Arts and Hospitality Management</li>
                    <li>Computer Science and IT (e.g., Data Science, AI, Cybersecurity)</li>
                    <li>Medicine and Healthcare</li>
                    <li>Art and Design</li>
                    <li>International Relations and Political Science</li>
                  </ul>
                </div>
              </div>
            </div>

          </div>


        </div>
      </div>
    </div>
  </section>

</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>