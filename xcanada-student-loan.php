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
            <h1 class="big-text-3 text-white">Canada Student Loan</h1>
            <p class="hero-para text-white">All You Need To Know</p>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="position-relative">
            <img src="images/canada-banner.png" class="img-fluid" alt="waiting for loan">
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
        <p><b>Education Loan In Canada</b>
          <br>
          Canada stands among the top five study-abroad countries around the world. It has become the
          first choice for international students due to the excellent quality of education, the open and
          tolerant society, and the variety of opportunities available. The country is home to some of the
          world's best universities, making it a primary hub for international students. As an overseas
          student, IRCC (Immigration, Refugees and Citizenship Canada) assume that students will pay for
          their education on their own while living in Canada.
          <br>
          <br>
          Although, with their own money and the help of their family, students might be able to pay only
          a portion of the entire cost of attending a university in Canada. Low-interest Canadian student
          loans are available at many banks and non-banking organisations in India to aid students in
          paying the other portion of their expenses. This makes it simpler for students to accomplish
          their goal of studying abroad. Over the years, the procedure to apply for a student loan in
          Canada has improved immensely, making it easier for students to obtain Canada student loans.
          <br>
          <br>
          Eligibility Criteria Of A Study Loan For Canada
          <br>
          There are several distinct aspects when taking Canadian student loans. The first step in
          obtaining an education loan is determining a student's loan eligibility. It is critical to
          review the requirements once students have decided to apply for a loan. To be qualified for an
          education loan in Canada in India, the following conditions must be met:
          <br>
          <br>
          1. The applicant must be an Indian citizen.
          <br>
          2. The student must possess an academic record of previous years of education.
          <br>
          3. The student must have been admitted to one of the universities in Canada recognised by the
          bank.
          <br>
          4. The student must be at least 18 years of age. If the student is below the age of 18, the
          parents will have to apply for a student loan.
          <br>
          5. The applicant should have been admitted into a programme that prepares them for a job after
          finishing their studies in order to repay the loan.
          <br>
          6. The student must have some kind of collateral security if they are applying for a secured
          loan.
          <br>
          <br>
          Documents Required For Canadian Student Loans
          <br>
          FeeTap offers students a list of various documents required to complete their education loan
          procedure. All the documents are based on the student's profile and the profile of their
          co-applicant, and any property or asset they may give as collateral. However, below are some of
          the documents that international students must have in order to secure Canadian student loans.
          <br>
          <br>
          1. KYC Documents: Aadhar card, PAN card, Passport
          <br>
          2. Academic Documents: Certificates, marksheets of S.S.C &amp; H.S.C, degree courses, copy of
          admission letter of the Institute along with fees schedule, documents of qualifying exams (GRE,
          IELTS, etc).
          <br>
          3. Financial Documents: Statements of borrowers' bank accounts, one-year statement of the bank,
          guarantor’s income proof.
          <br>
          <br>
          <br>
          Cost To Study Abroad In Canada
          <br>
          Canada is a highly affordable place to study when compared to many other countries. For tuition,
          you'll probably need between C$20,000 - C$30,000 each year. This range is simply an average and
          will change depending on the university and programme you are enrolled in. Depending on your
          region and personal needs, the price of accommodation, food, and other living expenditures may
          vary, but C$15,000 per year is a common estimate.
          <br>
          <br>
          Things That Canadian Student Loans Cover
          <br>
          This is one of the most crucial criteria to make when applying for Canadian student loans. To
          find the student loan that best meets your needs, it is always a good idea to do your research
          thoroughly. Since different Canadian student loans cover different charges, always confirm with
          the bank about the other costs that are covered under the loan. The following are a few of the
          costs:
          <br>
          <br>
          1. Tuition fee (if any).
          <br>
          2. Travel expenses.
          <br>
          3. Cost of buying books, stationery and other study material.
          <br>
          4. Laboratory and library fees.
          <br>
          5. Accommodation (on-campus or off-campus).
          <br>
          6. A laptop (if required for the programme).
          <br>
          7. Miscellaneous expenses such as study tours, thesis, project work, etc.
          <br>
          <br>
          Types Of Canadian Student Loans Available To Study Abroad
          <br>
          There are two types of Canadian student loans. Each loan varies based on the type of security
          the student promises.
          <br>
          <br>
          Secured Education Loans For Canada: Candidates for these private student loans in Canada must
          pledge specified types of assets as collateral security for their college loans. Government or
          public banks are some of India's largest lenders of secured international student loans Canada.
          For individuals wishing to borrow a student loan to study in Canada, secured loans are one of
          the most advantageous education loan schemes.
          <br>
          <br>
          Unsecured Education Loans For Canada: Candidates for unsecured education loan for Canada or
          non-collateral education loans for Canada are not required to put up any security. The majority
          of unsecured education loans are provided by private, non-banking organisations known as NBFCs
          (Non-Banking Finance Companies). These loans are typically taken out by students who do not have
          any assets that may be used as collateral.
          <br>
          <br>
          Tips For Choosing The Best Canadian Student Loans
          <br>
          Every student has access to a variety of educational loans from hundreds of lenders. Students
          frequently struggle to decide which loan to get when presented with a variety of options.
          Finding the ideal loan could be a difficult task. Therefore, researching early will help you
          avoid the challenges you might encounter when requesting a student loan in Canada. Here are some
          other suggestions to make the procedure simpler:
          <br>
          <br>
          1. Make sure to carefully check the processing fees for your loan.
          <br>
          2. Consider the total amount of possible income tax exemptions when comparing loans.
          <br>
          3. Before requesting a loan, look up the lending margin.
          <br>
          4. Be mindful of how long it takes to process a loan.
          <br>
          5. Look closely at the terms of the loan repayment.
          <br>
          6. A longer term will allow you to plan your repayments in advance.
          <br>
          7. Apply for a loan at least 3 months prior to your scheduled visa interview.
          <br>
          <br>
          Why Choose FeeTap?
          <br>
          FeeTap makes securing education loans easier than any other platform. Here are a few reasons
          why FeeTap is the best choice for a student loan in Canada:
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
          7. Education loans without collateral for Canada.
          <br>
          8. Services delivered right to your door
          <br>
          9. Approvals of loans without the use of paper
          <br>
          <br>
          Top Universities In Canada &amp; Their Rankings
          <br>
          Below are the best universities in Canada on the Times Higher Education’s World University
          Rankings 2023
          <br>
          <br>
          Canada Rank 2023 World University Rank 2023 University
          <br>
          1 18 University of Toronto
          <br>
          2 40 University of British Columbia
          <br>
          3 46 McGill University
          <br>
          4 85 McMaster University
          <br>
          5 111 University of Montreal
          <br>
          6 118 University of Alberta
          <br>
          7 =137 University of Ottawa
          <br>
          <br>
          Popular Courses To Study In Canada
          <br>
          Canada is renowned for its exceptional education system, which consistently places high in
          international rankings. It's no surprise that many international students choose Canada as their
          preferred destination for higher education. In addition to its world-class education standards,
          Canada's flexible immigration policies, excellent quality of life, and diverse employment
          opportunities make it an attractive option for studying abroad. If you're considering Canada for
          your education, here are some of the most popular and in-demand courses to explore.
          <br>
          <br>
          Business &amp; Management Studies
          <br>
          Hospitality &amp; Leisure Management
          <br>
          Engineering
          <br>
          Medicine
          <br>
          Accounting &amp; Finance
          <br>
          Computer Science
          <br>
          Media &amp; Journalism
          <br>
          Nursing
          <br>
          Top Loan Providers For Study Loan In Canada
          <br>
          There are some of the top loan providers in Canada that offer secured and unsecured education
          loans. We have listed a few examples below along with their parameters.
          <br>
          <br>
          Education Loan In Canada With Collateral
          <br>
          <br>
          Features Private Banks NBFCs
          <br>
          Lenders Axis Bank, ICICI Bank Avanse, Incred
          <br>
          Processing Fees (INR) No fee if the loan amount is less than INR 20 Lakhs. If it is more, INR
          750 is applicable on each Lakh above 20 Lakhs. 1-2% of the loan amount
          <br>
          <br>
          Education Loan In Canada Without Collateral
          <br>
          <br>
          Features Private Banks NBFCs International Lenders
          <br>
          Lenders Axis Bank, ICICI Bank Avanse, Incred MPower
          <br>
          Processing Fees (INR) No fee if the loan amount is less than INR 20 Lakhs. If it is more, INR
          750 is applicable on each Lakh above 20 Lakhs. 1%-2% of the total loan amount 5%
          <br>
          <br>
          <br>
          <br>
          Student Visa Requirements For Canada
          <br>
          When applying for a student visa to Canada, applicants must provide the following documents:
          <br>
          <br>
          Offer letter from a Designated Learning Institute
          <br>
          Valid passport
          <br>
          Proof of sufficient funds (at least CAD 10,000)
          <br>
          Bank statements, educational loan documents, funding confirmation letter, or proof of
          scholarship
          <br>
          Two passport-sized photos
          <br>
          Certificate of Medical Examination
          <br>
          Proof of English Proficiency (IELTS, TOEFL, etc.)
          <br>
          Statement of Purpose explaining the choice of institution and course.
          <br>
          Evaluate your Canada Education Loan Repayment.
        </p>
      </div>
    </div>
  </section>

</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>