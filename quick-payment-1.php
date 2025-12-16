<?php include "./components/head.inc.php"; ?>
<?php include "./components/navbar.inc.php"; ?>

<div class="video-main-container full-height position-relative mt-0" style="min-height: 100vh;">
    <div class="page-banner__video-overlay-2"></div>
    <div
        class="overlay-text-slider intro-content-absolute text-white z-index-1 h-100 pt-custom-100">
        <div class="container z-index-1 position-relative">
            <div class="row">
                <div class="col-lg-7 mb-lg-0 mb-5">

                    <h1 class="money-text text-bolder mb-lg-4 mb-0 mt-lg-0 mt-5">
                        <span class="d-block">Fast, Secure Payments for Every Purpose</span>
                    </h1>
                    <div class="row">
                        <div class="col-lg-9">
                            <p class="hero-para d-lg-block d-none">
                                Quick Payments by GlobCred simplifies your transactions — whether you’re settling service fees, deposits, or tuition. Pay securely in your preferred currency and enjoy seamless support every step of the way.
                            </p>

                            <div class="row mt-5">
                                <div class="col-lg-5 col-6 mb-lg-0 mb-4">
                                    <a href="contact-us.php" class="btn btn-outline-light btn-size-2 btn-size-2-sm w-100">
                                        Contact Support
                                    </a>
                                </div>
                                <div class="col-lg-5 col-6">
                                    <a href="index.php" class="btn btn-light btn-size-2 btn-size-2-sm w-100">
                                        Go back to home
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="">
                        <ul class="list-unstyled d-flex justify-content-between mb-4 text-white">
                            <li>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge bg-light text-dark me-2">1</span>
                                    <span class="text-white">Transaction details</span>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge  bg-secondary text-dark me-2">2</span>
                                    <span class="text-white">Payment details</span>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge bg-secondary me-2">3</span>
                                    <span class="text-white">Enter amount</span>
                                </div>
                            </li>
                        </ul>

                        <div
                            class="card card-border p-lg-4 p-3 text-dark" style="background-color: #e8e8e8;">
                            <div class="card-body">
                                <h2 class="text-center mb-3">Transaction details</h2>
                                <div class="mt-4 mb-3">
                                    <input type="text" class="form-control form-control-size" placeholder="Full name" />
                                </div>

                                <div class="mt-4 mb-3">
                                    <input type="text" class="form-control form-control-size" placeholder="Your email" />
                                </div>

                                <div class="input-group overflow-hidden rounded-16 mb-3">
                                    <span class="input-group-text bg-white rounded-16-tb border-end-0 pe-0" id="basic-addon1">
                                        <div class="country-flag rounded-circle" id="phoneFlag" style="width: 30px; height: 30px;">
                                            <img src="images/inr.svg" alt="Flag" class="img-fluid w-100 h-100 object-fit-cover object-position-center" />
                                        </div>
                                    </span>
                                    <select class="form-select form-control-size border-start-0 border-end-0 ps-2 bg-white text-dark fw-bold" id="countryCodeSelect" style="max-width: 100px;">
                                        <option value="+91" data-flag="images/inr.svg">+91 (INR)</option>
                                        <option value="+234" data-flag="images/ngn.svg">+234 (NGN)</option>
                                        <option value="+233" data-flag="images/ghs.svg">+233 (GHS)</option>
                                        <option value="+27" data-flag="images/zar.svg">+27 (ZAR)</option>
                                        <option value="+254" data-flag="images/ke.svg">+254 (KES)</option>
                                        <option value="+256" data-flag="images/ug.svg">+256 (UGX)</option>
                                        <option value="+255" data-flag="images/tz.svg">+255 (TZS)</option>
                                        <option value="+250" data-flag="images/rw.svg">+250 (RWF)</option>
                                        <option value="+1" data-flag="images/us.svg">+1 (USD)</option>
                                        <option value="+237" data-flag="images/xaf.svg">+237 (XAF)</option>
                                        <option value="+221" data-flag="images/xof.svg">+221 (XOF)</option>
                                        <option value="+44" data-flag="images/gb.svg">+44 (GBP)</option>
                                        <option value="+49" data-flag="images/eur.jpg">+49 (EUR)</option>
                                        <option value="+971" data-flag="images/ae.svg">+971 (AED)</option>
                                    </select>
                                    <input type="text" class="form-control form-control-size border-start-0 ps-2" placeholder="Phone number" />
                                </div>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const codeSelect = document.getElementById('countryCodeSelect');
                                        const phoneFlagImg = document.querySelector('#phoneFlag img');

                                        codeSelect.addEventListener('change', function() {
                                            const selectedOption = this.options[this.selectedIndex];
                                            const flagPath = selectedOption.getAttribute('data-flag');
                                            if (flagPath) {
                                                phoneFlagImg.src = flagPath;
                                            }
                                        });
                                    });
                                </script>

                                <a href="quick-payment-2.php" class="btn btn-main-primary btn-size-2 w-100">Proceed</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
    <video
        class="main-video-view"
        width="100%"
        height="100%"
        autoplay
        muted
        loop
        playsinline
        poster="images/universe.png"
        style="min-height: 100vh;">
        <source src="video/universal-video.mp4" type="video/mp4" />
    </video>
</div>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>