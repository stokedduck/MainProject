<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | Store Management System</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>

  <!-- Custom CSS -->
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }

    .contact-section {
      padding: 60px 0;
    }

    .contact-form {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .contact-form:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
    }

    .contact-info {
      background: #f8f9fa;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .contact-info i {
      color: #0d6efd;
      margin-right: 10px;
    }

    .contact-section h2 {
      text-align: center;
      margin-bottom: 40px;
      font-weight: bold;
    }

    .btn-primary {
      background-color: #0d6efd;
      border-color: #0d6efd;
    }

    .btn-primary:hover {
      background-color: #0056b3;
      border-color: #0056b3;
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">

  <!-- Header -->
  <?php include 'header.php'; ?>

  <!-- Contact Section -->
  <section class="contact-section container">
    <h2>Contact Us</h2>
    <?php if (isset($_GET['success'])): ?>
      <div class="alert alert-success">Message sent successfully! Admin will contact you soon.</div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-danger">Error sending message. Please try again.</div>
    <?php endif; ?>
    <div class="row g-4">
      <!-- Contact Form -->
      <div class="col-md-6">
        <div class="contact-form">
          <form action="contact_submit.php" method="post">
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" name="name" class="form-control" id="name" placeholder="Enter your name" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea name="message" class="form-control" id="message" rows="5" placeholder="Enter your message"
                required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send Message</button>
          </form>
        </div>
      </div>

      <!-- Contact Information -->
      <div class="col-md-6">
        <div class="contact-info">
          <h5 class="mb-4">Get in Touch</h5>
          <p><i class="fas fa-map-marker-alt"></i>satugal, KTM, Nepal</p>
          <p><i class="fas fa-phone"></i> +977 000000000</p>
          <p><i class="fas fa-envelope"></i> priya@gmail.com</p>
          <p class="mt-4">You can also reach us through our social media channels:</p>
          <div>
            <a href="#" class="text-decoration-none me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
            <a href="#" class="text-decoration-none me-3"><i class="fab fa-twitter fa-lg"></i></a>
            <a href="#" class="text-decoration-none me-3"><i class="fab fa-instagram fa-lg"></i></a>
            <a href="#" class="text-decoration-none"><i class="fab fa-linkedin-in fa-lg"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>