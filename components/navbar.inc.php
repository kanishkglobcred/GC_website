<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark glass-nav-2 fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img
                src="images/globcred-logo.png"
                class="img-fluid invert-1"
                style="height: 35px" />
        </a>
        <button
            class="navbar-toggler border-0 p-0"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto nav-custom mb-2 mb-lg-0 mt-lg-0 mt-4">
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>" aria-current="page" href="index.php">Home</a>
                </li>

                <li class="nav-item dropdown">
                    <a
                        class="nav-link dropdown-toggle <?= in_array($current_page, ['about-us.php', 'impact.php', 'blogs.php']) ? 'active' : '' ?>"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Company
                    </a>

                    <ul class="dropdown-menu glass-nav border-0 p-4" style="white-space: nowrap;">
                        <div class="row">
                            <div class="col-lg-12">
                                <ul class="list-unstyled nav-main-list d-flex flex-column gap-3">
                                    <li><a href="about-us.php" class="text-white text-decoration-none">About us</a></li>
                                    <li><a href="impact.php" class="text-white text-decoration-none">Impact</a></li>
                                    <li><a href="blogs.php" class="text-white text-decoration-none">Blogs</a></li>
                                </ul>
                            </div>
                        </div>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a
                        class="nav-link dropdown-toggle <?= in_array($current_page, ['lending.php', 'send-money.php']) ? 'active' : '' ?>"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Products
                    </a>

                    <ul class="dropdown-menu glass-nav border-0 p-4" style="white-space: nowrap;">
                        <div class="row">
                            <div class="col-lg-12">
                                <ul class="list-unstyled nav-main-list d-flex flex-column gap-3">
                                    <li><a href="lending.php" class="text-white text-decoration-none">GlobCred Student Finance</a></li>
                                    <li><a href="send-money.php" class="text-white text-decoration-none">GlobCred Remit</a></li>
                                </ul>
                            </div>
                        </div>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == 'partnership.php') ? 'active' : '' ?>" href="partnership.php">GlobCred for Partners</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= in_array($current_page, ['quick-payment-1.php', 'quick-payment-2.php', 'quick-payment-3.php']) ? 'active' : '' ?>" href="quick-payment-1.php">Quick Payments</a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-3 nav-custom mt-lg-0 mt-4">
                <a href="https://www.go.globcred.money/partner-registration"
                class="btn btn-warning btn-size" target="_blank" rel="noopener">
                Get Started
                </a>
                <a href="https://www.go.globcred.money/partner"
                class="btn btn-light btn-size" target="_blank" rel="noopener">
                Partner Login
                </a>
            </div>
        </div>
    </div>
</nav>