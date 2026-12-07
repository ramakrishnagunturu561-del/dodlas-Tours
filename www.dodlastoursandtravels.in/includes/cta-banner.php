<?php
require_once __DIR__ . '/config.php';

$showCtaBanner = $showCtaBanner ?? true;
if ($showCtaBanner):
?>
  <!-- ==========================================================================
       READY TO BEGIN YOUR DIVINE JOURNEY (Atmospheric CTA Banner)
       ========================================================================== -->
  <section style="padding: 20px 0 60px; background: #FAF6F0;">
    <div class="luxury-container">
      <div class="journey-banner-wrap">
        <div class="font-script-accent" style="margin-bottom: 6px; font-size: 38px;">
          More than Travel, A Divine Experience
        </div>
        <h2 class="journey-banner-heading">
          Ready to Begin Your Divine Journey?
        </h2>
        <p class="journey-banner-sub">
          Let us help you plan a meaningful and memorable yatra with senior citizen priority, pure satvik food, and comfortable AC transport.
        </p>
        <div class="journey-banner-actions">
          <a href="<?= dodla_url('enquiry') ?>" class="btn-gold-pill">
            <span>Plan Your Journey</span>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="https://api.whatsapp.com/send?phone=<?= DODLA_WA_PHONE ?>&text=Hello%20Dodla's%20Tours,%20I%20would%20like%20to%20plan%20a%20sacred%20yatra." target="_blank" rel="noopener noreferrer" class="btn-whatsapp-green">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.42a8.225 8.225 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.196 8.196 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24m4.52 11.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>
            <span>Chat on WhatsApp</span>
          </a>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>
