<?php
require_once __DIR__ . '/config.php';

$activeNav = $activeNav ?? '';
$officeMapHref = ($activeNav === 'contact') ? '#office-location' : dodla_url('contact', '#office-location');
?>
  <!-- ==========================================================================
       1. TOP CONTACT BAR (Deep Forest Green #0A2E20)
       ========================================================================== -->
  <div class="luxury-topbar">
    <div class="luxury-container">
      <div class="luxury-topbar-inner">
        <div class="luxury-topbar-left">
          <div class="luxury-topbar-item">
            <a href="<?= htmlspecialchars($officeMapHref, ENT_QUOTES, 'UTF-8') ?>" style="color:inherit;text-decoration:none;display:inline-flex;align-items:center;gap:6px;">
              <svg class="svg-icon" width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
              <span>Kaleswara Rao Market, Besant Road, Vijayawada, AP</span>
            </a>
          </div>
          <div class="luxury-topbar-item">
            <svg class="svg-icon" width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
            <a href="tel:+919848124759">+91 98481 24759</a> / <a href="tel:+919494531001">+91 94945 31001</a>
          </div>
          <div class="luxury-topbar-item">
            <svg class="svg-icon" width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
            <a href="mailto:dodlahemanth@gmail.com">dodlahemanth@gmail.com</a>
          </div>
        </div>
        <div class="luxury-topbar-right">
          <div class="luxury-lang-switch">
            <button type="button" class="lang-btn active" data-lang="en" onclick="window.dodlaLang.setLang('en')">EN</button>
            <span class="lang-sep">|</span>
            <button type="button" class="lang-btn" data-lang="te" onclick="window.dodlaLang.setLang('te')">తెలుగు</button>
          </div>
          <span style="display:inline-flex; align-items:center; gap:6px; color:#D4AF37; font-weight:700; font-size:11.5px; letter-spacing:0.12em; text-transform:uppercase;">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z"/></svg>
            EST. 1962 &bull; 64 YEARS OF SACRED SERVICE
          </span>
        </div>
      </div>
    </div>
  </div>
