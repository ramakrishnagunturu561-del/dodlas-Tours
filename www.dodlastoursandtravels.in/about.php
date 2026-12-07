<?php
$pageTitle       = "About Us — Dodla's Tours & Travels (Since 1962)";
$pageDescription = "About Dodla's Tours & Travels. Established in 1962 under the leadership of Yatra Tapasvi Dodla Ramarao and management of Dodla Hemanth Kumar. Approved by Department of Tourism, Government of India.";
$activeNav       = 'about';
$showCtaBanner   = true;
$waFloatingText  = "Hello Dodla's Tours, I would like to know more about your services.";

$pageHeadExtra = <<<'HTML'
  <style>
    /* Two-Image Automatic Slideshow Styling */
    .about-slideshow-container {
      position: relative;
      width: 100%;
      height: 420px;
      border-radius: 18px;
      overflow: hidden;
      border: 2px solid #E5D5AA;
      box-shadow: 0 16px 36px rgba(6, 31, 22, 0.12);
      background: #061F16;
    }

    .about-slide-wrapper {
      position: relative;
      width: 100%;
      height: 100%;
    }

    .about-slide {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0;
      visibility: hidden;
      transition: opacity 0.8s ease-in-out, transform 0.8s ease-in-out;
      transform: scale(1.02);
      display: block;
    }

    .about-slide.active {
      opacity: 1;
      visibility: visible;
      transform: scale(1);
    }

    .about-slide-caption {
      position: absolute;
      bottom: 20px;
      left: 20px;
      background: rgba(6, 31, 22, 0.82);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      border: 1px solid rgba(212, 175, 55, 0.4);
      color: #FAF6F0;
      padding: 8px 18px;
      border-radius: 30px;
      font-size: 12.5px;
      font-weight: 600;
      letter-spacing: 0.04em;
      z-index: 10;
      pointer-events: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .slideshow-nav-arrow {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 42px;
      height: 42px;
      background: rgba(6, 31, 22, 0.75);
      border: 1px solid rgba(212, 175, 55, 0.6);
      color: #FAF6F0;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      z-index: 12;
      transition: background 0.3s ease, border-color 0.3s ease, transform 0.2s ease, color 0.3s ease;
      outline: none;
      padding: 0;
    }

    .slideshow-nav-arrow:hover {
      background: #C5A059;
      border-color: #D4AF37;
      color: #061F16;
      transform: translateY(-50%) scale(1.08);
    }

    .slideshow-nav-arrow.prev { left: 16px; }
    .slideshow-nav-arrow.next { right: 16px; }

    .slideshow-dots-wrap {
      position: absolute;
      bottom: 20px;
      right: 20px;
      display: flex;
      gap: 8px;
      align-items: center;
      z-index: 12;
      background: rgba(6, 31, 22, 0.7);
      padding: 6px 12px;
      border-radius: 20px;
      border: 1px solid rgba(212, 175, 55, 0.3);
    }

    .slideshow-dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.45);
      border: 1px solid rgba(0, 0, 0, 0.2);
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .slideshow-dot.active {
      width: 24px;
      border-radius: 10px;
      background: #C5A059;
      border-color: #D4AF37;
    }

    /* Trust highlights bar */
    .about-trust-strip {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-top: 24px;
      padding-top: 20px;
      border-top: 1px solid #E5D5AA;
    }

    .about-trust-item {
      text-align: left;
    }

    .about-trust-val {
      font-family: var(--font-serif);
      font-size: 17px;
      font-weight: 700;
      color: #0A2E20;
      margin-bottom: 2px;
    }

    .about-trust-lbl {
      font-size: 11.5px;
      color: #7A6548;
      text-transform: uppercase;
      letter-spacing: 0.06em;
      font-weight: 600;
    }

    /* Gallery cards in About Us */
    .about-gallery-card {
      border-radius: 14px;
      overflow: hidden;
      border: 1px solid #E5D5AA;
      box-shadow: 0 4px 18px rgba(6, 31, 22, 0.06);
      background: #FFFFFF;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .about-gallery-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 10px 24px rgba(6, 31, 22, 0.12);
    }

    .about-gallery-card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      display: block;
      background: #F4EDE2;
    }

    .about-gallery-info {
      padding: 16px 18px;
    }

    .about-gallery-title {
      font-family: var(--font-serif);
      font-size: 15px;
      font-weight: 700;
      color: #0A2E20;
      margin: 0 0 4px 0;
    }

    .about-gallery-desc {
      font-size: 12.5px;
      color: #5A7365;
      line-height: 1.5;
      margin: 0;
    }

    @media (max-width: 991px) {
      .about-slideshow-container {
        height: 340px;
      }
      .about-trust-strip {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 768px) {
      .about-slideshow-container {
        height: 270px;
      }
      .about-slide-caption {
        bottom: 14px;
        left: 14px;
        font-size: 11px;
        padding: 6px 12px;
      }
      .slideshow-dots-wrap {
        bottom: 14px;
        right: 14px;
      }
      .slideshow-nav-arrow {
        width: 36px;
        height: 36px;
      }
    }

    /* Single Leadership Profile Card (Managing Director) */
    .leadership-profile-card {
      margin: 44px auto 0;
      background: #FFFDF9;
      border: 1px solid #E5D5AA;
      border-top: 3px solid #C5A059;
      border-radius: 18px;
      padding: 28px 34px;
      box-shadow: 0 10px 28px rgba(6, 31, 22, 0.06);
      display: grid;
      grid-template-columns: 200px 1fr;
      gap: 32px;
      align-items: center;
      max-width: 820px;
      transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    }

    .leadership-profile-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 36px rgba(6, 31, 22, 0.11);
      border-color: #D4AF37;
    }

    .leadership-portrait-frame {
      position: relative;
      width: 100%;
      aspect-ratio: 4 / 5;
      border-radius: 14px;
      overflow: hidden;
      border: 2px solid #D4AF37;
      background: linear-gradient(160deg, #0E3C2B 0%, #061F16 100%);
      box-shadow: inset 0 0 0 1px rgba(250, 246, 240, 0.14), 0 8px 20px rgba(6, 31, 22, 0.14);
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .leadership-portrait-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: top center;
      display: block;
    }

    .leadership-portrait-placeholder {
      width: 100%;
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 10px;
      padding: 18px;
      text-align: center;
      background: radial-gradient(circle at 50% 34%, rgba(212, 175, 55, 0.18) 0%, rgba(10, 46, 32, 0) 68%);
      box-sizing: border-box;
    }

    .leadership-monogram-ring {
      width: 82px;
      height: 82px;
      border-radius: 50%;
      border: 1.5px solid rgba(212, 175, 55, 0.72);
      background: rgba(6, 31, 22, 0.65);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.25);
    }

    .leadership-role-badge {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #F7EAD6;
      color: #0A2E20;
      border: 1px solid #E5D5AA;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 5px 14px;
      border-radius: 50px;
      margin-bottom: 12px;
    }

    .leadership-name {
      font-family: var(--font-serif);
      font-size: clamp(22px, 2.2vw, 27px);
      font-weight: 700;
      color: #0A2E20;
      margin: 0 0 8px 0;
      line-height: 1.25;
    }

    .leadership-subtitle {
      font-size: 15.5px;
      font-weight: 600;
      color: #9A7426;
      letter-spacing: 0.03em;
      margin: 0;
    }

    .leadership-divider {
      width: 54px;
      height: 2px;
      background: linear-gradient(90deg, #C5A059, #D4AF37);
      margin: 16px 0 12px 0;
      border-radius: 2px;
    }

    .leadership-meta {
      font-size: 13px;
      color: #4E6B5E;
      font-weight: 500;
      margin: 0;
      line-height: 1.6;
    }

    @media (max-width: 768px) {
      .leadership-profile-card {
        grid-template-columns: 1fr;
        gap: 20px;
        padding: 24px 20px;
        text-align: center;
        margin-top: 32px;
      }
      .leadership-portrait-frame {
        max-width: 190px;
        margin: 0 auto;
      }
      .leadership-divider {
        margin: 14px auto 12px;
      }
    }
  </style>
HTML;

$pageScriptsExtra = <<<'HTML'
  <script>
// 2. Automatic Two-Image Slideshow with Smooth Cross-Fade
    (function initAboutSlideshow() {
      const slides = document.querySelectorAll('.about-slide');
      const dots = document.querySelectorAll('.slideshow-dot');
      const prevBtn = document.getElementById('slidePrev');
      const nextBtn = document.getElementById('slideNext');
      const captionText = document.getElementById('captionText');
      const container = document.getElementById('aboutSlideshow');
      if (!slides.length) return;

      const captions = [
        "Sacred Temple Gopuram Architecture",
        "Peaceful Heritage & Resort Retreats"
      ];

      let currentIndex = 0;
      let timer = null;

      function showSlide(index) {
        if (index >= slides.length) index = 0;
        if (index < 0) index = slides.length - 1;
        currentIndex = index;

        slides.forEach(function(s, i) {
          s.classList.toggle('active', i === currentIndex);
        });

        dots.forEach(function(d, i) {
          d.classList.toggle('active', i === currentIndex);
        });

        if (captionText && captions[currentIndex]) {
          captionText.textContent = captions[currentIndex];
        }
      }

      function nextSlide() {
        showSlide(currentIndex + 1);
      }

      function prevSlide() {
        showSlide(currentIndex - 1);
      }

      function startAutoSlide() {
        stopAutoSlide();
        timer = setInterval(nextSlide, 4000);
      }

      function stopAutoSlide() {
        if (timer) clearInterval(timer);
      }

      if (prevBtn) {
        prevBtn.addEventListener('click', function(e) {
          e.stopPropagation();
          prevSlide();
          startAutoSlide();
        });
      }

      if (nextBtn) {
        nextBtn.addEventListener('click', function(e) {
          e.stopPropagation();
          nextSlide();
          startAutoSlide();
        });
      }

      dots.forEach(function(dot) {
        dot.addEventListener('click', function(e) {
          e.stopPropagation();
          const targetIdx = parseInt(this.getAttribute('data-index'), 10);
          showSlide(targetIdx);
          startAutoSlide();
        });
      });

      if (container) {
        container.addEventListener('mouseenter', stopAutoSlide);
        container.addEventListener('mouseleave', startAutoSlide);
        container.addEventListener('touchstart', stopAutoSlide, { passive: true });
        container.addEventListener('touchend', startAutoSlide, { passive: true });
      }

      // Start automatic slideshow (4-second interval)
      startAutoSlide();
    })();
  </script>
HTML;

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/topbar.php';
require __DIR__ . '/includes/header.php';
?>

  <!-- ==========================================================================
       3. INNER PAGE BANNER (CREAM + CHAMPAGNE GOLD + DEEP FOREST GREEN)
       ========================================================================== -->
  <section class="inner-page-banner">
    <div class="luxury-container">
      <div class="inner-banner-content">
        <span class="inner-banner-badge">Established in 1962 &bull; Since 1962</span>
        <h1 class="inner-banner-title">About Dodla's Tours &amp; Travels</h1>
        <p class="inner-banner-desc">Conducted under the leadership of Yatra Tapasvi Dodla Ramarao with the dedicated management of his elder son Dodla Hemanth Kumar.</p>
        <div class="inner-banner-breadcrumbs">
          <a href="<?= dodla_url('index') ?>">Home</a>
          <span>/</span>
          <span>About Us</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       4. LEADERSHIP, ESTABLISHMENT & TWO-IMAGE SLIDESHOW
       ========================================================================== -->
  <section style="padding: 70px 0; background: #FAF6F0;">
    <div class="luxury-container">
      <div style="display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 48px; align-items: center;">
        
        <!-- Left: Leadership & Establishment Content -->
        <div>
          <span class="section-badge">Leadership &amp; Heritage &bull; Since 1962</span>
          <h2 class="section-heading-primary" style="margin-bottom: 22px;">Six Decades of Devotional Leadership &amp; Sacred Service</h2>
          
          <p style="font-size: 16px; color: #1E382B; line-height: 1.85; margin-bottom: 18px;">
            Dodla's Tours &amp; Travels has been conducting pilgrimage tours under the leadership of <strong>Yatra Tapasvi Dodla Ramarao</strong>, with the successful management of his elder son <strong>Dodla Hemanth Kumar</strong>.
          </p>
          
          <p style="font-size: 15.5px; color: #1E382B; line-height: 1.8; margin-bottom: 24px;">
            Pilgrims participate in our tours not only from Andhra Pradesh but also from many other places across India. We are grateful for their continued support.
          </p>

          <!-- Establishment 1962 Box -->
          <div style="background: #FFFFFF; border-left: 4px solid #C5A059; border-radius: 0 14px 14px 0; padding: 22px 26px; box-shadow: 0 4px 18px rgba(6, 31, 22, 0.05); margin-bottom: 24px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 8px;">
              <h3 style="font-family: var(--font-serif); font-size: 18px; color: #0A2E20; margin: 0; text-transform: uppercase; letter-spacing: 0.05em;">ESTABLISHMENT &mdash; 1962</h3>
              <span style="background: #0A2E20; color: #D4AF37; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 20px; letter-spacing: 0.08em; text-transform: uppercase;">Since 1962</span>
            </div>
            <p style="color: #1E382B; font-size: 15px; line-height: 1.7; margin: 0;">
              <strong>Dodla Hemanth Kumar Tour &amp; Travels was formed in the year 1962.</strong> With dedicated guidance, ethical operations, and sacred devotion, we continue serving pilgrims and travellers with care, satvik dining, and comfortable transport across India.
            </p>
          </div>

          <!-- Trust Strip -->
          <div class="about-trust-strip">
            <div class="about-trust-item">
              <div class="about-trust-val">1962</div>
              <div class="about-trust-lbl">Established</div>
            </div>
            <div class="about-trust-item">
              <div class="about-trust-val">1975</div>
              <div class="about-trust-lbl">All-India Bus Tours</div>
            </div>
            <div class="about-trust-item">
              <div class="about-trust-val">Govt. of India</div>
              <div class="about-trust-lbl">Approved Tourism</div>
            </div>
            <div class="about-trust-item">
              <div class="about-trust-val">PSA</div>
              <div class="about-trust-lbl">Indian Airlines</div>
            </div>
          </div>

        </div>

        <!-- Right: Two-Image Automatic Slideshow -->
        <div>
          <div class="about-slideshow-container" id="aboutSlideshow">
            <div class="about-slide-wrapper">
              <!-- Slide 1: Authentic Temple Gopuram (from images/About/about.jpg) -->
              <img src="images/About/about.jpg" alt="Sacred South Indian Temple Gopuram - Dodla's Tours" class="about-slide active">
              
              <!-- Slide 2: Authentic Peaceful Heritage Retreat (from images/About/about-1.jpg) -->
              <img src="images/About/about-1.jpg" alt="Serene Heritage Retreat - Dodla's Tours" class="about-slide">
            </div>

            <!-- Dynamic Slide Caption -->
            <div class="about-slide-caption" id="slideCaption">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="#D4AF37"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
              <span id="captionText">Sacred Temple Gopuram Architecture</span>
            </div>

            <!-- Navigation Arrows -->
            <button class="slideshow-nav-arrow prev" id="slidePrev" aria-label="Previous Slide">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button class="slideshow-nav-arrow next" id="slideNext" aria-label="Next Slide">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
            </button>

            <!-- Navigation Dots -->
            <div class="slideshow-dots-wrap">
              <span class="slideshow-dot active" data-index="0" title="Slide 1"></span>
              <span class="slideshow-dot" data-index="1" title="Slide 2"></span>
            </div>
          </div>

          <div style="margin-top: 14px; text-align: center;">
            <span style="font-size: 12px; color: #7A6548; font-weight: 600; letter-spacing: 0.05em; text-transform: uppercase;">
              Authentic Archive Photographs &bull; Auto-sliding every 4 seconds
            </span>
          </div>
        </div>

      </div>

      <!-- Leadership Profile Card (Managing Director) -->
      <article class="leadership-profile-card" aria-label="Leadership Profile - Sri Dodla Hemanth Kumar">
        <div class="leadership-portrait-frame">
          <!-- PHOTO REPLACEMENT SLOT:
               Replace .leadership-portrait-placeholder below with:
               <img src="images/About/dodla-hemanth-kumar.jpg" alt="Sri Dodla Hemanth Kumar - Managing Director" class="leadership-portrait-img"> -->
          <div class="leadership-portrait-placeholder" role="img" aria-label="Portrait placeholder for Sri Dodla Hemanth Kumar">
            <div class="leadership-monogram-ring">
              <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                <circle cx="12" cy="7" r="4"/>
              </svg>
            </div>
            <span style="font-family: var(--font-serif); font-size: 14px; font-weight: 700; letter-spacing: 0.2em; color: #E5D5AA;">DHK</span>
          </div>
        </div>
        <div>
          <span class="leadership-role-badge">Managing Director</span>
          <h3 class="leadership-name">Sri Dodla Hemanth Kumar</h3>
          <p class="leadership-subtitle">Continuing the Legacy Since 1962</p>
          <div class="leadership-divider"></div>
          <p class="leadership-meta">Dodla's Tours &amp; Travels &bull; Head Office, Vijayawada</p>
        </div>
      </article>
    </div>
  </section>

  <!-- ==========================================================================
       5. ALL AUTHENTIC ACCREDITATIONS & CORE SERVICES (VERBATIM ORIGINAL CONTENT)
       ========================================================================== -->
  <section style="padding: 70px 0; background: #FFFFFF; border-top: 1px solid #E5D5AA;">
    <div class="luxury-container">
      <div class="section-header-centered">
        <span class="section-badge">Credentials &amp; Operations</span>
        <h2 class="section-heading-primary">Official Accreditations &amp; Capabilities</h2>
        <p class="section-subtext">Verified government recognition, transportation infrastructure, and travel capabilities preserved from our founding charter.</p>
      </div>

      <div class="about-pillars-grid">
        <!-- 1. Government Approval -->
        <div class="about-pillar-card">
          <div class="about-pillar-num">01</div>
          <h3 class="about-pillar-title">Accreditations</h3>
          <p class="about-pillar-desc">
            <strong>Approved by Department of Tourism, Government of India.</strong> Recognized for adherence to supreme safety standards, verified pilgrimage operations, and ethical management across all-India circuits.
          </p>
        </div>

        <!-- 2. Bus Tours Since 1975 -->
        <div class="about-pillar-card">
          <div class="about-pillar-num">02</div>
          <h3 class="about-pillar-title">Bus Tours</h3>
          <p class="about-pillar-desc">
            <strong>Tours Bus was launched in 1975 to all over India.</strong> AC Volvo buses are also available in our company for maximum comfort on long-distance highway circuits and mountain passes.
          </p>
        </div>

        <!-- 3. Indian Airlines PSA -->
        <div class="about-pillar-card">
          <div class="about-pillar-num">03</div>
          <h3 class="about-pillar-title">Airlines Ticketing</h3>
          <p class="about-pillar-desc">
            <strong>Company is Passenger Sales Agent for Indian Airlines</strong> and several other private airlines operating internationally, offering immediate ticket confirmations and international flight connections.
          </p>
        </div>

        <!-- 4. Train Tours -->
        <div class="about-pillar-card">
          <div class="about-pillar-num">04</div>
          <h3 class="about-pillar-title">Train Tours</h3>
          <p class="about-pillar-desc">
            Handling FIT and Groups of Cultural Interest Tours, Special Interest Tours, Incentive Tours, Business Travellers Tours, Conference and Convention from around the globe.
          </p>
        </div>

        <!-- 5. Transport Fleet -->
        <div class="about-pillar-card">
          <div class="about-pillar-num">05</div>
          <h3 class="about-pillar-title">Transport Fleet</h3>
          <p class="about-pillar-desc">
            We have a large fleet of vehicles which include large and mini coaches, Tempo Traveller, Toyota Innova and Chevrolet Tavera cars. We also work with transport providers to arrange vehicles for conferences and charter movements. Transport on water is also available.
          </p>
        </div>

        <!-- 6. Multilingual Escorts -->
        <div class="about-pillar-card">
          <div class="about-pillar-num">06</div>
          <h3 class="about-pillar-title">Language Speaking Guides / Escorts</h3>
          <p class="about-pillar-desc">
            We have highly qualified and experienced guides and escorts for various languages like Italian, French, German, Spanish, Japanese, Russian and Chinese, providing personalized services to customers.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       6. AUTHENTIC COMPANY FLEET & OPERATIONS GALLERY
       ========================================================================== -->
  <section style="padding: 70px 0; background: #FAF6F0; border-top: 1px solid #E5D5AA;">
    <div class="luxury-container">
      <div class="section-header-centered">
        <span class="section-badge">Original Travel Archive</span>
        <h2 class="section-heading-primary">Authentic Fleet &amp; Field Operations</h2>
        <p class="section-subtext">Original photographs from Dodla's Tours &amp; Travels archives showcasing transport fleet, multilingual escorts, and sacred journeys.</p>
      </div>

      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 24px;">
        
        <!-- Image 1: Original Fleet Lineup (about-23.jpg) -->
        <div class="about-gallery-card">
          <img src="images/About/about-23.jpg" alt="Dodla's Transport Fleet - Swift Dzire, Toyota Innova, Tata Indigo, Chevrolet Tavera, Tempo Traveller">
          <div class="about-gallery-info">
            <h4 class="about-gallery-title">Company Transport Fleet</h4>
            <p class="about-gallery-desc">Tempo Traveller, Toyota Innova, Chevrolet Tavera, Swift Dzire &amp; large/mini coaches for pilgrimages and group charters.</p>
          </div>
        </div>

        <!-- Image 2: Original Multilingual Guide (about21.jpg) -->
        <div class="about-gallery-card">
          <img src="images/About/about21.jpg" alt="Language Speaking Guides and Escorts - Dodla's Tours">
          <div class="about-gallery-info">
            <h4 class="about-gallery-title">Language Speaking Escorts</h4>
            <p class="about-gallery-desc">Experienced guides providing personalized service in Italian, French, German, Spanish, Japanese, Russian &amp; Chinese.</p>
          </div>
        </div>

        <!-- Image 3: Original Travel Infrastructure (about3.jpg) -->
        <div class="about-gallery-card">
          <img src="images/About/about3.jpg" alt="Air, Rail and Road Infrastructure - Dodla's Tours">
          <div class="about-gallery-info">
            <h4 class="about-gallery-title">Multi-Modal Travel Network</h4>
            <p class="about-gallery-desc">Passenger Sales Agent for Indian Airlines, all-India rail group handling, and AC Volvo bus fleet operations since 1975.</p>
          </div>
        </div>

        <!-- Image 4: Devotees on Sacred Yatra (badrinath.jpg) -->
        <div class="about-gallery-card">
          <img src="images/Reservation/badrinath.jpg" alt="Devotees on Sacred Pilgrimage Yatra">
          <div class="about-gallery-info">
            <h4 class="about-gallery-title">Sacred Pilgrimage Yatras</h4>
            <p class="about-gallery-desc">Thousands of devotees from Andhra Pradesh and across India experiencing blissful and peaceful temple darshans.</p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================================================
       7. FINANCIALS & REGISTERED HEAD OFFICE (ORIGINAL DATA)
       ========================================================================== -->
  <section style="padding: 70px 0; background: #FFFFFF; border-top: 1px solid #E5D5AA;">
    <div class="luxury-container">
      <div style="background: #FFFDF9; border: 1px solid #E5D5AA; border-radius: 18px; padding: 36px 40px; box-shadow: 0 10px 24px rgba(6, 31, 22,0.04); display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center;">
        
        <!-- Left: Financials Statement -->
        <div>
          <span class="section-badge">Financial Stability</span>
          <h3 style="font-family: var(--font-serif); font-size: 26px; color: #0A2E20; margin: 10px 0 14px;">Rock-Solid Financial Base</h3>
          <p style="font-size: 16px; color: #1E382B; line-height: 1.8; margin-bottom: 14px;">
            <strong>Company has a very great financial base.</strong>
          </p>
          <p style="font-size: 14.5px; color: #3A5545; line-height: 1.7; margin-bottom: 20px;">
            Built over six decades of continuous service since 1962, our strong capital foundation and unblemished track record guarantee that every booking, hotel reservation, fleet movement, and customized yatra is executed without failure.
          </p>
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="<?= dodla_url('fixeddeparture') ?>" class="btn-card-details" style="padding: 11px 22px; font-size: 13.5px;">
              View Fixed Departures &rarr;
            </a>
            <a href="<?= dodla_url('enquiry') ?>" class="btn-gold-pill" style="padding: 11px 22px; font-size: 13.5px;">
              <span>Enquire for Custom Tour</span>
            </a>
          </div>
        </div>

        <!-- Right: Registered Head Office -->
        <div style="background: #FFFFFF; border: 1px solid #E5D5AA; border-radius: 14px; padding: 26px 28px; box-shadow: 0 4px 16px rgba(6, 31, 22,0.04);">
          <span class="section-badge" style="margin-bottom: 8px;">Registered Headquarters</span>
          <h4 style="font-family: var(--font-serif); font-size: 20px; color: #0A2E20; margin: 10px 0 12px;">Vijayawada Head Office</h4>
          <p style="font-size: 14px; color: #1E382B; line-height: 1.6; margin-bottom: 8px;">
            <strong>Address:</strong> Shop No. NB 39, Kaleswara Rao Market (Upstairs), Opp Vasthralatha, Vijayawada - 520002, Andhra Pradesh.
          </p>
          <p style="font-size: 14px; color: #1E382B; line-height: 1.6; margin-bottom: 8px;">
            <strong>Landline:</strong> 0866-242227, 2424145 | (H) 2562555
          </p>
          <p style="font-size: 14px; color: #1E382B; line-height: 1.6; margin-bottom: 8px;">
            <strong>Mobile / WhatsApp:</strong> +91 98481 24759, 94945 31001, 94944 78234
          </p>
          <p style="font-size: 14px; color: #1E382B; line-height: 1.6; margin-bottom: 16px;">
            <strong>Email:</strong> dodlahemanth@gmail.com
          </p>
          <a href="<?= dodla_url('contact') ?>" class="btn-gold-pill" style="display: inline-flex;">
            <span>Contact Head Office</span>
          </a>
        </div>

      </div>
    </div>
  </section>

<?php
require __DIR__ . '/includes/cta-banner.php';
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
