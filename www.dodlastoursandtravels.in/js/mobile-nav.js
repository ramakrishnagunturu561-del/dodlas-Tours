(function (window, document) {
  'use strict';

  if (window.__dodlaMobileNavInitialized) return;
  window.__dodlaMobileNavInitialized = true;

  function isMobileDrawerViewport() {
    var toggle = document.getElementById('mobileToggle');
    if (toggle && window.getComputedStyle(toggle).display !== 'none') {
      return true;
    }
    return window.innerWidth <= 1350;
  }

  function initMobileNav() {
    var mobileToggle = document.getElementById('mobileToggle');
    var navMenu = document.getElementById('navMenu');
    if (!mobileToggle || !navMenu) return;

    // Force initial closed state on load (hamburger icon shown, all dropdowns collapsed)
    function collapseAllDropdowns() {
      var openItems = navMenu.querySelectorAll('.luxury-nav-item.has-dropdown');
      for (var i = 0; i < openItems.length; i++) {
        openItems[i].classList.remove('dropdown-open');
        var trigger = openItems[i].querySelector(':scope > .luxury-nav-link');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
      }
    }

    function closeMenu() {
      navMenu.classList.remove('mobile-open');
      navMenu.classList.remove('active');
      mobileToggle.classList.remove('active');
      mobileToggle.setAttribute('aria-expanded', 'false');
      collapseAllDropdowns();
    }

    function openMenu() {
      navMenu.classList.add('mobile-open');
      navMenu.scrollTop = 0;
      mobileToggle.classList.add('active');
      mobileToggle.setAttribute('aria-expanded', 'true');
      collapseAllDropdowns();
    }

    closeMenu();

    mobileToggle.setAttribute('aria-controls', 'navMenu');
    mobileToggle.addEventListener('click', function (e) {
      e.preventDefault();
      e.stopPropagation();
      if (navMenu.classList.contains('mobile-open')) {
        closeMenu();
      } else {
        openMenu();
      }
    });

    // Dropdown toggles (Pilgrimages & Holidays) - only open on explicit click in mobile drawer
    var dropdownParents = navMenu.querySelectorAll('.luxury-nav-item.has-dropdown');
    for (var i = 0; i < dropdownParents.length; i++) {
      (function (item) {
        var trigger = item.querySelector(':scope > .luxury-nav-link');
        if (!trigger) return;
        trigger.setAttribute('aria-expanded', 'false');
        trigger.addEventListener('click', function (e) {
          if (!isMobileDrawerViewport()) return;
          e.preventDefault();
          e.stopPropagation();
          var nextState = !item.classList.contains('dropdown-open');
          item.classList.toggle('dropdown-open', nextState);
          trigger.setAttribute('aria-expanded', nextState ? 'true' : 'false');
        });
      })(dropdownParents[i]);
    }

    // Close menu when clicking any top-level link (except dropdown toggles) or any submenu item
    var navLinks = navMenu.querySelectorAll('a');
    for (var j = 0; j < navLinks.length; j++) {
      (function (lnk) {
        lnk.addEventListener('click', function () {
          var parentLi = lnk.parentElement;
          if (parentLi && parentLi.classList && parentLi.classList.contains('has-dropdown') && isMobileDrawerViewport()) {
            return;
          }
          closeMenu();
        });
      })(navLinks[j]);
    }

    // Close menu when tapping outside navbar drawer or pressing Escape
    document.addEventListener('click', function (e) {
      if (!navMenu.classList.contains('mobile-open')) return;
      if (!navMenu.contains(e.target) && !mobileToggle.contains(e.target)) {
        closeMenu();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && navMenu.classList.contains('mobile-open')) {
        closeMenu();
      }
    });

    window.addEventListener('resize', function () {
      if (!isMobileDrawerViewport()) {
        closeMenu();
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initMobileNav);
  } else {
    initMobileNav();
  }
})(window, document);
