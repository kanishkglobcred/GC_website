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

  <section class="info-section pt-100 pb-100 bg-dark-2 position-relative add-image-cover" style="background-image: url(./images/france-bg.jpg);">
    <div class="page-banner__video-overlay-2"></div>
    <div class="container position-relative">
      <div class="row align-items-center">

        <div class="col-lg-7 mx-auto mb-lg-0 mb-4 mt-5">
          <div class="country-flag-position mx-auto">
            <img src="images/france.png" class="object-fit-cover object-position-center w-100 h-100" alt="country" />
          </div>
          <div class="mb-4 text-center">
            <h1 class="big-text-3 text-white">France Student Loan</h1>
            <p class="hero-para text-white">All You Need To Know</p>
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

  <div class="info-section pt-100 position-relative">
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4 py-5">

        <!-- Avanse -->
        <div class="col-lg-4">
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
          <div class="card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image h-100">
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
        <p><b>Student Loan In France</b>
          <br>
          France, along with many other English-speaking countries has become a popular choice for
          studying abroad in recent years. Nowadays, a lot of people decide to continue their further
          student loan in France. It can be extremely expensive if you plan on moving to France as an
          international student, and the hardest part of studying in the country is the expenses incurred
          while living there. A student's ability to organise their finances is one of the most important
          aspects to consider while planning their budget. Many banks and non-banking institutions in
          India have made it easier for students to achieve their study abroad dream through a student
          loan in France with low-interest rates. The process to get a student loan for international
          students in France has ameliorated over the years making it hassle-free for students.
          <br>
          <br>
          Eligibility Criteria For A Student Loan In France
          <br>
          Taking out a student loan involves a lot of different factors that you must consider before
          applying. Knowing whether a student is eligible for a loan is the first step to acquiring an
          education loan. Once students have made the decision to take out an education loan, it is
          crucial to review the eligibility conditions. The following requirements must be met in order to
          be eligible for a student loan in France in India:
          <br>
          <br>
          1. The applicant must be an Indian citizen.
          <br>
          2. The student must possess a degree from a recognised Indian university or high school.
          <br>
          3. The student must have been admitted to one of the universities in France recognised by the
          bank.
          <br>
          4. The student must be at least 18 years of age.
          <br>
          5. Full-time students must have a co-applicant, who may be either a parent, a guardian, a spouse
          or a parent-in-law (for married applicants).
          <br>
          <br>
          Documents Required For A Student Loan In France
          <br>
          Your ability to organise your finances is one of the most important aspects of the process.
          Various banks, Non-Banking Financial Companies (NBFCs), and foreign lenders have recognised this
          crucial situation and responded by providing student loans for international students in France
          to individuals wishing to study in the country. FeeTap offers students a list of various
          documents required to complete their procedure for an international student loan in France. All
          the documents are based on the student's profile and the profile of their co-applicant, and any
          property or asset they may give as collateral. However, below are some of the documents that
          international students in France must have in order to secure a loan.
          <br>
          <br>
          1. KYC Documents: Aadhar card, PAN card, Passport
          <br>
          2. Academic Documents: Certificates, marksheet of S.S.C &amp; H.S.C, degree courses, copy of
          admission letter of the Institute along with fees schedule, documents of qualifying exams (GRE,
          IELTS, etc).
          <br>
          3. Financial Documents: Statements of borrowers' bank accounts, one-year statement of the bank,
          guarantor’s income proof.
          <br>
          <br>
          Cost To Study Abroad In France
          <br>
          A student loan helps in subsiding expenses while studying abroad. The cost of studying in France
          varies according to the level of the programme chosen, as well as from university to university.
          Public universities and private universities are the two types of universities available to
          international students in France. This decision heavily influences how much overseas students
          must pay as tuition fees in France.
          <br>
          <br>
          Private Universities: They can be found all around France. The majority of these private
          institutions are business schools and provide a variety of courses in the business field.
          Private university tuition in France is expensive and differentiates depending on the
          institution. The average tuition fees for each course per year can range anywhere from:
          <br>
          <br>
          Bachelors: € 11,500 - € 21,400
          <br>
          Masters: € 22,700 - € 28,600
          <br>
          Doctorate: € 10,500 - € 32,000
          <br>
          Public Universities: The government in France pays the majority of public university tuition
          expenses, making it more affordable for students to enrol in courses there. International and
          domestic students of Europe pay the same tuition rates at most public universities. The average
          tuition fees for each course per year are:
          <br>
          <br>
          License: € 2,770
          <br>
          Masters: € 3,770
          <br>
          Doctorate: € 380
          <br>
          Things That An Education Loan In France Covers
          <br>
          Most of the time a student's education loan to study in France pays for all of their expenses
          while living there. This could alter based on the university selected, type of degree programme
          and living choices. Here are some examples of what a student loan in France can be used for:
          <br>
          <br>
          1. Tuition fees (if any).
          <br>
          2. Accommodation (on-campus or off-campus).
          <br>
          3. Exam, library, and laboratory fees.
          <br>
          4. Books, stationery, travel expenses, uniforms.
          <br>
          5. Miscellaneous expenses such as study tours, thesis, project work, etc.
          <br>
          <br>
          Types of loans available for study abroad in France
          <br>
          There are two types of education loans in France. Each loan varies based on the type of security
          the student promises.
          <br>
          <br>
          Secured Education Loans: Candidates for these loans must pledge specified types of assets as
          collateral security for their college loans. Government or public banks are some of India's
          largest lenders of secured international education loans. For individuals wishing to borrow a
          student loan in France, secured loans are one of the most advantageous education loan schemes.
          <br>
          <br>
          Unsecured Education Loans: Candidates for unsecured education loans are not required to put up
          any security. The majority of unsecured education loans are provided by private, non-banking
          organisations known as NBFCs (Non-Banking Finance Companies). These loans are typically taken
          out by students who do not have any assets that may be used as collateral.
          <br>
          <br>
          Tips For Choosing The Best Student Loan In France
          <br>
          Numerous educational loans are available from hundreds of lenders for each and every student.
          When presented with a multitude of options, students tend to get confused about which loan they
          should pick. The search for a perfect loan could be a tedious task. Hence, beginning research
          early can eliminate these difficulties faced while applying for an education loan in France. In
          addition to that, here are some tips to make the process easier:
          <br>
          <br>
          1. Verify the processing costs for your loan carefully.
          <br>
          2. In order to compare loans, consider the amount of available income tax exemptions.
          <br>
          3. Check the loan margin before applying for a loan.
          <br>
          4. Be mindful of how long it takes to process a loan.
          <br>
          5. Examine the loan repayment conditions in detail.
          <br>
          6. Select a longer term so you may schedule your repayments in advance.
          <br>
          7. Apply for a loan at least 3 months prior to your scheduled visa interview.
          <br>
          <br>
          Why Choose FeeTap?
          <br>
          FeeTap makes securing education loans easier than any other platform. Here are a few reasons
          why FeeTap is the best choice for a student loan in France:
          <br>
          <br>
          1. Up to 100% assistance that covers tuition and living expenses
          <br>
          2. No Margin Money
          <br>
          3. In the event of an emergency or unique demand, swift sanctions are warranted.
          <br>
          4. Financing solutions tailored to your needs
          <br>
          5. A comparison of student loans
          <br>
          6. Tracking of loan applications
          <br>
          7. Loans with no collateral
          <br>
          8. Services delivered right to your door
          <br>
          9. Approvals of loans without the use of paper
          <br>
          <br>
          Top Universities In France For International Students
          <br>
          Here are some top universities in France for international students and their World University
          Ranking 2023.
          <br>
          <br>
          France Rank 2023 World University Rank 2023 University
          <br>
          1 47 Paris Sciences et Lettres – PSL Research University Paris
          <br>
          2 90 Sorbonne University
          <br>
          3 93 Université Paris-Saclay
          <br>
          4 =95 Institut Polytechnique de Paris
          <br>
          5 =114 Université Paris Cité
          <br>
          6 251–300 École des Ponts ParisTech
          <br>
          =7 301–350 Aix-Marseille University
          <br>
          =7 301–350 University of Bordeaux
          <br>
          =7 301–350 École Normale Supérieure de Lyon
          <br>
          =7 301–350 Montpellier University
          <br>
          <br>
          Student Visa Requirements For France
          <br>
          To study in France, you must be over 18 years of age. The type of visa you will require will
          depend on the duration of your course:
          <br>
          <br>
          Requirements Details
          <br>
          Age Over 18 years old
          <br>
          Visa Type Depends on the duration of the course: short-stay or long-stay
          <br>
          Passport Valid passport and copies of previous visas, if any
          <br>
          Letter of Acceptance/Enrollment Official letter from the university in France
          <br>
          Financial Resources Evidence of sufficient monetary means to cover all expenses
          <br>
          Airline Ticket Air flight reservation or ticket with the date of departure
          <br>
          Health Insurance Medical insurance with coverage of around 30,000 Euros yearly
          <br>
          Accommodation Documents that state the arrangement for accommodation
          <br>
          Language Proficiency If enrolled in a French course, proficiency certificate required
          <br>
          Visa Fees Evidence of payment of visa fees
          <br>
          Civil Status (if applicable) Proof of civil status, if applicable
          <br>
          <br>
          Popular Courses To Study In France
          <br>
          France is a popular destination for international students not only for its world renowned
          universities but also for the kind of courses it offers. Some of the most popular courses to
          study in France are listed below.
          <br>
          <br>
          Business
          <br>
          Linguistics
          <br>
          Medicine
          <br>
          International Relations
          <br>
          Culinary Studies
          <br>
          Film Studies
        </p>
      </div>
    </div>
  </section>

</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>