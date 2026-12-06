/**
 * Lightweight vanilla JS controller for destination & holiday detail pages.
 * Restores Bootstrap-style nav tabs (#itinerary, #price, #gallery), collapse
 * package accordions, and the sidebar Check Availability WhatsApp enquiry widget.
 */
(function (window, document) {
  'use strict';

  var DEFAULT_WA_PHONE = '919848124759';

  function isTelugu() {
    return (document.documentElement.lang || '').toLowerCase() === 'te';
  }

  /** Find package-specific WhatsApp number from non-floating CTA links, if present. */
  function detectPackageWhatsAppPhone() {
    var links = document.querySelectorAll('a[href*="api.whatsapp.com/send"]');
    var i;
    for (i = 0; i < links.length; i++) {
      var lnk = links[i];
      if (lnk.classList.contains('whatsapp-floating') || lnk.closest('.luxury-footer')) {
        continue;
      }
      var match = (lnk.getAttribute('href') || '').match(/[?&]phone=(\d{10,15})/);
      if (match) return match[1];
    }
    for (i = 0; i < links.length; i++) {
      var anyMatch = (links[i].getAttribute('href') || '').match(/[?&]phone=(\d{10,15})/);
      if (anyMatch) return anyMatch[1];
    }
    return DEFAULT_WA_PHONE;
  }

  function detectPackageTitle() {
    var titleEl = document.querySelector('h1.inner-banner-title') ||
      document.querySelector('.reservation-room-seleted_current h6 h6') ||
      document.querySelector('.reservation-room-seleted_current h6');
    if (titleEl && titleEl.textContent.trim()) {
      return titleEl.textContent.replace(/\s+/g, ' ').trim();
    }
    return (document.title || "Dodla's Tours & Travels").split('—')[0].trim();
  }

  /** Activate a specific tab link and its matching .tab-pane panel. */
  function activateTab(tabList, tabLinks, panes, targetLink, shouldFocus) {
    var targetSelector = targetLink.getAttribute('href') || targetLink.getAttribute('data-target') || '';
    if (!targetSelector || targetSelector.charAt(0) !== '#') return;
    var targetId = targetSelector.slice(1);
    var targetPane = document.getElementById(targetId);
    if (!targetPane) return;

    var i;
    for (i = 0; i < tabLinks.length; i++) {
      var link = tabLinks[i];
      var li = link.closest('li');
      var isTarget = link === targetLink;
      if (li) li.classList.toggle('active', isTarget);
      link.setAttribute('aria-selected', isTarget ? 'true' : 'false');
      link.setAttribute('tabindex', isTarget ? '0' : '-1');
    }

    for (i = 0; i < panes.length; i++) {
      var pane = panes[i];
      var show = pane === targetPane;
      pane.classList.toggle('active', show);
      pane.classList.toggle('in', show);
      pane.style.display = show ? 'block' : 'none';
      pane.style.opacity = show ? '1' : '';
      pane.setAttribute('aria-hidden', show ? 'false' : 'true');
    }

    if (shouldFocus && typeof targetLink.focus === 'function') {
      targetLink.focus();
    }
  }

  function initTabs() {
    var tabContainers = document.querySelectorAll('.reservation_step .nav-tabs');
    for (var c = 0; c < tabContainers.length; c++) {
      (function (tabList) {
        var tabLinks = tabList.querySelectorAll('a[data-toggle="tab"]');
        if (!tabLinks.length) return;

        var scopeRoot = tabList.closest('.reservation-page') || document;
        var panes = scopeRoot.querySelectorAll('.tab-content > .tab-pane');
        tabList.setAttribute('role', 'tablist');

        var initialLink = tabLinks[0];
        var hashTarget = (window.location.hash || '').trim();

        for (var i = 0; i < tabLinks.length; i++) {
          (function (link, idx) {
            var li = link.closest('li');
            var href = link.getAttribute('href') || '';
            var paneId = href.charAt(0) === '#' ? href.slice(1) : '';
            var pane = paneId ? document.getElementById(paneId) : null;
            var tabId = link.id || ('tab-btn-' + (paneId || idx));
            link.id = tabId;

            if (li) {
              li.setAttribute('role', 'presentation');
              if (li.classList.contains('active')) initialLink = link;
            }
            if (hashTarget && href === hashTarget) {
              initialLink = link;
            }

            link.setAttribute('role', 'tab');
            if (pane) {
              link.setAttribute('aria-controls', paneId);
              pane.setAttribute('role', 'tabpanel');
              pane.setAttribute('aria-labelledby', tabId);
            }

            link.addEventListener('click', function (e) {
              e.preventDefault();
              activateTab(tabList, tabLinks, panes, link, false);
            });

            link.addEventListener('keydown', function (e) {
              var nextIdx = null;
              if (e.key === 'ArrowRight') nextIdx = (idx + 1) % tabLinks.length;
              else if (e.key === 'ArrowLeft') nextIdx = (idx - 1 + tabLinks.length) % tabLinks.length;
              else if (e.key === 'Home') nextIdx = 0;
              else if (e.key === 'End') nextIdx = tabLinks.length - 1;
              else if (e.key === ' ' || e.key === 'Spacebar') {
                e.preventDefault();
                activateTab(tabList, tabLinks, panes, link, true);
                return;
              }
              if (nextIdx !== null) {
                e.preventDefault();
                activateTab(tabList, tabLinks, panes, tabLinks[nextIdx], true);
              }
            });
          })(tabLinks[i], i);
        }

        activateTab(tabList, tabLinks, panes, initialLink, false);
      })(tabContainers[c]);
    }
  }

  /** Restore Bootstrap-style data-toggle="collapse" blocks ("Show more package"). */
  function initCollapses() {
    var toggles = document.querySelectorAll('a[data-toggle="collapse"], button[data-toggle="collapse"]');
    for (var i = 0; i < toggles.length; i++) {
      (function (trigger) {
        var sel = trigger.getAttribute('href') || trigger.getAttribute('data-target') || '';
        if (!sel || sel.charAt(0) !== '#') return;
        var target = document.getElementById(sel.slice(1));
        if (!target) return;

        var startOpen = target.classList.contains('in');
        trigger.setAttribute('aria-expanded', startOpen ? 'true' : 'false');
        target.style.display = startOpen ? 'block' : 'none';

        trigger.addEventListener('click', function (e) {
          e.preventDefault();
          var isOpen = target.classList.toggle('in');
          target.style.display = isOpen ? 'block' : 'none';
          trigger.classList.toggle('collapsed', !isOpen);
          trigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
      })(toggles[i]);
    }
  }

  function buildFeedbackLink(box, isError, message, waUrl) {
    box.innerHTML = '';
    box.style.display = 'block';
    box.style.padding = '10px 12px';
    box.style.marginTop = '10px';
    box.style.borderRadius = '8px';
    box.style.fontSize = '12.5px';
    box.style.lineHeight = '1.5';
    if (isError) {
      box.style.background = '#FFF3E0';
      box.style.border = '1px solid #FFB74D';
      box.style.color = '#8D4E00';
      box.textContent = message;
      return;
    }
    box.style.background = '#E8F5E9';
    box.style.border = '1px solid #81C784';
    box.style.color = '#2E7D32';

    var textSpan = document.createElement('div');
    textSpan.textContent = message;
    box.appendChild(textSpan);

    if (waUrl) {
      var anchor = document.createElement('a');
      anchor.href = waUrl;
      anchor.target = '_blank';
      anchor.rel = 'noopener noreferrer';
      anchor.textContent = isTelugu() ? 'వాట్సాప్ చాట్ తెరవండి →' : 'Open WhatsApp Chat →';
      anchor.style.display = 'inline-block';
      anchor.style.marginTop = '6px';
      anchor.style.color = '#0A2E20';
      anchor.style.fontWeight = '700';
      anchor.style.textDecoration = 'underline';
      box.appendChild(anchor);
    }
  }

  /** Bind validation and WhatsApp redirect for sidebar Check Availability widgets. */
  function initCheckAvailabilityWidgets() {
    var widgets = document.querySelectorAll('.widget_check_availability .check_availability');
    for (var i = 0; i < widgets.length; i++) {
      (function (container) {
        var btn = container.querySelector('.check-availability-submit');
        if (!btn) return;
        var feedback = container.querySelector('.check-availability-feedback');
        if (!feedback) {
          feedback = document.createElement('div');
          feedback.className = 'check-availability-feedback';
          feedback.setAttribute('role', 'status');
          feedback.setAttribute('aria-live', 'polite');
          container.appendChild(feedback);
        }

        function handleSubmit(e) {
          if (e && typeof e.preventDefault === 'function') e.preventDefault();

          var fields = container.querySelectorAll('input.form-control');
          var dateInput = fields[0];
          var nameInput = fields[1];
          var phoneInput = fields[2];
          var emailInput = fields[3];
          var msgInput = container.querySelector('textarea');

          var planDate = dateInput ? String(dateInput.value || '').trim() : '';
          var name = nameInput ? String(nameInput.value || '').trim() : '';
          var phone = phoneInput ? String(phoneInput.value || '').trim() : '';
          var email = emailInput ? String(emailInput.value || '').trim() : '';
          var notes = msgInput ? String(msgInput.value || '').trim() : '';

          var digits = phone.replace(/\D/g, '');
          if (!name) {
            buildFeedbackLink(feedback, true, isTelugu()
              ? 'దయచేసి మీ పేరును నమోదు చేయండి.'
              : 'Please enter your Name to check availability.');
            if (nameInput) nameInput.focus();
            return;
          }
          if (digits.length < 10 || digits.length > 13) {
            buildFeedbackLink(feedback, true, isTelugu()
              ? 'దయచేసి చెల్లుబాటు అయ్యే 10 అంకెల ఫోన్ నంబర్‌ను నమోదు చేయండి.'
              : 'Please enter a valid 10-digit Phone Number.');
            if (phoneInput) phoneInput.focus();
            return;
          }
          if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            buildFeedbackLink(feedback, true, isTelugu()
              ? 'దయచేసి సరైన ఇమెయిల్ చిరునామాను నమోదు చేయండి.'
              : 'Please enter a valid Email-id.');
            if (emailInput) emailInput.focus();
            return;
          }

          var pkgTitle = detectPackageTitle();
          var waPhone = detectPackageWhatsAppPhone();
          var lines = [
            "Namaste Dodla's Tours & Travels,",
            'I would like to check seat availability for: ' + pkgTitle,
            'Name: ' + name,
            'Phone: ' + phone
          ];
          if (planDate) lines.push('Planning Date: ' + planDate);
          if (email) lines.push('Email: ' + email);
          if (notes) lines.push('Message: ' + notes);

          var waUrl = 'https://api.whatsapp.com/send?phone=' + waPhone + '&text=' + encodeURIComponent(lines.join('\n'));
          try {
            window.open(waUrl, '_blank', 'noopener,noreferrer');
          } catch (err) {}

          buildFeedbackLink(
            feedback,
            false,
            isTelugu()
              ? 'మీ వివరాలతో వాట్సాప్ విచారణ సిద్ధమైంది.'
              : 'Availability enquiry ready on WhatsApp for ' + pkgTitle + '.',
            waUrl
          );
        }

        btn.addEventListener('click', handleSubmit);
        container.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' && e.target && e.target.tagName === 'INPUT') {
            handleSubmit(e);
          }
        });
      })(widgets[i]);
    }
  }

  function init() {
    initTabs();
    initCollapses();
    initCheckAvailabilityWidgets();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})(window, document);
