<?php
$pageScriptsExtra = $pageScriptsExtra ?? '';
$needsDetailTabs  = $needsDetailTabs ?? false;
?>
  <!-- ==========================================================================
       VANILLA JAVASCRIPT LOGIC
       ========================================================================== -->
<?php if ($pageScriptsExtra !== ''): ?>
<?= $pageScriptsExtra . "\n" ?>
<?php endif; ?>
<?php if ($needsDetailTabs): ?>
  <script src="js/tour-detail-tabs.js?v=1"></script>
<?php endif; ?>
  <script src="js/mobile-nav.js?v=1"></script>
  <script src="js/dodla-i18n.js?v=7"></script>
  <script src="js/upcoming-tours.js?v=7"></script>
  <!-- Floating Back to Top Button -->
  <button class="back-to-top-btn" id="backToTopBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})" aria-label="Back to top">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 15l-6-6-6 6"/></svg>
  </button>
</body>
</html>
