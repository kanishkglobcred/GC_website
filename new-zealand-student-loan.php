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
                <img src="images/new-zealand.png" class="object-fit-cover object-position-center w-100 h-100" alt="country" />
              </div>
              <h1 class="big-text-3 text-white text-capitalize">New Zealand student loan</h1>
            </div>
            <p class="hero-para text-white">Discover top international student loan options in New Zealand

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
          <div class="accordion accordionFAQ-2" id="nzLoanAccordion">

            <!-- Section 1 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="nzHeading1">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#nzCollapse1" aria-expanded="true" aria-controls="nzCollapse1">
                  Get Easy Student Loan To Study in New Zealand!
                </button>
              </h2>
              <div id="nzCollapse1" class="accordion-collapse collapse show" aria-labelledby="nzHeading1" data-bs-parent="#nzLoanAccordion">
                <div class="accordion-body">
                  <p>New Zealand, renowned for its stunning natural beauty and high-quality education system, is an increasingly attractive destination for international students. While tuition fees can be competitive, managing living expenses requires careful financial planning. This is where Globcred.Money steps in, simplifying your journey to secure the right education loan for your studies in New Zealand.</p>
                </div>
              </div>
            </div>

            <!-- Section 2 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="nzHeading2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nzCollapse2" aria-expanded="false" aria-controls="nzCollapse2">
                  New Zealand Student Loans with Globcred.Money
                </button>
              </h2>
              <div id="nzCollapse2" class="accordion-collapse collapse" aria-labelledby="nzHeading2" data-bs-parent="#nzLoanAccordion">
                <div class="accordion-body">
                  <p>At Globcred.Money, we connect you with a wide network of leading Indian banks, NBFCs (Non-Banking Financial Companies), and international financial institutions that offer competitive education loans tailored for your New Zealand education dreams. We streamline the application process, ensuring you find the best financing solution with ease.</p>
                </div>
              </div>
            </div>

            <!-- Section 3 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="nzHeading3">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nzCollapse3" aria-expanded="false" aria-controls="nzCollapse3">
                  Eligibility Criteria for a New Zealand Student Loan
                </button>
              </h2>
              <div id="nzCollapse3" class="accordion-collapse collapse" aria-labelledby="nzHeading3" data-bs-parent="#nzLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li>Are you an Indian Citizen? This loan is specifically for Indian citizens ready to embark on their New Zealand academic adventure.</li>
                    <li>Got Your Acceptance Letter? You'll need to have secured admission to an approved professional or technical course at a recognized New Zealand institution.</li>
                    <li>Are You 18 or Older? Applicants should be at least 18 years old.</li>
                    <li>Is Your Program Career-Focused? The loan supports students enrolled in job-oriented or professional programs that will help you kickstart your career after graduation.</li>
                    <li>Sponsor/Co-Applicant: Parents, siblings, or grandparents are generally accepted as sponsors by the New Zealand Embassy.</li>
                  </ul>
                  <p>If you meet these criteria, you're well on your way to exploring your student loan options with Globcred.Money and making your dream of studying in New Zealand a reality!</p>
                </div>
              </div>
            </div>

            <!-- Section 4 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="nzHeading4">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nzCollapse4" aria-expanded="false" aria-controls="nzCollapse4">
                  Documents Required for Your Loan Application
                </button>
              </h2>
              <div id="nzCollapse4" class="accordion-collapse collapse" aria-labelledby="nzHeading4" data-bs-parent="#nzLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li><strong>KYC Documents:</strong> Aadhaar Card, PAN Card, Passport.</li>
                    <li><strong>Academic Documents:</strong> Mark sheets, admission letter from the New Zealand institution, test scores (IELTS/PTE).</li>
                    <li><strong>Financial Documents:</strong> Bank statements, income proof (for co-applicant/sponsor, if applicable), statement of assets & liabilities.</li>
                    <li><strong>Collateral Documents (if applicable):</strong> For secured loans.</li>
                    <li><strong>Visa & Immigration Letters:</strong> Supporting documents for your visa application.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 5 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="nzHeading5">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nzCollapse5" aria-expanded="false" aria-controls="nzCollapse5">
                  What an Education Loan for New Zealand Covers
                </button>
              </h2>
              <div id="nzCollapse5" class="accordion-collapse collapse" aria-labelledby="nzHeading5" data-bs-parent="#nzLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li>Tuition fees (potentially up to 100%)</li>
                    <li>Accommodation costs</li>
                    <li>Travel expenses</li>
                    <li>Mandatory health insurance</li>
                    <li>Study tours and project work</li>
                    <li>Books, stationery, and equipment (e.g., laptop)</li>
                    <li>Miscellaneous expenses</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 6 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="nzHeading6">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nzCollapse6" aria-expanded="false" aria-controls="nzCollapse6">
                  Cost of Studying in New Zealand
                </button>
              </h2>
              <div id="nzCollapse6" class="accordion-collapse collapse" aria-labelledby="nzHeading6" data-bs-parent="#nzLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li><strong>Tuition Fees:</strong> For international undergraduate students, expect NZ$22,000–NZ$32,000 annually. For Master's students, it can range from NZ$26,000–NZ$37,000 annually.</li>
                    <li><strong>Living Expenses:</strong> Usually average around NZ$15,000 per year (as per Immigration New Zealand guidelines), covering accommodation, food, transportation, and personal expenses.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 7 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="nzHeading7">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nzCollapse7" aria-expanded="false" aria-controls="nzCollapse7">
                  Types Of Available Loans For Education Loan in New Zealand
                </button>
              </h2>
              <div id="nzCollapse7" class="accordion-collapse collapse" aria-labelledby="nzHeading7" data-bs-parent="#nzLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li><strong>Secured Education Loans:</strong> These loans require collateral, such as residential property, commercial property, non-agricultural land, or fixed deposits. They typically come with lower interest rates and higher loan amounts.</li>
                    <li><strong>Unsecured Education Loans:</strong> These loans do not require collateral. Eligibility is primarily based on the co-applicant's income and creditworthiness. Globcred.Money specializes in facilitating unsecured loans for eligible international students.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 8 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="nzHeading8">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nzCollapse8" aria-expanded="false" aria-controls="nzCollapse8">
                  Education Loan for New Zealand Without Collateral
                </button>
              </h2>
              <div id="nzCollapse8" class="accordion-collapse collapse" aria-labelledby="nzHeading8" data-bs-parent="#nzLoanAccordion">
                <div class="accordion-body">
                  <p>Globcred.Money empowers students to pursue their education in New Zealand even without tangible collateral. We connect you with lenders who offer unsecured loans based on your academic profile, the university's reputation, and the co-applicant's financial standing. Our streamlined process makes it easier to secure these no-collateral loans.</p>
                </div>
              </div>
            </div>

            <!-- Section 9 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="nzHeading9">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nzCollapse9" aria-expanded="false" aria-controls="nzCollapse9">
                  Tips To Choose The Best Education Loan
                </button>
              </h2>
              <div id="nzCollapse9" class="accordion-collapse collapse" aria-labelledby="nzHeading9" data-bs-parent="#nzLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li>Processing Costs: Compare processing fees charged by different lenders.</li>
                    <li>Income Tax Exemptions: Inquire about tax benefits available under Section 80E of the Income Tax Act.</li>
                    <li>Loan Margin: Understand the percentage of the total cost that the loan will cover.</li>
                    <li>Processing Time: Account for the time it takes for loan approval and disbursement.</li>
                    <li>Repayment Terms: Review the moratorium period, repayment tenure, and pre-payment options.</li>
                    <li>Apply in Advance: Start your loan application well before your university deadlines to avoid last-minute stress.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 10 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="nzHeading10">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nzCollapse10" aria-expanded="false" aria-controls="nzCollapse10">
                  Why Choose Globcred.Money?
                </button>
              </h2>
              <div id="nzCollapse10" class="accordion-collapse collapse" aria-labelledby="nzHeading10" data-bs-parent="#nzLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li>Full Financing: We help you secure loans that cover up to 100% of your university fees and living expenses.</li>
                    <li>Zero Hidden Cost: Our services are transparent and no hidden cost is charged.</li>
                    <li>Immediate Sanctions: We work to get you quick loan approvals.</li>
                    <li>Customized Financing: We provide options tailored to your specific financial situation and academic needs.</li>
                    <li>Loan Tracking: Our platform allows you to track your loan application status conveniently.</li>
                    <li>No-Collateral Expertise: We specialize in facilitating unsecured education loans for eligible students.</li>
                    <li>Paperless Approval: We offer a digital-first approach for faster and more efficient processing.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Section 11 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="nzHeading11">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#nzCollapse11" aria-expanded="false" aria-controls="nzCollapse11">
                  Best Courses To Study In New Zealand
                </button>
              </h2>
              <div id="nzCollapse11" class="accordion-collapse collapse" aria-labelledby="nzHeading11" data-bs-parent="#nzLoanAccordion">
                <div class="accordion-body">
                  <ul>
                    <li>Engineering</li>
                    <li>Agricultural Science</li>
                    <li>Tourism & Hospitality</li>
                    <li>Information Technology</li>
                    <li>Health Sciences</li>
                    <li>Environmental Sciences</li>
                    <li>Business Administration</li>
                    <li>Creative Industries</li>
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