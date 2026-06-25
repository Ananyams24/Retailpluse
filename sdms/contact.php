<?php 
include 'includes/header.php'; 
include 'includes/nav.php'; 

?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb"
     style="background: url('img/msg3.jpg') no-repeat center 10% / 100%; height: 357px;">
    <div class="container text-center py-5" style="max-width: 900px">
        <br>
        <ol class="breadcrumb d-flex justify-content-center mb-0">
            <!-- Optional Breadcrumb -->
        </ol>
    </div>
</div>
<!-- Header End -->

<!-- Contact Form Start -->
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

   .contact-page {
     background-color: #c3eaf7;
     padding: 60px 0;
   }

   .contact-card {
     background-color: #ffffff;
     border-radius: 16px;
     box-shadow: 0 10px 20px rgba(0, 0, 0, 0.07);
     padding: 40px;
     max-width: 900px;
     margin: 0 auto;
   }

   .form-label {
     font-weight: 500;
     font-size: 1rem;
     color: #333;
   }

   .form-control {
     border-radius: 12px;
     font-size: 1rem;
     padding: 12px;
   }

   .btn-submit {
     font-size: 1.1rem;
     padding: 12px 40px;
     border-radius: 30px;
     box-shadow: 0 4px 10px rgba(0, 123, 255, 0.2);
   }
</style>

<div class="contact-page">
  <div class="contact-card">
    <h2 class="text-primary text-uppercase mb-4 text-center">Get in Touch</h2>

    <form action="submit_contact.php" method="POST">
      <div class="mb-4">
        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="name" id="name" required>
      </div>

      <div class="mb-4">
        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
        <input type="email" class="form-control" name="email" id="email" required>
      </div>

      <div class="mb-4">
        <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
        <textarea class="form-control" name="message" id="message" rows="5" required></textarea>
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-primary btn-submit">Send Message</button>
      </div>
    </form>
  </div>
</div>
<!-- Contact Form End -->

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4 text-center">
      <h5 class="modal-title text-success mb-3" id="successModalLabel">Message Sent!</h5>
      <p>Your message has been sent successfully.<br> Thank you, our team will reach you as soon as possible.</p>
      <button type="button" class="btn btn-primary mt-3" data-bs-dismiss="modal">OK</button>
    </div>
  </div>
</div>

<script>
  document.querySelector('form').addEventListener('submit', function(e) {
    const name = this.name.value.trim();
    const email = this.email.value.trim();
    const message = this.message.value.trim();

    if (!name || !email || !message) {
      alert('Please fill in all required fields.');
      e.preventDefault();
    } else if (!validateEmail(email)) {
      alert('Please enter a valid email address.');
      e.preventDefault();
    }
  });

  function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }
</script>

<?php 
// Show modal if session success flag exists
if (isset($_SESSION['contact_success']) && $_SESSION['contact_success'] == true) {
    echo "<script>
            var myModal = new bootstrap.Modal(document.getElementById('successModal'));
            window.onload = () => { myModal.show(); };
          </script>";
    unset($_SESSION['contact_success']); // clear flag
}
?>

<?php include 'includes/footer.php'; ?>
