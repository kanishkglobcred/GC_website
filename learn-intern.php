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
            <h1 class="big-text-4 text-white">Build Skills.</h1>
            <h1 class="big-text-4 text-white">Earn Certificates.</h1>
            <h1 class="big-text-4 text-white">Get Future-Ready.
            </h1>
          </div>
          <p class="hero-para mb-4">Build in-demand skills through 100% free virtual internships, work on real projects, and earn industry-recognized certifications to boost your resume. </p>

          <div class="col-lg-7">
            <a href="https://portal.globcred.org/student/register" class="btn btn-warning btn-size-2">
              Begin now
            </a>
          </div>

          <ul class="list-unstyled mt-4 d-flex gap-2">
            <li><i class="bi bi-check-circle-fill text-warning"></i> <span class="text-white">Certified by Industry Experts</span></li>
          </ul>
        </div>

        <div class="col-lg-5">
          <div class="position-relative">
            <img src="images/smiling-young-woman.png" class="img-fluid" alt="waiting for loan">
          </div>
        </div>

      </div>
    </div>
  </section>

  <div class="info-section pt-100 pb-100 infopart">
    <div class="container">
      <div class="text-center">
        <h2 class="heading-text text-center">The Bridges
        </h2>
        <div class="row mb-4">
          <div class="col-lg-6 mx-auto">
            <p class="text-dark">
              Students face overcrowded applications and recruiters want proven ability. GlobCred bridges this gap with a free, online, assignment-driven internship program that offers:
            </p>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-3">
          <div class="card card-border infopart position-relative p-lg-4 p-3 text-white rotate-1 remove-bg add-image h-100">
            <div class="effect-radial"></div>
            <div class="card-body text-black">
              <h3>Guaranteed participation </h3>
              <p class="mb-0">
                Choose when and what you want to learn
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="card card-border infopart position-relative p-lg-4 p-3 text-white rotate-2 remove-bg add-image h-100">
            <div class="effect-radial"></div>
            <div class="card-body text-black">
              <h3>Real-world tasks</h3>
              <p class="mb-0">
                Assignments crafted in partnership with global companies
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="card card-border infopart position-relative p-lg-4 p-3 remove-bg text-white rotate-3 add-image h-100">
            <div class="effect-radial"></div>
            <div class="card-body text-black">
              <h3>Guided support & coaching</h3>
              <p class="mb-0">
                Mentors help clarify doubts, give feedback
              </p>
            </div>
          </div>
        </div>
        <div class="col-lg-3">
          <div class="card card-border infopart position-relative p-lg-4 p-3 text-white rotate-1 remove-bg add-image h-100">
            <div class="effect-radial"></div>
            <div class="card-body text-black">
              <h3>Dual certificates </h3>
              <p class="mb-0">
                GlobCred + corporate/university partner
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="info-section bg-light pb-100">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 mb-lg-0 mb-4">
          <h2 class="heading-text">How It Works
          </h2>

          <ul class="list-unstyled mt-4 d-flex flex-column gap-4">
            <li>
              <h4>Choose Your Track</h4>
              <p>Data & Analytics, Generative AI, Digital Marketing, Web Dev, Business Research</p>
            </li>

            <li>
              <h4>Complete a Self‑Paced Module</h4>
              <p>Learn the fundamentals at your comfort</p>
            </li>

            <li>
              <h4>Submit Your Assignment</h4>
              <p>Apply your learning to real business challenges</p>
            </li>

            <li>
              <h4>Receive Dual Certification</h4>
              <p>Downloadable certificates from GlobCred and our partner</p>
            </li>
          </ul>

          <a href="https://portal.globcred.org/student/register" class="btn btn-warning btn-size-2">
            <div class="d-flex align-items-center">Get started</div>
          </a>

          <ul class="list-unstyled mt-4 d-flex gap-2">
            <li><i class="bi bi-check-circle"></i> Start anytime.</li>
            <li><i class="bi bi-check-circle"></i> Learn at your own pace.</li>
            <li><i class="bi bi-check-circle"></i> No deadlines or fees.</li>
          </ul>
        </div>

        <div class="col-lg-6">
          <img src="https://globcred.org/images/dashboard-view.svg" class="img-fluid aos-init aos-animate" alt="dashboard" data-aos="zoom-in-up" data-aos-duration="3000">
        </div>
      </div>
    </div>
  </div>

  <div class="info-section infopart pt-100 pb-100">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-8 mx-auto mb-lg-0 mb-4">
          <h2 class="heading-text text-center">Program Highlights
          </h2>

          <table class="table table-bordered table-striped mt-4">
            <thead class="table-light">
              <tr>
                <th>Feature</th>
                <th>GlobCred “Learn & Intern”</th>
                <th>Typical Paid Platforms</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>Cost</td>
                <td>✅ Free</td>
                <td>❌ ₹999–₹9,999+</td>
              </tr>
              <tr>
                <td>Guaranteed Access</td>
                <td>✅ Yes</td>
                <td>❌ Limited slots</td>
              </tr>
              <tr>
                <td>Mentoring & Feedback</td>
                <td>✅ Yes</td>
                <td>❌ Often none</td>
              </tr>
              <tr>
                <td>Real Assignment Projects</td>
                <td>✅ Yes</td>
                <td>❌ Mostly theoretical</td>
              </tr>
              <tr>
                <td>Dual Global Certificates</td>
                <td>✅ Yes</td>
                <td>❌ Rare</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="grid-section bg-light">
    <div class="grid-item-1 d-flex align-items-center justify-content-center h-100">
      <div class="container">
        <div class="row">
          <div class="col-lg-8 mx-auto ps-lg-5">
            <h2 class="heading-text">What Students Gain
            </h2>

            <ul class="list-unstyled mt-4 d-flex flex-column gap-4">
              <li>
                <h4>Boost university applications</h4>
                <p>13× better chance” with real work proof</p>
              </li>

              <li>
                <h4>Build a credible portfolio</h4>
                <p>Showcase task-based results and certificates
                </p>
              </li>

              <li>
                <h4>Enhance SOPs and CVs</h4>
                <p>Demonstrate initiative through global-relevant projects</p>
              </li>

              <li>
                <h4>Grow employability</h4>
                <p>Develop skills recruiters seek</p>
              </li>
            </ul>

            <blockquote class="blockquote">
              <p>“The GenAI project gave me real insights and helped me explain my goals during my visa interview.”</p>
              <footer class="blockquote-footer">Ananya, MS USA, Fall 2025 admit</footer>
            </blockquote>

            <a href="https://portal.globcred.org/student/register" class="btn btn-warning btn-size-2 mt-4">
              <div class="d-flex align-items-center">Get started</div>
            </a>

          </div>
        </div>
      </div>
    </div>

    <div class="grid-item-2 add-image-cover" style="background-image: url(./images/learn-1.jpg); background-position: center center;"></div>
  </div>

  <div class="info-section infopart pt-100 pb-100">
    <div class="container">
      <div class="row">
        <div class="col-lg-7">
          <div class="mb-5">
            <h2 class="heading-text text-black">Internship Tracks Available</h2>
            <ul class="list-unstyled mt-4 d-flex flex-wrap text-black gap-2">
              <li><i class="bi bi-check-circle"></i> A self-paced learning module.</li>
              <li><i class="bi bi-check-circle"></i> A mentored, real-world assignment.</li>
              <li><i class="bi bi-check-circle"></i> Dual certification on successful submission

              </li>
            </ul>
          </div>
        </div>
      </div>

      <div class="mb-5">
        <h3 class="text-black mb-4">STEM Courses</h3>
        <div class="row flex-nowrap overflow-auto">
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/biotechnology-genetic-engineering" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/28052444__GE.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Biotechnology - Genetic Engineering">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">STEM Courses</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Biotechnology - Genetic Engineering</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/blockchain-development" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/28052641__CB.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Blockchain Development">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">STEM Courses</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Blockchain Development</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/software-engineering-web-development" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/28055311__internet-business-digital-technology-network-cybersecurity-data-center-1297061-1623.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Cloud Computing">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">STEM Courses</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Cloud Computing</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/data-science-intermediate" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/27175039__consulting-with-colleague-1098-15099.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Data Science - Intermediate">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">STEM Courses</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Data Science - Intermediate</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/data-science-and-analytics" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/27175507__people-analyzing-checking-finance-graphs-office-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Data Science and Analytics">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">STEM Courses</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Data Science and Analytics</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/artificial-intelligence-foundation" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/28045828__AI.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Artificial Intelligence Foundation">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">STEM Courses</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Artificial Intelligence Foundation</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/artificial-intelligence-intermediate" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/28050638__AI2.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Artificial Intelligence Intermediate">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">STEM Courses</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Artificial Intelligence Intermediate</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/artificial-intelligence-advanced" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/28050824__AI3.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Artificial Intelligence Advanced">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">STEM Courses</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Artificial Intelligence Advanced</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
        </div>
      </div>

      <div class="mb-5">
        <h3 class="text-black mb-4">Virtual Internships</h3>
        <div class="row flex-nowrap overflow-auto">
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/internship/details/11a693b3-4411-476f-b23d-b0a291ee150a" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/28142329__doctor-from-future-concept-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Generative AI (Gen AI) &amp; Prompt Engineering">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Virtual Internship</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Generative AI (Gen AI) &amp; Prompt Engineering</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/internship/details/5ab385f2-ab53-43e4-82c9-b4827b7b1fa9" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/28140156__website-development-process.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Website Development Internship">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Virtual Internship</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Website Development Internship</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/internship/details/79e3429b-72a4-4534-a6ea-5170210349ed" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/28123114__modern-equipped-computer-lab-23-2149241233.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Digital Marketing Internship">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Virtual Internship</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Digital Marketing Internship</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/internship/details/4b86a358-a559-4a5f-9f38-e80bb192a390" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/28120826__business-partners-discussing-strategy-with-graphs-screen-9975-22769.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Data Analytics Internship">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Virtual Internship</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Data Analytics Internship</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
        </div>
      </div>

      <div class="mb-5">
        <h3 class="text-black mb-4">Exam Prep</h3>
        <div class="row flex-nowrap overflow-auto">
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/physics" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202409/11054639__Physics.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Physics">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Physics</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/biology" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202409/11055213__Bio-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Biology">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Biology</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/mathematics" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202409/11055730__Maths-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Mathematics">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Mathematics</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/chemistry" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202409/11060133__Chemistry-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="Chemistry">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">Chemistry</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/english-language" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202409/11060634__Eng-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="English Language">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">English Language</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/sat-mathematics" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/09131728__SAT-2.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="SAT Mathematics">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">SAT Mathematics</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/sat-english" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/11131551__SAT-ENg-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="SAT English">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">SAT English</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-mathematics" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/14174848__JAMB-M-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB Mathematics">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB Mathematics</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-biology" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/15141323__JAMB-B-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB Biology">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB Biology</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-chemistry" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/16044741__JAMB-C-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB Chemistry">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB Chemistry</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-physics" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/16090350__JAMB-P-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB Physics">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB Physics</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-commerce" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/17085901__JAMB-Com-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB Commerce">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB Commerce</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-english" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/17114610__JAMB-E-2.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB English">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB English</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-economics" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/18045835__JAMB-E-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB Economics">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB Economics</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-agricultural-science" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/18130951__JAMB-A-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB Agricultural Science">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB Agricultural Science</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-christian-religious-studies" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/21072450__CRS.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB Christian Religious Studies">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB Christian Religious Studies</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-english-literature" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/21120027__JAMB-EL-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB English Literature">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB English Literature</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-government" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/21143933__JAMB-GOV-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB Government">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB Government</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-principles-of-accounts" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/22053510__JAMB-A-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB Principles of Accounts">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB Principles of Accounts</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
          <div class="col-lg-3 mb-lg-0 mb-4">
            <a href="https://portal.globcred.org/student/programme/jamb-islamic-religious-knowledge" class="text-decoration-none">
              <div class="card btn-rounded border-0 card-box-hover h-100">
                <div class="card-img-box">
                  <img src="https://globcred.org/uploads/thumbnails/202410/22092947__JAMB-IS-1.jpg" class="img-fluid object-position-center object-fit-cover w-100 h-100" alt="JAMB Islamic Religious Knowledge">
                </div>
                <div class="card-body p-lg-4 d-flex flex-column p-3">
                  <p class="mb-0 text-main-secondary ">Exam Prep</p>
                  <h3 class="text-medium text-main-primary mb-4 flex-grow-1">JAMB Islamic Religious Knowledge</h3>

                  <button class="btn btn-main-2 btn-height btn-rounded px-4">
                    <div class="d-flex align-items-center">Get started</div>
                  </button>
                </div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  

  <?php include "./components/testimonials.inc.php"; ?>

  <!-- <div class="info-section pt-100 pb-100 infopart">
    <div class="container">
      <div class="row">
        <div class="col-lg-7">
          <div class="mb-5">
            <h2 class="heading-text text-white">Get Started — It’s Free & Simple
            </h2>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-lg-3 mb-lg-0 mb-4">
          <div class="position-relative number-effect h-100">
            <img src="https://globcred.org/images/1.svg" class="img-fluid number-position" alt="step 1">
            <div class="card btn-rounded border-0 card-box-hover h-100 p-3">
              <div class="card-body">
                <h3 class="text-medium text-main-primary">Browse Internship Tracks
                </h3>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 mb-lg-0 mb-4">
          <div class="position-relative number-effect h-100">
            <img src="https://globcred.org/images/2.svg" class="img-fluid number-position" alt="step 2">
            <div class="card btn-rounded border-0 card-box-hover h-100 p-3">
              <div class="card-body">
                <h3 class="text-medium text-main-primary">Sign Up & Learn
                </h3>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 mb-lg-0 mb-4">
          <div class="position-relative number-effect h-100">
            <img src="https://globcred.org/images/3.svg" class="img-fluid number-position" alt="step 3">
            <div class="card btn-rounded border-0 card-box-hover h-100 p-3">
              <div class="card-body">
                <h3 class="text-medium text-main-primary">Submit Assignment
                </h3>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-3 mb-lg-0 mb-4">
          <div class="position-relative number-effect h-100">
            <img src="https://globcred.org/images/3.svg" class="img-fluid number-position" alt="step 4">
            <div class="card btn-rounded border-0 card-box-hover h-100 p-3">
              <div class="card-body">
                <h3 class="text-medium text-main-primary">Download Dual Certificates</h3>
              </div>
            </div>
          </div>
        </div>
      </div>

      <ul class="list-unstyled mt-4 d-flex align-items-center justify-content-center flex-wrap text-white gap-2 mt-5">
        <li><i class="bi bi-check-circle"></i> No selection process.</li>
        <li><i class="bi bi-check-circle"></i> No hidden agendas.</li>
        <li><i class="bi bi-check-circle"></i> Just learn, demonstrate, and shine.
        </li>
      </ul>
    </div>
  </div> -->

</div>

<?php include "./components/footer.inc.php"; ?>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>