<?php
$pageTitle       = "Explore Special Itineraries Across India — Dodla's Tours & Travels";
$pageDescription = "Explore Special Itineraries across 11 Indian states with 45 curated pilgrimage, heritage, and holiday tours from Dodla Hemanth Kumar Tours & Travels (Est. 1962).";
$activeNav       = 'special-itineraries';
$showCtaBanner   = true;
$pageHeadExtra   = "  <link rel=\"canonical\" href=\"special-itineraries.php\">\n  <link rel=\"stylesheet\" href=\"css/special-itineraries.css?v=2\">";
$pageScriptsExtra = "  <script src=\"js/special-itineraries-data.js?v=2\"></script>\n  <script src=\"js/special-itineraries.js?v=2\"></script>";

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/topbar.php';
require __DIR__ . '/includes/header.php';
?>

  <!-- 3. DYNAMIC SPECIAL ITINERARIES APP (11 States & State Tour Listing) -->
  <main id="specialItinerariesApp" data-si-ext=".php">
    <section class="si-page-hero">
      <div class="luxury-container">
        <div class="si-hero-inner">
          <span class="si-hero-badge">Special Itineraries &bull; 11 States &bull; 45 Packages</span>
          <h1 class="si-hero-title">Explore Special Itineraries Across India</h1>
          <p class="si-hero-desc">Loading state-wise sacred yatras and cultural circuits...</p>
        </div>
      </div>
    </section>
  </main>

<?php
require __DIR__ . '/includes/cta-banner.php';
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
