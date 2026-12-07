<?php
$pageTitle       = "Tour Itinerary Details — Dodla's Tours & Travels";
$pageDescription = "Detailed overview, confirmed itinerary highlights, gallery, and WhatsApp enquiry for Dodla Hemanth Kumar Tours & Travels Special Itineraries.";
$activeNav       = 'special-itineraries';
$showCtaBanner   = true;
$pageHeadExtra   = "  <link rel=\"canonical\" href=\"special-itinerary-details.php\">\n  <link rel=\"stylesheet\" href=\"css/special-itineraries.css?v=2\">";
$pageScriptsExtra = "  <script src=\"js/special-itineraries-data.js?v=2\"></script>\n  <script src=\"js/special-itineraries.js?v=2\"></script>";

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/topbar.php';
require __DIR__ . '/includes/header.php';
?>

  <!-- 3. DYNAMIC INDIVIDUAL TOUR DETAILS VIEW -->
  <main id="specialItineraryDetailApp" data-si-ext=".php">
    <section class="si-page-hero">
      <div class="luxury-container">
        <div class="si-hero-inner">
          <span class="si-hero-badge">Special Itineraries</span>
          <h1 class="si-hero-title">Tour Itinerary Details</h1>
          <p class="si-hero-desc">Loading sacred itinerary information...</p>
        </div>
      </div>
    </section>
  </main>

<?php
require __DIR__ . '/includes/cta-banner.php';
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
