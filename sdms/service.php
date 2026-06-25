<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb"
     style="background: url('img/service.jpg') no-repeat center 30% / 100%; height: 357px;">
    <div class="container text-center py-5" style="max-width: 900px">
        <br>
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <!-- <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-primary">Cart</li> -->
        </ol>
    </div>
</div>
<!-- Header End -->
<style>

   /* Force navbar text to black */
.navbar .nav-link,
.navbar .navbar-brand {
    color: #000000ff !important;
}

.navbar .nav-link:hover,
.navbar .nav-link:focus {
    color: #5a1a1aff !important; /* darker shade on hover */
}
</style>
<!-- Services Start -->
<div class="container-fluid service py-5">
  <div class="container pb-5">
    <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px">
      <h1 class="display-5 mb-4">What We Offer</h1>
      <p class="mb-0">At <strong>RetailPulse</strong>, we deliver high-quality products and tailored solutions to meet the needs of modern businesses. Explore our core services below.</p>
    </div>
    <div class="row g-4">
      <!-- Service 1 -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
        <div class="service-item d-flex flex-column">
          <div class="service-img">
            <img src="img/service11.png" class="img-fluid rounded-top w-100" alt="Processed Food" />
          </div>
          <div class="rounded-bottom p-4 mt-auto">
            <h4 class="mb-3"><i class="fas fa-utensils text-primary me-2"></i>Processed Food</h4>
            <p class="mb-3">Sourcing premium packaged food products for retailers and distributors. Ensures long shelf life, hygiene, and convenience for consumers.</p>
            <ul>
              <li>Quick & easy meals</li>
              <li>Strict quality control</li>
              <li>Bulk supply available</li>
            </ul>
            <a class="btn btn-primary rounded-pill py-2 px-4 mt-3" href="contact.php">Get a Quote</a>
          </div>
        </div>
      </div>

      <!-- Service 2 -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.4s">
        <div class="service-item d-flex flex-column">
          <div class="service-img">
            <img src="img/service-2.jpg" class="img-fluid rounded-top w-100" alt="Dals and Pulses" />
          </div>
          <div class="rounded-bottom p-4 mt-auto">
            <h4 class="mb-3"><i class="fas fa-seedling text-primary me-2"></i>Dals & Pulses</h4>
            <p class="mb-3">We supply a variety of lentils, grains, and pulses—carefully cleaned and sorted to ensure nutritional value and purity.</p>
            <ul>
              <li>Protein-rich & nutritious</li>
              <li>HACCP compliant packaging</li>
              <li>Ideal for wholesalers</li>
              <br>
              <li>Available in bulk and retail packs</li>
              <li>Long shelf life with airtight storage</li>
              <li>Sourced from trusted local farmers</li>
            </ul>
            <a class="btn btn-primary rounded-pill py-2 px-4 mt-3" href="contact.php">Contact Us</a>
          </div>
        </div>
      </div>

      <!-- Service 3 -->
      <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.6s">
        <div class="service-item d-flex flex-column">
          <div class="service-img">
            <img src="img/service-3.jpg" class="img-fluid rounded-top w-100" alt="Cleaning Chemicals" />
          </div>
          <div class="rounded-bottom p-4 mt-auto">
            <h4 class="mb-3"><i class="fas fa-pump-soap text-primary me-2"></i>Cleansing Products</h4>
            <p class="mb-3">Our cleaning agents and chemicals are designed for industrial and domestic use. Safe, effective, and environment-friendly.</p>
            <ul>
              <li>Surface disinfectants</li>
              <li>Bulk cleaning supplies</li>
              <li>Eco-certified options</li>
              <br>
              <li>Safe for food-contact surfaces</li>
              <li>Effective against bacteria and viruses</li>
              <li>Available in multiple fragrances & formulas</li>
            </ul>
            <a class="btn btn-primary rounded-pill py-2 px-4 mt-3" href="contact.php">Learn More</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Optional FAQs -->
    <div class="pt-5 mt-5">
      <div class="text-center mb-4">
        <h2 class="text-primary">Frequently Asked Questions</h2>
      </div>
      <div class="accordion" id="faqAccordion">
        <div class="accordion-item mb-3">
          <h2 class="accordion-header" id="faq1">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
              Do you offer bulk discounts?
            </button>
          </h2>
          <div id="collapse1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Yes, we offer bulk pricing for B2B and wholesale orders. Please <a href="contact.php">contact us</a> for a personalized quote.
            </div>
          </div>
        </div>
        <div class="accordion-item mb-3">
          <h2 class="accordion-header" id="faq2">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
              Are your food products certified?
            </button>
          </h2>
          <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Absolutely. All food items are certified by relevant food safety authorities like FSSAI and meet quality standards.
            </div>
          </div>
        </div>
      </div>


      <div class="accordion-item mb-3">
  <h2 class="accordion-header" id="faq3">
    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
      Do you deliver to other states or cities?
    </button>
  </h2>
  <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
    <div class="accordion-body">
      Yes, we provide nationwide delivery. Shipping times and charges may vary based on your location.
    </div>
  </div>
</div>

<div class="accordion-item mb-3">
  <h2 class="accordion-header" id="faq4">
    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
      Can I customize my order mix?
    </button>
  </h2>
  <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
    <div class="accordion-body">
      Definitely. We allow customization of product quantities and combinations to suit your business needs.
    </div>
  </div>
</div>

<div class="accordion-item mb-3">
  <h2 class="accordion-header" id="faq5">
    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5">
      What payment methods do you accept?
    </button>
  </h2>
  <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
    <div class="accordion-body">
      We accept bank transfers and UPI for all orders.
    </div>
  </div>
</div>

    </div>

  </div>
</div>
<!-- Services End -->

<?php include 'includes/footer.php'; ?>
