<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>
<?php
include("conn.php"); // Make sure the database is connected
$blogs = $conn->query("SELECT id, title, content, image FROM blogs WHERE status='published' ORDER BY created_at DESC");
?>
<style>
    #blogScroller {
        scroll-snap-type: x mandatory;
    }
    .blog-item {
        scroll-snap-align: start;
        user-select: none;
    }
    /* Optional hide scrollbar */
    #blogScroller::-webkit-scrollbar {
        display: none;
    }
    #blogScroller {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
<style>
    #testimonialScroller {
        scroll-snap-type: x mandatory;
    }

    .testimonial-item {
        scroll-snap-align: start;
        user-select: none;
    }
    #testimonialScroller::-webkit-scrollbar {
        display: none;
    }
    #testimonialScroller {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .testimonial {
  position: relative;
  z-index: 1;
}
.testimonial::before {
  content: "";
  position: absolute;
  inset: 0;
  background: rgba(205, 181, 62, 0.5); /* semi-transparent dark overlay */
  z-index: -1;
}

</style>
<!-- Your page content starts here -->
<div class="header-carousel owl-carousel">
    <div class="header-carousel-item">
        <img src="img/BBner.jpg" class="img-fluid w-100" alt="Image">
        <div class="carousel-caption">
            <div class="container">
                <div class="row gy-0 gx-5">
                    <div class="col-lg-0 col-xl-5"></div>
                    <div class="col-xl-7 animated fadeInLeft">
                        <div class="text-sm-center text-md-end">
                           <!-- <h4 class="text-primary text-uppercase fw-bold mb-4">Welcome to RetailPulse</h4>
                                <h1 class="display-4 text-uppercase text-white mb-4">Your Retail Growth Partner</h1>
                                <p class="mb-5 fs-5">
                                    At RetailPulse, we empower businesses with smart retail solutions—from inventory and order management 
                                    to streamlined supply and analytics. We're committed to helping you scale efficiently and effectively.
                                </p> -->
                                <div class="d-flex justify-content-center justify-content-md-end flex-shrink-0 mb-4">
                                    <!-- <a class="btn btn-light rounded-pill py-3 px-4 px-md-5 me-2" href="about.php"><i
                                        class="fas fa-play-circle me-2"></i> Learn More</a> -->
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="header-carousel-item">
        <img src="img/stay.jpg" class="img-fluid w-100" alt="Image">
        <div class="carousel-caption">
            <div class="container">
                <div class="row g-5">
                    <div class="col-12 animated fadeInUp">
                        <div class="text-center">
                            <!-- <h4 class="text-primary text-uppercase fw-bold mb-4">RetailPulse</h4>
                                <h1 class="display-4 text-uppercase text-white mb-4">Smart Retail, Simplified</h1>
                                <p class="mb-5 fs-5">
                                    From inventory and supply tracking to data-driven insights, RetailPulse delivers modern solutions to help your retail business thrive.
                                </p>

                            <div class="d-flex justify-content-center flex-shrink-0 mb-4">
                                <a class="btn btn-light rounded-pill py-3 px-4 px-md-5 me-2" href="about.php"><i
                                        class="fas fa-play-circle me-2"></i> Learn More</a>
                            </div> -->
                            
                            </div>
                        </div>
                    </div><br><br><br><br>
                    <div class="d-flex align-items-center justify-content-center">
                                <h2 class="text-white me-2">Follow Us:</h2>
                                <div class="d-flex justify-content-end ms-2">
                                    <a class="btn btn-md-square btn-light rounded-circle me-2" href="https://www.facebook.com/"><i
                                            class="fab fa-facebook-f"></i></a>
                                    <a class="btn btn-md-square btn-light rounded-circle mx-2" href="https://www.instagram.com/_retail_pulse_/"><i
                                            class="fab fa-twitter"></i></a>
                                    <a class="btn btn-md-square btn-light rounded-circle mx-2" href="https://www.instagram.com/p/DO3duAjE9aP/?utm_source=ig_web_copy_link"><i
                                            class="fab fa-instagram"></i></a>
                                    <a class="btn btn-md-square btn-light rounded-circle ms-2" href="https://www.linkedin.com/feed/"><i
                                            class="fab fa-linkedin-in"></i></a>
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
                    <h1 class="display-5 mb-4">Welcome to RetailPulse</h1>
                    <p class="mb-4">
                        RetailPulse, led by **KAUSHIK**, is a trusted supplier of high-quality food
                        products, custom products, and chemicals. This is network centric B2B platform aimed to bring traders, wholesalers, retailers and manufacturers across India on to a single platform.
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
                            <a href="contact.php" class="btn btn-primary rounded-pill py-3 px-5 flex-shrink-0">Get in Touch</a>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex">
                                <i class="fas fa-phone-alt fa-2x text-primary me-4"></i>
                                <div>
                                    <h4>Contact Details</h4>
                  <p class="mb-0">Phone: 8150947767
                  </p>
                  <p class="mb-0">RetailPulse <br>
                                      Thannirbhavi Main Road <br>
                                      Panamburu Post,
                                      Mangalore 575010,
                                       Karnataka, India <br>
                                      Email: RetailPulse23@gmail.com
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
<!-- Blog Start -->
<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h4 class="text-primary">Latest Updates</h4>
            <h2 class="display-6">From Our Blog</h2>
        </div>
        <div class="position-relative">
            <button id="blogPrev" class="btn btn-primary position-absolute top-50 start-0 translate-middle-y z-2" style="z-index:10;">&#8249;</button>
            <button id="blogNext" class="btn btn-primary position-absolute top-50 end-0 translate-middle-y z-2" style="z-index:10;">&#8250;</button>
            <div id="blogScroller" class="d-flex overflow-hidden" style="scroll-behavior: smooth;">
                <?php
                // Fetch all blogs into array first
                $blogsArr = [];
                $blogs = $conn->query("SELECT id, title, content, image FROM blogs WHERE status='published' ORDER BY created_at DESC");
                while ($row = $blogs->fetch_assoc()) {
                    $blogsArr[] = $row;
                }
                // Render blog card helper
                function renderBlogCard($blog) {
                    $img = $blog['image'] ? '<img src="uploads/blogs/' . htmlspecialchars($blog['image']) . '" class="card-img-top" style="height: 200px; object-fit: cover;">' : '';
                    $title = htmlspecialchars($blog['title']);
                    $excerpt = substr(strip_tags($blog['content']), 0, 120) . '...';
                    $link = 'blog.php?id=' . (int)$blog['id'];
                    return '
                        <div class="blog-item card shadow-sm mx-2 flex-shrink-0" style="width: 32%;">
                            ' . $img . '
                            <div class="card-body">
                                <h5 class="card-title">' . $title . '</h5>
                                <p class="card-text">' . $excerpt . '</p>
                                <a href="' . $link . '" class="btn btn-sm btn-outline-primary">Read More</a>
                            </div>
                        </div>';
                }
                // Output original blogs
                foreach ($blogsArr as $blog) {
                    echo renderBlogCard($blog);
                }
                // Clone first 3 blogs for infinite effect
                for ($i = 0; $i < 3 && $i < count($blogsArr); $i++) {
                    echo renderBlogCard($blogsArr[$i]);
                }
                // Clone last 3 blogs for infinite effect (prepend)
                for ($i = count($blogsArr) - 3; $i < count($blogsArr); $i++) {
                    if ($i >= 0) {
                        echo renderBlogCard($blogsArr[$i]);
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>
<!-- Blog End -->
<!-- Features Start -->
<div class="container-fluid feature pb-5">
    <div class="container pb-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">Our Features</h4>
            <h1 class="display-5 mb-4">Delivering Innovative Solutions with Quality and Reliability</h1>
            <p class="mb-0">
                At **RetailPulse**, we focus on providing solutions that drive business success through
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
    <!-- Features End -->
</div>
<!-- Testimonials Start -->
<div class="container-fluid testimonial py-5 bg-light">
    <div class="container py-5" >
        <!-- style="background: url('img/5-Star.png') no-repeat center center/cover;" -->
        <div class="text-center mb-4">
            <h4 class="text-primary">Testimonials</h4>
            <h1 class="display-5">What Our Customers Say</h1>
        </div>
        <div class="position-relative">
            <button id="testiPrev" class="btn btn-primary position-absolute top-50 start-0 translate-middle-y z-2" style="z-index:10;">&#8249;</button>
            <button id="testiNext" class="btn btn-primary position-absolute top-50 end-0 translate-middle-y z-2" style="z-index:10;">&#8250;</button>
            <div id="testimonialScroller" class="d-flex overflow-hidden" style="scroll-behavior: smooth;">
                <?php
                // Fetch all testimonials into an array first
                $testimonialsArr = [];
                $query = "SELECT name, message, rating, created_at FROM testimonials ORDER BY created_at DESC";
                $result = $conn->query($query);
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $testimonialsArr[] = $row;
                    }
                }
                // Helper function to render a testimonial card
                function renderTestimonialCard($row) {
                    return '
                        <div class="testimonial-item bg-white p-4 rounded shadow-sm mx-2 flex-shrink-0" style="width: 32%;">
                            <h5 class="mb-1 text-primary">' . htmlspecialchars($row["name"]) . '</h5>
                            <small class="text-muted">' . date("F j, Y", strtotime($row["created_at"])) . '</small>
                            <p class="mt-3">' . nl2br(htmlspecialchars($row["message"])) . '</p>
                            <div class="text-warning">' .
                                str_repeat('★', (int)$row["rating"]) .
                                str_repeat('☆', 5 - (int)$row["rating"]) .
                            '</div>
                        </div>';
                }
                // Original testimonials
                foreach ($testimonialsArr as $testimonial) {
                    echo renderTestimonialCard($testimonial);
                }

                // Clone first 3 testimonials and append for infinite effect
                for ($i = 0; $i < 3 && $i < count($testimonialsArr); $i++) {
                    echo renderTestimonialCard($testimonialsArr[$i]);
                }

                // Clone last 3 testimonials and prepend for infinite effect
                for ($i = count($testimonialsArr) - 3; $i < count($testimonialsArr); $i++) {
                    if ($i >= 0) {
                        echo renderTestimonialCard($testimonialsArr[$i]);
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>
<!-- Testimonials End -->
<script>
    const scroller = document.getElementById('testimonialScroller');
    const prevBtn = document.getElementById('testiPrev');
    const nextBtn = document.getElementById('testiNext');
    // Let's calculate dynamically
    const item = scroller.querySelector('.testimonial-item');
    const itemStyle = window.getComputedStyle(item);
    const itemWidth = item.offsetWidth + parseInt(itemStyle.marginLeft) + parseInt(itemStyle.marginRight);

    // Total original testimonials count
    const originalCount = <?= count($testimonialsArr) ?>;

    // Number of clones on each side = 3 (we appended and prepended 3 clones each)
    const cloneCount = 3;

    // Start scroll position = width * cloneCount (to show first original)
    scroller.scrollLeft = itemWidth * cloneCount;

    let isJumping = false;

    prevBtn.addEventListener('click', () => {
        if (isJumping) return;
        scroller.scrollBy({ left: -itemWidth * 3, behavior: 'smooth' });
    });

    nextBtn.addEventListener('click', () => {
        if (isJumping) return;
        scroller.scrollBy({ left: itemWidth * 3, behavior: 'smooth' });
    });

    scroller.addEventListener('scroll', () => {
        if (isJumping) return;

        // Left boundary reached (scroll left less than clone area)
        if (scroller.scrollLeft <= itemWidth * (cloneCount - 0.5)) {
            isJumping = true;
            scroller.style.scrollBehavior = 'auto';
            scroller.scrollLeft = itemWidth * (originalCount + cloneCount);
            setTimeout(() => {
                scroller.style.scrollBehavior = 'smooth';
                isJumping = false;
            }, 50);
        }
        // Right boundary reached (scroll left more than original+clone)
        else if (scroller.scrollLeft >= itemWidth * (originalCount + cloneCount + 0.5)) {
            isJumping = true;
            scroller.style.scrollBehavior = 'auto';
            scroller.scrollLeft = itemWidth * cloneCount;
            setTimeout(() => {
                scroller.style.scrollBehavior = 'smooth';
                isJumping = false;
            }, 50);
        }
    });
</script>
<script>
    const blogScroller = document.getElementById('blogScroller');
    const blogPrev = document.getElementById('blogPrev');
    const blogNext = document.getElementById('blogNext');

    const blogItem = blogScroller.querySelector('.blog-item');
    const blogItemStyle = window.getComputedStyle(blogItem);
    const blogItemWidth = blogItem.offsetWidth + parseInt(blogItemStyle.marginLeft) + parseInt(blogItemStyle.marginRight);

    const blogOriginalCount = <?= count($blogsArr) ?>;
    const blogCloneCount = 3;

    blogScroller.scrollLeft = blogItemWidth * blogCloneCount;

    let blogIsJumping = false;

    blogPrev.addEventListener('click', () => {
        if (blogIsJumping) return;
        blogScroller.scrollBy({ left: -blogItemWidth * 3, behavior: 'smooth' });
    });

    blogNext.addEventListener('click', () => {
        if (blogIsJumping) return;
        blogScroller.scrollBy({ left: blogItemWidth * 3, behavior: 'smooth' });
    });

    blogScroller.addEventListener('scroll', () => {
        if (blogIsJumping) return;

        if (blogScroller.scrollLeft <= blogItemWidth * (blogCloneCount - 0.5)) {
            blogIsJumping = true;
            blogScroller.style.scrollBehavior = 'auto';
            blogScroller.scrollLeft = blogItemWidth * (blogOriginalCount + blogCloneCount);
            setTimeout(() => {
                blogScroller.style.scrollBehavior = 'smooth';
                blogIsJumping = false;
            }, 50);
        }
        else if (blogScroller.scrollLeft >= blogItemWidth * (blogOriginalCount + blogCloneCount + 0.5)) {
            blogIsJumping = true;
            blogScroller.style.scrollBehavior = 'auto';
            blogScroller.scrollLeft = blogItemWidth * blogCloneCount;
            setTimeout(() => {
                blogScroller.style.scrollBehavior = 'smooth';
                blogIsJumping = false;
            }, 50);
        }
    });
</script>
<?php include 'includes/footer.php'; ?> <!-- If you have a footer -->