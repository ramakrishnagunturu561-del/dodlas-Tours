<?php
require_once __DIR__ . '/config.php';

$activeNav = $activeNav ?? '';
$isHomeActive         = ($activeNav === 'home') ? ' active' : '';
$isAboutActive        = ($activeNav === 'about') ? ' active' : '';
$isFixedActive        = ($activeNav === 'fixed') ? ' active' : '';
$isPilgrimageActive   = ($activeNav === 'pilgrimage') ? ' active' : '';
$isHolidaysActive     = ($activeNav === 'holidays') ? ' active' : '';
$isSpecialActive      = ($activeNav === 'special-itineraries' || $activeNav === 'destinations') ? ' active' : '';
$isServicesActive     = ($activeNav === 'services') ? ' active' : '';
$isGalleryActive      = ($activeNav === 'gallery') ? ' active' : '';
$isContactActive      = ($activeNav === 'contact') ? ' active' : '';
?>
  <!-- ==========================================================================
       2. NAVIGATION BAR
       ========================================================================== -->
  <header class="luxury-navbar-wrap">
    <div class="luxury-container">
      <nav class="luxury-navbar">
        <!-- Logo -->
        <a href="<?= dodla_url('index') ?>" class="luxury-brand" aria-label="Dodla's Tours & Travels">
          <img src="images/Home-1/logo1.png" alt="Dodla's Tours & Travels" class="original-brand-logo" style="height: 44px; max-height: 46px; width: auto; max-width: 170px; object-fit: contain; display: block;">
        </a>

        <!-- Navigation Menu -->
        <ul class="luxury-nav-menu" id="navMenu">
          <li class="luxury-nav-item<?= $isHomeActive ?>">
            <a href="<?= dodla_url('index') ?>" class="luxury-nav-link<?= $isHomeActive ?>">Home</a>
          </li>
          <li class="luxury-nav-item<?= $isAboutActive ?>">
            <a href="<?= dodla_url('about') ?>" class="luxury-nav-link<?= $isAboutActive ?>">About Us</a>
          </li>
          <li class="luxury-nav-item<?= $isFixedActive ?>">
            <a href="<?= dodla_url('fixeddeparture') ?>" class="luxury-nav-link<?= $isFixedActive ?>" style="color:#C5A059; font-weight:700;">
              Fixed Departures
            </a>
          </li>
          <li class="luxury-nav-item has-dropdown<?= $isPilgrimageActive ?>">
            <a href="<?= dodla_url('pilgrimage-tours') ?>" class="luxury-nav-link<?= $isPilgrimageActive ?>">
              Pilgrimages <span style="font-size:11px;">&#9662;</span>
            </a>
            <div class="luxury-dropdown">
              <a href="<?= dodla_url('pilgrimage-tours') ?>" class="luxury-dropdown-item">All Pilgrimage Yatras</a>
              <a href="<?= dodla_url('fixeddeparture') ?>" class="luxury-dropdown-item" style="color:#C5A059; font-weight:600;">&#9733; All Fixed Departures (11 Tours)</a>
              <a href="<?= dodla_url('chardham') ?>" class="luxury-dropdown-item">Uttarakhand Chardham Yatra</a>
              <a href="<?= dodla_url('amarnathkashmir') ?>" class="luxury-dropdown-item">Amarnath &amp; Kashmir Yatra</a>
              <a href="<?= dodla_url('kailash') ?>" class="luxury-dropdown-item">Kailash Manasarovar Yatra</a>
              <a href="<?= dodla_url('nepalmukthinath') ?>" class="luxury-dropdown-item">Nepal &amp; Muktinath Yatra</a>
              <a href="<?= dodla_url('srilankasankari') ?>" class="luxury-dropdown-item">Sri Lanka Ramayana Trail</a>
              <a href="<?= dodla_url('south') ?>" class="luxury-dropdown-item">South India Temple Circuit</a>
              <a href="<?= dodla_url('north') ?>" class="luxury-dropdown-item">North India Temple Circuit</a>
            </div>
          </li>
          <li class="luxury-nav-item has-dropdown<?= $isHolidaysActive ?>">
            <a href="<?= dodla_url('holidaytours') ?>" class="luxury-nav-link<?= $isHolidaysActive ?>">
              Holidays <span style="font-size:11px;">&#9662;</span>
            </a>
            <div class="luxury-dropdown">
              <a href="<?= dodla_url('holidaytours') ?>" class="luxury-dropdown-item">All Holiday Tours</a>
              <a href="<?= dodla_url('domestic-tours') ?>" class="luxury-dropdown-item">Domestic Holiday Tours</a>
              <a href="<?= dodla_url('international-tours') ?>" class="luxury-dropdown-item">International Tours</a>
              <a href="<?= dodla_url('tour-packages') ?>" class="luxury-dropdown-item">Complete Tour Packages</a>
            </div>
          </li>
          <li class="luxury-nav-item<?= $isSpecialActive ?>">
            <a href="<?= dodla_url('special-itineraries') ?>" class="luxury-nav-link<?= $isSpecialActive ?>">Special Itineraries</a>
          </li>
          <li class="luxury-nav-item<?= $isServicesActive ?>">
            <a href="<?= dodla_url('services') ?>" class="luxury-nav-link<?= $isServicesActive ?>">Services</a>
          </li>
          <li class="luxury-nav-item<?= $isGalleryActive ?>">
            <a href="<?= dodla_url('gallery') ?>" class="luxury-nav-link<?= $isGalleryActive ?>">Gallery</a>
          </li>
          <li class="luxury-nav-item<?= $isContactActive ?>">
            <a href="<?= dodla_url('contact') ?>" class="luxury-nav-link<?= $isContactActive ?>">Contact</a>
          </li>
        </ul>

        <!-- Right Call to Action -->
        <div class="luxury-nav-cta">
          <div class="luxury-lang-switch">
            <button type="button" class="lang-btn active" data-lang="en" onclick="window.dodlaLang.setLang('en')">EN</button>
            <span class="lang-sep">|</span>
            <button type="button" class="lang-btn" data-lang="te" onclick="window.dodlaLang.setLang('te')">తెలుగు</button>
          </div>
          <a href="<?= dodla_url('enquiry') ?>" class="btn-gold-pill">
            <span>Enquire Now</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>

        <!-- Mobile hamburger toggle -->
        <button class="mobile-nav-toggle" id="mobileToggle" aria-label="Toggle navigation">
          <span></span>
          <span></span>
          <span></span>
        </button>
      </nav>
    </div>
  </header>
