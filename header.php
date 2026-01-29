<?php
require "conn.php";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bill Pay - Hero + Service Cards</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

   <link rel="shortcut icon" type="image/png" href="./assets/images/logos/favicon.png" />
  <link rel="stylesheet" href="./assets/css/styles.min.css" />

  <style>
    :root{
      --accent:#3a63ff;   /* neon/blue accent */
      --muted:#eef1fc;
      --card-bg: rgba(255,255,255,0.85);
    }

    body {
      min-height:100vh;
      background: linear-gradient(180deg, #fbfbfd 0%, #f3f6ff 100%);
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      color: #111827;
    }

    .topbar {
      padding: 18px 28px;
    }

    .logo {
      font-weight:700;
      color: var(--accent);
      display:flex;
      gap:.5rem;
      align-items:center;
      font-size:1.05rem;
    }

    .logo .dot {
      width:28px;
      height:28px;
      border-radius:50%;
      background: linear-gradient(135deg, rgba(58,99,255,0.12), rgba(58,99,255,0.28));
      display:inline-flex;
      align-items:center;
      justify-content:center;
      color:var(--accent);
      font-weight:700;
      box-shadow: 0 6px 18px rgba(58,99,255,0.08);
    }

    /* Center nav visually like the screenshot */
    nav .nav-link {
      color: #374151;
      font-size: .95rem;
      padding: .25rem .75rem;
    }
    nav .nav-link.active { color: var(--accent); font-weight:600; }

    /* Hero layout */
    .hero {
      padding: 5rem 2rem;
    }

    .hero h1 {
      font-size: 3.25rem;
      line-height: 1.02;
      margin-bottom: 0.2rem;
      font-weight:700;
    }

    .hero .accent-word {
      color: var(--accent);
      display:block;
      font-size:3.25rem;
    }

    .hero p.lead {
      color: #6b7280;
      margin-bottom: 1.4rem;
    }

    .btn-accent {
      background: var(--accent);
      color: #fff;
      border: none;
      box-shadow: 0 8px 24px rgba(58,99,255,0.12);
    }

    /* Right service card area */
    .services {
      padding-top: 3.5rem;
      display:flex;
      justify-content:center;
      align-items:flex-start;
    }

    .service-grid {
      width: 360px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.25rem;
    }

    .service-card {
      background: var(--card-bg);
      border-radius: 10px;
      min-height: 96px;
      display:flex;
      flex-direction:column;
      align-items:center;
      justify-content:center;
      box-shadow: 0 10px 30px rgba(18, 52, 99, 0.06);
      transition: transform .18s ease, box-shadow .18s ease;
      border: 1px solid rgba(58,99,255,0.03);
      text-align:center;
      padding: 1rem;
    }

    .service-card .icon-wrap{
      width:46px;
      height:46px;
      border-radius:10px;
      display:flex;
      align-items:center;
      justify-content:center;
      margin-bottom:.6rem;
      color:var(--accent);
    }

    .service-card p {
      margin:0;
      font-size:.92rem;
      color:#374151;
    }

    .service-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 22px 50px rgba(58,99,255,0.12);
    }

    /* emphasized (selected) card style similar to screenshot */
    .service-card.selected {
      background: linear-gradient(180deg, rgba(58,99,255,0.04), rgba(58,99,255,0.02));
      box-shadow: 0 30px 60px rgba(58,99,255,0.12);
      border: 1px solid rgba(58,99,255,0.08);
    }

    /* responsive tweaks */
    @media (max-width: 991.98px) {
      .hero h1, .hero .accent-word { font-size: 2.4rem; }
      .service-grid { width: 100%; grid-template-columns: repeat(2,1fr); }
      .layout-row { flex-direction: column; align-items:stretch; }
      .services {
        margin-top: 2rem;
        padding-top: 1rem;
      }
    }

  </style>
  <!-- dashboard -->

  

</head>
<body>
  <header class="topbar container-fluid">
    <div class="d-flex align-items-center justify-content-between">
      <div class="d-flex align-items-center gap-3">
        <div class="logo">
          <div class="dot">VS</div>
          <div>vicboi Sub</div>
        </div>
      </div>

      <nav class="d-none d-md-block">
        <ul class="nav justify-content-center">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="#">FAQ</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
        </ul>
      </nav>

      <div class="d-flex gap-3 align-items-center">
        <a class="text-decoration-none" href="register.php"><i class="bi bi-person"></i> Login/Register</a>
        <button class="btn btn-sm btn-outline-secondary rounded-circle" aria-label="theme">
          <i class="bi bi-moon"></i>
        </button>
      </div>
    </div>
  </header>
  
</body>