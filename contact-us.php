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
            <h1 class="big-text-4 text-white text-center">We’d love to talk to you</h1>
            </h1>
          </div>
        </div>

      </div>
    </div>
  </section>

  <div class="info-section pt-100 pb-100 position-relative infopart">
    <div class="container">
      <div class="row justify-content-between m-0">
        <div class="col-lg-5 order-lg-1 order-2">
          <div class="contact-address">
            <ul class="ul contact-address-list d-flex flex-column gap-4 list-unstyled">
              <li class="single-address-item d-flex align-items-start">
                <span class="icon-wrap color-01 flex-shrink-0 me-3">
                  <i class="bi bi-phone text-white ft-big-2" aria-hidden="true"></i>
                </span>
                <span class="text">
                  <b>Phone No.</b><br>
                  +91 9340674578
                </span>
              </li>
              <li class="single-address-item d-flex align-items-start">
                <span class="icon-wrap color-01 flex-shrink-0 me-3">
                  <i class="bi bi-envelope-at text-white ft-big-2" aria-hidden="true"></i>
                </span>
                <span class="text">
                  <b>Email</b><br>
                  product@globcred.org
                </span>
              </li>
              <li class="single-address-item d-flex align-items-start">
                <span class="icon-wrap color-01 flex-shrink-0 me-3">
                  <i class="bi bi-pin-map text-white ft-big-2" aria-hidden="true"></i>
                </span>
                <span class="text">
                  <b>Mumbai, India</b><br>
                  A-301, Kailash Business Park Hiranandani Road, Vikhroli West, Mumbai - 400079
                </span>
              </li>

              <li class="single-address-item d-flex align-items-start">
                <span class="icon-wrap color-01 flex-shrink-0 me-3">
                  <i class="bi bi-pin-map text-white ft-big-2" aria-hidden="true"></i>
                </span>
                <span class="text">
                  <b>Dubai, UAE</b><br>
                  Ras Al Khor Industrial Second Off4- Office No. 74, Dubai, 25314, United Arab Emirates
                </span>
              </li>


            </ul>
          </div>
        </div>
        <div class="col-lg-6 offset-lg-1 mb-lg-0 mb-5 order-lg-2 order-1 bg-light p-3 p-lg-5">
          <div class="contact-form">
            <form class="form" id="contactForm" method="post" enctype="multipart/form-data">

              <div class="part" id="formSection">
                <h5 class="title">Get in touch</h5>

                <div class="form-element">
                  <div class="row">
                    <div class="col-lg-6 mb-3">
                      <input type="text" name="name" placeholder="Full name" required class="form-control form-control-size">
                    </div>
                    <div class="col-lg-6 mb-3">
                      <input type="email" name="email" placeholder="Email address" required class="form-control form-control-size">
                    </div>
                  </div>
                </div>

                <div class="form-element">
                  <div class="row">
                    <div class="col-lg-6 mb-3">
                      <input type="tel" name="phone" placeholder="Phone number" required class="form-control form-control-size">
                    </div>
                    <div class="col-lg-6 mb-3">
                      <input type="text" name="subject" placeholder="Subject" required class="form-control form-control-size">
                    </div>
                  </div>
                </div>

                <p><small>If you have any supporting documents, screenshots, or files related to your concern, please upload them here to help us better understand and resolve the issue.</small></p>

                <div class="form-element">
                  <div class="row">
                    <div class="col-lg-12 mb-3">
                      <input type="file" name="attachment" id="upload-1" class="d-none">
                      <label for="upload-1" class="upload-box px-5 d-flex align-items-center justify-content-center cursor-pointer">
                        <div class="text-center">
                          <img src="images/upload-2-line-3.svg" class="img-fluid mb-3" alt="upload">
                          <h6>Click to upload your file</h6>
                        </div>
                      </label>
                    </div>
                  </div>
                </div>

                <div class="form-element mb-4">
                  <textarea class="textarea form-control form-control-size h-auto" name="message" placeholder="Write description..." rows="4"></textarea>
                </div>

              </div>

              <div class="form-submit text-right">
                <button class="btn btn-main-primary btn-size-2" type="submit" name="submit">Submit Message</button>
              </div>
            </form>

            <div id="successMessage" style="display:none;" class="alert alert-success mt-3">
              🎉 Thank you! Your message has been sent successfully.
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>


</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

<script>
  document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault();
    let formData = new FormData(this);

    fetch("sendmail.php", {
      method: "POST",
      body: formData
    })
    .then(response => response.text())
    .then(data => {
      if(data.trim() === "success"){
        document.getElementById("formSection").style.display = "none";
        document.getElementById("successMessage").style.display = "block";
      }
    });
  });
</script>

</body>

</html>