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
            <h1 class="big-text-3 text-white">Student Loan USA</h1>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="position-relative">
            <img src="images/usa-banner.png" class="img-fluid" alt="waiting for loan">
          </div>
        </div>

      </div>
    </div>
  </section>

  <div class="info-section pt-100 position-relative">
    <div class="container">
      <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-4 py-5">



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

</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>