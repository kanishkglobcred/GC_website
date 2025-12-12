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

  <section class="info-section pt-100 pb-100 bg-dark-2 position-relative">
    <div class="effect-radial"></div>
    <div class="container position-relative">
      <div class="row align-items-center">

        <div class="col-lg-7 mx-auto mb-lg-0 mb-4">
          <div class="mb-4 pt-100">
            <h1 class="big-text-4 text-center text-white">Frequently asked questions</h1>
          </div>
        </div>

      </div>
    </div>
  </section>

  <div class="info-section pt-100 pb-100 position-relative infopart">
    <div class="container otherLoan">
      <div class="row">
        <div class="col-lg-4 order-lg-1 order-2">
          <div class="contact-address card card-border glass-card-3 position-relative p-lg-4 p-3 rotate-1 add-image">
            <ul class="ul contact-address-list d-flex flex-column gap-4 list-unstyled">
              <li class="single-address-item d-flex align-items-start">
                <span class="icon-wrap color-01 flex-shrink-0 me-2">
                  <i class="bi bi-phone text-white ft-big-2" aria-hidden="true"></i>
                </span>
                <span class="text">
                  <b>Phone No.</b><br>
                  +91 93406 74578
                </span>
              </li>
              <li class="single-address-item d-flex align-items-start">
                <span class="icon-wrap color-01 flex-shrink-0 me-2">
                  <i class="bi bi-envelope-at text-white ft-big-2" aria-hidden="true"></i>
                </span>
                <span class="text">
                  <b>Email</b><br>
                  product@globcred.org
                </span>
              </li>
              <li class="single-address-item d-flex align-items-start">
                <span class="icon-wrap color-01 flex-shrink-0 me-2">
                  <i class="bi bi-pin-map text-white ft-big-2" aria-hidden="true"></i>
                </span>
                <span class="text">
                  <b>Mumbai Office</b><br>
                  A-301, Kailash Business Park Hiranandani Road, Vikhroli West, Mumbai - 400079
                </span>
              </li>

              <li class="single-address-item d-flex align-items-start">
                <span class="icon-wrap color-01 flex-shrink-0 me-2">
                  <i class="bi bi-pin-map text-white ft-big-2" aria-hidden="true"></i>
                </span>
                <span class="text">
                  <b>UAE Office</b><br>
                  GlobCred. PROPERTY NO. W202, AL SAAHA CWING, Burj Khalifa Compound, Downtown Dubai, United Arab Emirates
                </span>
              </li>


            </ul>
          </div>
        </div>
        <div class="col-lg-8 order-lg-2 order-1 mb-lg-0 mb-5">
          <div class="accordion accordionFAQ-2" id="globcredFAQAccordion">
            <!-- FAQ 1 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading1">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1" aria-expanded="true" aria-controls="faqCollapse1">
                  1. How can international students finance their study abroad education?
                </button>
              </h2>
              <div id="faqCollapse1" class="accordion-collapse collapse show" aria-labelledby="faqHeading1" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  International students can finance their study abroad education through various avenues, including international student loans, scholarships, grants, and personal savings. GlobCred specializes in connecting students with AI-powered loans from over 60+ lenders, offering a fast and hassle-free application process for global education.
                </div>
              </div>
            </div>

            <!-- FAQ 2 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading2">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2" aria-expanded="false" aria-controls="faqCollapse2">
                  2. What are the eligibility criteria for obtaining a study abroad loan?
                </button>
              </h2>
              <div id="faqCollapse2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  Eligibility criteria for a study abroad loan typically include academic merit, chosen course and university, co-applicant details, and financial history. GlobCred's platform helps assess your profile and matches you with lenders whose criteria you meet, simplifying the loan discovery process.
                </div>
              </div>
            </div>

            <!-- FAQ 3 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading3">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3" aria-expanded="false" aria-controls="faqCollapse3">
                  3. Can I get an education loan without collateral for studying abroad?
                </button>
              </h2>
              <div id="faqCollapse3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  Yes, many lenders offer education loans without collateral for studying abroad, especially for strong academic profiles or specific courses. GlobCred's extensive network includes various lenders, increasing your chances of finding an unsecured study abroad loan that suits your needs.
                </div>
              </div>
            </div>

            <!-- FAQ 4 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading4">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4" aria-expanded="false" aria-controls="faqCollapse4">
                  4. How does GlobCred's AI-powered loan platform benefit students?
                </button>
              </h2>
              <div id="faqCollapse4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  GlobCred's AI-powered loan platform streamlines the application process by instantly matching you with suitable lenders from a pool of over 61 partners. This technology ensures faster approvals, personalized loan offers, and a more efficient experience for students seeking global education finance.
                </div>
              </div>
            </div>

            <!-- FAQ 5 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading5">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse5" aria-expanded="false" aria-controls="faqCollapse5">
                  5. What is GlobCred Remit, and how does it help with international payments?
                </button>
              </h2>
              <div id="faqCollapse5" class="accordion-collapse collapse" aria-labelledby="faqHeading5" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  GlobCred Remit is a seamless international payment solution designed for students and professionals. It allows you to send money abroad for international tuition fees and living expenses at the lowest possible cost, offering a convenient way to manage your finances while studying or working overseas.
                </div>
              </div>
            </div>

            <!-- FAQ 6 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading6">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse6" aria-expanded="false" aria-controls="faqCollapse6">
                  6. What are the typical repayment terms for international student loans?
                </button>
              </h2>
              <div id="faqCollapse6" class="accordion-collapse collapse" aria-labelledby="faqHeading6" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  Repayment terms for international student loans vary by lender but often include a moratorium period where payments are deferred until after graduation or a grace period after completing your studies. GlobCred helps you understand and compare these terms from various lenders to find a flexible repayment plan.
                </div>
              </div>
            </div>

            <!-- FAQ 7 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading7">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse7" aria-expanded="false" aria-controls="faqCollapse7">
                  7. Are there any hidden charges when applying for an education loan through GlobCred?
                </button>
              </h2>
              <div id="faqCollapse7" class="accordion-collapse collapse" aria-labelledby="faqHeading7" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  GlobCred is committed to transparency. While specific lender fees (like processing fees or forex conversion charges) may apply, GlobCred aims to provide clear information upfront, helping you avoid unexpected costs and ensuring a transparent student loan application experience.
                </div>
              </div>
            </div>

            <!-- FAQ 8 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading8">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse8" aria-expanded="false" aria-controls="faqCollapse8">
                  8. How long does it take to get a study abroad loan approved via GlobCred?
                </button>
              </h2>
              <div id="faqCollapse8" class="accordion-collapse collapse" aria-labelledby="faqHeading8" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  One of the key benefits of GlobCred's AI-powered loan process is speed. Approvals can be significantly faster than traditional methods, with some applications moving quickly due to efficient loan application aggregation and direct lender matchmaking.
                </div>
              </div>
            </div>

            <!-- FAQ 9 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading9">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse9" aria-expanded="false" aria-controls="faqCollapse9">
                  9. Does GlobCred offer financial solutions for professionals seeking to work abroad?
                </button>
              </h2>
              <div id="faqCollapse9" class="accordion-collapse collapse" aria-labelledby="faqHeading9" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  Yes, GlobCred provides comprehensive financial solutions not just for students but also for professionals looking to work abroad. Our platform offers loans for global movement and seamless remittance services to support your career journey in international destinations.
                </div>
              </div>
            </div>

            <!-- FAQ 10 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading10">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse10" aria-expanded="false" aria-controls="faqCollapse10">
                  10. How can I send tuition fees directly to my university abroad using GlobCred?
                </button>
              </h2>
              <div id="faqCollapse10" class="accordion-collapse collapse" aria-labelledby="faqHeading10" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  You can send tuition fees directly to your university abroad using GlobCred Remit. Our platform facilitates international wire transfers for tuition, ensuring your payments reach your educational institution securely and efficiently, often at competitive exchange rates.
                </div>
              </div>
            </div>

            <!-- FAQ 11 to 21 (continued in next message) -->

            <!-- FAQ 11 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading11">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse11" aria-expanded="false" aria-controls="faqCollapse11">
                  11. What is Aveka AI, and how does it assist in career and education planning?
                </button>
              </h2>
              <div id="faqCollapse11" class="accordion-collapse collapse" aria-labelledby="faqHeading11" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  Aveka AI is GlobCred's AI-powered counseling service that provides personalized guidance for your education and career path. It combines artificial intelligence with human expertise to help you make informed decisions about your international study or work aspirations.
                </div>
              </div>
            </div>

            <!-- FAQ 12 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading12">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse12" aria-expanded="false" aria-controls="faqCollapse12">
                  12. Can I compare different loan offers on GlobCred's platform?
                </button>
              </h2>
              <div id="faqCollapse12" class="accordion-collapse collapse" aria-labelledby="faqHeading12" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  Yes, GlobCred's platform is designed for loan discovery and comparison. It aggregates offers from over 60+ global lenders, allowing you to easily compare interest rates, repayment terms, and other features to choose the best study abroad loan for your financial situation.
                </div>
              </div>
            </div>

            <!-- FAQ 13 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading13">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse13" aria-expanded="false" aria-controls="faqCollapse13">
                  13. In which countries does GlobCred operate its financial services?
                </button>
              </h2>
              <div id="faqCollapse13" class="accordion-collapse collapse" aria-labelledby="faqHeading13" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  GlobCred operates its financial solutions, including international loans and remittance services, in over 25 countries. This broad operational reach ensures that a wide range of students and professionals can access our services for their global aspirations.
                </div>
              </div>
            </div>

            <!-- FAQ 14 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading14">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse14" aria-expanded="false" aria-controls="faqCollapse14">
                  14. What types of expenses can an international education loan cover?
                </button>
              </h2>
              <div id="faqCollapse14" class="accordion-collapse collapse" aria-labelledby="faqHeading14" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  An international education loan can typically cover a wide range of expenses, including tuition fees, accommodation, living costs, travel, health insurance, and study materials. GlobCred helps you find loans that provide comprehensive coverage for your study abroad journey.
                </div>
              </div>
            </div>

            <!-- FAQ 15 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading15">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse15" aria-expanded="false" aria-controls="faqCollapse15">
                  15. How secure are international money transfers through GlobCred Remit?
                </button>
              </h2>
              <div id="faqCollapse15" class="accordion-collapse collapse" aria-labelledby="faqHeading15" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  International money transfers through GlobCred Remit are highly secure. We partner with trusted financial institutions and utilize robust security protocols to ensure your funds are transferred safely and reliably for education and living expenses abroad.
                </div>
              </div>
            </div>

            <!-- FAQ 16 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading16">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse16" aria-expanded="false" aria-controls="faqCollapse16">
                  16. What is the typical timeframe for funds disbursement after loan approval with GlobCred?
                </button>
              </h2>
              <div id="faqCollapse16" class="accordion-collapse collapse" aria-labelledby="faqHeading16" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  Once your loan is approved through GlobCred's streamlined process, the fund disbursement timeframe for study abroad loans is typically fast. Our efficient API-driven platform ensures quick coordination with lenders to get your funds to you or your institution as promptly as possible.
                </div>
              </div>
            </div>

            <!-- FAQ 17 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading17">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse17" aria-expanded="false" aria-controls="faqCollapse17">
                  17. Can GlobCred assist with financing for specific programs or short-term courses abroad?
                </button>
              </h2>
              <div id="faqCollapse17" class="accordion-collapse collapse" aria-labelledby="faqHeading17" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  Yes, GlobCred's lending partners offer flexibility for various educational pursuits, including full degree programs, short-term courses, and vocational training abroad. Our platform helps you explore study abroad loans for specific programs and ensures comprehensive coverage.
                </div>
              </div>
            </div>

            <!-- FAQ 18 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading18">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse18" aria-expanded="false" aria-controls="faqCollapse18">
                  18. What support does GlobCred offer beyond just loan matching, such as for visa financial requirements?
                </button>
              </h2>
              <div id="faqCollapse18" class="accordion-collapse collapse" aria-labelledby="faqHeading18" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  Beyond loan discovery and application aggregation, GlobCred offers support through Aveka AI for holistic planning, which can indirectly assist with understanding student visa financial requirements. While we focus on finance, our goal is to empower your entire global journey.
                </div>
              </div>
            </div>

            <!-- FAQ 19 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading19">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse19" aria-expanded="false" aria-controls="faqCollapse19">
                  19. How does GlobCred ensure the security of personal and financial data during the loan application process?
                </button>
              </h2>
              <div id="faqCollapse19" class="accordion-collapse collapse" aria-labelledby="faqHeading19" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  GlobCred prioritizes the security of your personal and financial data. Our secure online loan application platform uses robust encryption and adheres to stringent data protection protocols to safeguard your information throughout the entire process.
                </div>
              </div>
            </div>

            <!-- FAQ 20 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading20">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse20" aria-expanded="false" aria-controls="faqCollapse20">
                  20. What is the benefit of using GlobCred for loan application aggregation instead of applying to banks individually?
                </button>
              </h2>
              <div id="faqCollapse20" class="accordion-collapse collapse" aria-labelledby="faqHeading20" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  Using GlobCred for loan application aggregation saves you significant time and effort. Instead of applying to multiple banks individually, our platform allows you to submit one application and receive offers from over 61 lenders, streamlining your global education finance journey and helping you compare terms efficiently.
                </div>
              </div>
            </div>

            <!-- FAQ 21 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="faqHeading21">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse21" aria-expanded="false" aria-controls="faqCollapse21">
                  21. What is Full Moratorium in repayment method?
                </button>
              </h2>
              <div id="faqCollapse21" class="accordion-collapse collapse" aria-labelledby="faqHeading21" data-bs-parent="#globcredFAQAccordion">
                <div class="accordion-body">
                  With this option, you do not have to make any payments during the course duration and a grace period of 6 months to 1 year after you complete your studies.
                </div>
              </div>
            </div>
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