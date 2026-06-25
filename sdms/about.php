<?php include 'includes/header.php'; ?>
<?php include 'includes/nav.php'; ?>

<!-- Add this in your header.php inside <head> if not already -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  body {
    font-family: 'Poppins', sans-serif;
  }
  
</style>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb"
     style="background: url('img/about11.jpg') center/cover no-repeat; height: 350px; position: relative;">
    <!-- Dark Overlay -->
    <div style="position:absolute; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.5);"></div>
    
    <!-- Content -->
    <div class="container text-center py-5" style="max-width: 900px; position: relative; z-index: 1;">
        <h4 class="text-white display-4 mb-4">About Us</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-primary">About</li>
        </ol>
    </div>
</div>


<!-- Header End -->

<!-- About Start -->
<div class="container-fluid about py-5">
  <div class="container py-5">
    <div class="row g-5 align-items-center">
      <div class="col-xl-7 wow fadeInLeft" data-wow-delay="0.2s">
        <div>
          <h4 class="text-primary">About RetailPulse</h4>
          <h1 class="display-5 mb-4">Meet the team behind RetailPulse</h1>
          <p class="mb-4">
            Kaushik founded RetailPulse, which is driven by the skills of Mohan Kumar, a seasoned retail and product development professional.
          </p>

          <div class="row g-4">
            <div class="col-md-6 col-lg-6 col-xl-6">
              <div class="d-flex">
                <div>
                  <i class="fas fa-lightbulb fa-3x text-primary"></i>
                </div>
                <div class="ms-4">
                  <h4>Product Specialization</h4>
                  <p>Food-grade products, customized product solutions, and industrial-grade chemical supplies are our main focus areas; each is supported by strict quality controls.</p>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-6">
              <div class="d-flex">
                <div>
                  <i class="bi bi-people-fill fa-3x text-primary"></i>
                </div>
                <div class="ms-4">
                  <h4>Experienced Leadership</h4>
                  <p>Our dedication to providing our clients with the best goods and years of industry experience are brought to bear under Mohan Kumar's guidance.</p>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <a href="contact.php" class="btn btn-primary rounded-pill py-3 px-5 flex-shrink-0">Contact Us</a>
            </div>
            <div class="col-sm-6">
              <div class="d-flex">
                <i class="fas fa-phone-alt fa-2x text-primary me-4"></i>
                <div>
                  <h4>Contact Details</h4>
                  <p class="mb-0">Phone: <a href="tel:+918150947767">+91 81509 47767</a></p>
                  <p class="mb-0">
                    Address:<br>
                    RetailPulse,<br>
                    Thannirbhavi Main Road,<br>
                    Panamburu Post, Mangalore 575010,<br>
                    Karnataka, India
                  </p>
                  <p class="mb-0">Email: <a href="mailto:RetailPulse23@gmail.com">RetailPulse23@gmail.com</a></p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-5 wow fadeInRight" data-wow-delay="0.2s">
        <div class="bg-primary rounded position-relative overflow-hidden">
          <img src="img/about-2.png" class="img-fluid rounded w-100" alt="About RetailPulse" />
        </div>
      </div>
    </div>
  </div>
</div>
<!-- About End -->

<!-- Team Start -->
<div class="container-fluid py-5 bg-light">
  <div class="container py-5">
    <div class="text-center mb-5">
      <h4 class="text-primary">Our Core Team</h4>
      <h1 class="display-5">Passionate People Behind RetailPulse</h1>
    </div>
    <div class="row g-4 justify-content-center">
      <!-- Team Member 1 -->
      <div class="col-md-6 col-lg-4 col-xl-3 text-center">
        <div class="team-member">
          <img src="img/kaushh.jpg" class="img-fluid rounded-circle mb-3" alt="Kaushik">
          <h5>Kaushik</h5>
          <p class="text-muted">Founder & Product Lead</p>
        </div>
      </div>
      <!-- Team Member 2 -->
      <div class="col-md-6 col-lg-4 col-xl-3 text-center">
        <div class="team-member">
          <img src="img/team-1.jpg" class="img-fluid rounded-circle mb-3" alt="Mohan Kumar">
          <h5>Mohan Kumar</h5>
          <p class="text-muted">Operations Head</p>
        </div>
      </div>
      <!-- Team Member 3 -->
      <div class="col-md-6 col-lg-4 col-xl-3 text-center">
        <div class="team-member">
          <img src="img/team-4.jpg" class="img-fluid rounded-circle mb-3" alt="Priya Sharma">
          <h5>Priya Sharma</h5>
          <p class="text-muted">Marketing Manager</p>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Team End -->

<?php include 'includes/footer.php'; ?>
