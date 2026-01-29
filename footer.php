
<?php
require "conn.php";

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Bill Pay Footer</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root {
      --accent: #3a63ff;
      --footer-bg: #0e0f13;
      --footer-text: #d1d5db;
      --footer-muted: #9ca3af;
    }

    footer {
      background: var(--footer-bg);
      color: var(--footer-text);
      font-size: 0.95rem;
      padding-top: 3rem;
    }

    footer a {
      color: var(--footer-text);
      text-decoration: none;
    }

    footer a:hover {
      color: var(--accent);
    }

    .footer-logo {
      display: flex;
      align-items: center;
      font-weight: 700;
      color: var(--accent);
      font-size: 1.1rem;
      margin-bottom: 1rem;
    }

    .footer-logo .dot {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      background: rgba(58, 99, 255, 0.15);
      margin-right: 0.4rem;
      font-weight: bold;
    }

    .footer-socials a {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.08);
      color: var(--accent);
      font-size: 1rem;
      margin-right: 0.5rem;
      transition: all 0.3s ease;
    }

    .footer-socials a:hover {
      background: var(--accent);
      color: #fff;
      transform: translateY(-2px);
    }

    .footer-heading {
      font-weight: 600;
      margin-bottom: 1rem;
      position: relative;
      color: #fff;
    }

    .footer-heading::after {
      content: "";
      display: block;
      width: 40px;
      height: 2px;
      background: var(--accent);
      margin-top: 0.4rem;
    }

    .footer-links a {
      display: block;
      color: var(--footer-text);
      font-size: 0.93rem;
      margin-bottom: 0.4rem;
    }

    .footer-links a:hover {
      color: var(--accent);
    }

    .footer-contact i {
      color: var(--accent);
      margin-right: 0.6rem;
    }

    .footer-bottom {
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding: 1rem 0;
      font-size: 0.9rem;
      color: var(--footer-muted);
      margin-top: 2rem;
    }

    .footer-bottom a {
      color: var(--accent);
      font-weight: 500;
    }

    .footer-lang {
      text-align: right;
    }

    @media (max-width: 767.98px) {
      .footer-lang {
        text-align: left;
        margin-top: 0.5rem;
      }
    }
  </style>
</head>
<body>

  <!-- FOOTER SECTION -->
  <footer>
    <div class="container">
      <div class="row gy-4">

        <!-- Logo + About -->
        <div class="col-md-4">
          <div class="footer-logo">
            <div class="dot">B</div>
            <span>ill Pay</span>
          </div>
          <p class="mb-3">
            Our logo represents our commitment to simplifying business finances. With a focus on efficiency, security, and savings, 
            we provide businesses with a streamlined bill management solution. Trust in our platform to optimize your financial operations.
          </p>

          <div class="footer-socials mt-3">
            <a href="#"><i class="bi bi-linkedin"></i></a>
            <a href="#"><i class="bi bi-twitter"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="col-md-3 col-6">
          <h6 class="footer-heading">Quick Links</h6>
          <div class="footer-links">
            <a href="#">Home</a>
            <a href="#">About</a>
            <a href="#">Blog</a>
            <a href="#">Contact</a>
          </div>
        </div>

        <!-- Company Policy -->
        <div class="col-md-2 col-6">
          <h6 class="footer-heading">Company Policy</h6>
          <div class="footer-links">
            <a href="#">Terms and Conditions</a>
            <a href="#">Privacy Policy</a>
          </div>
        </div>

        <!-- Contact Info -->
        <div class="col-md-3">
          <h6 class="footer-heading">Contact Us</h6>
          <div class="footer-contact">
            <p><i class="bi bi-geo-alt"></i>22 Baker Street, London</p>
            <p><i class="bi bi-envelope"></i>demo@example.com</p>
            <p><i class="bi bi-telephone"></i>+45345847431324</p>
          </div>
        </div>

      </div>

      <!-- Footer bottom -->
      <div class="footer-bottom d-flex flex-wrap justify-content-between align-items-center">
        <p class="mb-0">Copyright ©2025 <a href="#">Bill Pay</a> All Rights Reserved</p>
        <div class="footer-lang">
          <a href="#">English</a> &nbsp; <a href="#">Spanish</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>