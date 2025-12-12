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



<div class="main-content">

  <section class="info-section pt-100 bg-dark-2 position-relative">
    <div class="effect-radial"></div>
    <div class="container position-relative">
      <div class="row align-items-center">

        <div class="col-lg-7 mb-lg-0 mb-4">
          <div class="mb-4">
            <h1 class="big-text-3 text-white">Ireland Student Loan</h1>
            <p class="hero-para text-white">All You Need To Know</p>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="position-relative">
            <img src="images/ireland-banner.png" class="img-fluid" alt="waiting for loan">
          </div>
        </div>

      </div>
    </div>
  </section>

  <div class="info-section pt-100 position-relative">
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4 py-5">

        <!-- Avanse -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/avanse.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Avanse">
                  </div>
                </li>
                <li><small>Secured Loan</small> <span>Upto ₹1Cr</span><br>
                  <small>Processing Fee</small> <span>1.1% - 1.5%</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>Yes</span>
                </li>
                <li class="mt-2"><small>Unsecured Loan</small> <span>Upto ₹30Lac</span><br>
                  <small>Margin</small> <span>Nil</span><br>
                  <small>Loan Tenure</small> <span>Upto 10 Years</span><br>
                  <small>Early Repayment</small> <span>Yes</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- InCred -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/incred.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="InCred">
                  </div>
                </li>
                <li><small>Secured Loan</small> <span>Upto ₹1Cr</span><br>
                  <small>Processing Fee</small> <span>0.75% - 1.25%</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>No</span>
                </li>
                <li class="mt-2"><small>Unsecured Loan</small> <span>Upto ₹65Lac</span><br>
                  <small>Margin</small> <span>Nil</span><br>
                  <small>Loan Tenure</small> <span>Upto 14 Years</span><br>
                  <small>Early Repayment</small> <span>No</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- Credila -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/hdfc-credila.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Credila">
                  </div>
                </li>
                <li><small>Secured Loan</small> <span>Nil</span><br>
                  <small>Processing Fee</small> <span>1.0% - 1.2%</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>Yes</span>
                </li>
                <li class="mt-2"><small>Unsecured Loan</small> <span>Upto ₹50Lac</span><br>
                  <small>Margin</small> <span>Nil</span><br>
                  <small>Loan Tenure</small> <span>Upto 14 Years</span><br>
                  <small>Early Repayment</small> <span>Yes</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- Logo (Unclear name) -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/logo.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Logo">
                  </div>
                </li>
                <li><small>Secured Loan</small> <span>Upto ₹1Cr</span><br>
                  <small>Processing Fee</small> <span>12K</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>No</span>
                </li>
                <li class="mt-2"><small>Unsecured Loan</small> <span>Nil</span><br>
                  <small>Margin</small> <span>10%</span><br>
                  <small>Loan Tenure</small> <span>Upto 15 Years</span><br>
                  <small>Early Repayment</small> <span>Yes</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- Axis Bank -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/axis-bank.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Axis Bank">
                  </div>
                </li>
                <li><small>Secured Loan</small> <span>No Upper Limit</span><br>
                  <small>Processing Fee</small> <span>0.38% - 0.75%</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>No</span>
                </li>
                <li class="mt-2"><small>Unsecured Loan</small> <span>Upto ₹40Lac</span><br>
                  <small>Margin</small> <span>Nil</span><br>
                  <small>Loan Tenure</small> <span>Upto 15 Years</span><br>
                  <small>Early Repayment</small> <span>Yes</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- Auxilo -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/auxilo.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Auxilo">
                  </div>
                </li>
                <li><small>Secured Loan</small> <span>Upto ₹1Cr</span><br>
                  <small>Processing Fee</small> <span>1.0% - 2.0%</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>Yes</span>
                </li>
                <li class="mt-2"><small>Unsecured Loan</small> <span>Upto ₹50Lac</span><br>
                  <small>Margin</small> <span>Nil</span><br>
                  <small>Loan Tenure</small> <span>Upto 10 Years</span><br>
                  <small>Early Repayment</small> <span>Yes</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- ICICI Bank -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/icici-bank.png" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="ICICI Bank">
                  </div>
                </li>
                <li><small>Secured Loan</small> <span>Upto ₹1Cr</span><br>
                  <small>Processing Fee</small> <span>1.0%</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>No</span>
                </li>
                <li class="mt-2"><small>Unsecured Loan</small> <span>Upto ₹40Lac</span><br>
                  <small>Margin</small> <span>Nil</span><br>
                  <small>Loan Tenure</small> <span>Upto 12 Years</span><br>
                  <small>Early Repayment</small> <span>No</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- Logo.svg -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/logo.svg" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Logo">
                  </div>
                </li>
                <li><small>Secured Loan</small> <span>Upto $10,000</span><br>
                  <small>Processing Fee</small> <span>1.5% - 2.0%</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>No</span>
                </li>
                <li class="mt-2"><small>Unsecured Loan</small> <span>Nil</span><br>
                  <small>Margin</small> <span>Nil</span><br>
                  <small>Loan Tenure</small> <span>Upto 10 Years</span><br>
                  <small>Early Repayment</small> <span>No</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- MPOWER -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/mpower-logo.svg" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="MPOWER">
                  </div>
                </li>
                <li><small>Secured Loan</small> <span>Upto $2,001</span><br>
                  <small>Processing Fee</small> <span>5%</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>No</span>
                </li>
                <li class="mt-2"><small>Max Loan</small> <span>Upto $100,000</span><br>
                  <small>Margin</small> <span>Nil</span><br>
                  <small>Loan Tenure</small> <span>Upto 10 Years</span><br>
                  <small>Early Repayment</small> <span>Yes</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- Credenc -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/credenc-logo.svg" class=" img-fluid object-fit-contain object-position-center w-100 h-100" alt="Credenc">
                  </div>
                </li>
                <li><small>Secured Loan</small> <span>Upto ₹1Cr</span><br>
                  <small>Processing Fee</small> <span>1.0% - 1.5%</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>No</span>
                </li>
                <li class="mt-2"><small>Unsecured Loan</small> <span>Upto ₹50Lac</span><br>
                  <small>Margin</small> <span>Nil</span><br>
                  <small>Loan Tenure</small> <span>Upto 12 Years</span><br>
                  <small>Early Repayment</small> <span>No</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- IDFC -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/IDFC.jpg" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="IDFC">
                  </div>
                </li>

                <li><small>Secured Loan</small> <span>Upto ₹1Cr</span><br>
                  <small>Processing Fee</small> <span>1.0%</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>No</span>
                </li>
                <li class="mt-2"><small>Unsecured Loan</small> <span>Upto ₹50Lac</span><br>
                  <small>Margin</small> <span>Nil</span><br>
                  <small>Loan Tenure</small> <span>Upto 12 Years</span><br>
                  <small>Early Repayment</small> <span>No</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- Union Bank of India -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="https://globcred.org/img/bank/union-bank-of-india.jpeg" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="Union Bank of India">
                  </div>
                </li>
                <li><small>Secured Loan</small> <span>Upto ₹75Lac</span><br>
                  <small>Processing Fee</small> <span>Nil</span><br>
                  <small>Prepayment Charges</small> <span>Nil</span><br>
                  <small>Living Cost</small> <span>No</span>
                </li>
                <li class="mt-2"><small>Unsecured Loan</small> <span>Upto ₹40Lac</span><br>
                  <small>Margin</small> <span>15%</span><br>
                  <small>Loan Tenure</small> <span>Upto 15 Years</span><br>
                  <small>Early Repayment</small> <span>No</span>
                </li>
              </ul>
            </a>
          </div>
        </div>

      </div>
    </div>

  </div>

  <section class="pb-100">
    <div class="container otherLoan">
      <div class="row">
        <p><b>Overview Of An Education Loan In Ireland</b>
          <br>
          Pursuing your higher education in Ireland can be an overwhelming experience when it comes to
          arranging for finances &amp; funding. As international students, there are a number of expenses
          associated with studying in Ireland and not everyone can afford the exorbitant costs. While
          scholarships, grants, and fellowships are available in abundance, it is quite challenging to get
          sufficient funding enough to cover all your expenses. In such cases, most international students
          apply for a student loan in Ireland to help overcome their financial burdens. Securing an
          overseas loan, however, might be a difficult procedure if students do not have a clear
          understanding of the application process.
          <br>
          <br>
          Eligibility Criteria To Study In Ireland
          <br>
          International students must meet the qualifying standards and have a good comprehension of them.
          Though the particular eligibility standards for each educational provider may differ from
          country to country and university to university, the general framework of the requirements for
          securing a student loan in Ireland stays the same: -
          <br>
          <br>
          1. The applicant must be a qualified Indian citizen.
          <br>
          2. The applicant must be at least 18 years of age.
          <br>
          3. The applicant must have great academic records.
          <br>
          4. The applicant must have been accepted into a recognised university/college or institution in
          Ireland.
          <br>
          5. The applicant must be able to present the necessary documents as verification if questioned.
          <br>
          <br>
          How To Get An International Student Loan To Study In Ireland
          <br>
          1. Upon receiving a conditional or unconditional offer letter from the university of your
          choice, based on the tuition fees &amp; living expenses, students start looking for a student loan
          in Ireland
          <br>
          2. To get started, you can visit the FeeTap website &amp; fill in your personal information and
          other basic details
          <br>
          3. You can then upload the necessary documents as required by your university
          <br>
          4. This will then be reviewed by our experts and sent to the lenders
          <br>
          5. Within a few working days, if you’ve met the criteria, your loan will get sanctioned 6. Based
          on the set date, you can expect the loan disbursal.
          <br>
          <br>
          Major Factors To Consider For A Student Loan In Ireland
          <br>
          Before you proceed with applying for an education loan in Ireland, here are some factors to be
          taken into consideration -
          <br>
          <br>
          1. A co-applicant is required at the time of application. The co-applicant could be a friend,
          sibling, parent, relative, or anyone who has financial stability.
          <br>
          2. It is important that you have an eligible CIBIL score for your loan to get approved.
          <br>
          3. If you’re planning to apply for secured education loans, keep in mind that you will have to
          submit collateral.
          <br>
          4. Financial documents of both, the borrowers as well as of the co-applicant
          <br>
          5. If the co-applicant is self-employed, he/she must have an ITR.
          <br>
          <br>
          Documents Required For An Education Loan In Ireland
          <br>
          Nationalized banks, such as the State Bank of India (SBI), provide education loans to deserving
          students who desire to study in Ireland. FeeTap generates a list of documents for students
          based on their profile, the profile of their co-applicant, and any collateral they submit.
          However, in general, these are the documents necessary for a student loan in Ireland for
          international students -
          <br>
          <br>
          1. KYC Documents - Aadhar Card, PAN Card, Passport
          <br>
          2. Academic Documents - Mark sheets / passing certificates of S.S.C., H.S.C, Degree courses.
          <br>
          3. Copy of admission letter of the Institute along with Fees schedule
          <br>
          4. Financial Documents - Bank Statement/ Passbook of the last 6 months.
          <br>
          Evaluate your Ireland Education Loan Repayment.
        </p>
      </div>
    </div>
  </section>

</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>