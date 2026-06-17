<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us | Store Management System</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/bc1b1cb975.js" crossorigin="anonymous"></script>

  <!-- Custom CSS -->
  <style>
    /* Hero Section */
    .hero-about {
      background: linear-gradient(90deg, #0d6efd, #6610f2);
      color: #fff;
      text-align: center;
      padding: 80px 20px;
      border-radius: 0 0 50% 50% / 0 0 10% 10%;
    }

    .hero-about h1 {
      font-size: 3rem;
      font-weight: bold;
    }

    .hero-about p {
      font-size: 1.2rem;
      margin-top: 1rem;
    }

    /* Features Section */
    .feature-card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .feature-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    .feature-card i {
      font-size: 3rem;
      color: #0d6efd;
      margin-bottom: 1rem;
    }

    /* About Text Section */
    .about-text {
      margin-top: 3rem;
      font-size: 1.1rem;
      line-height: 1.8;
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">
  <!-- Header -->
  <?php include 'header.php'; ?>

  <!-- Hero Section -->
  <section class="hero-about">
    <div class="container">
      <h1>About Store Management System</h1>
      <p>Streamlining retail operations with efficiency, accuracy, and innovation.</p>
    </div>
  </section>

  <!-- About Description -->
  <section class="about py-5">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6">
          
          <img
            src="./images/<?php 
          include('connection.php');

          $result = $mysqli->query("SELECT * FROM image WHERE id=8");
          $row = $result->fetch_assoc();
          echo $row['image'];

          ?>"
            alt="Store Management" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6 about-text">
          <h2>Our Mission</h2>
          <?php
          include('connection.php');
          $result = $mysqli->query("SELECT description FROM content WHERE id = 1");
          $row = $result->fetch_assoc();
          echo $row['description']; ?>
          <p><?php
          include('connection.php');
          $result = $mysqli->query("SELECT description FROM content WHERE id = 2");
          $row = $result->fetch_assoc();
          echo $row['description']; ?></p>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-5">Key Features</h2>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="card feature-card text-center p-4">
            <i class="fas fa-cash-register"></i>
            <h4 class="mt-3">Point of Sale (POS)</h4>
            <p>Efficiently manage sales transactions, billing, and payments at your store.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card text-center p-4">
            <i class="fas fa-box-open"></i>
            <h4 class="mt-3">Inventory Management</h4>
            <p>Track stock levels, manage products, and avoid shortages or overstock issues.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card feature-card text-center p-4">
            <i class="fas fa-users"></i>
            <h4 class="mt-3">Customer Management</h4>
            <p>Maintain customer records, track loyalty, and enhance customer relationships.</p>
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