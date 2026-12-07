<?php
$pageTitle       = "Tour Packages & Sacred Circuits — Dodla's Tours & Travels";
$pageDescription = "Explore complete tour packages by Dodla's Tours & Travels: Sacred Pilgrimage Yatras, Domestic Holidays, and International Expeditions since 1962.";
$activeNav       = 'holidays';
$showCtaBanner   = true;

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/topbar.php';
require __DIR__ . '/includes/header.php';
?>

  <section class="inner-page-banner">
    <div class="luxury-container">
      <div class="inner-banner-content">
        <span class="inner-banner-badge">Curated Itineraries &bull; Est. 1962</span>
        <h1 class="inner-banner-title">Our Complete Tour Packages</h1>
        <p class="inner-banner-desc">Handcrafted sacred yatras, serene domestic holidays, and unforgettable international journeys accompanied by our experienced stewards.</p>
        <div class="inner-banner-breadcrumbs">
          <a href="<?= dodla_url('index') ?>">Home</a>
          <span>/</span>
          <span>Tour Packages</span>
        </div>
      </div>
    </div>
  </section>

  <section style="padding: 60px 0; background: #FAF6F0;">
    <div class="luxury-container">
      <div class="filter-tabs-wrapper">
        <button class="filter-tab-btn active" onclick="filterPackages('all', this)">All Packages (21)</button>
        <button class="filter-tab-btn" onclick="filterPackages('pilgrimage', this)">Pilgrimage Yatras (8)</button>
        <button class="filter-tab-btn" onclick="filterPackages('domestic', this)">Domestic Tours (9)</button>
        <button class="filter-tab-btn" onclick="filterPackages('international', this)">International Tours (4)</button>
      </div>

      <div class="packages-grid-lux" id="packagesGrid">
        
        <div class="package-card-lux" data-category="pilgrimage">
          <div class="package-media-wrap">
            <img src="images/north/kedarnath.jpg" alt="Uttarakhand Chardham Yatra" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>14 Days</span>
            </div>
            <div class="package-type-badge">Pilgrimage</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Haridwar &bull; Yamunotri &bull; Gangotri &bull; Kedarnath &bull; Badrinath</div>
            <h3 class="package-title-lux">Uttarakhand Chardham Yatra</h3>
            <p class="package-summary-lux">Sacred journey to the four consecrated Himalayan shrines of Devbhoomi Uttarakhand with special pujas, Yamunotri hot bath, and Kedarnath darshan.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Holy bath at Yamunotri & Gangotri</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Kedarnath Jyotirlinga Darshan</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Badrinath Temple Special Puja</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>South Indian Satvik Food</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="<?= dodla_url('chardham') ?>" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Uttarakhand%20Chardham%20Yatra.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="pilgrimage">
          <div class="package-media-wrap">
            <img src="images/amarnadh/baltal.jpg" alt="Amarnath & Kashmir Shivalinga Yatra" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>16 Days</span>
            </div>
            <div class="package-type-badge">Pilgrimage</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Kashmir &bull; Punjab &bull; Himachal</div>
            <h3 class="package-title-lux">Amarnath & Kashmir Shivalinga Yatra</h3>
            <p class="package-summary-lux">Himalayan yatra to the Holy Amarnath Ice Lingam, Golden Temple Amritsar, Katra Vaishno Devi, and 5 Sacred Shakti Peethams.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Natural Ice Shivalinga Darshan</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Maa Vaishno Devi Bhavan</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Srinagar Dal Lake Shikara</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Travelling Cook Satvik Food</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="<?= dodla_url('amarnathkashmir') ?>" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Amarnath%20&%20Kashmir%20Shivalinga%20Yatra.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="pilgrimage">
          <div class="package-media-wrap">
            <img src="images/south/kanchi_kamakshi_temple.jpg" alt="108 Vaishnava Divya Desala Yatra" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>17 Days</span>
            </div>
            <div class="package-type-badge">Pilgrimage</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Tamil Nadu &bull; Andhra Pradesh &bull; Kerala</div>
            <h3 class="package-title-lux">108 Vaishnava Divya Desala Yatra</h3>
            <p class="package-summary-lux">Consecrated pilgrimage covering historic Vaishnava Divya Desam temples with Vedic scholars, sthala purana discourses, and perumal mangalasasanam.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Srirangam Ranganathaswamy</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Kanchipuram Varadaraja Perumal</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Kumbakonam & Thanjavur temples</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>AC Luxury Coach Transport</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="fixeddeparturedetailsbb47.html" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20108%20Vaishnava%20Divya%20Desala%20Yatra.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="pilgrimage">
          <div class="package-media-wrap">
            <img src="images/Home-4/temple.jpg" alt="Kailash Manasarovar Sacred Expedition" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>11 Days</span>
            </div>
            <div class="package-type-badge">Pilgrimage</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Kathmandu &bull; Simikot &bull; Hilsa &bull; Lake Manasarovar &bull; Mt. Kailash</div>
            <h3 class="package-title-lux">Kailash Manasarovar Sacred Expedition</h3>
            <p class="package-summary-lux">Divine circumambulation of Mount Kailash and sacred bath in Lake Manasarovar with Sherpa assistance, oxygen support, and satvik kitchen.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Lake Manasarovar Holy Bath</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Mount Kailash Darshan</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Pashupatinath Kathmandu Puja</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Experienced Mountain Crew</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="<?= dodla_url('kailash') ?>" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Kailash%20Manasarovar%20Sacred%20Expedition.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="pilgrimage">
          <div class="package-media-wrap">
            <img src="images/Reservation/dambulla.jpg" alt="Nepal & Muktinath Flight & Land Yatra" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>10 Days</span>
            </div>
            <div class="package-type-badge">Pilgrimage</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Lucknow &bull; Ayodhya &bull; Pokhara &bull; Muktinath &bull; Kathmandu</div>
            <h3 class="package-title-lux">Nepal & Muktinath Flight & Land Yatra</h3>
            <p class="package-summary-lux">Sacred Shaligrama Teertha bath at Muktinath 108 waterspouts, Ayodhya Ram Janmabhoomi, and Kathmandu Pashupatinath darshan.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Muktinath 108 Dhara Snanam</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Ayodhya Ram Mandir Darshan</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Pokhara Sarangkot Sunrise</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>South Indian Satvik Food</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="<?= dodla_url('nepalmukthinath') ?>" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Nepal%20&%20Muktinath%20Flight%20&%20Land%20Yatra.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="pilgrimage">
          <div class="package-media-wrap">
            <img src="images/Home-4/dambulla-temple.jpg" alt="Sri Lanka Shankari Devi & Ramayana Trail" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>9 Days</span>
            </div>
            <div class="package-type-badge">Pilgrimage</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Colombo &bull; Trincomalee &bull; Nuwara Eliya &bull; Kandy &bull; Jaffna</div>
            <h3 class="package-title-lux">Sri Lanka Shankari Devi & Ramayana Trail</h3>
            <p class="package-summary-lux">Trace the holy epic of Ramayana visiting Shankari Devi Shakthi Peetham, Sita Eliya (Ashok Vatika), Divurumpola, and Munneswaram.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Shankari Devi 1st Shakthi Peetham</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Ashok Vatika & Sita Amman</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Ravana Waterfalls & Caves</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Star Hotel Comfort & AC Coach</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="<?= dodla_url('srilankasankari') ?>" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Sri%20Lanka%20Shankari%20Devi%20&%20Ramayana%20Trail.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="pilgrimage">
          <div class="package-media-wrap">
            <img src="images/south/Brihadeeswara_temple_Thanjavur.jpg" alt="South India Maha Temple Circuit" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>15 Days</span>
            </div>
            <div class="package-type-badge">Pilgrimage</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Kanchi &bull; Thanjavur &bull; Madurai &bull; Rameswaram &bull; Kanyakumari</div>
            <h3 class="package-title-lux">South India Maha Temple Circuit</h3>
            <p class="package-summary-lux">Comprehensive teertha yatra to South India's grandest Dravidian temples, 22 teerthams of Rameswaram, and Trivandrum Padmanabhaswamy.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>22 Holy Teerthams at Rameswaram</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Madurai Meenakshi Amman</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Thanjavur Brihadeeswarar</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>100% Satvik Hot Meals</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="<?= dodla_url('south') ?>" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20South%20India%20Maha%20Temple%20Circuit.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="pilgrimage">
          <div class="package-media-wrap">
            <img src="images/north/Ayodhya.jpg" alt="North India Teertha & Jyotirlinga Yatra" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>14 Days</span>
            </div>
            <div class="package-type-badge">Pilgrimage</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Haridwar &bull; Ayodhya &bull; Kashi &bull; Gaya &bull; Prayagraj</div>
            <h3 class="package-title-lux">North India Teertha & Jyotirlinga Yatra</h3>
            <p class="package-summary-lux">Grand teertha yatra covering Kashi Vishwanath, Ganga Aarti, Gaya Vishnupada Pindadaan, Triveni Sangam Snanam, and Ayodhya.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Kashi Vishwanath Jyotirlinga</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Gaya Pindadaan Ceremony</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Triveni Sangam Holy Bath</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Ayodhya Ram Mandir</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="<?= dodla_url('north') ?>" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20North%20India%20Teertha%20&%20Jyotirlinga%20Yatra.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="domestic">
          <div class="package-media-wrap">
            <img src="images/amarnadh/gulmarg.jpg" alt="Kashmir Paradise & Tulip Valley" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>6 Days</span>
            </div>
            <div class="package-type-badge">Domestic</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Srinagar &bull; Gulmarg &bull; Pahalgam &bull; Sonmarg &bull; Dal Lake</div>
            <h3 class="package-title-lux">Kashmir Paradise & Tulip Valley</h3>
            <p class="package-summary-lux">Breathtaking scenic paradise with romantic Dal Lake Shikara ride, Gulmarg Gondola snow point, and verdant Pahalgam valleys.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Dal Lake Luxury Houseboat Stay</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Gulmarg Gondola Cable Car</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Betaab Valley & Aru Valley</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Mughal Gardens Sightseeing</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="holidaytourdetails26ad.html" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Kashmir%20Paradise%20&%20Tulip%20Valley.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="domestic">
          <div class="package-media-wrap">
            <img src="images/amarnadh/baltal.jpg" alt="Leh Ladakh & Nubra Valley" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>7 Days</span>
            </div>
            <div class="package-type-badge">Domestic</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Leh &bull; Khardung La &bull; Nubra Valley &bull; Pangong Tso Lake</div>
            <h3 class="package-title-lux">Leh Ladakh & Nubra Valley</h3>
            <p class="package-summary-lux">High-altitude Himalayan adventure crossing the world's highest motorable pass, double-humped camel rides, and turquoise Pangong Lake.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Khardung La Pass (18,380 ft)</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Pangong Lake Camping</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Nubra Sand Dunes Camel Ride</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Oxygen Cylinder Equipped</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="holidaytourdetailse6d1.html" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Leh%20Ladakh%20&%20Nubra%20Valley.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="domestic">
          <div class="package-media-wrap">
            <img src="images/Kulu/Vishram.jpg" alt="Shimla, Kullu & Manali Delight" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>7 Days</span>
            </div>
            <div class="package-type-badge">Domestic</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Chandigarh &bull; Shimla &bull; Kufri &bull; Kullu &bull; Manali &bull; Solang</div>
            <h3 class="package-title-lux">Shimla, Kullu & Manali Delight</h3>
            <p class="package-summary-lux">Classic Himachal hill tour featuring snow adventures in Solang Valley, pine-scented Kufri slopes, and colonial Shimla Mall Road.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Solang Valley Snow Activities</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Hadimba Temple & Vashisht Baths</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Kullu River Rafting Point</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Comfortable Family Stays</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="holidaytourdetailsb3c5.html" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Shimla,%20Kullu%20&%20Manali%20Delight.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="domestic">
          <div class="package-media-wrap">
            <img src="images/luxury/dest_goa.jpg" alt="Golden Goa Coastal Haven" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>4 Days</span>
            </div>
            <div class="package-type-badge">Domestic</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">North Goa Beaches &bull; Fort Aguada &bull; Old Goa Churches</div>
            <h3 class="package-title-lux">Golden Goa Coastal Haven</h3>
            <p class="package-summary-lux">Relaxing coastal getaway with pristine beaches, Portuguese heritage architecture, Mandovi sunset river cruise, and water sports.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Calangute & Baga Beach Fun</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Old Goa Basilica of Bom Jesus</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Mandovi River Sunset Cruise</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Resort Stay with Breakfast</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="holidaytourdetails3f28.html" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Golden%20Goa%20Coastal%20Haven.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="domestic">
          <div class="package-media-wrap">
            <img src="images/luxury/pkg_rameswaram.jpg" alt="Kerala God's Own Country" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>6 Days</span>
            </div>
            <div class="package-type-badge">Domestic</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Cochin &bull; Munnar &bull; Thekkady &bull; Alleppey Backwaters</div>
            <h3 class="package-title-lux">Kerala God's Own Country</h3>
            <p class="package-summary-lux">Mesmerizing Kerala holiday through misty Munnar tea plantations, Periyar wildlife sanctuary, and an authentic Alleppey houseboat cruise.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Private Houseboat Backwater Cruise</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Munnar Tea Gardens & Waterfalls</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Thekkady Spice Plantation Tour</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Kathakali & Kalaripayattu</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="fixeddeparturedetails82bf.html" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Kerala%20God's%20Own%20Country.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="domestic">
          <div class="package-media-wrap">
            <img src="images/Gallery/Gallery-3.jpg" alt="Andaman Emerald Islands" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>6 Days</span>
            </div>
            <div class="package-type-badge">Domestic</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Port Blair &bull; Cellular Jail &bull; Havelock &bull; Radhanagar Beach</div>
            <h3 class="package-title-lux">Andaman Emerald Islands</h3>
            <p class="package-summary-lux">Tropical island paradise with Asia's renowned Radhanagar Beach, historic Cellular Jail sound show, and coral reef snorkeling.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Radhanagar Beach Sunset</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Cellular Jail Light & Sound</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Havelock Island Cruise Ferry</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Scuba & Snorkeling Options</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="holidaytourdetailsaf86.html" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Andaman%20Emerald%20Islands.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="domestic">
          <div class="package-media-wrap">
            <img src="images/luxury/dest_mysore.jpg" alt="Karnataka Heritage & Nature Circuit" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>10 Days</span>
            </div>
            <div class="package-type-badge">Domestic</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Bangalore &bull; Mysore &bull; Coorg &bull; Kukke &bull; Udupi &bull; Hampi</div>
            <h3 class="package-title-lux">Karnataka Heritage & Nature Circuit</h3>
            <p class="package-summary-lux">Comprehensive royal Karnataka tour from Mysore Palace and misty Coorg coffee plantations to holy Udupi and magnificent ruins of Hampi.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>UNESCO World Heritage Hampi</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Mysore Palace Grand Illumination</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Coorg Abbey Falls & Talakaveri</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>2x2 AC Pushback Coach</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="destinationsubdetails05aa.html" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Karnataka%20Heritage%20&%20Nature%20Circuit.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="domestic">
          <div class="package-media-wrap">
            <img src="images/luxury/dest_ooty.jpg" alt="Mysore & Ooty Hill Getaway" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>5 Days</span>
            </div>
            <div class="package-type-badge">Domestic</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Bangalore &bull; Mysore Palace &bull; Bandipur &bull; Ooty &bull; Coonoor</div>
            <h3 class="package-title-lux">Mysore & Ooty Hill Getaway</h3>
            <p class="package-summary-lux">Charming family holiday combining the royal majesty of Mysore with the cool, pine-covered hills, botanical gardens, and lakes of Ooty.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Mysore Palace & Brindavan Gardens</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Nilgiri Mountain Toy Train</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Ooty Lake & Doddabetta Peak</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Sim's Park Coonoor</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="destinationsubdetailse6d1.html" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Mysore%20&%20Ooty%20Hill%20Getaway.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="domestic">
          <div class="package-media-wrap">
            <img src="images/luxury/dest_tirupati.jpg" alt="Tirupati & Kanipakam Weekend Special" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>2 Days</span>
            </div>
            <div class="package-type-badge">Domestic</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Vijayawada &bull; Tirupati &bull; Tirumala &bull; Kanipakam</div>
            <h3 class="package-title-lux">Tirupati & Kanipakam Weekend Special</h3>
            <p class="package-summary-lux">Convenient weekend devotional getaway from Vijayawada with coordinated Lord Venkateswara darshan, Padmavathi Ammavari temple, and Kanipakam.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Smooth Tirumala Darshan Assistance</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Tiruchanur Padmavathi Temple</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Kanipakam Varasiddhi Vinayaka</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>AC Pushback Coach Travel</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="<?= dodla_url('south') ?>" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Tirupati%20&%20Kanipakam%20Weekend%20Special.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="international">
          <div class="package-media-wrap">
            <img src="images/Gallery/Gallery-20.jpg" alt="The Eco Tourism Bhutan (Fly In / Fly Out)" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>7 Days</span>
            </div>
            <div class="package-type-badge">International</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Paro &bull; Thimphu &bull; Punakha &bull; Dochula Pass &bull; Tiger's Nest</div>
            <h3 class="package-title-lux">The Eco Tourism Bhutan (Fly In / Fly Out)</h3>
            <p class="package-summary-lux">Immerse yourself in the serene Himalayan Kingdom of Gross National Happiness, ancient Dzongs, and the legendary cliffside Tiger's Nest.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Tiger's Nest (Taktsang) Hike</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Magnificent Punakha Dzong</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Dochula Pass 108 Stupas</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Flight & Bhutan Visa Included</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="holidaytourdetails202b.html" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20The%20Eco%20Tourism%20Bhutan%20(Fly%20In%20/%20Fly%20Out).%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="international">
          <div class="package-media-wrap">
            <img src="images/Gallery/Gallery-17.jpg" alt="Dubai Extravaganza & Desert Safari" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>5 Days</span>
            </div>
            <div class="package-type-badge">International</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Dubai City &bull; Burj Khalifa &bull; Desert Safari &bull; Abu Dhabi</div>
            <h3 class="package-title-lux">Dubai Extravaganza & Desert Safari</h3>
            <p class="package-summary-lux">Futuristic luxury vacation featuring the observation deck of Burj Khalifa, thrilling 4x4 desert dune bashing, Marina dhow cruise, and grand mosques.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Burj Khalifa 124th Floor Entry</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Desert Safari with BBQ Dinner</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Marina Luxury Dhow Dinner Cruise</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Abu Dhabi Sheikh Zayed Mosque</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="fixeddeparturedetails3a49.html" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Dubai%20Extravaganza%20&%20Desert%20Safari.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="international">
          <div class="package-media-wrap">
            <img src="images/Reservation/dambulla.jpg" alt="Nepal Himalayan Discovery" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>6 Days</span>
            </div>
            <div class="package-type-badge">International</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Kathmandu &bull; Pashupatinath &bull; Pokhara &bull; Sarangkot Sunrise</div>
            <h3 class="package-title-lux">Nepal Himalayan Discovery</h3>
            <p class="package-summary-lux">Enchanting Nepal holiday blending sacred UNESCO heritage temples of Kathmandu with peaceful Phewa Lake boating and Annapurna panoramas.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Pashupatinath Temple Darshan</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Pokhara Phewa Lake Boating</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Sarangkot Mountain Sunrise View</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Boudhanath & Bhaktapur Square</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="<?= dodla_url('nepalmukthinath') ?>" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Nepal%20Himalayan%20Discovery.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="package-card-lux" data-category="international">
          <div class="package-media-wrap">
            <img src="images/Home-4/dambulla-temple.jpg" alt="Sri Lanka Scenic Discovery" class="package-media-img" loading="lazy">
            <div class="package-duration-pill">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
              <span>7 Days</span>
            </div>
            <div class="package-type-badge">International</div>
          </div>
          <div class="package-body-lux">
            <div class="package-destination-tag">Colombo &bull; Pinnawala &bull; Kandy &bull; Nuwara Eliya &bull; Bentota</div>
            <h3 class="package-title-lux">Sri Lanka Scenic Discovery</h3>
            <p class="package-summary-lux">Complete Sri Lanka tour exploring elephant orphanages, sacred Temple of the Tooth in Kandy, misty tea hills, and Bentota golden beaches.</p>
            <ul class="package-highlights-list">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Pinnawala Elephant Orphanage</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Kandy Sacred Tooth Relic Temple</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Nuwara Eliya Tea Plantations</span></li><li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg><span>Bentota Water Sports Beach</span></li>
            </ul>
            <div class="package-footer-lux">
              <div class="package-price-wrap">
                <span class="package-price-label">Pricing Mode</span>
                <span class="package-price-value" style="font-size:13px; color:#C5A059;">All-Inclusive Tour</span>
              </div>
              <div class="package-action-btns">
                <a href="<?= dodla_url('srilankasankari') ?>" class="btn-book-sm">Details</a>
                <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20am%20interested%20in%20Sri%20Lanka%20Scenic%20Discovery.%20Please%20share%20departure%20dates%20and%20details." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-sm" aria-label="Book on WhatsApp">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                  <span>Chat</span>
                </a>
              </div>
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
