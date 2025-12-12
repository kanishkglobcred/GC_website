<?php include "./components/head.inc.php"; ?>

<!-- <style>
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
</style> -->

<?php include "./components/navbar.inc.php"; ?>



<div class="main-content">

  <section class="info-section pt-100 bg-dark-2 position-relative">
    <div class="effect-radial"></div>
    <div class="container position-relative">
      <div class="row align-items-center">

        <div class="col-lg-7 mx-auto mb-lg-0 mb-4">
          <div class="mb-4 pt-100 pb-100">
            <h1 class="big-text-4 text-white text-center">Meet Our Esteemeed Financial Partners</h1>
            </h1>
          </div>
        </div>

      </div>
    </div>
  </section>

  <div class="info-section pt-100 position-relative infopart">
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
                <li>InCred Education Loan aims to make student finance</li>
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
                <li>Credila Financial Services Limited is India’s first-ever dedicated education</li>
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
                <li>
                  BOB Education Loan provides students with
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
                <li>Axis Bank Education Loan will fund your domestic and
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
                <li>Auxilo Education Loan offers students uniquely designed education loans for overseas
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
                <li>With no prepayment fees and no pre-closure fees,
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
                <li>Leap Finance provides highly safe and reliable education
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
                <li>MPOWER works with investors and universities to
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
                <li>Credenc education loan are provided at attractive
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

                <li>Apply for IDFC FIRST education loan through
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- Sallie Mae -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="images/Sallie_Mae_logo.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="Sallie Mae">
                  </div>
                </li>
                <li>Apply for Sallie Mae student loan that provides
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- Ascent -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="images/ascent-logo.webp" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="Sallie Mae">
                  </div>
                </li>
                <li>
                  Get your Ascent student loan approved instantly with
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- lorien -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="images/lorien.jpg" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="lorien">
                  </div>
                </li>
                <li>
                  Lorien is a cross border fintech platform focused on
                </li>
              </ul>
            </a>
          </div>
        </div>

        <!-- J&k -->
        <div class="col-lg-4">
          <div class="card h-100 rounded-20">
            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#request_call" class="text-decoration-none text-dark">
              <ul class="list-unstyled p-3">
                <li class="mb-2 text-center">
                  <div class="logo-item">
                    <img src="images/JKBank.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="lorien">
                  </div>
                </li>
                <li>
                  J&K Bank is a cross border fintech platform focused on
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