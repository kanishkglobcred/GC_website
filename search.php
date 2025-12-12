<?php include "./components/head.inc.php"; ?>

<body>

    <nav class="navbar fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand btn bg-white rounded-pill ft-sm" href="#"><i class="bi bi-chevron-left"></i> Go back to homepage</a>
        </div>
    </nav>
    <div class="global-search-view-container bg-dark-2 d-flex align-items-center flex-column justify-content-center vh-100">
        <div class="hero-search bg-image-hero" style="background-image: url(./images/S1.jpg);"></div>
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-7 mx-auto">

                    <div class="text-center mb-4">
                        <img src="images/globcred-logo.png" class="img-fluid invert-1" alt="Logo" style="height: 60px;" />
                    </div>

                    <form>
                        <input type="search" class="form-control rounded-pill form-control-size" placeholder="Search for universities, courses etc" />
                    </form>

                    <div class="mt-3">
                        <p class="text-center text-bold text-white">Top searched keywords</p>
                        <ul class="list-unstyled d-flex align-items-center justify-content-center flex-wrap gap-4">
                            <li><a href="#" class="custom-badge badge text-bg-light rounded-pill text-decoration-none">Harvard University</a></li>
                            <li><a href="#" class="custom-badge badge text-bg-light rounded-pill text-decoration-none">Harvard University</a></li>
                            <li><a href="#" class="custom-badge badge text-bg-light rounded-pill text-decoration-none">Harvard University</a></li>
                            <li><a href="#" class="custom-badge badge text-bg-light rounded-pill text-decoration-none">Harvard University</a></li>
                            <li><a href="#" class="custom-badge badge text-bg-light rounded-pill text-decoration-none">Harvard University</a></li>
                            <li><a href="#" class="custom-badge badge text-bg-light rounded-pill text-decoration-none">Harvard University</a></li>
                            <li><a href="#" class="custom-badge badge text-bg-light rounded-pill text-decoration-none">Harvard University</a></li>
                            <li><a href="#" class="custom-badge badge text-bg-light rounded-pill text-decoration-none">Harvard University</a></li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <?php include "./components/javascript.inc.php"; ?>

</body>

</html>