<?php
$pageTitle     = "Website Sitemap — Dodla's Tours & Travels (Est. 1962)";
$activeNav     = '';
$showCtaBanner = true;

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/topbar.php';
require __DIR__ . '/includes/header.php';
?>

  <section class="inner-page-banner">
    <div class="luxury-container">
      <div class="inner-banner-content">
        <span class="inner-banner-badge">Official Information &bull; Est. 1962</span>
        <h1 class="inner-banner-title">Website Directory &amp; Sitemap</h1>
        <div class="inner-banner-breadcrumbs">
          <a href="<?= dodla_url('index') ?>">Home</a>
          <span>/</span>
          <span>Website Directory &amp; Sitemap</span>
        </div>
      </div>
    </div>
  </section>

  <section style="padding: 60px 0; background: #FAF6F0;">
    <div class="luxury-container">
      <div style="background: #FFFFFF; border: 1px solid #D1DFD8; border-radius: 18px; padding: 40px; box-shadow: var(--shadow-sm); max-width: 900px; margin: 0 auto; color: #1E382B; line-height: 1.8; font-size: 14.5px;">
        
<h2 style="font-family: var(--font-serif); font-size: 24px; color: #0A2E20; margin-bottom: 14px;">Website Directory &amp; Sitemap</h2>
<p>Quick index to all pages and tour circuits available on Dodla's Tours &amp; Travels platform:</p>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-top: 24px;">
  <div>
    <h3 style="font-family: var(--font-serif); font-size: 18px; color: #C5A059; margin-bottom: 10px;">Main Platform Pages</h3>
    <ul style="padding-left: 20px; line-height: 2;">
      <li><a href="<?= dodla_url('index') ?>" style="color: #0A2E20; font-weight: 600;">Home Experience</a></li>
      <li><a href="<?= dodla_url('about') ?>" style="color: #0A2E20; font-weight: 600;">About Us (64-Year Heritage)</a></li>
      <li><a href="<?= dodla_url('tour-packages') ?>" style="color: #0A2E20; font-weight: 600;">All Tour Packages (41+ Circuits)</a></li>
      <li><a href="<?= dodla_url('domestic-tours') ?>" style="color: #0A2E20; font-weight: 600;">Domestic Holidays</a></li>
      <li><a href="<?= dodla_url('international-tours') ?>" style="color: #0A2E20; font-weight: 600;">International Expeditions</a></li>
      <li><a href="<?= dodla_url('pilgrimage-tours') ?>" style="color: #0A2E20; font-weight: 600;">Sacred Pilgrimage Yatras</a></li>
      <li><a href="<?= dodla_url('special-itineraries') ?>" style="color: #0A2E20; font-weight: 600;">Special Itineraries (11 States &bull; 45 Tours)</a></li>
      <li><a href="<?= dodla_url('services') ?>" style="color: #0A2E20; font-weight: 600;">Services &amp; Transport Fleet</a></li>
      <li><a href="<?= dodla_url('gallery') ?>" style="color: #0A2E20; font-weight: 600;">Photo Gallery &amp; Memories</a></li>
      <li><a href="<?= dodla_url('contact') ?>" style="color: #0A2E20; font-weight: 600;">Contact Us &amp; Booking Desks</a></li>
    </ul>
  </div>

  <div>
    <h3 style="font-family: var(--font-serif); font-size: 18px; color: #C5A059; margin-bottom: 10px;">Sacred Itinerary Circuits</h3>
    <ul style="padding-left: 20px; line-height: 2;">
      <li><a href="<?= dodla_url('chardham') ?>" style="color: #0A2E20;">Uttarakhand Chardham Yatra (14 Days)</a></li>
      <li><a href="<?= dodla_url('amarnathkashmir') ?>" style="color: #0A2E20;">Amarnath &amp; Kashmir Yatra (16 Days)</a></li>
      <li><a href="<?= dodla_url('kailash') ?>" style="color: #0A2E20;">Kailash Manasarovar Sacred Expedition (11 Days)</a></li>
      <li><a href="<?= dodla_url('nepalmukthinath') ?>" style="color: #0A2E20;">Nepal &amp; Muktinath Flight Yatra (10 Days)</a></li>
      <li><a href="<?= dodla_url('srilankasankari') ?>" style="color: #0A2E20;">Sri Lanka Ramayana Trail (9 Days)</a></li>
      <li><a href="<?= dodla_url('south') ?>" style="color: #0A2E20;">South India Maha Temple Circuit (15 Days)</a></li>
      <li><a href="<?= dodla_url('north') ?>" style="color: #0A2E20;">North India Teertha Circuit (14 Days)</a></li>
      <li><a href="<?= dodla_url('privacy') ?>" style="color: #0A2E20;">Privacy Policy</a></li>
      <li><a href="<?= dodla_url('termsconditions') ?>" style="color: #0A2E20;">Terms &amp; Conditions</a></li>
    </ul>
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
