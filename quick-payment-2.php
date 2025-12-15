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
                                    <span class="badge bg-secondary me-2">1</span>
                                    <span class="text-white">Transaction details</span>
                                </div>
                            </li>
                            <li>
                                <div class="d-flex align-items-center mb-3">
                                    <span class="badge bg-light text-dark me-2">2</span>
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
                                    <select class="form-select form-control form-control-size">
                                        <option value="" disabled selected>I am paying for</option>
                                        <option value="service">Service Fee</option>
                                        <option value="deposit">Deposit</option>
                                        <option value="tuition">Tuition Fee</option>
                                    </select>
                                </div>

                                <div class="mt-4 mb-3">
                                    <select class="form-select form-control form-control-size">
                                        <option value="" disabled selected>I am</option>
                                        <option value="student">Student</option>
                                        <option value="agent">Agent</option>
                                    </select>
                                </div>

                                <div class="mt-4 mb-3">
                                    <textarea class="form-control" placeholder="Description/Comment" style="height: 100px;"></textarea>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="quick-payment-1.php" class="btn btn-main-secondary btn-size-2">Previous</a>
                                    <a href="quick-payment-3.php" class="btn btn-main-primary btn-size-2">Proceed</a>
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