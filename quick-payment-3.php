<?php include "./components/head.inc.php"; ?>

<div class="video-main-container full-height position-relative" style="min-height: 100vh;">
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
                                    <a href="#" class="btn btn-outline-light btn-size-2 btn-size-2-sm w-100">
                                        Contact Support
                                    </a>
                                </div>
                                <div class="col-lg-5 col-6">
                                    <a href="http://www.globcred.money/" class="btn btn-light btn-size-2 btn-size-2-sm w-100">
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
                                    <span class="badge bg-secondary me-2">1</span>
                                    <span class="text-white">Transaction details</span>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge bg-secondary me-2">2</span>
                                    <span class="text-white">Payment details</span>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge bg-light text-dark me-2">3</span>
                                    <span class="text-white">Enter amount</span>
                                </div>
                            </li>
                        </ul>
                        <div
                            class="card card-border p-lg-4 p-3 text-dark" style="background-color: #e8e8e8;">
                            <div class="card-body">
                                <h2 class="text-center mb-3">Enter your amount</h2>
                                <p class="text-center">Select the currency of your choice and enter your agreed amount.</p>
                                <div class=" mt-4 mb-3">
                                    <div class="input-group overflow-hidden rounded-16">
                                        <span class="input-group-text bg-white rounded-16-tb" id="basic-addon1">
                                            <div class="country-flag">
                                                <img src="images/india-flag.png" alt="India Flag" class="img-fluid w-100 h-100 object-fit-cover object-position-center" />
                                            </div>
                                        </span>
                                        <select class="form-select form-control form-control-size border-start-0">
                                            <option value="" disabled selected>Indian rupee</option>
                                            <option value="">Pakistan</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mt-4 mb-3">
                                    <input type="number" class="form-control form-control-size" placeholder="Amount" />
                                </div>

                                <p class="text-center">Please select one of the payment gateway(s) below to make your payment
                                    If one of the payment gateways doesn't work, please try another.</p>

                                <div class="row">
                                    <div class="col-lg-4 col-6 mb-3">
                                        <div class="bg-white p-3 rounded-3 partner-size mx-auto w-auto">
                                            <img src="https://www.globcred.money/images/in-partnership.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="logo">
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-6 mb-3">
                                        <div class="bg-white p-3 rounded-3 partner-size mx-auto w-auto">
                                            <img src="https://www.globcred.money/images/in-partnership.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="logo">
                                        </div>
                                    </div>

                                    <div class="col-lg-4 col-6 mb-3">
                                        <div class="bg-white p-3 rounded-3 partner-size mx-auto w-auto">
                                            <img src="https://www.globcred.money/images/in-partnership.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="logo">
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="quick-payment-2.php" class="btn btn-main-secondary btn-size-2">Previous</a>
                                    <button class="btn btn-main-primary btn-size-2"><span class="d-lg-block d-none">Make payment</span><span class="d-lg-none d-block">Pay</span></button>
                                </div>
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