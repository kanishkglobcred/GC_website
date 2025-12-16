<?php include "./components/head.inc.php"; ?>
<?php include "./components/navbar.inc.php"; ?>
<div class="video-main-container full-height position-relative mt-0" style="min-height: 100vh; padding-bottom: 1000px;">
    <div class="page-banner__video-overlay-2"></div>
    <style>
        @media (min-width: 992px) {
            .custom-desktop-align {
                align-items: flex-start !important;
                padding-top: 160px !important;
            }
        }
    </style>
    <div
        class="overlay-text-slider intro-content-absolute text-white z-index-1 h-100 pt-custom-100 custom-desktop-align">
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
                                        <span class="input-group-text bg-white rounded-16-tb" id="basic-addon1" style="height: 60px;">
                                            <div class="country-flag rounded-circle" id="currencyFlag">
                                                <img src="images/india-flag.png" alt="Flag" class="img-fluid w-100 h-100 object-fit-cover object-position-center" />
                                            </div>
                                        </span>
                                        <select class="form-select form-control form-control-size border-start-0" id="currencySelect" style="height: 60px; font-size: 18px;">
                                            <option value="" disabled selected>--Select Currency--</option>
                                            <option value="NGN">NGN</option>
                                            <option value="GHS">GHS</option>
                                            <option value="ZAR">ZAR</option>
                                            <option value="KES">KES</option>
                                            <option value="UGX">UGX</option>
                                            <option value="TZS">TZS</option>
                                            <option value="RWF">RWF</option>
                                            <option value="USD">USD</option>
                                            <option value="XAF">XAF</option>
                                            <option value="XOF">XOF</option>
                                            <option value="GBP">GBP</option>
                                            <option value="EUR">EUR</option>
                                            <option value="INR">INR</option>
                                            <option value="AED">AED</option>
                                        </select>
                                    </div>
                                </div>
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const currencySelect = document.getElementById('currencySelect');
                                        const flagImage = document.querySelector('#currencyFlag img');

                                        const currencyFlags = {
                                            'NGN': 'images/ngn.svg', 
                                            'GHS': 'images/ghs.svg',
                                            'ZAR': 'images/zar.svg',
                                            'KES': 'images/ke.svg',
                                            'UGX': 'images/ug.svg',
                                            'TZS': 'images/tz.svg',
                                            'RWF': 'images/rw.svg',
                                            'USD': 'images/us.svg',
                                            'XAF': 'images/xaf.svg',
                                            'XOF': 'images/xof.svg',
                                            'GBP': 'images/gb.svg',
                                            'EUR': 'images/eur.jpg',
                                            'INR': 'images/inr.svg',
                                            'AED': 'images/ae.svg'
                                        };

                                        currencySelect.addEventListener('change', function() {
                                            const selectedCurrency = this.value;
                                            if (currencyFlags[selectedCurrency]) {
                                                flagImage.src = currencyFlags[selectedCurrency];
                                                flagImage.alt = selectedCurrency + ' Flag';
                                            } else {
                                                // Default or keep previous? defaulting to globe
                                                flagImage.src = 'images/globe-earth.png';
                                            }
                                        });
                                    });
                                </script>

                                <div class="mt-4 mb-3">
                                    <input type="number" class="form-control form-control-size" placeholder="Amount" />
                                </div>

                                <p class="text-center">Please select one of the payment gateway(s) below to make your payment
                                    If one of the payment gateways doesn't work, please try another.</p>

                                <div class="row justify-content-center">
                                    <div class="col-lg-4 col-4 mb-3">
                                        <div class="d-flex justify-content-center h-100">
                                            <a href="#" class="btn bg-white p-3 rounded-3 partner-size w-100 d-flex align-items-center justify-content-center border-0">
                                                <img src="images/stripe.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="Stripe">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-4 mb-3">
                                        <div class="d-flex justify-content-center h-100">
                                            <a href="#" class="btn bg-white p-3 rounded-3 partner-size w-100 d-flex align-items-center justify-content-center border-0">
                                                <img src="images/flutterwave.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="Flutterwave">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-4 mb-3">
                                        <div class="d-flex justify-content-center h-100">
                                            <a href="#" class="btn bg-white p-3 rounded-3 partner-size w-100 d-flex align-items-center justify-content-center border-0">
                                                <img src="images/startbutton.png" class="img-fluid object-fit-contain object-position-center w-100 h-100" alt="Start Button">
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="row justify-content-center">
                                    <div class="col-lg-6 col-6 mb-3">
                                        <div class="d-flex justify-content-center h-100 align-items-center">
                                            <img src="images/credit-card.png" class="img-fluid" alt="Credit Card" style="max-height: 100px; padding-top: 20px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-center align-items-center">
                                    <div class="d-flex justify-content-center">
                                        <a href="quick-payment-2.php" class="btn btn-main-secondary btn-size-2">Previous</a>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
<?php include "./components/javascript.inc.php"; ?>

</body>

</html>