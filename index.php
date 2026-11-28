<?php
// 1. Start session and load auth helpers
require_once 'api/helpers.php'; 

$isLoggedIn = isLoggedIn();
$userRole = $_SESSION['role'] ?? null;
$userName = $_SESSION['name'] ?? null;

// 2. Safety check: If a doctor tries to visit the homepage, you can choose to redirect them, 
// but for now, we will just hide the booking form from them.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Home | Everest Dental Service Center Pvt Ltd</title>
  <meta name="description" content="Everest Dental - simple, caring dental health services in Birgunj. Book your appointment today.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* ===== GLOBAL RESET & DESIGN TOKENS ===== */
    * { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
      --primary: #0b4d5c;
      --primary-light: #1d6e7e;
      --accent: #e8f4f8;
      --text-dark: #1e2b32;
      --text-soft: #3c4b54;
      --bg-white: #ffffff;
      --bg-light: #f9fcfd;
      --shadow-sm: 0 8px 20px rgba(0, 0, 0, 0.04);
      --shadow-md: 0 12px 28px rgba(0, 30, 40, 0.08);
      --shadow-lg: 0 24px 48px rgba(11, 77, 92, 0.12);
      --radius-md: 18px;
      --radius-sm: 12px;
      --font-display: 'Fraunces', serif;
      --font-body: 'Inter', sans-serif;
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: var(--font-body);
      background-color: var(--bg-white);
      color: var(--text-dark);
      line-height: 1.6;
      font-size: 1rem;
      overflow-x: hidden;
    }

    .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }

    h1, h2, h3, .brand-name, .footer-brand {
      font-family: var(--font-display);
      font-weight: 600;
      letter-spacing: -0.02em;
    }

    a { text-decoration: none; color: inherit; transition: all 0.2s ease; }
    ul { list-style: none; }
    img { max-width: 100%; display: block; }

    /* ===== NAVBAR ===== */
    .site-header {
      background: var(--bg-white);
      box-shadow: var(--shadow-sm);
      position: sticky;
      top: 0;
      z-index: 100;
      backdrop-filter: blur(8px);
      background: rgba(255, 255, 255, 0.92);
    }

    .navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.9rem 1.5rem;
      max-width: 1280px;
      margin: 0 auto;
      gap: 1rem;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      font-family: var(--font-display);
      font-weight: 700;
      font-size: 1.3rem;
      color: var(--primary);
      letter-spacing: -0.02em;
    }

    .brand-icon {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      object-fit: contain;
      background: var(--accent);
      padding: 4px;
      box-shadow: 0 4px 12px rgba(11, 77, 92, 0.1);
    }

    .brand span {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      line-height: 1.3;
      max-width: 300px;
    }

    .nav-toggle {
      display: none;
      background: transparent;
      border: 1px solid var(--primary);
      color: var(--primary);
      padding: 0.5rem 1rem;
      border-radius: 40px;
      font-weight: 600;
      font-family: var(--font-body);
      font-size: 0.9rem;
      cursor: pointer;
      transition: 0.2s;
    }

    .nav-toggle:hover { background: var(--accent); }

    .nav-links { display: flex; align-items: center; gap: 1.8rem; }

    .nav-links a {
      font-weight: 500;
      font-size: 0.95rem;
      color: var(--text-soft);
      padding: 0.4rem 0;
      position: relative;
    }

    .nav-links a::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 0;
      height: 2px;
      background: var(--primary);
      transition: width 0.25s ease;
      border-radius: 2px;
    }

    .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }
    .nav-links a:hover, .nav-links a.active { color: var(--primary); }

    .btn-small {
      background: var(--primary);
      color: white !important;
      padding: 0.6rem 1.4rem !important;
      border-radius: 40px;
      font-weight: 600;
      font-size: 0.9rem;
      box-shadow: 0 6px 16px rgba(11, 77, 92, 0.25);
      transition: all 0.25s ease;
    }

    .btn-small::after { display: none; }
    .btn-small:hover {
      background: var(--primary-light);
      transform: translateY(-2px);
      box-shadow: 0 10px 22px rgba(11, 77, 92, 0.3);
    }

    /* ===== BUTTONS ===== */
    .btn {
      display: inline-block;
      background: var(--primary);
      color: white;
      padding: 0.9rem 2rem;
      border-radius: 60px;
      font-weight: 600;
      font-family: var(--font-body);
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.25s;
      box-shadow: 0 8px 18px rgba(11, 77, 92, 0.2);
      border: none;
      text-align: center;
    }

    .btn:hover {
      background: var(--primary-light);
      transform: translateY(-2px);
      box-shadow: 0 12px 24px rgba(11, 77, 92, 0.3);
    }

    .btn-ghost { background: transparent; color: var(--primary); border: 2px solid var(--primary); box-shadow: none; }
    .btn-ghost:hover { background: var(--primary); color: white; }
    .btn-block { width: 100%; margin-top: 0.5rem; }

    /* ===== UNIFIED HERO SECTION ===== */
    .hero {
      position: relative;
      padding: 3rem 0 4rem;
      overflow: hidden;
      background: linear-gradient(135deg, #f0f7fa 0%, #e3f0f5 100%);
    }

    .hero::before, .hero::after {
      content: '';
      position: absolute;
      border-radius: 50%;
      filter: blur(80px);
      opacity: 0.5;
      z-index: 0;
      animation: blobFloat 12s ease-in-out infinite;
    }

    .hero::before { width: 500px; height: 500px; background: radial-gradient(circle, rgba(29, 110, 126, 0.3) 0%, rgba(29, 110, 126, 0) 70%); top: -150px; right: -100px; }
    .hero::after { width: 400px; height: 400px; background: radial-gradient(circle, rgba(11, 77, 92, 0.2) 0%, rgba(11, 77, 92, 0) 70%); bottom: -100px; left: -100px; animation-delay: -6s; }

    @keyframes blobFloat {
      0%, 100% { transform: translate(0, 0) scale(1); }
      33% { transform: translate(30px, -30px) scale(1.05); }
      66% { transform: translate(-20px, 20px) scale(0.95); }
    }

    .hero-top {
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: 1fr 1.1fr;
      align-items: center;
      gap: 3rem;
      margin-bottom: 2.5rem;
    }

    .hero-text { animation: fadeInUp 0.9s ease-out; }

    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .hero-text h1 {
      font-size: 3rem;
      color: var(--primary);
      line-height: 1.1;
      margin-bottom: 1.2rem;
      letter-spacing: -0.03em;
    }

    .hero-text .lead {
      font-size: 1.15rem;
      color: var(--text-soft);
      margin-bottom: 2rem;
      max-width: 520px;
      line-height: 1.7;
    }

    .hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; }

    .hero-banner {
      border-radius: var(--radius-md);
      overflow: hidden;
      box-shadow: var(--shadow-lg);
      border: 5px solid white;
      animation: fadeInUp 1s ease-out 0.2s both;
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .hero-banner:hover { transform: translateY(-5px); box-shadow: 0 30px 60px rgba(11, 77, 92, 0.2); }
    .hero-banner img { width: 100%; height: auto; display: block; object-fit: contain; }

    .hero-supporting {
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1.5rem;
      animation: fadeInUp 0.8s ease 0.4s both;
    }

    .hero-supporting-item {
      border-radius: var(--radius-sm);
      overflow: hidden;
      box-shadow: var(--shadow-md);
      border: 4px solid white;
      transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease;
      aspect-ratio: 16/10;
    }

    .hero-supporting-item:hover { transform: scale(1.04) translateY(-6px); box-shadow: var(--shadow-lg); z-index: 10; }
    .hero-supporting-item img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.4s ease; }
    .hero-supporting-item:hover img { transform: scale(1.08); }

    /* ===== SECTIONS ===== */
    .section { padding: 4rem 0; }
    .section-tint { background: var(--bg-light); }
    .section h2 { font-size: 2.2rem; color: var(--primary); margin-bottom: 0.8rem; text-align: center; }
    .section-intro { font-size: 1.1rem; color: var(--text-soft); max-width: 700px; margin: 0 auto 3rem; text-align: center; line-height: 1.7; }

    /* ===== FEATURE CARDS ===== */
    .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 2rem; }

    .feature {
      background: var(--bg-white);
      padding: 2.2rem 1.8rem;
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-sm);
      border-top: 4px solid var(--primary-light);
      transition: transform 0.25s ease, box-shadow 0.25s ease;
      text-align: center;
    }

    .feature:hover { transform: translateY(-6px); box-shadow: var(--shadow-md); }

    .feature-icon {
      width: 56px; height: 56px; border-radius: 16px; background: var(--accent); color: var(--primary);
      display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin: 0 auto 1.2rem;
    }

    .feature h3 { font-family: var(--font-display); font-size: 1.25rem; color: var(--primary); margin-bottom: 0.6rem; }
    .feature p { color: var(--text-soft); font-size: 0.95rem; line-height: 1.7; }

    /* ===== TESTIMONIALS ===== */
    .testimonial-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; }

    .testimonial {
      background: var(--bg-white); border-radius: var(--radius-md); padding: 2rem 1.8rem;
      box-shadow: var(--shadow-sm); border: 1px solid rgba(11, 77, 92, 0.06);
      transition: transform 0.3s ease, box-shadow 0.3s ease; position: relative; overflow: hidden;
    }

    .testimonial::before {
      content: '\201C'; position: absolute; top: -10px; left: 20px; font-size: 6rem;
      font-family: var(--font-display); color: var(--accent); opacity: 0.6; line-height: 1; z-index: 0;
    }

    .testimonial:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); }
    .testimonial blockquote { position: relative; z-index: 1; font-size: 1rem; color: var(--text-soft); line-height: 1.8; margin-bottom: 1.2rem; font-style: italic; }
    .testimonial figcaption { position: relative; z-index: 1; font-weight: 600; color: var(--primary); font-size: 0.95rem; display: flex; align-items: center; gap: 0.5rem; }
    .testimonial figcaption::before { content: ''; width: 24px; height: 2px; background: var(--primary-light); border-radius: 2px; }

    /* ===== APPOINTMENT SECTION ===== */
    .appointment-layout { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 3rem; align-items: start; }
    .card { background: var(--bg-white); border-radius: var(--radius-md); padding: 2rem 2rem 1.8rem; box-shadow: var(--shadow-md); border: 1px solid rgba(11, 77, 92, 0.08); }
    .form { display: flex; flex-direction: column; gap: 1.25rem; }
    .field { display: flex; flex-direction: column; gap: 0.3rem; }
    .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .field label { font-weight: 600; font-size: 0.95rem; color: var(--primary); letter-spacing: -0.01em; }

    .field input, .field select, .field textarea {
      font-family: var(--font-body); padding: 0.9rem 1.2rem; border: 1.5px solid #d9e5ea;
      border-radius: 60px; font-size: 1rem; background: var(--bg-light); transition: all 0.2s;
      outline: none; resize: vertical; color: var(--text-dark);
    }

    .field select {
      cursor: pointer; appearance: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%230b4d5c' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
      background-repeat: no-repeat; background-position: right 1.2rem center; padding-right: 2.5rem;
    }

    .field textarea { border-radius: 24px; min-height: 100px; }

    .field input:focus, .field select:focus, .field textarea:focus {
      border-color: var(--primary-light); background: #ffffff; box-shadow: 0 0 0 4px rgba(11, 77, 92, 0.08);
    }

    .field .error { font-size: 0.8rem; color: #c0392b; margin-top: 0.2rem; padding-left: 0.8rem; }
    .form-status { font-size: 0.95rem; min-height: 1.5rem; color: var(--primary); text-align: center; }

    .appointments { background: var(--bg-white); border-radius: var(--radius-md); padding: 2rem; box-shadow: var(--shadow-md); border: 1px solid rgba(11, 77, 92, 0.08); }
    .appointments-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
    .appointments-head h3 { font-family: var(--font-display); font-size: 1.3rem; color: var(--primary); }
    .link-btn { background: none; border: none; color: var(--primary-light); font-weight: 600; cursor: pointer; font-size: 0.9rem; text-decoration: underline; font-family: var(--font-body); }
    .empty { color: var(--text-soft); font-size: 0.95rem; font-style: italic; padding: 1rem 0; }
    .appointment-list { display: flex; flex-direction: column; gap: 0.8rem; }

    .appointment-item {
      background: var(--bg-light); border-left: 4px solid var(--primary-light);
      padding: 1rem 1.2rem; border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
      display: flex; justify-content: space-between; align-items: center; gap: 1rem;
      animation: slideIn 0.4s ease;
    }

    @keyframes slideIn {
      from { opacity: 0; transform: translateX(-10px); }
      to { opacity: 1; transform: translateX(0); }
    }

    .appointment-item strong { color: var(--primary); font-size: 0.95rem; }
    .appointment-item small { color: var(--text-soft); font-size: 0.85rem; display: block; }
    .appointment-item .remove-btn { background: none; border: none; color: #c0392b; cursor: pointer; font-size: 1rem; opacity: 0.6; transition: opacity 0.2s; }
    .appointment-item .remove-btn:hover { opacity: 1; }
    .note { font-size: 0.8rem; color: #8a9ba3; margin-top: 1rem; text-align: center; }

    /* ===== FOOTER ===== */
    .site-footer { background: linear-gradient(145deg, #0a3f4b 0%, #0f4f5e 100%); color: #d9eef5; padding: 3.5rem 0 1.5rem; margin-top: 2rem; border-top: 4px solid var(--primary-light); }
    .footer-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 2.5rem; padding-bottom: 2rem; border-bottom: 1px solid rgba(255, 255, 255, 0.12); }
    .footer-brand-wrap { display: flex; align-items: center; gap: 12px; margin-bottom: 1rem; }
    .footer-brand-wrap img { width: 48px; height: 48px; border-radius: 14px; object-fit: contain; background: rgba(255, 255, 255, 0.1); padding: 4px; }
    .footer-brand { font-family: var(--font-display); font-size: 1.3rem; font-weight: 600; color: white; line-height: 1.3; }
    .site-footer p { color: #b8d4dd; font-size: 0.95rem; line-height: 1.7; }
    .footer-title { font-family: var(--font-display); font-weight: 600; color: white; font-size: 1.15rem; margin-bottom: 1.2rem; letter-spacing: -0.01em; position: relative; display: inline-block; }
    .footer-title::after { content: ''; position: absolute; bottom: -6px; left: 0; width: 36px; height: 2px; background: var(--accent); border-radius: 2px; }
    .site-footer ul { display: flex; flex-direction: column; gap: 0.7rem; }
    .site-footer li a { color: #cfe2e9; font-size: 0.95rem; transition: all 0.2s; display: inline-block; }
    .site-footer li a:hover { color: white; transform: translateX(6px); }
    .footer-bottom { text-align: center; padding-top: 1.8rem; font-size: 0.9rem; color: #9bb8c4; letter-spacing: 0.2px; }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 1024px) {
      .hero-text h1 { font-size: 2.5rem; }
      .hero-top { gap: 2.5rem; }
    }

    @media (max-width: 900px) {
      .hero-top { grid-template-columns: 1fr; text-align: center; gap: 2rem; }
      .hero-text .lead { margin-left: auto; margin-right: auto; }
      .hero-actions { justify-content: center; }
      .hero-banner { max-width: 600px; margin: 0 auto; }
      .hero-supporting { grid-template-columns: repeat(3, 1fr); gap: 1rem; }
      .appointment-layout { grid-template-columns: 1fr; }
      .section h2 { font-size: 1.9rem; }
    }

    @media (max-width: 768px) {
      .navbar { flex-wrap: wrap; padding: 0.8rem 1.2rem; }
      .nav-toggle { display: block; }
      .nav-links { display: none; width: 100%; flex-direction: column; align-items: flex-start; gap: 0.8rem; padding-top: 1rem; border-top: 1px solid #e2edf2; margin-top: 0.5rem; }
      .nav-links.show { display: flex; }
      .nav-links a { font-size: 1rem; width: 100%; }
      .btn-small { text-align: center; width: 100%; }
      .footer-grid { grid-template-columns: 1fr; gap: 2rem; }
      .field-row { grid-template-columns: 1fr; }
      .feature-grid { grid-template-columns: 1fr 1fr; }
      .testimonial-grid { grid-template-columns: 1fr; }
      .hero-supporting { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 480px) {
      .brand span { font-size: 0.9rem; max-width: 180px; }
      .brand-icon { width: 36px; height: 36px; }
      .hero-text h1 { font-size: 2rem; }
      .hero-text .lead { font-size: 1rem; }
      .feature-grid { grid-template-columns: 1fr; }
      .section { padding: 3rem 0; }
      .section h2 { font-size: 1.7rem; }
      .card, .appointments { padding: 1.5rem; }
      .hero-supporting { grid-template-columns: 1fr; }
      .hero { padding: 2rem 0 3rem; }
    }
  </style>
</head>
<body>
  <header class="site-header">
    <nav class="navbar" aria-label="Main">
      <a href="index.php" class="brand" aria-label="Everest Dental home">
        <img src="./images/IMG-20261011-WA0049.jpg" alt="Everest Dental Logo" class="brand-icon">
        <span>Everest Dental Service Center Pvt Ltd</span>
      </a>
      <button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="navLinks">
        <i class="fas fa-bars" style="margin-right: 0.4rem;"></i> Menu
      </button>
      <ul class="nav-links" id="navLinks">
        <li><a href="index.php" class="active">Home</a></li>
        <li><a href="about.html">About us</a></li>
        <li><a href="services.html">Services</a></li>
        <li><a href="contact.html">Contact us</a></li>

        <?php if (!$isLoggedIn): ?>
          <!-- GUEST VIEW -->
          <li><a href="login.php">Login</a></li>
          <li><a href="signup.php">Signup</a></li>
          <li><a href="login.php" class="btn btn-small">Book appointment</a></li>
        
        <?php elseif ($userRole === 'patient'): ?>
          <!-- PATIENT VIEW -->
          <li><a href="profile.php">Hi, <?php echo htmlspecialchars(explode(' ', $userName)[0]); ?></a></li>
          <li><a href="#appointment" class="btn btn-small">Book appointment</a></li>
          <li><a href="api/auth.php?action=logout" style="color: #c0392b;">Logout</a></li>

        <?php elseif ($userRole === 'doctor'): ?>
    <!-- DOCTOR VIEW -->
    <li><a href="appointmentsCheck.php">Appointments Dashboard</a></li>
    <li><a href="api/auth.php?action=logout" style="color: #c0392b;">Logout</a></li>
<?php endif; ?>
      </ul>
    </nav>
  </header>

  <main>

    <!-- ===== UNIFIED HERO ===== -->
    <section class="hero">
      <div class="container">
        <div class="hero-top">
          <div class="hero-text">
            <h1>Healthy teeth,<br>happy smiles.</h1>
            <p class="lead">Everest Dental brings friendly, affordable dental care to Birgunj. From routine check-ups to advanced treatments — all under one roof, with a gentle touch.</p>
            <div class="hero-actions">
              <a href="#appointment" class="btn">Book appointment</a>
              <a href="services.html" class="btn btn-ghost">See our services</a>
            </div>
          </div>

          <div class="hero-banner">
            <img src="./images/IMG-20261011-WA0051.jpg" alt="Everest Dental Service Center Pvt Ltd — Railway Road, Amar Chowk, Birgunj-02, Parsa">
          </div>
        </div>

        <div class="hero-supporting">
          <div class="hero-supporting-item">
            <img src="https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?q=80&w=2070&auto=format&fit=crop" alt="Dentist examining patient">
          </div>
          <div class="hero-supporting-item">
            <img src="https://images.unsplash.com/photo-1606811841689-23dfddce3e95?q=80&w=2070&auto=format&fit=crop" alt="Dental cleaning">
          </div>
          <div class="hero-supporting-item">
            <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?q=80&w=2070&auto=format&fit=crop" alt="Root canal treatment">
          </div>
        </div>
      </div>
    </section>

    <!-- ===== FEATURES ===== -->
    <section class="section" id="features">
      <div class="container">
        <h2>Why families choose Everest Dental</h2>
        <p class="section-intro">Dental care should feel calm and clear. Here is what you can expect when you visit us.</p>
        <div class="feature-grid">
          <article class="feature">
            <div class="feature-icon"><i class="fas fa-hand-holding-heart"></i></div>
            <h3>Gentle dentists</h3>
            <p>Patient, soft-spoken doctors who explain every step before they start.</p>
          </article>
          <article class="feature">
            <div class="feature-icon"><i class="fas fa-tag"></i></div>
            <h3>Clear pricing</h3>
            <p>You know the cost before treatment begins. No surprise charges.</p>
          </article>
          <article class="feature">
            <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
            <h3>Clean and safe</h3>
            <p>Sterilised tools and a spotless clinic, checked every single day.</p>
          </article>
          <article class="feature">
            <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
            <h3>Quick booking</h3>
            <p>Pick a date and time online. We confirm by phone the same day.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- ===== TESTIMONIALS ===== -->
    <section class="section section-tint" id="testimonials">
      <div class="container">
        <h2>What our patients say</h2>
        <p class="section-intro">Real stories from families across Birgunj and Parsa.</p>
        <div class="testimonial-grid">
          <figure class="testimonial">
            <blockquote>I was scared of dentists for years. The team here made my root canal painless and stress free. Highly recommended!</blockquote>
            <figcaption>Anita Sharma, Birgunj</figcaption>
          </figure>
          <figure class="testimonial">
            <blockquote>Booked online at night, got a call next morning. My kids actually enjoy their check-ups now. Great with children.</blockquote>
            <figcaption>Rakesh Verma, Parsa</figcaption>
          </figure>
          <figure class="testimonial">
            <blockquote>Honest advice and fair prices. They told me what I needed and nothing extra. That's rare and refreshing.</blockquote>
            <figcaption>Pooja Singh, Birgunj</figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- ===== APPOINTMENT ===== -->
    <section class="section" id="appointment">
      <div class="container">
        <h2>Book an appointment</h2>
        
        <?php if ($isLoggedIn && $userRole === 'patient'): ?>
            <!-- ONLY PATIENTS CAN SEE THIS FORM -->
            <p class="section-intro">Fill in your details. Your booking appears in the list below straight away.</p>
            <div class="appointment-layout">
              <form id="appointmentForm" class="card form" novalidate>
                <div class="field">
                  <label for="name">Full name</label>
                  <input type="text" id="name" name="name" autocomplete="name" required placeholder="e.g. Ramesh Shrestha">
                  <small class="error" data-for="name"></small>
                </div>
                <div class="field">
                  <label for="phone">Phone number</label>
                  <input type="tel" id="phone" name="phone" inputmode="numeric" placeholder="10-digit mobile number" autocomplete="tel" required>
                  <small class="error" data-for="phone"></small>
                </div>
                <div class="field">
                  <label for="service">Service</label>
                  <select id="service" name="service" required>
                    <option value="">Choose a service</option>
                    <option>General check-up</option>
                    <option>Teeth cleaning</option>
                    <option>Cavity filling</option>
                    <option>Root canal</option>
                    <option>Braces consultation</option>
                    <option>Teeth whitening</option>
                  </select>
                  <small class="error" data-for="service"></small>
                </div>
                <div class="field-row">
                  <div class="field">
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" required>
                    <small class="error" data-for="date"></small>
                  </div>
                  <div class="field">
                    <label for="time">Time</label>
                    <select id="time" name="time" required>
                      <option value="">Choose a time</option>
                      <option>09:00 AM</option><option>10:00 AM</option><option>11:00 AM</option>
                      <option>12:00 PM</option><option>02:00 PM</option><option>03:00 PM</option>
                      <option>04:00 PM</option><option>05:00 PM</option><option>06:00 PM</option>
                    </select>
                    <small class="error" data-for="time"></small>
                  </div>
                </div>
                <div class="field">
                  <label for="message">Tell us about your problem (optional)</label>
                  <textarea id="message" name="message" rows="3" maxlength="300" placeholder="For example: pain in the lower left tooth since two days"></textarea>
                </div>
                <button type="submit" class="btn btn-block">Book appointment</button>
                <p class="form-status" id="formStatus" role="status" aria-live="polite"></p>
              </form>

              <div class="appointments" id="appointments">
                <div class="appointments-head">
                  <h3>Your appointments</h3>
                  <button type="button" class="link-btn" id="clearAll" hidden>Clear all</button>
                </div>
                <p class="empty" id="emptyState">No appointments yet. Book your first visit using the form.</p>
                <ul class="appointment-list" id="appointmentList"></ul>
                <p class="note">Appointments are saved in the database.</p>
              </div>
            </div>

        <?php elseif (!$isLoggedIn): ?>
            <!-- GUESTS SEE THIS -->
            <div style="text-align: center; padding: 3rem; background: #f9fcfd; border-radius: 18px; margin-top: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">Want to book a visit?</h3>
                <p style="margin-bottom: 1.5rem;">Please login or create an account to book an appointment.</p>
                <a href="login.php" class="btn">Login</a>
                <a href="signup.php" class="btn btn-ghost">Signup</a>
            </div>

        <?php else: ?>
            <!-- DOCTORS SEE THIS -->
            <div style="text-align: center; padding: 3rem; background: #f9fcfd; border-radius: 18px; margin-top: 2rem; box-shadow: 0 4px 20px rgba(0,0,0,0.05);">
                <h3 style="color: var(--primary); margin-bottom: 1rem;">Doctor Access</h3>
                <p style="margin-bottom: 1.5rem;">Doctors cannot book appointments. Please go to your dashboard to view patient bookings.</p>
                <a href="profile.php" class="btn">Go to Dashboard</a>
            </div>
        <?php endif; ?>

      </div>
    </section>

  </main>

  <footer class="site-footer">
    <div class="container footer-grid">
      <div>
        <div class="footer-brand-wrap">
          <img src="./images/IMG-20261011-WA0049.jpg" alt="Everest Dental Logo">
          <p class="footer-brand" style="margin: 0;">Everest Dental Service Center Pvt Ltd</p>
        </div>
        <p>Simple, gentle dental care for the whole family.</p>
      </div>
      <div>
        <p class="footer-title">Pages</p>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.html">About us</a></li>
          <li><a href="services.html">Services</a></li>
          <li><a href="contact.html">Contact us</a></li>
        </ul>
      </div>
      <div>
        <p class="footer-title">Visit us</p>
        <p>Railway Road, Amar Chowk, Near Laxmi Narayan Party Palace, Birgunj-02, Parsa</p>
        <p>Sun to Fri: 10:00 am – 6:00 pm</p>
        <p>Sat: 10:00 am – 3:00 pm</p>
        <p>+977-51-527343</p>
        <p>+977-9855023492</p>
        <p>+977-9845890510</p>
        <p>+977-051523459</p>
        <p>sophiabhandari118@gmail.com</p>
      </div>
    </div>
    <p class="footer-bottom container">&copy; <span id="year">2026</span> Everest Dental Service Center Pvt Ltd. All rights reserved.</p>
  </footer>

  <script src="js/main.js"></script>
  <script src="js/appointments.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const toggle = document.getElementById('navToggle');
      const navLinks = document.getElementById('navLinks');
      if (toggle && navLinks) {
        toggle.addEventListener('click', function() {
          const expanded = this.getAttribute('aria-expanded') === 'true' ? false : true;
          this.setAttribute('aria-expanded', expanded);
          navLinks.classList.toggle('show');
        });
      }
    });
  </script>
</body>
</html>