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

  <div class="video-main-container custom-about-height position-relative add-image-cover vh-100">
    <div
      class="overlay-text-slider intro-content-absolute z-index-1">
      <div class="container z-index-1 position-relative">
        <div class="row">
          <div class="col-lg-9 mx-auto text-center">
            <h3 data-aos="fade-up" data-aos-duration="1000" class="text-medium">
              Redefining how students access education funding worldwide.
            </h3>
            <h1 class="money-text-6 text-about text-main-primary" data-aos="fade-up" data-aos-duration="3000">
              <span class="d-block">Our
              </span>
            </h1>

            <h1 class="money-text-6 text-about text-main-primary" data-aos="fade-up" data-aos-duration="3000">
              <span class="d-block">Leadership
              </span>
            </h1>
          </div>
        </div>

      </div>
    </div>
    <!-- <video
    class="main-video-view"
    width="100%"
    height="100%"
    autoplay
    muted
    loop
    playsinline
    poster="images/poster-about.png"
    style="min-height: 100vh;">
    <source src="video/video-about.mp4" type="video/mp4" />
  </video> -->
  </div>

  <div class="info-section pt-100 pb-100">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <img src="images/board-2.jpg" class="img-fluid rounded-20 w-100" alt="board" />
        </div>
      </div>
    </div>
  </div>

  <div class="info-section pb-100">
    <div class="container">
      <div class="row">
        <!-- <div class="col-lg-4">
          <div class="img-box rounded-20">
            <img src="images/board-3.jpg" class="img-fluid object-fit-cover object-position-top w-100 h-100" alt="board" />
          </div>
        </div> -->
        <div class="col-lg-8 mx-auto">
          <p class="hero-para-4 text-black text-center">
            Our leadership team champions financial innovation, ensuring Globcred.Money meets the evolving needs of students, lenders, and partners. With deep expertise across fintech, operations, partnerships, lending, admissions, and growth, they enable transparent, accessible education financing for a global student community.
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="info-section pt-100 pb-100 position-relative">
    <div class="container otherLoan">
      <div class="row">
        <h2 class="heading-text-4 text-center pb-100">Group <span class="text-main-primary">leadership</span>
        </h2>

        <div class="col-lg-12">

          <div class="card border-0 mb-5">
            <div class="card-body">
              <div class="row">
                <div class="col-lg-4 mb-lg-0 mb-4">
                  <div class="avatar-circle-box">
                    <img src="images/sid-m.jpeg" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                  </div>
                </div>
                <div class="col-lg-8">
                  <div class="text-start mt-3">
                    <h3 class="mb-0 heading-text text-main-primary">Sid Maheshwari</h3>
                    <p class="color-2 text-bolder">CEO & Founder</p>
                  </div>
                  <p class="hero-para-4 text-secondary">Sid founded Globcred.Money with a mission to democratize access to study abroad opportunities. Under his leadership, the platform connects students to 60+ global lenders, AI-driven admissions support, and cross-border remittance. He steers strategy, expansion, and innovation with a relentless focus on reliability, efficiency, and empowerment.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- <div class="card border-0 mb-5">
            <div class="card-body">
              <div class="row">
                <div class="col-lg-4 mb-lg-0 mb-4">
                  <div class="avatar-circle-box">
                    <img src="images/saahil.jpg" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                  </div>
                </div>
                <div class="col-lg-8">
                  <div class="text-start mt-3">
                    <h3 class="mb-0 heading-text text-main-primary">Saahil</h3>
                    <p class="color-2 text-bolder">Director, Operations
                    </p>
                  </div>
                  <p class="hero-para-4 text-secondary">Saahil ensures operational excellence, optimizing systems for seamless execution. From compliance to scalability, he sharpens Globcred’s backbone—guaranteeing precision and performance across markets.

                  </p>
                </div>
              </div>
            </div>
          </div> -->

          <div class="card border-0 mb-5">
            <div class="card-body">
              <div class="row">
                <div class="col-lg-4 mb-lg-0 mb-4">
                  <div class="avatar-circle-box">
                    <img src="images/anmol.jpg" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                  </div>
                </div>
                <div class="col-lg-8">
                  <div class="text-start mt-3">
                    <h3 class="mb-0 heading-text text-main-primary">Anmol</h3>
                    <p class="color-2 text-bolder">VP, Lending (India)
                    </p>
                  </div>
                  <p class="hero-para-4 text-secondary">Anmol crafts tailored, collateral-free financing solutions for Indian students by managing lender partnerships and structuring student-first loan products. His approach blends regulatory know-how with market insight.

                  </p>
                </div>
              </div>
            </div>
          </div>

          <div class="card border-0 mb-5">
            <div class="card-body">
              <div class="row">
                <div class="col-lg-4 mb-lg-0 mb-4">
                  <div class="avatar-circle-box">
                    <img src="images/roh.jpeg" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                  </div>
                </div>
                <div class="col-lg-8">
                  <div class="text-start mt-3">
                    <h3 class="mb-0 heading-text text-main-primary">Rohini</h3>
                    <p class="color-2 text-bolder">VP, Admissions (Global)
                    </p>
                  </div>
                  <p class="hero-para-4 text-secondary">
                    Rohini orchestrates the global admissions experience—managing onboarding, university partnerships, and AI-enabled evaluation systems to streamline and personalize study opportunities worldwide.

                  </p>
                </div>
              </div>
            </div>
          </div>

          <div class="card border-0 mb-5">
            <div class="card-body">
              <div class="row">
                <div class="col-lg-4 mb-lg-0 mb-4">
                  <div class="avatar-circle-box">
                    <img src="images/nee.jpeg" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                  </div>
                </div>
                <div class="col-lg-8">
                  <div class="text-start mt-3">
                    <h3 class="mb-0 heading-text text-main-primary">Neelam</h3>
                    <p class="color-2 text-bolder">Global Partnerships & Founder’s Office
                    </p>
                  </div>
                  <p class="hero-para-4 text-secondary">
                    Neelam leads strategic alliances with universities, financial institutions, and global partners. Embedded in the Founder’s Office, she drives mission-critical initiatives that expand Globcred’s reach and impact.

                  </p>
                </div>
              </div>
            </div>
          </div>

          <div class="card border-0 mb-5">
            <div class="card-body">
              <div class="row">
                <div class="col-lg-4 mb-lg-0 mb-4">
                  <div class="avatar-circle-box">
                    <img src="images/Kritika_Sharma.png" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                  </div>
                </div>
                <div class="col-lg-8">
                  <div class="text-start mt-3">
                    <h3 class="mb-0 heading-text text-main-primary">Kritika</h3>
                    <p class="color-2 text-bolder">Growth Lead
                    </p>
                  </div>
                  <p class="hero-para-4 text-secondary">
                    Kritika leads Growth and Product Marketing at Globcred.Money, driving market positioning, go-to-market execution, and lifecycle strategies that scale adoption and engagement globally.

                  </p>
                </div>
              </div>
            </div>
          </div>


          <div class="row">
            <!-- <div class="col-lg-6">
              <div class="card p-lg-4 bg-light border-0 mb-4 h-100">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-lg-12 mb-lg-0 mb-4">
                      <div class="avatar-circle">
                        <img src="images/anmol.jpg" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="text-start mt-3">
                        <h3 class="mb-0">Anmol</h3>
                        <p class="color-2">VP, Lending (India)
                        </p>
                      </div>
                      <p>
                        Anmol crafts tailored, collateral-free financing solutions for Indian students by managing lender partnerships and structuring student-first loan products. His approach blends regulatory know-how with market insight.

                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div> -->

            <!-- <div class="col-lg-4">
              <div class="card p-lg-4 bg-light border-0 mb-4 h-100">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-lg-12 mb-lg-0 mb-4">
                      <div class="avatar-circle">
                        <img src="images/mentor-1_1.png" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="text-start mt-3">
                        <h3 class="mb-0">Rohini</h3>
                        <p class="color-2">VP, Admissions (Global)

                        </p>
                      </div>
                      <p>
                        Rohini orchestrates the global admissions experience—managing onboarding, university partnerships, and AI-enabled evaluation systems to streamline and personalize study opportunities worldwide.

                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div> -->

            <!-- <div class="col-lg-4">
              <div class="card p-lg-4 bg-light border-0 mb-4 h-100">
                <div class="card-body">
                  <div class="row align-items-center">
                    <div class="col-lg-12 mb-lg-0 mb-4">
                      <div class="avatar-circle">
                        <img src="images/Kritika_Sharma.png" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="text-start mt-3">
                        <h3 class="mb-0">Kritika</h3>
                        <p class="color-2">Growth Lead</p>
                      </div>
                      <p>
                        Kritika leads Growth and Product Marketing at Globcred.Money, driving market positioning, go-to-market execution, and lifecycle strategies that scale adoption and engagement globally.

                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div> -->

            <!-- <div class="col-lg-4">
              <div class="card border-0 mb-5">
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-12 mb-lg-0 mb-4">
                      <div class="avatar-circle-box">
                        <img src="images/nee.jpeg" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="text-start mt-3">
                        <h3 class="mb-0 text-main-primary">Neelam</h3>
                        <p class="color-2 text-bolder">Global Partnerships & Founder’s Office
                        </p>
                      </div>
                      <p class="hero-para-3">
                        Neelam leads strategic alliances with universities, financial institutions, and global partners. Embedded in the Founder’s Office, she drives mission-critical initiatives that expand Globcred’s reach and impact.

                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="card border-0 mb-5">
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-12 mb-lg-0 mb-4">
                      <div class="avatar-circle-box">
                        <img src="images/anmol.jpg" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="text-start mt-3">
                        <h3 class="mb-0 text-main-primary">Anmol</h3>
                        <p class="color-2 text-bolder">VP, Lending (India)
                        </p>
                      </div>
                      <p class="hero-para-3">
                        Anmol crafts tailored, collateral-free financing solutions for Indian students by managing lender partnerships and structuring student-first loan products. His approach blends regulatory know-how with market insight.

                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="card border-0 mb-5">
                <div class="card-body">
                  <div class="row">
                    <div class="col-lg-12 mb-lg-0 mb-4">
                      <div class="avatar-circle-box">
                        <img src="images/Kritika_Sharma.png" class="img-fluid w-100 h-100 object-fit-cover object-position-top" alt="Avatar" />
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="text-start mt-3">
                        <h3 class="mb-0 text-main-primary">Kritika</h3>
                        <p class="color-2 text-bolder">Growth Lead
                        </p>
                      </div>
                      <p class="hero-para-3">
                        Kritika leads Growth and Product Marketing at Globcred.Money, driving market positioning, go-to-market execution, and lifecycle strategies that scale adoption and engagement globally.

                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div> -->


          </div>

        </div>
      </div>
    </div>
  </div>

  <section class="info-section pt-100 bg-light pb-100 position-relative">
    <div class="effect-radial"></div>
    <div class="container">
      <div class="row">

        <div class="col-lg-6 mb-lg-0 mb-4">
          <h2 class="big-text-2">Why our <span class="text-main-primary">leaders</span> matter</h2>
          <!-- <p class="hero-para">Partnered with global lenders, institutions, and service providers to support talent at scale - from their first application to their final visa stamp.
          </p> -->
        </div>

        <div class="col-lg-6">
          <ul class="hero-para-4 text-black d-flex flex-column gap-3">
            <li>
              <strong>Cross-functional excellence</strong> — With expertise across core domains, our leaders power a unified vision of innovation and inclusion.
            </li>

            <li>
              <strong>Mission-driven impact</strong> — Each role is laser-focused on removing friction and creating opportunity for students globally.
            </li>

            <li>
              <strong>Clear accountability</strong> — Structured leadership ensures adaptability, efficiency, and strategic momentum.
            </li>

          </ul>
        </div>

      </div>
    </div>
  </section>
</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>