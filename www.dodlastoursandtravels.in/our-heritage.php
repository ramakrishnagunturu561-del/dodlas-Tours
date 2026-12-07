<?php
$pageTitle       = "Our Heritage & History Since 1962 — Dodla's Tours & Travels";
$pageDescription = "Discover the 64-year devotional heritage of Dodla's Tours & Travels. Founded in 1962 by Yatra Tapasvi Dodla Ramarao in Vijayawada, pioneering all-India pilgrimages with unbroken faith.";
$activeNav       = 'about';
$showCtaBanner   = true;
$waFloatingText  = "Hello Dodla's Tours, I would like to know more about your heritage and tours.";

$pageHeadExtra = <<<'HTML'
  <style>
    .timeline-wrap {
      position: relative;
      max-width: 900px;
      margin: 40px auto;
      padding: 20px 0;
    }
    .timeline-wrap::before {
      content: '';
      position: absolute;
      top: 0;
      bottom: 0;
      left: 50%;
      width: 2px;
      background: linear-gradient(180deg, #D4AF37 0%, #0A2E20 100%);
      transform: translateX(-50%);
    }
    .timeline-item {
      position: relative;
      width: 50%;
      padding: 20px 40px;
      box-sizing: border-box;
    }
    .timeline-item.left {
      left: 0;
      text-align: right;
    }
    .timeline-item.right {
      left: 50%;
      text-align: left;
    }
    .timeline-dot {
      position: absolute;
      top: 26px;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: #D4AF37;
      border: 4px solid #0A2E20;
      box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.4);
      z-index: 2;
    }
    .timeline-item.left .timeline-dot {
      right: -10px;
    }
    .timeline-item.right .timeline-dot {
      left: -10px;
    }
    .timeline-card {
      background: #FFFFFF;
      border: 1px solid #E5D5AA;
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 8px 24px rgba(6, 31, 22, 0.06);
      transition: all 0.3s ease;
    }
    .timeline-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 36px rgba(6, 31, 22, 0.12);
      border-color: #D4AF37;
    }
    .timeline-year {
      font-family: var(--font-serif);
      font-size: 24px;
      font-weight: 700;
      color: #0A2E20;
      margin-bottom: 6px;
    }
    .timeline-title {
      font-size: 16px;
      font-weight: 700;
      color: #C5A059;
      margin-bottom: 10px;
    }
    .timeline-desc {
      font-size: 14px;
      color: #1E382B;
      line-height: 1.7;
    }
    @media (max-width: 768px) {
      .timeline-wrap::before {
        left: 20px;
      }
      .timeline-item {
        width: 100%;
        padding-left: 50px;
        padding-right: 15px;
        text-align: left !important;
      }
      .timeline-item.left, .timeline-item.right {
        left: 0;
      }
      .timeline-item.left .timeline-dot, .timeline-item.right .timeline-dot {
        left: 10px;
        right: auto;
      }
    }
  </style>
HTML;

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/topbar.php';
require __DIR__ . '/includes/header.php';
?>

  <!-- ==========================================================================
       INNER PAGE BANNER
       ========================================================================== -->
  <section class="inner-page-banner">
    <div class="luxury-container">
      <div class="inner-banner-content">
        <span class="inner-banner-badge">Our Sacred Heritage &bull; Est. 1962</span>
        <h1 class="inner-banner-title">A Journey of Faith &amp; Service</h1>
        <p class="inner-banner-desc">Six decades of devotion, authentic itineraries, and trusted yatra management under the vision of Yatra Tapasvi Dodla Ramarao and Managing Director Dodla Hemanth Kumar.</p>
        <div class="inner-banner-breadcrumbs">
          <a href="<?= dodla_url('index') ?>">Home</a>
          <span>/</span>
          <a href="<?= dodla_url('about') ?>">About Us</a>
          <span>/</span>
          <span>Our Heritage</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       HISTORICAL HIGHLIGHT SECTION
       ========================================================================== -->
  <section style="padding: 70px 0; background: #FAF6F0;">
    <div class="luxury-container">
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center;">
        
        <div>
          <img src="images/luxury/heritage_vintage_bus.jpg" alt="Original Dodla's Tours Bus Est 1962" style="width: 100%; border-radius: 18px; border: 2px solid #E5D5AA; box-shadow: 0 16px 40px rgba(6,31,22,0.12);">
          <div style="font-size: 12.5px; color: #4E6B5E; margin-top: 10px; text-align: center; font-style: italic;">
            Original Dodla's Tours deluxe coach with pioneering founders and pilgrims (1975)
          </div>
        </div>

        <div>
          <div style="color: #C5A059; font-size: 12px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; margin-bottom: 6px;">
            &mdash; SIXTY-FOUR YEARS OF DEVOTION &mdash;
          </div>
          <h2 style="font-family: var(--font-serif); font-size: 34px; font-weight: 700; color: #0A2E20; line-height: 1.25; margin: 0 0 16px;">
            Founded with Faith, Built on Sacred Service
          </h2>
          <p style="font-size: 15px; line-height: 1.7; color: #1E382B; margin-bottom: 16px;">
            In 1962, <strong>Yatra Tapasvi Dodla Ramarao</strong> established Dodla's Tours &amp; Travels in Vijayawada with a clear spiritual vision: to provide south Indian devotees with safe, honest, comfortable, and devotional pilgrimage journeys to sacred kshetras across the country.
          </p>
          <p style="font-size: 15px; line-height: 1.7; color: #1E382B; margin-bottom: 24px;">
            Today, under the leadership of his elder son <strong>Dodla Hemanth Kumar</strong>, our institution carries forward this sacred trust with modern luxury AC buses, pure satvik culinary teams, and deeply caring tour managers.
          </p>
          
          <div class="founder-tribute-card">
            <img src="images/luxury/founder_portrait.jpg" alt="Dodla Hemanth Kumar" class="founder-portrait-img">
            <div>
              <div class="founder-quote">&ldquo;Service to pilgrims is service to God.&rdquo;</div>
              <div class="founder-name">Late Sri Dodla Ramarao &bull; Dodla Hemanth Kumar</div>
              <small style="color: #4E6B5E; font-size: 11px;">Founding Visionary &amp; Managing Director</small>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ==========================================================================
       ELEGANT HISTORICAL TIMELINE
       ========================================================================== -->
  <section style="padding: 70px 0; background: #FFFFFF; border-top: 1px solid #E8E0D5;">
    <div class="luxury-container">
      
      <div style="text-align: center; max-width: 680px; margin: 0 auto 30px;">
        <span style="color: #C5A059; font-size: 12px; font-weight: 700; letter-spacing: 0.15em; text-transform: uppercase; display: block; margin-bottom: 8px;">
          MILESTONES OF DEVOTION
        </span>
        <h2 style="font-family: var(--font-serif); font-size: 36px; font-weight: 700; color: #0A2E20; margin: 0 0 12px;">
          The Historical Timeline Since 1962
        </h2>
        <p style="font-size: 15px; color: #4E6B5E;">
          A chronicle of over six decades of pioneering travel innovations, sacred pilgrimages, and dedicated service.
        </p>
      </div>

      <div class="timeline-wrap">
        
        <!-- Milestone 1: 1962 -->
        <div class="timeline-item left">
          <div class="timeline-dot"></div>
          <div class="timeline-card">
            <div class="timeline-year">1962</div>
            <div class="timeline-title">Foundation in Vijayawada</div>
            <div class="timeline-desc">
              Yatra Tapasvi Dodla Ramarao conducts the earliest devotional pilgrim tours from Vijayawada, establishing honest yatra arrangements for Andhra devotees.
            </div>
          </div>
        </div>

        <!-- Milestone 2: 1975 -->
        <div class="timeline-item right">
          <div class="timeline-dot"></div>
          <div class="timeline-card">
            <div class="timeline-year">1975</div>
            <div class="timeline-title">All-India Tourist Bus Fleet</div>
            <div class="timeline-desc">
              Dodla's Tours launches its own dedicated All-India tourist bus fleet, enabling comfortable long-distance highway travel across North and South India.
            </div>
          </div>
        </div>

        <!-- Milestone 3: 1985 -->
        <div class="timeline-item left">
          <div class="timeline-dot"></div>
          <div class="timeline-card">
            <div class="timeline-year">1985</div>
            <div class="timeline-title">Indian Airlines PSA &amp; Rail Tours</div>
            <div class="timeline-desc">
              Appointed official Passenger Sales Agent (PSA) for Indian Airlines and recognized by the Department of Tourism, Government of India.
            </div>
          </div>
        </div>

        <!-- Milestone 4: 2000s -->
        <div class="timeline-item right">
          <div class="timeline-dot"></div>
          <div class="timeline-card">
            <div class="timeline-year">2000s</div>
            <div class="timeline-title">Himalayan &amp; International Expansion</div>
            <div class="timeline-desc">
              Managing Director Dodla Hemanth Kumar expands sacred operations into high-altitude Himalayan pilgrimages (Kedarnath, Badrinath, Amarnath) and Nepal Muktinath &amp; Sri Lanka.
            </div>
          </div>
        </div>

        <!-- Milestone 5: 2026 -->
        <div class="timeline-item left">
          <div class="timeline-dot"></div>
          <div class="timeline-card">
            <div class="timeline-year">2026</div>
            <div class="timeline-title">64 Years of Unbroken Trust</div>
            <div class="timeline-desc">
              Over six decades of seamless service without failure, 10,000+ happy pilgrims, pure satvik catering, and modern luxury AC coach transportation.
            </div>
          </div>
        </div>

      </div>

    </div>
  </section>

<?php
require __DIR__ . '/includes/cta-banner.php';
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
