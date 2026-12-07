<?php
require_once __DIR__ . '/config.php';

$activeNav = $activeNav ?? '';
$officeMapHref = ($activeNav === 'contact') ? '#office-location' : dodla_url('contact', '#office-location');
$waFloatingText = $waFloatingText ?? "Hello Dodla's Tours, I would like to know more about your packages.";
$waFloatingHref = 'https://api.whatsapp.com/send?phone=' . DODLA_WA_PHONE . '&text=' . rawurlencode($waFloatingText);
?>
  <!-- ==========================================================================
       10. GLOBAL LUXURY FOOTER (Deep Forest Green #061F16)
       ========================================================================== -->
  <footer class="luxury-footer">
    <!-- Temple Gopuram Silhouettes in Corners -->
    <svg class="footer-gopuram-watermark-left" viewBox="0 0 100 120" fill="#D4AF37"><path d="M50 0L52 10H48L50 0M45 12H55L57 24H43L45 12M40 26H60L63 42H37L40 26M34 44H66L70 65H30L34 44M27 67H73L77 92H23L27 67M20 94H80L85 120H15L20 94Z"/></svg>
    <svg class="footer-gopuram-watermark-right" viewBox="0 0 100 120" fill="#D4AF37"><path d="M50 0L52 10H48L50 0M45 12H55L57 24H43L45 12M40 26H60L63 42H37L40 26M34 44H66L70 65H30L34 44M27 67H73L77 92H23L27 67M20 94H80L85 120H15L20 94Z"/></svg>

    <div class="luxury-container" style="padding-top: 60px; padding-bottom: 30px; position: relative; z-index: 5;">
      <div style="display: grid; grid-template-columns: 1.4fr 1fr 1fr 1.3fr; gap: 40px; margin-bottom: 40px;">

        <!-- Col 1: Brand & Tagline -->
        <div>
          <a href="<?= dodla_url('index') ?>" style="display:inline-block; margin-bottom: 14px;">
            <img src="images/Home-1/logo1.png" alt="Dodla's Tours & Travels" style="height: 52px; width: auto; max-width: 250px; object-fit: contain; filter: brightness(1.1);">
          </a>
          <div style="color: #D4AF37; font-weight: 700; font-size: 13px; letter-spacing: 0.08em; text-transform: uppercase; margin-bottom: 8px;">
            Since 1962 &bull; Sacred Journeys
          </div>
          <p style="color: #A3BFB4; font-size: 13.5px; line-height: 1.6; margin-bottom: 14px;">
            Pilgrimages &bull; Heritage &bull; People &bull; A Better You
          </p>
          <p style="color: #E1EFEA; font-size: 13px; line-height: 1.6;">
            Founded by Yatra Tapasvi Dodla Ramarao, serving millions of yatris with devotion, satvik meals, and all-India AC coach fleet.
          </p>
        </div>

        <!-- Col 2: Quick Links -->
        <div>
          <div class="luxury-footer-heading">Quick Links</div>
          <ul style="list-style: none; padding: 0; margin: 0; line-height: 2.1; font-size: 13.5px;">
            <li><a href="<?= dodla_url('index') ?>">Home</a></li>
            <li><a href="<?= dodla_url('about') ?>">About Us</a></li>
            <li><a href="<?= dodla_url('fixeddeparture') ?>" style="color: #D4AF37; font-weight: 600;">Fixed Departures</a></li>
            <li><a href="<?= dodla_url('pilgrimage-tours') ?>">Pilgrimages</a></li>
            <li><a href="<?= dodla_url('holidaytours') ?>">Holidays</a></li>
            <li><a href="<?= dodla_url('special-itineraries') ?>">Special Itineraries</a></li>
          </ul>
        </div>

        <!-- Col 3: Our Heritage -->
        <div>
          <div class="luxury-footer-heading">Our Heritage</div>
          <ul style="list-style: none; padding: 0; margin: 0; line-height: 2.1; font-size: 13.5px;">
            <li><a href="<?= dodla_url('about') ?>">Our Journey Since 1962</a></li>
            <li><a href="<?= dodla_url('pilgrimage-tours') ?>">Sacred Experiences</a></li>
            <li><a href="<?= dodla_url('gallery') ?>">Photo Gallery (72 Photos)</a></li>
            <li><a href="<?= dodla_url('services') ?>">AC Luxury Bus Fleet</a></li>
            <li><a href="<?= dodla_url('contact') ?>">Head Office &amp; Booking</a></li>
            <li><a href="<?= dodla_url('enquiry') ?>">Custom Yatra Enquiry</a></li>
          </ul>
        </div>

        <!-- Col 4: Contact Us & Social -->
        <div>
          <div class="luxury-footer-heading">Contact Us</div>
          <div style="font-size: 13.5px; color: #E1EFEA; line-height: 1.7; margin-bottom: 16px;">
            <div style="display:flex; gap:10px; margin-bottom:8px;">
              <span style="color:#D4AF37;">&#128205;</span>
              <a href="<?= htmlspecialchars($officeMapHref, ENT_QUOTES, 'UTF-8') ?>" style="color:inherit;text-decoration:none;"><span>Besant Road / Bandar Road, Governorpet, Vijayawada &ndash; 520002, Andhra Pradesh</span></a>
            </div>
            <div style="display:flex; gap:10px; margin-bottom:6px;">
              <span style="color:#D4AF37;">&#128222;</span>
              <span><a href="tel:+919848124759">+91 98481 24759</a> / <a href="tel:+919494531001">+91 94945 31001</a></span>
            </div>
            <div style="display:flex; gap:10px;">
              <span style="color:#D4AF37;">&#9993;</span>
              <span><a href="mailto:dodlahemanth@gmail.com">dodlahemanth@gmail.com</a></span>
            </div>
          </div>

          <div class="luxury-footer-heading" style="margin-top: 18px; margin-bottom: 10px; font-size: 13px;">Follow Us</div>
          <div>
            <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="social-icon-circle" aria-label="Facebook">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="social-icon-circle" aria-label="Instagram">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </a>
            <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="social-icon-circle" aria-label="YouTube">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" fill="#061F16"/></svg>
            </a>
            <a href="https://api.whatsapp.com/send?phone=<?= DODLA_WA_PHONE ?>" target="_blank" rel="noopener noreferrer" class="social-icon-circle" aria-label="WhatsApp">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
            </a>
          </div>
        </div>

      </div>

      <!-- Footer Bottom Bar -->
      <div class="luxury-footer-bottom">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:14px;">
          <div>
            &copy; 1962&ndash;2026 Dodla's Tours &amp; Travels. All Rights Reserved.
          </div>
          <div style="display:flex; gap:16px;">
            <a href="<?= dodla_url('termsconditions') ?>">Terms &amp; Conditions</a>
            <span style="opacity:0.4;">|</span>
            <a href="<?= dodla_url('privacy') ?>">Privacy Policy</a>
            <span style="opacity:0.4;">|</span>
            <a href="<?= dodla_url('faq') ?>">FAQ</a>
          </div>
          <div style="display:flex; align-items:center; gap:14px; flex-wrap:wrap;">
            <span style="color:#D4AF37; font-weight:600;">In the Service of Faith Since 1962</span>
            <span style="opacity:0.4;">|</span>
            <span style="color:#D4AF37; font-weight:700; letter-spacing:0.04em;">Powered by SAB IT SERVICES</span>
          </div>
        </div>
      </div>

    </div>
  </footer>

  <!-- Floating WhatsApp Action -->
  <a href="<?= htmlspecialchars($waFloatingHref, ENT_QUOTES, 'UTF-8') ?>" class="whatsapp-floating" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
    <svg viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
  </a>
