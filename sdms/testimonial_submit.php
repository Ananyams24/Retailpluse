<?php 
include 'includes/header.php';
include 'includes/nav.php';

if (!isset($_SESSION['shop_owner_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb"
     style="background: url('img/5-Star.png') no-repeat center -130% / cover; height: 350px;">
    <div class="container text-center py-5" style="max-width: 900px">
        <br>
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <!-- <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-primary">Testimonials</li> -->
        </ol>
    </div>
</div>
<!-- Header End -->

<!-- Page Style -->
<style>
   /* Force navbar text to black */
   .navbar .nav-link,
   .navbar .navbar-brand {
       color: #000 !important;
   }

   .navbar .nav-link:hover,
   .navbar .nav-link:focus {
       color: #333 !important;
   }

   .testimonial-page {
     background-color: #c3eaf7; /* same as contact page */
     padding: 60px 0;
   }

   .testimonial-card {
     background-color: #ffffff;
     border-radius: 16px;
     box-shadow: 0 10px 20px rgba(0, 0, 0, 0.07);
     padding: 40px;
     max-width: 900px;
     margin: 0 auto;
   }

   .title {
     font-size: 1.8rem;
     font-weight: 600;
     color: #333;
     margin-bottom: 1.5rem;
     text-align: center;
   }

   .form-label {
     font-weight: 500;
     font-size: 1rem;
     color: #333;
   }

   .form-control, .form-select {
     border-radius: 12px;
     padding: 12px;
     font-size: 1rem;
     border: 1.5px solid #ccc;
     transition: border-color 0.3s, box-shadow 0.3s;
   }

   .form-control:focus, .form-select:focus {
     border-color: #007bff;
     box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
   }

   textarea.form-control {
     height: 100px !important;
     resize: none;
   }

   .btn-primary {
     font-size: 1.1rem;
     padding: 12px 40px;
     border-radius: 30px;
     font-weight: 600;
     box-shadow: 0 4px 10px rgba(0, 123, 255, 0.2);
     width: 100%;
     transition: background-color 0.3s ease;
   }

   .btn-primary:hover {
     background-color: #0056b3;
   }

   .star-rating {
     display: flex;
     gap: 8px;
     font-size: 2rem;
     color: #ccc;
     cursor: pointer;
     justify-content: center;
     transition: color 0.3s ease;
   }

   .star-rating .fa-star {
     transition: transform 0.2s ease, color 0.3s ease;
   }

   .star-rating .fa-star:hover {
     transform: scale(1.2);
   }

   .star-rating .active {
     color: gold;
   }
</style>

<!-- Testimonial Form -->
<div class="testimonial-page">
  <div class="testimonial-card">
    <h2 class="title text-primary text-uppercase">Share Your Experience</h2>

    <form action="testimonial_process.php" method="POST" autocomplete="off" onsubmit="return captureRating()">
      <div class="mb-4">
        <label for="name" class="form-label">Your Name <span class="text-danger">*</span></label>
        <input type="text" name="name" id="name" class="form-control" required>
      </div>

     <div class="mb-4">
  <label for="email" class="form-label">
    Your Email <span class="text-danger">*</span>
  </label>
  <input
    type="email"
    name="email"
    id="email"
    class="form-control"
    required
    pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
    title="Please enter a valid email address (e.g. name@example.com)"
  >
  <div class="invalid-feedback">
    Please enter a valid email address.
  </div>
</div>


      <div class="mb-4">
        <label for="message" class="form-label">Your Message <span class="text-danger">*</span></label>
        <textarea name="message" id="message" rows="5" class="form-control" required></textarea>
      </div>

      <div class="mb-4 text-center">
        <label class="form-label d-block">Rating <span class="text-danger">*</span></label>
        <div class="star-rating" id="starRating">
          <i class="fas fa-star" data-value="1"></i>
          <i class="fas fa-star" data-value="2"></i>
          <i class="fas fa-star" data-value="3"></i>
          <i class="fas fa-star" data-value="4"></i>
          <i class="fas fa-star" data-value="5"></i>
        </div>
        <input type="hidden" name="rating" id="ratingInput" required>
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-primary btn-submit">Submit Testimonial</button>
      </div>
    </form>
  </div>
</div>

<script>
  const stars = document.querySelectorAll('.star-rating .fa-star');
  const ratingInput = document.getElementById('ratingInput');
  let selectedRating = 0;

  stars.forEach(star => {
    star.addEventListener('click', () => {
      selectedRating = parseInt(star.getAttribute('data-value'));
      ratingInput.value = selectedRating;
      updateStars(selectedRating);
    });

    star.addEventListener('mouseover', () => {
      const hoverValue = parseInt(star.getAttribute('data-value'));
      updateStars(hoverValue);
    });

    star.addEventListener('mouseout', () => {
      updateStars(selectedRating);
    });
  });

  function updateStars(value) {
    stars.forEach(star => {
      const starValue = parseInt(star.getAttribute('data-value'));
      star.classList.toggle('active', starValue <= value);
    });
  }

  function captureRating() {
    if (ratingInput.value === "") {
      alert("Please select a rating.");
      return false;
    }
    return true;
  }
</script>

<?php include 'includes/footer.php'; ?>
