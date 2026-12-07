<?php
$pageTitle       = "Tour & Yatra Enquiry — Dodla's Tours & Travels (Est. 1962)";
$pageDescription = "Plan your sacred pilgrimage yatra or scenic holiday tour with Dodla's Tours & Travels, Vijayawada. 64 years of devotional trust, pure satvik food, and senior care.";
$activeNav       = 'enquiry';
$showCtaBanner   = true;

$pageHeadExtra = <<<'HTML'
  <style>
    .enquiry-layout-grid {
      display: grid;
      grid-template-columns: 1.25fr 0.75fr;
      gap: 36px;
      align-items: start;
    }
    @media (max-width: 991px) {
      .enquiry-layout-grid {
        grid-template-columns: 1fr;
      }
    }
    .enquiry-form-card {
      background: #FFFFFF;
      border: 1px solid #D1DFD8;
      border-radius: 16px;
      padding: 36px;
      box-shadow: 0 6px 24px rgba(6, 31, 22, 0.05);
    }
    .enquiry-step-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: #F7EAD6;
      color: #0A2E20;
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 5px 14px;
      border-radius: 50px;
      margin-bottom: 8px;
    }
    .enquiry-step-title {
      font-family: var(--font-serif);
      font-size: 19px;
      color: #0A2E20;
      margin: 0 0 16px 0;
      padding-bottom: 10px;
      border-bottom: 1px solid #F0E6D8;
    }
    .enquiry-sidebar-card {
      background: #FFFFFF;
      border: 1px solid #D1DFD8;
      border-radius: 16px;
      padding: 28px;
      box-shadow: 0 4px 18px rgba(6, 31, 22, 0.04);
      margin-bottom: 24px;
    }
    .enquiry-feature-item {
      display: flex;
      gap: 14px;
      margin-bottom: 18px;
      align-items: flex-start;
    }
    .enquiry-feature-icon {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: #F7EAD6;
      color: #C5A059;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      font-size: 16px;
      font-weight: bold;
    }
    .enquiry-success-msg {
      display: none;
      background: #E8F5E9;
      border: 1px solid #81C784;
      border-radius: 10px;
      padding: 20px;
      text-align: center;
      margin-top: 20px;
      color: #2E7D32;
    }
  </style>
HTML;

$pageScriptsExtra = <<<'HTML'
  <script>
    (function () {
      'use strict';

      var WA_PHONE = '919848124759';

      function val(id) {
        var el = document.getElementById(id);
        return el ? String(el.value || '').trim() : '';
      }

      function isTelugu() {
        return (document.documentElement.lang || '').toLowerCase() === 'te';
      }

      function handleEnquirySubmit(e) {
        if (e && typeof e.preventDefault === 'function') {
          e.preventDefault();
        }

        var form = document.getElementById('tourEnquiryForm');
        var errBox = document.getElementById('enquiryErrorMsg');
        var okBox = document.getElementById('enquirySuccessMsg');
        if (!form) return false;

        if (errBox) errBox.style.display = 'none';
        if (okBox) okBox.style.display = 'none';

        if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
          if (typeof form.reportValidity === 'function') form.reportValidity();
          if (errBox) {
            errBox.textContent = isTelugu()
              ? 'దయచేసి అవసరమైన అన్ని యాత్రా వివరాలు మరియు మీ పేరు, మొబైల్ నంబర్, నగరం నమోదు చేయండి.'
              : 'Please complete all required tour and contact fields before submitting your enquiry.';
            errBox.style.display = 'block';
          }
          return false;
        }

        var pkg = val('tourPackage');
        var travelMonth = val('travelMonth');
        var travelersCount = parseInt(val('travelersCount'), 10);
        var foodPref = val('foodPref');
        var roomPref = val('roomPref');
        var devoteeName = val('devoteeName');
        var devoteeMobile = val('devoteeMobile');
        var devoteeCity = val('devoteeCity');
        var seniorCount = val('seniorCount');
        var specialNeeds = val('specialNeeds');

        var mobileDigits = devoteeMobile.replace(/\D/g, '');
        if (!pkg || !travelMonth || !travelersCount || travelersCount < 1 || !devoteeName || mobileDigits.length < 10 || mobileDigits.length > 13 || !devoteeCity) {
          if (errBox) {
            errBox.textContent = isTelugu()
              ? 'దయచేసి సరైన 10 అంకెల మొబైల్ నంబర్, యాత్రికుల సంఖ్య మరియు అవసరమైన వివరాలను నమోదు చేయండి.'
              : 'Please enter a valid 10-digit WhatsApp/mobile number, traveler count, and all required enquiry fields.';
            errBox.style.display = 'block';
          }
          var mobileEl = document.getElementById('devoteeMobile');
          if (mobileDigits.length < 10 && mobileEl) mobileEl.focus();
          return false;
        }

        var msgLines = [
          "Namaste Dodla's Tours & Travels,",
          'I would like to submit a Tour Enquiry:',
          'Package / Circuit: ' + pkg,
          'Preferred Date / Month: ' + travelMonth,
          'Total Travellers: ' + travelersCount
        ];
        if (seniorCount) msgLines.push('Senior Citizens (60+): ' + seniorCount);
        if (foodPref) msgLines.push('Food Preference: ' + foodPref);
        if (roomPref) msgLines.push('Room Occupancy: ' + roomPref);
        msgLines.push('Name: ' + devoteeName);
        msgLines.push('Mobile / WhatsApp: ' + devoteeMobile);
        msgLines.push('City / Hometown: ' + devoteeCity);
        if (specialNeeds) msgLines.push('Special Requests: ' + specialNeeds);

        var waUrl = 'https://api.whatsapp.com/send?phone=' + WA_PHONE + '&text=' + encodeURIComponent(msgLines.join('\n'));
        try {
          window.open(waUrl, '_blank', 'noopener,noreferrer');
        } catch (err) {}

        if (okBox) {
          okBox.innerHTML = '';
          var strong = document.createElement('strong');
          strong.textContent = isTelugu()
            ? '✔ ధన్యవాదాలు! మీ టూర్ విచారణ నమోదు చేయబడింది.'
            : '✔ Thank you! Your tour enquiry has been registered.';
          var sub = document.createElement('div');
          sub.textContent = isTelugu()
            ? 'విజయవాడలోని దొడ్లాస్ సీనియర్ యాత్రా ప్లానింగ్ డెస్క్ త్వరలో మీ వాట్సాప్ / మొబైల్ నంబర్‌లో సంప్రదిస్తుంది.'
            : "Dodla's senior yatra planning desk in Vijayawada will contact you shortly on your WhatsApp / mobile number.";
          var link = document.createElement('a');
          link.href = waUrl;
          link.target = '_blank';
          link.rel = 'noopener noreferrer';
          link.textContent = isTelugu() ? 'వాట్సాప్ సందేశాన్ని తెరవండి →' : 'Open WhatsApp Enquiry →';
          link.style.cssText = 'color:#0A2E20;font-weight:700;text-decoration:underline;display:inline-block;margin-top:8px;';
          okBox.appendChild(strong);
          okBox.appendChild(sub);
          okBox.appendChild(link);
          okBox.style.display = 'block';
          if (typeof okBox.scrollIntoView === 'function') {
            okBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
          }
        }
        return false;
      }

      function initEnquiryForm() {
        var form = document.getElementById('tourEnquiryForm');
        var waBtn = document.getElementById('btnWhatsAppSubmit');
        if (form) {
          form.addEventListener('submit', handleEnquirySubmit);
        }
        if (waBtn) {
          waBtn.addEventListener('click', handleEnquirySubmit);
        }
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEnquiryForm);
      } else {
        initEnquiryForm();
      }
    })();
  </script>
HTML;

require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/topbar.php';
require __DIR__ . '/includes/header.php';
?>

  <!-- ==========================================================================
       INNER BANNER
       ========================================================================== -->
  <section class="inner-page-banner">
    <div class="luxury-container">
      <div class="inner-banner-content">
        <span class="inner-banner-badge">Bespoke Tour &amp; Yatra Planning &bull; Est. 1962</span>
        <h1 class="inner-banner-title">Tour Enquiry &amp; Booking Desk</h1>
        <p class="inner-banner-desc">Plan your sacred pilgrimage yatra, scheduled fixed departure, or customized family holiday tour with personal guidance from Dodla's management in Vijayawada.</p>
        <div class="inner-banner-breadcrumbs">
          <a href="<?= dodla_url('index') ?>">Home</a>
          <span>/</span>
          <span>Tour Enquiry</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ==========================================================================
       ENQUIRY FORM & SIDEBAR SECTION
       ========================================================================== -->
  <section style="padding: 70px 0 90px; background: #FAF6F0;">
    <div class="luxury-container">
      <div class="enquiry-layout-grid">
        
        <!-- Left Column: Comprehensive Enquiry Form -->
        <div class="enquiry-form-card">
          <form id="tourEnquiryForm">
            
            <!-- Step 1: Package Selection -->
            <div style="margin-bottom: 28px;">
              <span class="enquiry-step-badge">Step 1</span>
              <h3 class="enquiry-step-title">Select Your Desired Tour or Yatra</h3>
              <div class="form-group-lux">
                <label class="form-label-lux" for="tourPackage">Tour Package / Sacred Circuit *</label>
                <select class="form-input-lux" id="tourPackage" required>
                  <option value="" disabled selected>-- Select a Package or Circuit --</option>
                  <optgroup label="Sacred Pilgrimage Yatras (Fixed Departures)">
                    <option value="108 Vaishnava Divya Desala Yatra (17 Days) - Rs 51,998">108 Vaishnava Divya Desala Yatra (17 Days) — ₹51,998</option>
                    <option value="Amarnath Yatra & Kashmir Shivalinga (16 Days) - Rs 54,999">Amarnath Yatra &amp; Kashmir Shivalinga (16 Days) — ₹54,999</option>
                    <option value="Ganga Sagar Yatra (14 Days) - Rs 46,998">Ganga Sagar Yatra (14 Days) — ₹46,998</option>
                    <option value="Nepal Muktinath Flight Yatra (8 Days) - Rs 74,999">Nepal Muktinath Flight Yatra (8 Days) — ₹74,999</option>
                    <option value="Sri Lanka Ramayana Trail (8 Days) - Rs 66,996">Sri Lanka Ramayana Trail (8 Days) — ₹66,996</option>
                    <option value="Uttarakhand Chardham Yatra (14 Days)">Uttarakhand Chardham Yatra (14 Days)</option>
                    <option value="Kailash Manasarovar Yatra">Kailash Manasarovar Yatra</option>
                    <option value="Patala Bhubaneswar Tour (12 Days) - Rs 43,995">Patala Bhubaneswar Tour (12 Days) — ₹43,995</option>
                    <option value="Odisha Andhra Tour (Ex-Bhubaneswar) - Rs 29,999">Odisha Andhra Tour (Ex-Bhubaneswar) — ₹29,999</option>
                    <option value="South India Temple Circuit">South India Temple Circuit</option>
                    <option value="North India Jyotirlinga Yatra">North India Jyotirlinga Yatra</option>
                  </optgroup>
                  <optgroup label="Scenic Holiday Tours">
                    <option value="Kashmir Tour & Tulip Festival (5 Days) - Rs 32,996">Kashmir Tour &amp; Tulip Festival (5 Days) — ₹32,996</option>
                    <option value="Leh with Nubra Valley (7 Days) - Rs 36,009">Leh with Nubra Valley (7 Days) — ₹36,009</option>
                    <option value="Shimla - Kullu - Manali (10 Days) - Rs 41,999">Shimla - Kullu - Manali (10 Days) — ₹41,999</option>
                    <option value="Golden Goa Package (4 Days) - Rs 18,999">Golden Goa Package (4 Days) — ₹18,999</option>
                    <option value="Dubai & Abu Dhabi Tour (6 Days) - Rs 99,999">Dubai &amp; Abu Dhabi Tour (6 Days) — ₹99,999</option>
                    <option value="Singapore Malaysia Cruise Tour (7 Days) - Rs 1,24,999">Singapore Malaysia Cruise Tour (7 Days) — ₹1,24,999</option>
                    <option value="Kingdom of Bhutan Tour (7 Days)">Kingdom of Bhutan Tour (7 Days)</option>
                    <option value="Andaman Islands Package (6 Days)">Andaman Islands Package (6 Days)</option>
                  </optgroup>
                  <optgroup label="Custom Group & Special Requests">
                    <option value="Custom Family / Community Pilgrimage Circuit">Custom Family / Community Pilgrimage Circuit</option>
                    <option value="A/C Volvo Bus Charter / Group Booking">A/C Volvo Bus Charter / Group Booking</option>
                  </optgroup>
                </select>
              </div>
            </div>

            <!-- Step 2: Journey Preferences -->
            <div style="margin-bottom: 28px;">
              <span class="enquiry-step-badge">Step 2</span>
              <h3 class="enquiry-step-title">Journey Preferences &amp; Group Size</h3>
              <div class="form-grid-2col">
                <div class="form-group-lux">
                  <label class="form-label-lux" for="travelMonth">Preferred Month / Date of Travel *</label>
                  <input type="text" class="form-input-lux" id="travelMonth" placeholder="e.g. March 2026 / 15-04-2026" required>
                </div>
                <div class="form-group-lux">
                  <label class="form-label-lux" for="travelersCount">Number of Devotees / Travelers *</label>
                  <input type="number" class="form-input-lux" id="travelersCount" min="1" placeholder="e.g. 4" required>
                </div>
              </div>
              <div class="form-grid-2col">
                <div class="form-group-lux">
                  <label class="form-label-lux" for="foodPref">Catering &amp; Food Preference</label>
                  <select class="form-input-lux" id="foodPref">
                    <option value="100% Pure Satvik South Indian (Traditional Cook Accompanied)">100% Pure Satvik South Indian (Cook Accompanied)</option>
                    <option value="Regular Vegetarian Hotel Food">Regular Vegetarian Hotel Food</option>
                    <option value="Jain Food / No Onion & Garlic">Jain Food / No Onion &amp; Garlic</option>
                  </select>
                </div>
                <div class="form-group-lux">
                  <label class="form-label-lux" for="roomPref">Room Occupancy</label>
                  <select class="form-input-lux" id="roomPref">
                    <option value="Double Sharing (2 in a room)">Double Sharing (2 in a room)</option>
                    <option value="Triple Sharing (3 in a room)">Triple Sharing (3 in a room)</option>
                    <option value="Single Room (Individual)">Single Room (Individual)</option>
                    <option value="Family Suite / Quad">Family Suite / Quad</option>
                  </select>
                </div>
              </div>
            </div>

            <!-- Step 3: Contact & Senior Care Details -->
            <div style="margin-bottom: 28px;">
              <span class="enquiry-step-badge">Step 3</span>
              <h3 class="enquiry-step-title">Your Details &amp; Special Care Requirements</h3>
              <div class="form-grid-2col">
                <div class="form-group-lux">
                  <label class="form-label-lux" for="devoteeName">Your Full Name *</label>
                  <input type="text" class="form-input-lux" id="devoteeName" placeholder="Enter Full Name" required>
                </div>
                <div class="form-group-lux">
                  <label class="form-label-lux" for="devoteeMobile">Mobile / WhatsApp Number *</label>
                  <input type="tel" class="form-input-lux" id="devoteeMobile" placeholder="+91 98481 XXXXX" required>
                </div>
              </div>
              <div class="form-grid-2col">
                <div class="form-group-lux">
                  <label class="form-label-lux" for="devoteeCity">City / Hometown *</label>
                  <input type="text" class="form-input-lux" id="devoteeCity" placeholder="e.g. Vijayawada, Hyderabad, Guntur" required>
                </div>
                <div class="form-group-lux">
                  <label class="form-label-lux" for="seniorCount">Senior Citizens in Group (60+ yrs)</label>
                  <input type="number" class="form-input-lux" id="seniorCount" min="0" placeholder="Number of senior citizens (if any)">
                </div>
              </div>
              <div class="form-group-lux">
                <label class="form-label-lux" for="specialNeeds">Special Requests (Wheelchair assistance, Ground floor room, Pooja sankalpam, etc.)</label>
                <textarea class="form-input-lux" id="specialNeeds" rows="3" placeholder="Tell us if you need senior citizen assistance, wheelchair coordination, dietary requirements, or specific pooja timings..."></textarea>
              </div>
            </div>

            <!-- Actions -->
            <div style="display: flex; flex-wrap: wrap; gap: 14px; align-items: center;">
              <button type="button" id="btnWhatsAppSubmit" class="btn-gold-pill" style="background:#25D366; border:none; padding:13px 26px; cursor:pointer;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#fff" style="vertical-align:middle; margin-right:6px;"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m4.52 13.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
                <span>Instant WhatsApp Enquiry</span>
              </button>
              
              <button type="submit" class="btn-card-details" style="padding:13px 26px; font-size:14px; cursor:pointer;">
                Submit Online Enquiry &rarr;
              </button>
            </div>

            <div id="enquiryErrorMsg" role="alert" style="display:none; background:#FFF3E0; border:1px solid #FFB74D; border-radius:10px; padding:12px 16px; margin-top:16px; color:#8D4E00; font-size:13.5px;"></div>

            <div id="enquirySuccessMsg" class="enquiry-success-msg" role="status" aria-live="polite">
              <strong>&#10004; Thank you! Your tour enquiry has been registered.</strong><br>
              Dodla's senior yatra planning desk in Vijayawada will contact you shortly on your WhatsApp / mobile number.
            </div>

          </form>
        </div>

        <!-- Right Column: Dodla's Trust & Direct Hotline -->
        <div>
          
          <div class="enquiry-sidebar-card">
            <h4 style="font-family:var(--font-serif); font-size:20px; color:#0A2E20; margin:0 0 18px 0; border-bottom:2px solid #C5A059; padding-bottom:8px;">
              Why Pilgrims Choose Dodla's
            </h4>
            
            <div class="enquiry-feature-item">
              <div class="enquiry-feature-icon">&#9733;</div>
              <div>
                <strong style="color:#0A2E20; font-size:14px; display:block;">Est. 1962 &bull; 64 Years of Trust</strong>
                <p style="color:#1E382B; font-size:12.5px; margin:4px 0 0; line-height:1.5;">Founded by Yatra Tapasvi Dodla Ramarao. Unbroken devotional service across India.</p>
              </div>
            </div>

            <div class="enquiry-feature-item">
              <div class="enquiry-feature-icon">&#10003;</div>
              <div>
                <strong style="color:#0A2E20; font-size:14px; display:block;">Pure Satvik Kitchen Accompanying</strong>
                <p style="color:#1E382B; font-size:12.5px; margin:4px 0 0; line-height:1.5;">Dedicated South Indian traditional cooks prepare fresh, hot vegetarian meals at every stop.</p>
              </div>
            </div>

            <div class="enquiry-feature-item">
              <div class="enquiry-feature-icon">&#9829;</div>
              <div>
                <strong style="color:#0A2E20; font-size:14px; display:block;">Special Senior Citizen Care</strong>
                <p style="color:#1E382B; font-size:12.5px; margin:4px 0 0; line-height:1.5;">Unhurried temple darshans, boarding assistance, ground-floor rooms, and continuous care.</p>
              </div>
            </div>

            <div class="enquiry-feature-item">
              <div class="enquiry-feature-icon">&#9992;</div>
              <div>
                <strong style="color:#0A2E20; font-size:14px; display:block;">A/C Volvo Fleet &amp; Airlines PSA</strong>
                <p style="color:#1E382B; font-size:12.5px; margin:4px 0 0; line-height:1.5;">Passenger sales agent for Indian Airlines since 1975. Modern fleet of luxury coaches.</p>
              </div>
            </div>
          </div>

          <!-- Direct Hotline Box -->
          <div style="background:linear-gradient(135deg, #0A2E20 0%, #061F16 100%); border-radius:16px; padding:28px; color:#FAF6F0; box-shadow:0 8px 24px rgba(6, 31, 22,0.12);">
            <span style="font-size:11px; letter-spacing:0.1em; color:#D4AF37; text-transform:uppercase; font-weight:700;">Direct Hotline Desks</span>
            <h3 style="font-family:var(--font-serif); font-size:22px; color:#FFFFFF; margin:8px 0 12px;">Speak with Our Directors</h3>
            <p style="font-size:13px; color:#D8C5AE; line-height:1.6; margin-bottom:18px;">Personal guidance from Dodla Hemanth Kumar and senior tour managers at Vijayawada Head Office.</p>
            
            <div style="margin-bottom:14px;">
              <span style="font-size:11px; color:#D4AF37; text-transform:uppercase; font-weight:600;">Direct Mobile</span><br>
              <a href="tel:+919848124759" style="font-family:var(--font-serif); font-size:20px; font-weight:700; color:#FFFFFF; text-decoration:none;">+91 98481 24759</a>
            </div>

            <div style="margin-bottom:14px;">
              <span style="font-size:11px; color:#D4AF37; text-transform:uppercase; font-weight:600;">Secondary Mobile</span><br>
              <a href="tel:+919494531001" style="font-family:var(--font-serif); font-size:17px; font-weight:600; color:#FFFFFF; text-decoration:none;">+91 94945 31001</a>
            </div>

            <div style="margin-bottom:18px;">
              <span style="font-size:11px; color:#D4AF37; text-transform:uppercase; font-weight:600;">Vijayawada Landlines</span><br>
              <span style="font-size:14.5px; color:#FAF6F0;">0866-242227, 2424145</span>
            </div>

            <a href="<?= dodla_url('contact', '#office-location') ?>" style="display:inline-block; padding:10px 20px; background:#C5A059; color:#FFFFFF; border-radius:8px; text-decoration:none; font-weight:700; font-size:12.5px;">
              View Office Address &amp; Map &rarr;
            </a>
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
