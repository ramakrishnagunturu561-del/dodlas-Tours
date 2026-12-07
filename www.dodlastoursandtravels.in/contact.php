<?php
$pageTitle       = "Contact Us & Pilgrim Concierge — Dodla's Tours & Travels";
$pageDescription = "Contact Dodla's Tours & Travels headquarters in Vijayawada. Speak directly with senior yatra stewards at +91 98481 24759 or visit our Besant Road office.";
$activeNav       = 'contact';
$showCtaBanner   = true;

$pageScriptsExtra = <<<'HTML'
  <script>
    (function () {
      'use strict';

      var WA_PHONE = '919848124759';

      function getVal(id) {
        var el = document.getElementById(id);
        return el ? String(el.value || '').trim() : '';
      }

      function setMsg(el, text, isHtml) {
        if (!el) return;
        if (isHtml) {
          el.innerHTML = text;
        } else {
          el.textContent = text;
        }
        el.style.display = 'block';
      }

      function hideEl(el) {
        if (el) el.style.display = 'none';
      }

      function isTelugu() {
        return (document.documentElement.lang || '').toLowerCase() === 'te';
      }

      window.handleContactSubmit = function (event) {
        if (event && typeof event.preventDefault === 'function') {
          event.preventDefault();
        }

        var form = document.getElementById('contactForm');
        var errBox = document.getElementById('contactErrorMsg');
        var okBox = document.getElementById('contactSuccessMsg');
        hideEl(errBox);
        hideEl(okBox);

        if (form && typeof form.checkValidity === 'function' && !form.checkValidity()) {
          if (typeof form.reportValidity === 'function') form.reportValidity();
          setMsg(errBox, isTelugu()
            ? 'దయచేసి అవసరమైన అన్ని వివరాలను మరియు చెల్లుబాటు అయ్యే 10 అంకెల మొబైల్ నంబర్‌ను నమోదు చేయండి.'
            : 'Please fill in all required fields with a valid 10-digit mobile number.');
          return false;
        }

        var name = getVal('cName');
        var mobile = getVal('cMobile');
        var email = getVal('cEmail');
        var tour = getVal('cTour');
        var travellers = getVal('cTravellers');
        var month = getVal('cMonth');
        var message = getVal('cMessage');

        var mobileDigits = mobile.replace(/\D/g, '');
        if (!name || mobileDigits.length !== 10 || !tour) {
          setMsg(errBox, isTelugu()
            ? 'దయచేసి పేరు, 10 అంకెల మొబైల్ నంబర్ మరియు యాత్ర వివరాలను తప్పనిసరిగా ఇవ్వండి.'
            : 'Please provide your Name, a valid 10-digit Mobile Number, and select a Tour / Yatra of interest.');
          return false;
        }

        var lines = [
          "Namaste Dodla's Tours & Travels,",
          'I am contacting the Vijayawada Head Office regarding:',
          'Name: ' + name,
          'Mobile: ' + mobileDigits
        ];
        if (email) lines.push('Email: ' + email);
        lines.push('Tour / Yatra: ' + tour);
        if (travellers) lines.push('Travellers: ' + travellers);
        if (month) lines.push('Expected Month: ' + month);
        if (message) lines.push('Special Requests: ' + message);

        var waUrl = 'https://api.whatsapp.com/send?phone=' + WA_PHONE + '&text=' + encodeURIComponent(lines.join('\n'));
        try {
          window.open(waUrl, '_blank', 'noopener,noreferrer');
        } catch (e) {}

        if (okBox) {
          okBox.innerHTML = '';
          var strong = document.createElement('strong');
          strong.textContent = isTelugu()
            ? '✔ ధన్యవాదాలు! మీ సందేశం వాట్సాప్ ద్వారా పంపడానికి సిద్ధమైంది.'
            : '✔ Thank you! Your office enquiry is ready on WhatsApp.';
          var sub = document.createElement('div');
          sub.textContent = isTelugu()
            ? 'విజయవాడలోని దొడ్లాస్ కార్యాలయం త్వరలో మిమ్మల్ని సంప్రదిస్తుంది.'
            : 'Our Vijayawada concierge team will assist you shortly.';
          var link = document.createElement('a');
          link.href = waUrl;
          link.target = '_blank';
          link.rel = 'noopener noreferrer';
          link.textContent = isTelugu() ? 'వాట్సాప్ చాట్ తెరవండి →' : 'Open WhatsApp Chat →';
          link.style.cssText = 'color:#0A2E20;font-weight:700;text-decoration:underline;display:inline-block;margin-top:6px;';
          okBox.appendChild(strong);
          okBox.appendChild(sub);
          okBox.appendChild(link);
          okBox.style.display = 'block';
        }
        return false;
      };

      function syncOfficeMapLanguage(lang) {
        var iframe = document.getElementById('officeMapIframe');
        if (!iframe) return;
        var base = iframe.getAttribute('data-base-src');
        if (!base) return;
        var targetHl = lang === 'te' ? 'te' : 'en';
        var desiredSrc = base + (base.indexOf('?') === -1 ? '?' : '&') + 'hl=' + targetHl;
        if (iframe.getAttribute('src') !== desiredSrc) {
          iframe.setAttribute('src', desiredSrc);
        }
      }

      var initialLang = 'en';
      try {
        initialLang = localStorage.getItem('dodla_lang') || 'en';
      } catch (e) {}
      syncOfficeMapLanguage(initialLang);

      document.addEventListener('click', function (e) {
        var btn = e.target && e.target.closest ? e.target.closest('.lang-btn[data-lang]') : null;
        if (btn) {
          syncOfficeMapLanguage(btn.getAttribute('data-lang'));
        }
      });
    })();
  </script>
HTML;

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/topbar.php';
require __DIR__ . '/includes/header.php';
?>

  <section class="inner-page-banner">
    <div class="luxury-container">
      <div class="inner-banner-content">
        <span class="inner-banner-badge">Vijayawada Headquarters &bull; Est. 1962</span>
        <h1 class="inner-banner-title">Contact Our Yatra Concierge</h1>
        <p class="inner-banner-desc">Speak directly with senior yatra planners in Vijayawada for guidance on departure dates, senior citizen care, and customized family packages.</p>
        <div class="inner-banner-breadcrumbs">
          <a href="<?= dodla_url('index') ?>">Home</a>
          <span>/</span>
          <span>Contact Us</span>
        </div>
      </div>
    </div>
  </section>

  <section style="padding: 60px 0; background: #FAF6F0;">
    <div class="luxury-container">
      <div class="contact-grid-lux">
        <div class="contact-info-panel">
          <span class="section-badge">Head Office Details</span>
          <h2 style="font-family: var(--font-serif); font-size: 26px; color: #0A2E20; margin: 10px 0 20px;">Dodla's Tours &amp; Travels</h2>

          <div class="contact-info-block">
            <div class="contact-block-label">Head Office Address</div>
            <div class="contact-block-value">
              Shop No. NB 39, Kaleswara Rao Market (Upstairs),<br>
              Opp. Vasthralatha, Besant Road / Bandar Road,<br>
              Vijayawada &ndash; 520002, Andhra Pradesh, India.
              <div style="margin-top: 8px;">
                <a id="headOfficeMapLink" href="https://www.google.com/maps/search/?api=1&query=Dodla%27s%20Tours%20%26%20Travels%2C%20Shop%20No%20%3A%20NB39%2C%20Kaleswarao%20Market%20Rd%2C%20opp.%20Vastarlatha%2C%201%20Town%2C%20Kaleswara%20Rao%20Market%2C%20Tarapet%2C%20Vijayawada%2C%20Andhra%20Pradesh%20520001" target="_blank" rel="noopener noreferrer" style="color: #C5A059; font-weight: 700; font-size: 13px; text-decoration: underline;">Open in Google Maps &rarr;</a>
              </div>
            </div>
          </div>

          <div class="contact-info-block">
            <div class="contact-block-label">Direct Calling Desks (Mobile)</div>
            <div class="contact-block-value">
              <a href="tel:+919848124759">+91 98481 24759</a> (Primary Desk)<br>
              <a href="tel:+919494531001">+91 94945 31001</a><br>
              <a href="tel:+919494478234">+91 94944 78234</a>
            </div>
          </div>

          <div class="contact-info-block">
            <div class="contact-block-label">Office Landlines</div>
            <div class="contact-block-value">
              0866-242227 &bull; 0866-2424145
            </div>
          </div>

          <div class="contact-info-block">
            <div class="contact-block-label">Official Email</div>
            <div class="contact-block-value">
              <a href="mailto:dodlahemanth@gmail.com">dodlahemanth@gmail.com</a>
            </div>
          </div>

          <div class="contact-info-block">
            <div class="contact-block-label">Instant WhatsApp Booking</div>
            <div class="contact-block-value">
              <a href="https://api.whatsapp.com/send?phone=919848124759&text=Hello%20Dodla's%20Tours,%20I%20would%20like%20to%20enquire%20about%20a%20tour%20package." target="_blank" rel="noopener noreferrer" style="color: #25D366; display: inline-flex; align-items: center; gap: 6px; font-weight: 700;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                +91 98481 24759 (Click to Chat Now)
              </a>
            </div>
          </div>

          <div style="background: #FAF6F0; border-radius: 12px; padding: 16px; border: 1px solid #D1DFD8; margin-top: 10px;">
            <div style="font-size: 11.5px; font-weight: 700; color: #C5A059; text-transform: uppercase; margin-bottom: 4px;">Office Working Hours</div>
            <div style="font-size: 13.5px; color: #0A2E20;">Monday &ndash; Sunday: 9:00 AM &ndash; 9:00 PM<br>(24/7 Telephone Assistance for Travelling Yatris)</div>
          </div>
        </div>

        <div class="contact-form-panel">
          <div style="background:#FFF9E6; border:1px solid #FFE082; padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:13.5px; color:#6D4C00; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px;">
            <span>Looking for specific tour dates &amp; pricing?</span>
            <a href="<?= dodla_url('enquiry') ?>" style="color:#C5A059; font-weight:700; text-decoration:underline;">Open Tour Booking Enquiry Desk &rarr;</a>
          </div>

          <span class="section-badge">Direct Office Message</span>
          <h2 style="font-family: var(--font-serif); font-size: 26px; color: #0A2E20; margin: 10px 0 10px;">Contact Dodla's Headquarters</h2>
          <p style="font-size: 14px; color: #1E382B; line-height: 1.6; margin-bottom: 24px;">Send a message directly to our Vijayawada office. For general queries, corporate bus bookings, or visiting appointments.</p>

          <form id="contactForm" onsubmit="handleContactSubmit(event)">
            <div class="form-grid-2col">
              <div class="form-group-lux">
                <label class="form-label-lux" for="cName">Full Name *</label>
                <input type="text" id="cName" class="form-input-lux" placeholder="Enter your full name" required>
              </div>
              <div class="form-group-lux">
                <label class="form-label-lux" for="cMobile">Mobile / WhatsApp Number *</label>
                <input type="tel" id="cMobile" class="form-input-lux" placeholder="e.g. 98481 24759" pattern="[0-9]{10}" title="Please enter a valid 10-digit mobile number" required>
              </div>
            </div>

            <div class="form-grid-2col">
              <div class="form-group-lux">
                <label class="form-label-lux" for="cEmail">Email Address</label>
                <input type="email" id="cEmail" class="form-input-lux" placeholder="your.name@example.com">
              </div>
              <div class="form-group-lux">
                <label class="form-label-lux" for="cTour">Tour / Yatra of Interest *</label>
                <select id="cTour" class="form-select-lux" required>
                  <option value="">-- Select Sacred Journey or Holiday --</option>
                  <option value="Uttarakhand Chardham Yatra (14 Days)">Uttarakhand Chardham Yatra (14 Days)</option>
                  <option value="Amarnath & Kashmir Shivalinga Yatra (16 Days)">Amarnath &amp; Kashmir Shivalinga Yatra (16 Days)</option>
                  <option value="108 Vaishnava Divya Desala Yatra (17 Days)">108 Vaishnava Divya Desala Yatra (17 Days)</option>
                  <option value="Kailash Manasarovar Sacred Expedition (11 Days)">Kailash Manasarovar Sacred Expedition (11 Days)</option>
                  <option value="Nepal & Muktinath Flight Yatra (10 Days)">Nepal &amp; Muktinath Flight Yatra (10 Days)</option>
                  <option value="Sri Lanka Shankari Devi & Ramayana Trail (9 Days)">Sri Lanka Shankari Devi &amp; Ramayana Trail (9 Days)</option>
                  <option value="South India Temple Circuit (15 Days)">South India Maha Temple Circuit (15 Days)</option>
                  <option value="North India Teertha Circuit (14 Days)">North India Teertha Circuit (14 Days)</option>
                  <option value="Kashmir Paradise & Tulip Valley (6 Days)">Kashmir Paradise &amp; Tulip Valley (6 Days)</option>
                  <option value="Leh Ladakh & Nubra Valley (7 Days)">Leh Ladakh &amp; Nubra Valley (7 Days)</option>
                  <option value="Shimla, Kullu & Manali Delight (7 Days)">Shimla, Kullu &amp; Manali Delight (7 Days)</option>
                  <option value="Golden Goa Coastal Haven (4 Days)">Golden Goa Coastal Haven (4 Days)</option>
                  <option value="Kerala God's Own Country (6 Days)">Kerala God's Own Country (6 Days)</option>
                  <option value="Andaman Emerald Islands (6 Days)">Andaman Emerald Islands (6 Days)</option>
                  <option value="Karnataka Heritage Tour (10 Days)">Karnataka Heritage Tour (10 Days)</option>
                  <option value="Tirupati Weekend Special (2 Days)">Tirupati Weekend Special (2 Days)</option>
                  <option value="The Eco Tourism Bhutan (7 Days)">The Eco Tourism Bhutan (7 Days)</option>
                  <option value="Dubai Extravaganza (5 Days)">Dubai Extravaganza (5 Days)</option>
                  <option value="Other Custom Group Package">Other Custom Group Package</option>
                </select>
              </div>
            </div>

            <div class="form-grid-2col">
              <div class="form-group-lux">
                <label class="form-label-lux" for="cTravellers">Number of Travellers</label>
                <select id="cTravellers" class="form-select-lux">
                  <option value="1 Person">1 Person</option>
                  <option value="2 Persons" selected>2 Persons (Couple / Elders)</option>
                  <option value="3 to 5 Persons">3 to 5 Persons (Family)</option>
                  <option value="6 to 12 Persons">6 to 12 Persons (Extended Group)</option>
                  <option value="15+ Persons">15+ Persons (Private Bus Group)</option>
                </select>
              </div>
              <div class="form-group-lux">
                <label class="form-label-lux" for="cMonth">Expected Month of Travel</label>
                <select id="cMonth" class="form-select-lux">
                  <option value="Immediate / Next Departure">Immediate / Next Departure</option>
                  <option value="Within 1 Month">Within 1 Month</option>
                  <option value="April - June (Summer / Chardham Season)">April - June (Summer / Chardham Season)</option>
                  <option value="July - August (Amarnath / Shravan)">July - August (Amarnath / Shravan)</option>
                  <option value="September - November (Festive Season)">September - November (Festive Season)</option>
                  <option value="December - February (Winter Season)">December - February (Winter Season)</option>
                </select>
              </div>
            </div>

            <div class="form-group-lux">
              <label class="form-label-lux" for="cMessage">Special Requests (Senior Care, Satvik Food, Train/Flight Tickets, etc.)</label>
              <textarea id="cMessage" class="form-textarea-lux" placeholder="Please mention any specific elderly assistance, room sharing, or train pickup requirements..."></textarea>
            </div>

            <button type="submit" class="btn-gold-pill" style="width: 100%; justify-content: center; padding: 14px 24px; font-size: 15px;">
              <span>Send Message to Office via WhatsApp</span>
              <svg width="16" height="16" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7" stroke="currentColor" stroke-width="2" fill="none"/></svg>
            </button>

            <div id="contactErrorMsg" role="alert" style="display:none; background:#FFF3E0; border:1px solid #FFB74D; border-radius:10px; padding:12px 16px; margin-top:14px; color:#8D4E00; font-size:13.5px;"></div>
            <div id="contactSuccessMsg" role="status" aria-live="polite" style="display:none; background:#E8F5E9; border:1px solid #81C784; border-radius:10px; padding:18px 20px; text-align:center; margin-top:16px; color:#2E7D32; font-size:14px; line-height:1.6;"></div>
          </form>
        </div>
      </div>

      <div id="office-location" style="background: #FFFFFF; border: 1px solid #D1DFD8; border-radius: 18px; padding: 24px; box-shadow: var(--shadow-sm); margin-top: 20px; scroll-margin-top: 90px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 14px;">
          <div>
            <h3 style="font-family: var(--font-serif); font-size: 20px; color: #0A2E20; margin-bottom: 6px;">Visit Our Vijayawada Head Office</h3>
            <p style="font-size: 13.5px; color: #1E382B; margin-bottom: 0;">Located conveniently opposite Vasthralatha in the heart of Vijayawada's commercial center on Besant Road / Kaleswara Rao Market.</p>
          </div>
          <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
            <a id="openGoogleMapsBtn" href="https://www.google.com/maps/search/?api=1&query=Dodla%27s%20Tours%20%26%20Travels%2C%20Shop%20No%20%3A%20NB39%2C%20Kaleswarao%20Market%20Rd%2C%20opp.%20Vastarlatha%2C%201%20Town%2C%20Kaleswara%20Rao%20Market%2C%20Tarapet%2C%20Vijayawada%2C%20Andhra%20Pradesh%20520001" target="_blank" rel="noopener noreferrer" style="display:inline-flex; align-items:center; gap:6px; padding:9px 16px; background:#0A2E20; color:#FFFFFF; border-radius:8px; text-decoration:none; font-weight:700; font-size:13px;">
              <span>Open in Google Maps</span>
            </a>
            <a id="getDirectionsBtn" href="https://www.google.com/maps/dir/?api=1&destination=Dodla%27s%20Tours%20%26%20Travels%2C%20Shop%20No%20%3A%20NB39%2C%20Kaleswarao%20Market%20Rd%2C%20opp.%20Vastarlatha%2C%201%20Town%2C%20Kaleswara%20Rao%20Market%2C%20Tarapet%2C%20Vijayawada%2C%20Andhra%20Pradesh%20520001" target="_blank" rel="noopener noreferrer" style="display:inline-flex; align-items:center; gap:6px; padding:9px 16px; background:#C5A059; color:#FFFFFF; border-radius:8px; text-decoration:none; font-weight:700; font-size:13px;">
              <span>Get Directions</span>
            </a>
          </div>
        </div>
        <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:8px; background:#F4F8F6; border:1px solid #D1DFD8; border-bottom:0; border-radius:12px 12px 0 0; padding:10px 14px; font-size:13px; color:#0A2E20;">
          <div><strong style="color:#0A2E20;">Dodla's Tours &amp; Travels</strong> &bull; <span>Shop No : NB39, Kaleswarao Market Rd, opp. Vastarlatha, 1 Town, Kaleswara Rao Market, Tarapet, Vijayawada, Andhra Pradesh 520001</span></div>
        </div>
        <div style="border-radius: 0 0 12px 12px; overflow: hidden; height: 350px; border: 1px solid #E2ECE6;">
          <iframe
            id="officeMapIframe"
            data-base-src="https://maps.google.com/maps?q=Dodla%27s%20Tours%20%26%20Travels%2C%20Shop%20No%20%3A%20NB39%2C%20Kaleswarao%20Market%20Rd%2C%20opp.%20Vastarlatha%2C%201%20Town%2C%20Kaleswara%20Rao%20Market%2C%20Tarapet%2C%20Vijayawada%2C%20Andhra%20Pradesh%20520001&amp;z=17&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
            src="https://maps.google.com/maps?q=Dodla%27s%20Tours%20%26%20Travels%2C%20Shop%20No%20%3A%20NB39%2C%20Kaleswarao%20Market%20Rd%2C%20opp.%20Vastarlatha%2C%201%20Town%2C%20Kaleswara%20Rao%20Market%2C%20Tarapet%2C%20Vijayawada%2C%20Andhra%20Pradesh%20520001&amp;z=17&amp;ie=UTF8&amp;iwloc=&amp;output=embed&amp;hl=en"
            width="100%"
            height="100%"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Dodla's Tours Office Location">
          </iframe>
        </div>
      </div>
    </div>
  </section>

<?php
require __DIR__ . '/includes/cta-banner.php';
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';
?>
