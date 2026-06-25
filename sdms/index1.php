<?php
session_start(); // Start the session
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Kateeleshwari Agencies - Your Business Partner</title> <!-- Updated title -->
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Stock Market, Investment, Business" name="keywords">
    <meta content="Kateeleshwari Agencies provides expert business solutions for growth and financial success."
        name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=Roboto:wght@400;500;700;900&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="lib/animate/animate.min.css" />
    <link href="lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Navbar & Hero Start -->

    <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="" class="navbar-brand p-0">
                <h1 class="text-primary">Kateeleshwari Agencies</h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="index.php" class="nav-item nav-link active">Home</a>
                    <a href="about.html" class="nav-item nav-link">About</a>
                    <a href="service.html" class="nav-item nav-link">Services</a>
                    <a href="products.php" class="nav-item nav-link">Products</a>

                    <?php if (isset($_SESSION['shop_owner_id'])): ?>

                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                <?= htmlspecialchars($_SESSION['shop_owner_name']); ?>
                                <i class="fa fa-caret-down"></i>
                            </a>
                            <div class="dropdown-menu m-0">
                                <a href="profile.php" class="dropdown-item">file</a>
                                <a href="logout.php" class="dropdown-item">Log</a>
                            </div>
                        </div>
                    <?php else: ?>

                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                                Login <i class="fa fa-caret-down"></i>
                            </a>
                            <div class="dropdown-menu m-0">
                                <a href="login.php" class="dropdown-item">Customer</a>
                                <a href="Admin/adminlogin.php" class="dropdown-item">Admin</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </div>


    <!-- Carousel Start -->
    <div class="header-carousel owl-carousel">
        <div class="header-carousel-item">
            <img src="img/carousel-1.jpg" class="img-fluid w-100" alt="Image">
            <div class="carousel-caption">
                <div class="container">
                    <div class="row gy-0 gx-5">
                        <div class="col-lg-0 col-xl-5"></div>
                        <div class="col-xl-7 animated fadeInLeft">
                            <div class="text-sm-center text-md-end">
                                <h4 class="text-primary text-uppercase fw-bold mb-4">Welcome to Kateeleshwari
                                    Agencies</h4>
                                <h1 class="display-4 text-uppercase text-white mb-4">Your Trusted Supplier</h1>
                                <p class="mb-5 fs-5">
                                    Welcome to Kateeleshwari Agencies, the leading supplier of food, chemical, and
                                    custom products.
                                    We pride ourselves on providing high-quality products to our customers.
                                </p>
                                <div class="d-flex justify-content-center justify-content-md-end flex-shrink-0 mb-4">
                                    <a class="btn btn-light rounded-pill py-3 px-4 px-md-5 me-2" href="#"><i
                                            class="fas fa-play-circle me-2"></i> Learn More</a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-carousel-item">
            <img src="img/carousel-2.jpg" class="img-fluid w-100" alt="Image">
            <div class="carousel-caption">
                <div class="container">
                    <div class="row g-5">
                        <div class="col-12 animated fadeInUp">
                            <div class="text-center">
                                <h4 class="text-primary text-uppercase fw-bold mb-4">Kateeleshwari Agencies</h4>
                                <h1 class="display-4 text-uppercase text-white mb-4">Providing Quality Products</h1>
                                <p class="mb-5 fs-5">
                                    We specialize in food products, custom products, and chemical products. Serving
                                    you with care and commitment.
                                </p>
                                <div class="d-flex justify-content-center flex-shrink-0 mb-4">
                                    <a class="btn btn-light rounded-pill py-3 px-4 px-md-5 me-2" href="#"><i
                                            class="fas fa-play-circle me-2"></i> Learn More</a>
                                </div>
                                <div class="d-flex align-items-center justify-content-center">
                                    <h2 class="text-white me-2">Follow Us:</h2>
                                    <div class="d-flex justify-content-end ms-2">
                                        <a class="btn btn-md-square btn-light rounded-circle me-2" href=""><i
                                                class="fab fa-facebook-f"></i></a>
                                        <a class="btn btn-md-square btn-light rounded-circle mx-2" href=""><i
                                                class="fab fa-twitter"></i></a>
                                        <a class="btn btn-md-square btn-light rounded-circle mx-2" href=""><i
                                                class="fab fa-instagram"></i></a>
                                        <a class="btn btn-md-square btn-light rounded-circle ms-2" href=""><i
                                                class="fab fa-linkedin-in"></i></a>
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

    <!-- Carousel End -->
    </div>
    <!-- Navbar & Hero End -->


    <!-- About Start -->
    <div class="container-fluid about py-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-xl-7 wow fadeInLeft" data-wow-delay="0.2s">
                    <div>
                        <h4 class="text-primary">About Us</h4>
                        <h1 class="display-5 mb-4">Welcome to Kateeleshwari Agencies</h1>
                        <p class="mb-4">
                            Kateeleshwari Agencies, led by **Mohan Kumar**, is a trusted supplier of high-quality food
                            products, custom products, and chemicals. We have been in business for years, providing
                            excellent service and products to meet the diverse needs of our customers.
                        </p>
                        <div class="row g-4">
                            <div class="col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex">
                                    <div><i class="fas fa-lightbulb fa-3x text-primary"></i></div>
                                    <div class="ms-4">
                                        <h4>Business Consulting</h4>
                                        <p>We offer expert consulting to help businesses source quality products and
                                            improve their operations.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-6 col-xl-6">
                                <div class="d-flex">
                                    <div><i class="bi bi-bookmark-heart-fill fa-3x text-primary"></i></div>
                                    <div class="ms-4">
                                        <h4>Years of Expertise</h4>
                                        <p>With over a decade of experience in the industry, we provide unparalleled
                                            service and expertise.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <a href="contact.html" class="btn btn-primary rounded-pill py-3 px-5 flex-shrink-0">Get
                                    in Touch</a>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex">
                                    <i class="fas fa-phone-alt fa-2x text-primary me-4"></i>
                                    <div>
                                        <h4>Call Us</h4>
                                        <p class="mb-0 fs-5" style="letter-spacing: 1px;">
                                            +9611287375, +9986776740, +9844022365
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 wow fadeInRight" data-wow-delay="0.2s">
                    <div class="bg-primary rounded position-relative overflow-hidden">
                        <img src="img/about-2.png" class="img-fluid rounded w-100" alt="About Us Image">
                        <div class="rounded-bottom">
                            <img src="img/about-5.jpg" class="img-fluid rounded-bottom w-100" alt="Image 4">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- About End -->

    <!-- Services Start -->
    <div class="container-fluid service pb-5">
        <div class="container pb-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                <h4 class="text-primary">Our Services</h4>
                <h1 class="display-5 mb-4">We Provide the Best Products and Solutions</h1>
                <p class="mb-0">
                    At **Kateeleshwari Agencies**, we specialize in offering high-quality food products, custom
                    products, and chemicals tailored to meet the needs of our diverse clientele. Our expertise ensures
                    that we deliver the best solutions to optimize your business.
                </p>
            </div>
            <div class="row g-4">
                <!-- Service 1: Food Products -->
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="service-item d-flex flex-column">
                        <div class="service-img">
                            <img src="img/service-1.jpg" class="img-fluid rounded-top w-100" alt="Food Products">
                        </div>
                        <div class="rounded-bottom p-4 mt-auto">
                            <a href="#" class="h4 d-inline-block mb-4">Food Products</a>
                            <p class="mb-4">We offer a wide range of high-quality food products sourced from trusted
                                suppliers. Our selection caters to various industries and individual needs.</p>
                            <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- Service 2: Custom Products -->
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="service-item d-flex flex-column">
                        <div class="service-img">
                            <img src="img/service-2.jpg" class="img-fluid rounded-top w-100" alt="Custom Products">
                        </div>
                        <div class="rounded-bottom p-4 mt-auto">
                            <a href="#" class="h4 d-inline-block mb-4">Custom Products</a>
                            <p class="mb-4">We provide customized solutions to meet the unique demands of businesses and
                                consumers. Whether it's for packaging, branding, or product development, we have the
                                expertise to assist.</p>
                            <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- Service 3: Chemical Products -->
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="service-item d-flex flex-column">
                        <div class="service-img">
                            <img src="img/service-3.jpg" class="img-fluid rounded-top w-100" alt="Chemical Products">
                        </div>
                        <div class="rounded-bottom p-4 mt-auto">
                            <a href="#" class="h4 d-inline-block mb-4">Chemical Products</a>
                            <p class="mb-4">Our company offers a comprehensive range of chemicals for various
                                industries, including agriculture, manufacturing, and healthcare. We ensure the highest
                                safety standards in all our products.</p>
                            <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Learn More</a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
    <!-- Services End -->


    <!-- Features Start -->
    <div class="container-fluid feature pb-5">
        <div class="container pb-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                <h4 class="text-primary">Our Features</h4>
                <h1 class="display-5 mb-4">Delivering Innovative Solutions with Quality and Reliability</h1>
                <p class="mb-0">
                    At **Kateeleshwari Agencies**, we focus on providing solutions that drive business success through
                    quality food products, custom solutions, and advanced chemical products. Our features are designed
                    to make a significant impact on your business and improve efficiency across various industries.
                </p>
            </div>
            <div class="row g-4">
                <!-- Feature 1: Quality Assurance -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                    <div class="feature-item p-4">
                        <div class="feature-icon p-4 mb-4">
                            <i class="fas fa-check-circle fa-4x text-primary"></i>
                        </div>
                        <h4>Quality Assurance</h4>
                        <p class="mb-4">We ensure the highest standards of quality in all our products, from food to
                            custom solutions and chemicals, guaranteeing consistency and excellence in every batch.</p>
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Learn More</a>
                    </div>
                </div>

                <!-- Feature 2: Custom Product Development -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
                    <div class="feature-item p-4">
                        <div class="feature-icon p-4 mb-4">
                            <i class="fas fa-cogs fa-4x text-primary"></i>
                        </div>
                        <h4>Custom Product Development</h4>
                        <p class="mb-4">We specialize in creating tailor-made products for your business needs, ensuring
                            that every product meets your specific requirements and helps you achieve your business
                            goals.</p>
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Learn More</a>
                    </div>
                </div>

                <!-- Feature 3: Sustainable Solutions -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.6s">
                    <div class="feature-item p-4">
                        <div class="feature-icon p-4 mb-4">
                            <i class="fas fa-leaf fa-4x text-primary"></i>
                        </div>
                        <h4>Sustainable Solutions</h4>
                        <p class="mb-4">We prioritize sustainability in our operations, from eco-friendly packaging to
                            sourcing materials responsibly. Our goal is to minimize environmental impact while
                            maintaining high product standards.</p>
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Learn More</a>
                    </div>
                </div>

                <!-- Feature 4: Efficient Supply Chain -->
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                    <div class="feature-item p-4">
                        <div class="feature-icon p-4 mb-4">
                            <i class="fas fa-truck fa-4x text-primary"></i>
                        </div>
                        <h4>Efficient Supply Chain</h4>
                        <p class="mb-4">Our strong and reliable supply chain ensures timely delivery and seamless
                            logistics, keeping your business running smoothly and on schedule, no matter where you are.
                        </p>
                        <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features End -->


    <!-- Copyright Start -->
    <div class="container-fluid copyright py-4">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center text-md-start mb-md-0">
                    <span class="text-body"><a href="#" class="border-bottom text-white"><i
                                class="fas fa-copyright text-light me-2"></i>Kateeleshwari Agencies</a>, All rights
                        reserved.</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Copyright End -->



    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/lightbox/js/lightbox.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>


    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>