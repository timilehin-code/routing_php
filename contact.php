<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Crowdure — Trusted Crowdfunding for Real Causes" />

  <title><?= htmlspecialchars($title ?? 'Crowdure') ?></title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/5PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />

  <style>
    :root {
      --primary: #0066cc;
      --primary-dark: #004080;
      --primary-medium: #0056b3;
      --highlight: #4dabff;
      --bg: #0d3b6b;
      --bg-dark: #0a2e54;
      --text: #f8fafc;
      --text-light: #cbd5e1;
      --glass: rgba(15, 50, 85, 0.75);
      --glass-border: rgba(255, 255, 255, 0.12);
      --shadow: 0 12px 40px rgba(0, 0, 0, 0.35);
      --radius: 1rem;
      --radius-pill: 9999px;
      --transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
      --dropdown-gap: 8px;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', system-ui, sans-serif;
      color: var(--text);
    }

    .container {
      max-width: 1480px;
      margin: 0 auto;
      padding: 0 1.75rem;
    }

    .main-header {
      background: linear-gradient(to bottom, rgba(13, 59, 107, 0.92), rgba(13, 59, 107, 0.85));
      backdrop-filter: blur(16px);
      border-bottom: 1px solid var(--glass-border);
      position: sticky;
      top: 0;
      z-index: 1000;
      height: 80px;
    }

    .main-header .container {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 100%;
    }

    /* Logo */
    .logo {
      font-size: clamp(1.8rem, 4.5vw, 2.4rem);
      font-weight: 800;
      letter-spacing: -1px;
      background: linear-gradient(90deg, var(--highlight), #60a5fa);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      text-decoration: none;
      transition: var(--transition);
    }

    .logo:hover {
      transform: scale(1.04);
    }

    /* Navigation */
    .nav-left,
    .nav-right {
      display: flex;
      align-items: center;
      gap: 2.5rem;
    }

    /* Search - Improved design */
    .search-container {
      position: relative;
      display: flex;
      align-items: center;
    }

    .search-link {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 0.7rem 1.4rem;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid var(--glass-border);
      border-radius: var(--radius-pill);
      color: var(--text);
      font-weight: 500;
      text-decoration: none;
      transition: var(--transition);
    }

    .search-link:hover,
    .search-link:focus {
      background: rgba(255, 255, 255, 0.18);
      color: var(--highlight);
      box-shadow: 0 0 0 3px rgba(77, 171, 255, 0.3);
      transform: translateY(-1px);
    }

    .search-icon {
      font-size: 1.3rem;
      color: var(--highlight);
    }

    .search-text {
      font-size: 1.05rem;
    }

    /* Dropdown container */
    .dropdown {
      position: relative;
    }

    .dropdown-trigger {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      padding: 0.7rem 1.5rem;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid var(--glass-border);
      border-radius: var(--radius-pill);
      font-weight: 600;
      color: white;
      cursor: pointer;
      transition: var(--transition);
    }

    .dropdown-trigger:hover,
    .dropdown-trigger:focus {
      background: rgba(255, 255, 255, 0.18);
      color: var(--highlight);
      box-shadow: 0 0 0 3px rgba(77, 171, 255, 0.3);
    }

    .dropdown-trigger i {
      transition: transform 0.3s ease;
    }

    .dropdown-trigger[aria-expanded="true"] i {
      transform: rotate(180deg);
    }

    /* Dropdown menu */
    .dropdown-menu {
      position: absolute;
      top: 100%;
      margin-top: var(--dropdown-gap);
      left: 0;
      background: var(--glass);
      backdrop-filter: blur(12px);
      border: 1px solid var(--glass-border);
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 1rem 0;
      opacity: 0;
      visibility: hidden;
      transform: translateY(-10px);
      transition: opacity 0.3s ease, transform 0.3s ease, visibility 0.3s;
      z-index: 1001;
      min-width: 280px;
    }

    .mega-menu {
      left: 50%;
      transform: translateX(-50%);
      width: 960px;
      max-width: 95vw;
    }

    .dropdown:hover .dropdown-menu,
    .dropdown:focus-within .dropdown-menu {
      opacity: 1;
      visibility: visible;
      transform: translateY(0);
    }

    .dropdown-menu a {
      display: block;
      padding: 0.9rem 1.5rem;
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: var(--transition);
    }

    .dropdown-menu a:hover,
    .dropdown-menu a:focus {
      background: rgba(255, 255, 255, 0.1);
      color: var(--highlight);
    }

    /* CTA - Blue "Get Started" / "Start a Campaign" */
    .cta-btn {
      background: rgb(39, 80, 123);
      color: white;
      padding: 0.9rem 2.2rem;
      border-radius: var(--radius-pill);
      font-weight: 700;
      text-decoration: none;
      box-shadow: 0 6px 20px rgba(0, 102, 204, 0.35);
      transition: var(--transition);
      white-space: nowrap;
    }

    .cta-btn:hover,
    .cta-btn:focus {
      background: var(--primary-medium);
      transform: translateY(-3px);
      box-shadow: 0 12px 30px rgba(0, 102, 204, 0.45);
    }

    /* Mobile */
    .mobile-toggle {
      display: none;
      font-size: 1.9rem;
      color: white;
      cursor: pointer;
      background: none;
      border: none;
      padding: 0.5rem;
    }

    .mobile-menu {
      position: fixed;
      inset: 80px 0 0 0;
      background: var(--bg-dark);
      transform: translateX(-100%);
      transition: transform 0.45s ease;
      z-index: 999;
      padding: 2.5rem 1.75rem;
      overflow-y: auto;
    }

    .mobile-menu.active {
      transform: translateX(0);
    }

    .mobile-menu a {
      display: block;
      padding: 1.25rem 0;
      color: white;
      font-size: 1.2rem;
      font-weight: 500;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .mobile-menu a:hover {
      color: var(--highlight);
    }

    @media (max-width: 1024px) {

      .nav-left>*:not(.search-container),
      .nav-right>*:not(.mobile-toggle) {
        display: none !important;
      }

      .mobile-toggle {
        display: block !important;
      }

      .logo {
        margin-left: 1rem;
      }

      .cta-btn,
      .nav-right a:not(.mobile-toggle) {
        display: none !important;
      }
    }

    @media (max-width: 576px) {
      .search-link {
        padding: 0.6rem 1.1rem;
      }

      .search-text {
        display: none;
      }

      .search-icon {
        font-size: 1.4rem;
      }
    }
  </style>
</head>

<body>

  <header class="main-header">
    <div class="container">
      <div class="nav-left">
        <!-- Improved Search -->
        <div class="search-container">
          <a href="../views/search.php" class="search-link">
            <i class="fas fa-search search-icon"></i>
            <span class="search-text">Search campaigns</span>
          </a>
        </div>

        <!-- Donate -->
        <div class="dropdown">
          <button class="dropdown-trigger" aria-expanded="false" aria-haspopup="true">
            Donate <i class="fas fa-chevron-down"></i>
          </button>
          <div class="dropdown-menu">
            <a href="../views/explore.php?category=medical">Medical & Health</a>
            <a href="../views/explore.php?category=education">Education</a>
            <a href="../views/explore.php?category=business">Business Startups</a>
            <a href="../views/explore.php?category=charity">Charity & Nonprofit</a>
            <a href="../views/explore.php?category=emergency">Emergencies & Memorials</a>
            <a href="../views/explore.php?category=environment">Environment</a>
            <a href="../views/explore.php">All Causes</a>
          </div>
        </div>
      </div>

      <a href="contact" class="logo">Crowdure</a>

      <div class="nav-right">
        <!-- About -->
        <div class="dropdown">
          <button class="dropdown-trigger" aria-expanded="false" aria-haspopup="true">
            About <i class="fas fa-chevron-down"></i>
          </button>
          <div class="dropdown-menu">
            <a href="test">How It Works</a>
            <a href="#">Our Mission</a>
            <a href="#">Fees & Pricing</a>
            <a href="#">Success Stories</a>
          </div>
        </div>

        <?php if (isset($_SESSION['Login']) && $_SESSION['Login'] === true): ?>
          <div class="dropdown">
            <button class="dropdown-trigger" aria-expanded="false" aria-haspopup="true">
              <?= htmlspecialchars($_SESSION['user_name'] ?? 'Account') ?> <i class="fas fa-chevron-down"></i>
            </button>
            <div class="dropdown-menu">
              <a href="../views/campaign/dashboard.php">Dashboard</a>
              <a href="../views/campaign/dashboard.php">My Campaigns</a>
              <a href="#">Profile</a>
              <a href="../../controllers/logout.php">Log Out</a>
            </div>
          </div>

          <a href="../views/campaign/create-campaign.php" class="cta-btn">Start a Campaign</a>
        <?php else: ?>
          <a href="../views/signin.php" style="color: white; font-weight: 600; text-decoration: none;">
            Sign In
          </a>
        <?php endif; ?>

        <!-- Menu icon only -->
        <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
          <i class="fas fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Menu -->
  <nav class="mobile-menu" id="mobileMenu">
    <div>
      <div style="font-size: 1.4rem; font-weight: 700; color: var(--highlight); margin: 2rem 0 1.25rem;">Explore</div>
      <a href="../views/explore.php">All Campaigns</a>
      <a href="../views/explore.php?category=medical">Medical</a>
      <a href="../views/explore.php?category=education">Education</a>
      <a href="../views/explore.php?category=business">Business</a>
      <a href="../views/explore.php?category=charity">Charity</a>
      <a href="../views/explore.php?category=emergency">Emergencies</a>
      <a href="../views/explore.php?category=environment">Environment</a>
    </div>

    <div style="margin-top: 3rem;">
      <?php if (isset($_SESSION['Login']) && $_SESSION['Login'] === true): ?>
        <a href="../views/campaign/create-campaign.php"
          style="display: block; background: rgb(39, 80, 123); color: white; font-weight: 700; padding: 1rem 2rem; border-radius: var(--radius-pill); text-align: center; margin-bottom: 1rem; box-shadow: 0 6px 20px rgba(0,102,204,0.35);">Start
          a Campaign</a>
        <a href="../../controllers/logout.php"
          style="display: block; 
          border: 2px solid #ff6b6b; 
          color: #ff6b6b; 
          font-weight: 700; 
          padding: 1rem 2rem; 
          border-radius: var(--radius-pill); 
          text-align: center;">Log
          Out</a>
      <?php else: ?>
        <a href="../views/signin.php"
          style="display: block; background: white; color: var(--primary-dark); font-weight: 700; padding: 1rem 2rem; border-radius: var(--radius-pill); text-align: center;">Sign
          In</a>
      <?php endif; ?>
    </div>
  </nav>

  <script>
    const toggle = document.getElementById('mobileToggle');
    const menu = document.getElementById('mobileMenu');
    const icon = toggle.querySelector('i');

    toggle.addEventListener('click', () => {
      menu.classList.toggle('active');
      icon.classList.toggle('fa-bars');
      icon.classList.toggle('fa-times');
    });

    document.addEventListener('click', e => {
      if (!toggle.contains(e.target) && !menu.contains(e.target)) {
        menu.classList.remove('active');
        icon.classList.add('fa-bars');
        icon.classList.remove('fa-times');
      }
    });
  </script>
</body>

</html>