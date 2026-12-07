<?php
require_once __DIR__ . '/includes/config.php';

$pageTitle       = "Dodla's Tours & Travels — 64 Years of Sacred Journeys | Est. 1962";
$pageDescription = "Founded in 1962 by Yatra Tapasvi Dodla Ramarao, Dodla's Tours & Travels provides authentic, comfortable, and reliable pilgrimage yatras and holiday tours across India.";
$activeNav       = 'home';
$showCtaBanner   = true;

$fallbackTourUrlJson = json_encode(dodla_url('pilgrimage-tours'), JSON_UNESCAPED_SLASHES);
$pageScriptsExtra = str_replace("'__FALLBACK_TOUR_URL__'", $fallbackTourUrlJson, <<<'HTML'
  <script>
// 2. Cinematic Hero 3-Slide Auto Slideshow (4s cross-fade)
    (function initHeroSlider() {
      const container = document.getElementById('heroSlideshow');
      if (!container) return;
      const slides = container.querySelectorAll('.hero-cinematic-slide');
      const dots = container.querySelectorAll('.hero-dot');
      const prevBtn = document.getElementById('heroPrevBtn');
      const nextBtn = document.getElementById('heroNextBtn');
      const locationText = document.getElementById('heroLocationText');
      if (!slides.length) return;

      let current = 0;
      let timer = null;

      function goToSlide(idx) {
        slides[current].classList.remove('active');
        if (dots[current]) dots[current].classList.remove('active');
        current = (idx + slides.length) % slides.length;
        slides[current].classList.add('active');
        if (dots[current]) dots[current].classList.add('active');
        
        // Update location tag
        const loc = slides[current].getAttribute('data-location');
        if (locationText && loc) {
          locationText.textContent = loc;
        }
      }

      function nextSlide() { goToSlide(current + 1); }
      function prevSlide() { goToSlide(current - 1); }

      function resetTimer() {
        if (timer) clearInterval(timer);
        timer = setInterval(nextSlide, 4500);
      }

      if (nextBtn) nextBtn.addEventListener('click', function() { nextSlide(); resetTimer(); });
      if (prevBtn) prevBtn.addEventListener('click', function() { prevSlide(); resetTimer(); });

      dots.forEach(function(dot) {
        dot.addEventListener('click', function() {
          const idx = parseInt(this.getAttribute('data-index'), 10);
          goToSlide(idx);
          resetTimer();
        });
      });

      // Pause on hover
      container.addEventListener('mouseenter', function() { if (timer) clearInterval(timer); });
      container.addEventListener('mouseleave', resetTimer);

      // Start auto-slideshow
      resetTimer();
    })();

    // 3. Plan Your Sacred Journey Search Action
    function executeTourSearch() {
      const tourSelect = document.getElementById('searchTourType');
      const targetUrl = tourSelect ? tourSelect.value : '__FALLBACK_TOUR_URL__';
      window.location.href = targetUrl;
    }
  </script>
HTML
);

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/topbar.php';
require __DIR__ . '/includes/header.php';
?>

  <!-- ==========================================================================
       3. CINEMATIC HERO SLIDESHOW (Matching Reference Design)
       ========================================================================== -->
  <section class="hero-cinematic-banner" id="heroSlideshow" aria-label="64 Years of Sacred Journeys Slideshow">
    <!-- Full-Bleed Background Slides -->
    <div class="hero-cinematic-slider">
      <!-- Slide 1: Kedarnath Temple (Default Active in Reference) -->
      <div class="hero-cinematic-slide active" data-slide="0" data-location="Kedarnath Dham, Uttarakhand">
        <img src="images/slideshow/slide-2.jpg" alt="Kedarnath Temple Sacred Himalayan Jyotirlinga Shrine" class="hero-cinematic-img">
        <div class="hero-cinematic-overlay" style="background: linear-gradient(90deg, rgba(6,31,22,0.88) 0%, rgba(6,31,22,0.68) 50%, rgba(6,31,22,0.25) 100%);"></div>
      </div>

      <!-- Slide 2: Badrinath Temple -->
      <div class="hero-cinematic-slide" data-slide="1" data-location="Badrinath Dham, Uttarakhand">
        <img src="images/slideshow/slide-3.jpg" alt="Badrinath Temple Sri Badri Vishal Chardham Shrine" class="hero-cinematic-img">
        <div class="hero-cinematic-overlay" style="background: linear-gradient(90deg, rgba(6,31,22,0.88) 0%, rgba(6,31,22,0.68) 50%, rgba(6,31,22,0.25) 100%);"></div>
      </div>

      <!-- Slide 3: Tirumala Sri Venkateswara Temple -->
      <div class="hero-cinematic-slide" data-slide="2" data-location="Tirumala Tirupati, Andhra Pradesh">
        <img src="images/slideshow/slide-1.jpg" alt="Tirumala Sri Venkateswara Temple Gopuram" class="hero-cinematic-img">
        <div class="hero-cinematic-overlay" style="background: linear-gradient(90deg, rgba(6,31,22,0.88) 0%, rgba(6,31,22,0.68) 50%, rgba(6,31,22,0.25) 100%);"></div>
      </div>
    </div>

    <!-- Overlaid Hero Content inside luxury-container -->
    <div class="luxury-container hero-cinematic-content-wrap" style="position: relative; z-index: 10;">
      <div class="hero-cinematic-text-box" style="max-width: 720px; padding-top: 30px; padding-bottom: 50px;">
        
        <!-- Top Pill Badge -->
        <div style="margin-bottom: 16px;">
          <span style="display:inline-block; padding: 6px 16px; background: rgba(212, 175, 55, 0.18); border: 1px solid rgba(212, 175, 55, 0.45); color: #D4AF37; font-size: 11.5px; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; border-radius: 50px;">
            PILGRIMAGES FOR A HIGHER LIFE
          </span>
        </div>

        <!-- Script Accent & Main Heading -->
        <div class="hero-title-group" style="position: relative; margin-bottom: 18px;">
          <div class="font-script-accent hero-script-eyebrow">
            Journey with Faith
          </div>
          <h1 class="hero-cinematic-heading" style="font-family: var(--font-serif); font-size: clamp(38px, 5.2vw, 56px); font-weight: 700; line-height: 1.15; color: #FFFFFF; margin: 0 0 16px;">
            64 Years <span style="font-style:italic; font-weight:400; font-family:Georgia, serif; font-size:0.85em; opacity:0.9;">of</span><br>
            <span style="color: #D4AF37;">Sacred Journeys</span>
          </h1>
        </div>

        <!-- Lead Paragraph -->
        <p class="hero-cinematic-lead" style="font-size: 15.5px; line-height: 1.7; color: #E1EFEA; margin-bottom: 26px; max-width: 620px;">
          Founded in 1962 by Yatra Tapasvi Dodla Ramarao, we have been serving pilgrims and travellers for over 64 years with dedicated, reliable and comfortable tour services across India.
        </p>

        <!-- CTA Action Buttons -->
        <div style="display: flex; gap: 14px; flex-wrap: wrap; align-items: center; margin-bottom: 24px;">
          <a href="<?= dodla_url('pilgrimage-tours') ?>" class="btn-gold-pill">
            <span>Explore Pilgrimages</span>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="<?= dodla_url('enquiry') ?>" class="btn-forest-pill">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            <span>Plan Your Journey</span>
          </a>
          <a href="#aboutUsSection" class="btn-story-pill">
            <span class="btn-story-icon">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
            </span>
            <span>Watch Our Story &bull; <small style="opacity:0.85;">A Legacy of Faith &amp; Service</small></span>
          </a>
        </div>

      </div>
    </div>

    <!-- Bottom Right Location Tag -->
    <div style="position: absolute; bottom: 65px; right: 40px; z-index: 15;" id="heroLocationBadge">
      <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(6, 31, 22, 0.75); backdrop-filter: blur(8px); border: 1px solid rgba(212, 175, 55, 0.4); padding: 7px 16px; border-radius: 50px; color: #FFFFFF; font-size: 13px;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="#D4AF37"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
        <span id="heroLocationText" style="font-weight: 600;">Kedarnath Dham, Uttarakhand</span>
      </div>
    </div>

    <!-- Navigation Arrows -->
    <button class="hero-cinematic-arrow prev" id="heroPrevBtn" aria-label="Previous Slide">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button class="hero-cinematic-arrow next" id="heroNextBtn" aria-label="Next Slide">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>
    </button>

    <!-- 3 Indicator Dots -->
    <div class="hero-cinematic-dots" id="heroDots">
      <button class="hero-dot active" data-index="0" aria-label="Slide 1: Kedarnath Temple"></button>
      <button class="hero-dot" data-index="1" aria-label="Slide 2: Badrinath Temple"></button>
      <button class="hero-dot" data-index="2" aria-label="Slide 3: Tirumala Sri Venkateswara Temple"></button>
    </div>
  </section>

  <!-- ==========================================================================
       4. OVERLAPPING "PLAN YOUR SACRED JOURNEY" SEARCH BAR
       ========================================================================== -->
  <div class="luxury-container" style="position: relative;">
    <div class="search-floating-card">
      
      <!-- Brand & Title -->
      <div class="search-card-brand">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2"><path d="M3 20h18L17 7l-5 7-3-4-6 10z"/></svg>
        <div>
          <div class="search-card-title">Plan Your Sacred Journey</div>
          <small style="color:#4E6B5E; font-size:11.5px;">Curated Pilgrimages Since 1962</small>
        </div>
      </div>

      <!-- Field 1: Tour Type -->
      <div class="search-field-item">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="#D4AF37"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
        <div>
          <div style="font-size:10.5px; color:#4E6B5E; text-transform:uppercase; letter-spacing:0.05em; font-weight:700;">Tour Type</div>
          <select id="searchTourType" aria-label="Tour Type">
            <option value="<?= dodla_url('pilgrimage-tours') ?>">All Pilgrimages</option>
            <option value="<?= dodla_url('chardham') ?>">Uttarakhand Chardham Yatra</option>
            <option value="<?= dodla_url('amarnathkashmir') ?>">Amarnath &amp; Kashmir Yatra</option>
            <option value="<?= dodla_url('kailash') ?>">Kailash Manasarovar Yatra</option>
            <option value="<?= dodla_url('nepalmukthinath') ?>">Nepal &amp; Muktinath Yatra</option>
            <option value="<?= dodla_url('srilankasankari') ?>">Sri Lanka Ramayana Trail</option>
            <option value="<?= dodla_url('south') ?>">South India Temple Circuit</option>
            <option value="<?= dodla_url('north') ?>">North India Temple Circuit</option>
            <option value="<?= dodla_url('holidaytours') ?>">Holiday Tours</option>
          </select>
        </div>
      </div>

      <!-- Field 2: Travel Month -->
      <div class="search-field-item">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        <div>
          <div style="font-size:10.5px; color:#4E6B5E; text-transform:uppercase; letter-spacing:0.05em; font-weight:700;">Travel Month</div>
          <select id="searchMonth" aria-label="Travel Month">
            <option value="any">Select Month</option>
            <option value="april">April 2026</option>
            <option value="may">May 2026 (Chardham Openings)</option>
            <option value="june">June 2026 (Summer Yatras)</option>
            <option value="july">July 2026 (Amarnath Yatra)</option>
            <option value="august">August 2026 (Shravan Month)</option>
            <option value="september">September 2026 (Autumn Yatras)</option>
            <option value="october">October 2026 (Navratri / Diwali)</option>
            <option value="november">November 2026</option>
            <option value="december">December 2026</option>
          </select>
        </div>
      </div>

      <!-- Field 3: Travellers -->
      <div class="search-field-item">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        <div>
          <div style="font-size:10.5px; color:#4E6B5E; text-transform:uppercase; letter-spacing:0.05em; font-weight:700;">Travellers</div>
          <select id="searchTravellers" aria-label="Number of Travellers">
            <option value="1-2">1-2 Persons</option>
            <option value="family">Family (3-5 Persons)</option>
            <option value="group">Group (6-15 Persons)</option>
            <option value="large">Large Sangham (16+)</option>
          </select>
        </div>
      </div>

      <!-- Search Action Button -->
      <button class="btn-search-tours" onclick="executeTourSearch()">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <span>Search Tours</span>
      </button>

    </div>
  </div>

  <!-- ==========================================================================
       5. FOUR TRUST PILLARS BAR
       ========================================================================== -->
  <section style="background: #FAF6F0; padding: 10px 0 30px;">
    <div class="luxury-container">
      <div class="trust-pillars-row">
        
        <div class="trust-pillar-item">
          <div class="trust-pillar-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          </div>
          <div>
            <div class="trust-pillar-title">Since 1962</div>
            <div class="trust-pillar-desc">Trusted Travel Service for 64 Years</div>
          </div>
        </div>

        <div class="trust-pillar-item">
          <div class="trust-pillar-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="13" rx="2"/><circle cx="7.5" cy="19.5" r="2.5"/><circle cx="16.5" cy="19.5" r="2.5"/></svg>
          </div>
          <div>
            <div class="trust-pillar-title">All-India Bus Fleet</div>
            <div class="trust-pillar-desc">Comfortable, Air-Conditioned &amp; Safe</div>
          </div>
        </div>

        <div class="trust-pillar-item">
          <div class="trust-pillar-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <div>
            <div class="trust-pillar-title">Pilgrimage Specialists</div>
            <div class="trust-pillar-desc">Deep Darshan Knowledge &amp; Sacred Care</div>
          </div>
        </div>

        <div class="trust-pillar-item">
          <div class="trust-pillar-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>
          </div>
          <div>
            <div class="trust-pillar-title">Dedicated Assistance</div>
            <div class="trust-pillar-desc">Before, During &amp; After Travel Support</div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================================================
       6. SPECIAL ITINERARIES ACROSS INDIA (5 Featured State Gateways)
       ========================================================================== -->
  <section style="padding: 60px 0; background: #FAF6F0;">
    <div class="luxury-container">
      
      <!-- Section Header -->
      <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px; margin-bottom: 20px;">
        <div>
          <div style="color: #C5A059; font-size: 12px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 6px;">
            &mdash; 11 STATES &bull; 45 SPECIAL CIRCUITS &mdash;
          </div>
          <h2 style="font-family: var(--font-serif); font-size: clamp(26px, 3.2vw, 36px); font-weight: 700; color: #0A2E20; margin: 0;">
            Explore Special Itineraries Across India
          </h2>
        </div>
        <a href="<?= dodla_url('special-itineraries') ?>" style="color: #0A2E20; font-weight: 700; font-size: 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; transition: color 0.2s ease;">
          <span>Explore All Special Itineraries</span>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>

      <!-- 5-Card State Gateway Grid -->
      <div class="dest-5col-grid">
        
        <a href="<?= dodla_url('special-itineraries', '?state=andhra-pradesh') ?>" class="dest-lux-card">
          <img src="images/special-itineraries/ap_simhachalam.webp" alt="Andhra Pradesh Sacred Temples" loading="lazy">
          <div class="dest-lux-overlay">
            <h3 class="dest-lux-title">Andhra Pradesh</h3>
            <span class="dest-lux-state">6 Tours</span>
            <div class="dest-lux-arrow">&rarr;</div>
          </div>
        </a>

        <a href="<?= dodla_url('special-itineraries', '?state=rajasthan') ?>" class="dest-lux-card">
          <img src="images/special-itineraries/rj_jaipur.webp" alt="Rajasthan Palaces & Balaji Yatra" loading="lazy">
          <div class="dest-lux-overlay">
            <h3 class="dest-lux-title">Rajasthan</h3>
            <span class="dest-lux-state">4 Tours</span>
            <div class="dest-lux-arrow">&rarr;</div>
          </div>
        </a>

        <a href="<?= dodla_url('special-itineraries', '?state=maharashtra') ?>" class="dest-lux-card">
          <img src="images/special-itineraries/mh_trimbakeshwar.webp" alt="Maharashtra Jyotirlingas & Ashtavinayak" loading="lazy">
          <div class="dest-lux-overlay">
            <h3 class="dest-lux-title">Maharashtra</h3>
            <span class="dest-lux-state">9 Tours</span>
            <div class="dest-lux-arrow">&rarr;</div>
          </div>
        </a>

        <a href="<?= dodla_url('special-itineraries', '?state=tamil-nadu') ?>" class="dest-lux-card">
          <img src="images/south/Brihadeeswara_temple_Thanjavur.jpg" alt="Tamil Nadu Dravidian Temple Circuits" loading="lazy">
          <div class="dest-lux-overlay">
            <h3 class="dest-lux-title">Tamil Nadu</h3>
            <span class="dest-lux-state">6 Tours</span>
            <div class="dest-lux-arrow">&rarr;</div>
          </div>
        </a>

        <a href="<?= dodla_url('special-itineraries', '?state=uttar-pradesh') ?>" class="dest-lux-card">
          <img src="images/special-itineraries/up_varanasi_ghat.webp" alt="Uttar Pradesh Ayodhya Prayagraj Varanasi" loading="lazy">
          <div class="dest-lux-overlay">
            <h3 class="dest-lux-title">Uttar Pradesh</h3>
            <span class="dest-lux-state">2027 Special</span>
            <div class="dest-lux-arrow">&rarr;</div>
          </div>
        </a>

      </div>

    </div>
  </section>

  <!-- ==========================================================================
       7. OUR HERITAGE (A Journey of Service Since 1962)
       ========================================================================== -->
  <section class="about-section-wrap" id="aboutUsSection" style="padding: 70px 0; background: #FFFFFF; border-top: 1px solid #E8E0D5;">
    <div class="luxury-container">
      
      <div class="heritage-lux-wrap">
        
        <!-- Left: Vintage Original Dodla Bus Photo -->
        <div>
          <img src="images/luxury/heritage_vintage_bus.jpg" alt="Dodla's Tours Vintage Original Coach Fleet Est 1962" class="heritage-vintage-img">
          <div style="font-size: 11.5px; color: #4E6B5E; margin-top: 8px; text-align: center; font-style: italic;">
            Original Dodla's all-India tourist coach with pioneering yatra staff
          </div>
        </div>

        <!-- Middle: Story & Mission -->
        <div>
          <div style="color: #C5A059; font-size: 12px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 6px;">
            &mdash; OUR HERITAGE &mdash;
          </div>
          <h2 style="font-family: var(--font-serif); font-size: 32px; font-weight: 700; color: #0A2E20; line-height: 1.25; margin: 0 0 16px;">
            A Journey of Service Since 1962
          </h2>
          <p style="font-size: 15px; line-height: 1.7; color: #1E382B; margin-bottom: 22px;">
            A humble and devoted travel initiative, now continued by <strong>Dodla Hemanth Kumar</strong>, serving thousands of devotees across India with care, comfort and devotion.
          </p>
          <a href="<?= dodla_url('about') ?>" class="btn-forest-pill">
            <span>Our Full Story</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>

        <!-- Right: 4 Stats & Founder Tribute Card -->
        <div>
          
          <!-- 4 Stats Grid -->
          <div class="heritage-stats-grid">
            <div class="heritage-stat-box">
              <span class="heritage-stat-icon">&#9203;</span>
              <div>
                <div class="heritage-stat-num">64+</div>
                <div class="heritage-stat-lbl">Years of Service</div>
              </div>
            </div>

            <div class="heritage-stat-box">
              <span class="heritage-stat-icon">&#128101;</span>
              <div>
                <div class="heritage-stat-num">10,000+</div>
                <div class="heritage-stat-lbl">Happy Pilgrims</div>
              </div>
            </div>

            <div class="heritage-stat-box">
              <span class="heritage-stat-icon">&#128205;</span>
              <div>
                <div class="heritage-stat-num">50+</div>
                <div class="heritage-stat-lbl">Sacred Destinations</div>
              </div>
            </div>

            <div class="heritage-stat-box">
              <span class="heritage-stat-icon">&#129505;</span>
              <div>
                <div class="heritage-stat-num">24/7</div>
                <div class="heritage-stat-lbl">Travel Support</div>
              </div>
            </div>
          </div>

          <!-- Founder Tribute Card -->
          <div class="founder-tribute-card">
            <img src="images/luxury/dodla-founder.webp" alt="Late Sri Dodla Ramarao — Founder, Dodla's Tours &amp; Travels" class="founder-portrait-img">
            <div>
              <div class="founder-quote">
                &ldquo;Service to pilgrims is service to God.&rdquo;
              </div>
              <div class="founder-name">
                Late Sri Dodla Ramarao / Dodla Hemanth Kumar
              </div>
              <small style="color: #4E6B5E; font-size: 11px;">Founder &bull; Managing Director</small>
            </div>
          </div>

        </div>

      </div>

    </div>
  </section>

  <!-- ==========================================================================
       8. SACRED MOMENTS (Photo Gallery Preview)
       ========================================================================== -->
  <section style="padding: 60px 0; background: #FAF6F0; border-top: 1px solid #E8E0D5;">
    <div class="luxury-container">
      
      <!-- Section Header -->
      <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px; margin-bottom: 20px;">
        <div>
          <div style="color: #C5A059; font-size: 12px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 6px;">
            SACRED MOMENTS
          </div>
          <h2 style="font-family: var(--font-serif); font-size: clamp(26px, 3.2vw, 36px); font-weight: 700; color: #0A2E20; margin: 0;">
            A Glimpse into Our Journeys
          </h2>
        </div>
        <a href="<?= dodla_url('gallery') ?>" class="btn-forest-pill" style="padding: 8px 20px; font-size: 13px;">
          <span>View Gallery</span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
      </div>

      <!-- 7 Photo Grid -->
      <div class="sacred-moments-grid">
        <a href="<?= dodla_url('gallery') ?>" class="sacred-moment-card" title="Himalayan Teertha Expedition">
          <img src="images/luxury/card_kedarnath.jpg" alt="Himalayan Teertha Expedition" loading="lazy">
        </a>
        <a href="<?= dodla_url('gallery') ?>" class="sacred-moment-card" title="Golden Temple Amritsar">
          <img src="images/Gallery/golden.JPG" alt="Golden Temple Amritsar" loading="lazy">
        </a>
        <a href="<?= dodla_url('gallery') ?>" class="sacred-moment-card" title="Holy Ganga Aarti Snanam">
          <img src="images/Gallery/Gallery-22.jpg" alt="Holy Ganga Aarti Snanam" loading="lazy">
        </a>
        <a href="<?= dodla_url('gallery') ?>" class="sacred-moment-card" title="Pushkarini Teertham Bath">
          <img src="images/Gallery/Gallery-6.jpg" alt="Pushkarini Teertham Bath" loading="lazy">
        </a>
        <a href="<?= dodla_url('gallery') ?>" class="sacred-moment-card" title="Muktinath Sacred Shivalinga">
          <img src="images/Gallery/mukti.jpg" alt="Muktinath Sacred Shivalinga" loading="lazy">
        </a>
        <a href="<?= dodla_url('gallery') ?>" class="sacred-moment-card" title="Tirumala Venkateswara Gopuram">
          <img src="images/slideshow/slide-1.jpg" alt="Tirumala Venkateswara Gopuram" loading="lazy">
        </a>
        <a href="<?= dodla_url('gallery') ?>" class="sacred-moment-card" title="Himalayan Mountain Sunrise">
          <img src="images/Gallery/nmgallery5.jpg" alt="Himalayan Mountain Sunrise" loading="lazy">
        </a>
      </div>

    </div>
  </section>

<?php
require __DIR__ . '/includes/cta-banner.php';
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
