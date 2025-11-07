<?php
include 'header.php';
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us - Property Management System</title>
  <!-- Bootstrap CSS -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hero-section {
      background-color: #f8f9fa;
      padding: 60px 0;
    }

    .section-title {
      font-size: 2.5rem;
      font-weight: bold;
      color: #343a40;
      margin-bottom: 20px;
    }

    .section-text {
      font-size: 1.1rem;
      color: #6c757d;
      line-height: 1.7;
    }

    .features-list {
      list-style: none;
      padding: 0;
    }
    .bb{
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-position: center;
    }
    .mar{
      margin-top:100px;
    }
   </style>
<body background="images/back.jpg " class="bb mar">

  <!-- Hero Section -->
  <section class="hero-section text-center" >
    <div class="container">
      <h1 class="section-title">Welcome to Stay Hub</h1>
      <p class="section-text">
        Your trusted partner in property management. Simplifying operations, maximizing efficiency, and improving the
        experience for property owners and tenants alike.
      </p>
    </div>
  </section>

  <!-- Our Mission Section -->
  <section class="py-5">
    <div class="container">
      <h2 class="section-title text-center">Our Mission</h2>
      <p class="section-text text-center">
        At Stay Hub, our mission is simple: to empower property managers with the tools they need to
        effectively oversee their properties, optimize operations, and build lasting relationships with tenants. We aim to
        be the go-to platform for property management, offering innovative, intuitive, and scalable solutions that save
        time, reduce administrative burdens, and increase profitability.
      </p>
    </div>
  </section>

  <!-- What We Do Section -->
  <section class="bg-light py-5">
    <div class="container">
      <h2 class="section-title text-center">What We Do</h2>
      <ul class="features-list">
        <li><strong>Tenant & Lease Tracking:</strong> Effortlessly manage lease agreements, rent collection, and track tenant history.</li>
        <li><strong>Accounting & Invoicing:</strong> Simplify billing, track payments, and generate financial reports with ease.</li>
        <li><strong>Maintenance Requests:</strong> Streamline communication between tenants and property managers with real-time maintenance request tracking.</li>
        <li><strong>Document Storage:</strong> Securely store and manage all your important property documents.</li>
        <li><strong>Online Payments:</strong> Provide tenants with a simple, secure way to pay rent online, reducing delays and improving cash flow.</li>
      </ul>
    </div>
  </section>

  <!-- Our Vision Section -->
  <section class="py-5">
    <div class="container">
      <h2 class="section-title text-center">Our Vision</h2>
      <p class="section-text text-center">
        We envision a world where property management is more than just a task—it’s an efficient, hassle-free
        experience. Our vision is to continuously innovate, leveraging the latest technology to improve our platform and
        the way property managers interact with their clients. We want to make property management accessible and easy
        for everyone.
      </p>
    </div>
  </section>

  <!-- Why Choose Us Section -->
  <section class="bg-light py-5">
    <div class="container">
      <h2 class="section-title text-center">Why Choose Us?</h2>
      <ul class="features-list">
        <li><strong>User-Friendly Interface:</strong> Our platform is designed with simplicity in mind, so you can focus on what matters most—managing your properties.</li>
        <li><strong>Robust Features:</strong> From accounting tools to maintenance tracking, we offer all the features you need to run your property management business smoothly.</li>
        <li><strong>Dedicated Support:</strong> Our team is here to assist you every step of the way, ensuring that your experience is seamless and hassle-free.</li>
        <li><strong>Scalable Solutions:</strong> Whether you manage a single property or a large portfolio, our system grows with you.</li>
      </ul>
    </div>
  </section>

  <!-- Join Us Section -->
  <section class="bg-dark-gray text-center text-white py-5">
    <div class="container">
      <h2 class="section-title">Join Us Today</h2>
      <p class="section-text">
        With Stay Hub, managing your properties has never been easier. We invite you to experience the future
        of property management and take control of your business today.
      </p>
      <a href="index.php" class="btn btn-light">Get Started</a>
    </div>
  </section>

  <!-- Bootstrap JS and Dependencies -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>

</html>
