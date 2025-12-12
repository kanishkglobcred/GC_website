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
            <h1 class="big-text-3 text-white">New Zealand Student Loan</h1>
            <p class="hero-para text-white">All You Need To Know</p>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="position-relative">
            <img src="images/new-zealand-banner.png" class="img-fluid" alt="waiting for loan">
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
        <p><b>Student Loan in New Zealand</b>
          <br>
          New Zealand is arguably the safest country to study in, ranking second on the Global Peace Index
          2019. With globally ranked universities and a competent education system, it gives the ideal mix
          of opportunities, culture, economy, and environment for an international student to excel. The
          country experiences an average 5% rise in student numbers each year due to its world-class
          education system, great teaching facilities, and student infrastructure. This increased student
          intake has expedited the quest for the best New Zealand education loan, which helps students
          fund higher education and cover living expenses.
          <br>
          <br>
          What are the eligibility criteria for an education loan for New Zealand?
          <br>
          The New Zealand Embassy only accepts parents, siblings, or grandparents as sponsors for an
          overseas education loan, and any third-party sponsors are not accepted. All financial
          institutions registered with the RBI accept New Zealand education loan applications. In order to
          meet student loan eligibility in NZ, students are required to meet a set of application
          requirements. Listed below are the major requirements that applicants must be aware of when
          applying for a New Zealand education loan -
          <br>
          <br>
          1. The applicant must be a citizen of India.
          <br>
          2. Admission to professional/technical courses must be obtained through an approved entrance
          test/selection process.
          <br>
          3. Depending on the type of loan and lender, the borrower should have the necessary financial
          and academic credentials.
          <br>
          <br>
          Documents Required For Study Loan For New Zealand
          <br>
          While each bank and financial institution has its own paperwork requirements and procedures,
          here is a typical list of documents you should have on hand when applying for a student loan in
          New Zealand-
          <br>
          <br>
          1. Identification/KYC Documents PAN Card Aadhar Card / Passport / Driving Licence / Voter ID
          Address Proof PIO/NRI Identification bills (if applicable)
          <br>
          2. Financial Documents Bank statements (recent 6 months)
          <br>
          3. Academic Documents Official Transcripts Offer Letter Standardised Test scores English
          Language Proficiency scores Class 10th and 12th mark sheets
          <br>
          4. Collateral Documents (depending upon the type of collateral) Security - DE mat account
          statement, Insurance Policy receipt, the original policy certificate Property - Property
          deed/lease, property tax statements Deposits - Original FD/RD/Gold Deposit/Bond certificate,
          interest statement Third-party guarantee - Certificate of a third-party guarantee
          <br>
          5. VISA and immigration letters 6. Scholarship/Foreign education records (if applicable)
          <br>
          <br>
          Cost To Study Abroad In New Zealand
          <br>
          University costs in New Zealand vary based on your study level, subject, and student status,
          with overseas students paying more than domestic students. International undergraduate students
          may expect to pay roughly NZ$22,000-32,000 each year, according to the official Study in Zealand
          website, with additional costs for areas such as medicine and veterinary science. Annual costs
          for overseas master's students range from NZ$26,000 to NZ$37,000 per year. In order to cover a
          major chunk of their expenses, most overseas students prefer obtaining a New Zealand student
          loan.
          <br>
          <br>
          Things That An Education Loan In New Zealand Covers
          <br>
          The best part of taking a New Zealand education loan with FeeTap is that you can get up to
          100% financing implying that all your expenses will be covered by the loan. The following are
          the things you can expect a student loan in New Zealand to cover -
          <br>
          <br>
          1. Tuition Costs
          <br>
          2. Travel &amp; Transport including the tickets
          <br>
          3. Accommodation &amp; Rental expenses
          <br>
          4. University fees &amp; additional course costs
          <br>
          5. Food expenditures
          <br>
          6. Living expenses
          <br>
          7. Laptop
          <br>
          8. Other research, thesis, and project-work-related expenses
          <br>
          9. Any other expense required for your education
          <br>
          <br>
          What are the types of Student loans available for studying in New Zealand?
          <br>
          In New Zealand, there are primarily 2 types of loans available to students. What type of New
          Zealand education loan you apply for, however, will depend on the financial institution and your
          eligibility -
          <br>
          <br>
          Secured Education Loans: In New Zealand, a secured student loan is one for which the applicant
          must offer security or collateral. Apartments and retail stores are instances of tangible
          assets, whereas fixed deposits and government bonds are examples of intangible securities.
          <br>
          <br>
          Unsecured Education Loans: A New Zealand education loan without collateral is an unsecured loan
          for the UK. As the name implies, applying for an unsecured student loan in the UK. However, it
          is important for students to note that the New Zealand student loan interest may be higher for
          unsecured education loans due to no collateral.
          <br>
          <br>
          Tips For Choosing The Best Education Loan
          <br>
          Applying for a New Zealand education loan involves a lot of research and requires a set of steps
          to be followed. The procedure may seem cumbersome at first, and the student may get overwhelmed
          when applying. However, FeeTap makes it easier for students with expert counsellors assisting
          students at every step of the process at no extra cost. There are some tips that students should
          be aware of when applying for a student loan nz and they include - Selecting A Financial
          Institution Selecting a bank or NBFC that offers the best loan terms is more important than ones
          that give more finances. It is also important to verify if the lender gives the option to make
          the EMI payments in advance or allows for partly payments of the loan. Knowing the service
          charges and prepayment penalties is a must. Total EMI Cost The EMI paid for a New Zealand
          education loan depends on how a student chooses to repay the loan. Some students choose to
          borrow money for a longer period of time since the EMI would be lower. The cost of the loan and
          the interest paid, however, will be significantly greater in this case.
          <br>
          <br>
          Therefore, if the chances of finding a well-paying job following the course are strong, choosing
          a shorter loan term is better. Moratorium Periods Moratorium periods are sabbaticals that
          typically last the length of the course plus an additional year or six months after finishing
          the course, whichever comes first. Students are not required to make loan payments during this
          time, although interest will continue to accrue. Students are permitted to pay down the interest
          during the moratorium period, which will lighten the burden of the loan and reduce the cost of
          the loan once they must begin making EMI payments. Pay In Installments Banks tack on interest on
          the amount of money sent. Typically, a student must pay for the course once per year or once per
          semester.
          <br>
          <br>
          Therefore, it would be wiser to apply for a loan when needed. In this manner, substantially less
          interest will accrue. Make sure that the money is distributed as and when it is needed, rather
          than having it sanctioned in one lump sum. Tax Benefits Under Section 80E of the Income Tax Act,
          students can get tax benefits on the interest they pay on student loans. The loan must be
          obtained from an Indian scheduled bank or a gazetted financial institution in order to qualify
          for this deduction. Eight years is the maximum time for a tax deduction. Therefore, choosing a
          longer loan implies that students will only receive the tax deduction for the first eight years.
          <br>
          <br>
          Why Choose FeeTap?
          <br>
          FeeTap, unlike any other platform, makes securing student loans easy. Here are some of the
          reasons why receiving a New Zealand education loan with FeeTap is the best choice -
          <br>
          <br>
          1. Full financing (up to 100 %) for tuition and living expenses
          <br>
          2. No margin money
          <br>
          3. Immediate sanctions in the event of an emergency
          <br>
          4. Options for customised financing
          <br>
          5. Comparing education loans
          <br>
          6. Tracking of loan applications
          <br>
          7. Loans with no collateral
          <br>
          8. Doorstep delivery of services
          <br>
          9. Paperless approval of loans
          <br>
          <br>
          Evaluate your New Zealand Education Loan Repayment.
        </p>
      </div>
    </div>
  </section>

</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>