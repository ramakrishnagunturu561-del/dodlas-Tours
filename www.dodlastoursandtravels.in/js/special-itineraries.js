/* ==========================================================================
   Dodla's Tours & Travels - Special Itineraries Interactive Renderer
   Handles Landing (11 States), State Listing (45 Tours), Search & Detail Views
   Supports both .html (Vercel) and .php routing seamlessly + EN / TE switch
   ========================================================================== */

(function () {
  'use strict';

  var DATA = window.DODLA_SPECIAL_ITINERARIES;
  if (!DATA) return;

  function esc(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function isPhpMode() {
    if (document.body && document.body.getAttribute('data-si-ext') === '.php') return true;
    var app = document.getElementById('specialItinerariesApp') || document.getElementById('specialItineraryDetailApp');
    if (app && app.getAttribute('data-si-ext') === '.php') return true;
    return /\.php$/i.test(window.location.pathname || '');
  }

  function ext() {
    return isPhpMode() ? '.php' : '.html';
  }

  function lang() {
    return (window.dodlaLang && window.dodlaLang.current) ? window.dodlaLang.current() : (localStorage.getItem('dodla_lang') || 'en');
  }

  function pick(enVal, teVal) {
    return lang() === 'te' && teVal ? teVal : enVal;
  }

  function routeHome() { return 'index' + ext(); }
  function routeEnquiry() { return 'enquiry' + ext(); }
  function routeLanding() { return 'special-itineraries' + ext(); }
  function routeState(stateId) { return 'special-itineraries' + ext() + '?state=' + encodeURIComponent(stateId); }
  function routeTour(tourId) { return 'special-itinerary-details' + ext() + '?tour=' + encodeURIComponent(tourId); }

  function waHref(tourTitle) {
    var msg = lang() === 'te'
      ? "నమస్కారం దొడ్ల టూర్స్, నాకు '" + tourTitle + "' యాత్ర గురించి పూర్తి వివరాలు మరియు ధర కావాలి."
      : "Hello Dodla's Tours, I would like itinerary, departure dates, and booking details for " + tourTitle + ".";
    return 'https://api.whatsapp.com/send?phone=' + DATA.whatsappPhone + '&text=' + encodeURIComponent(msg);
  }

  function getParam(name) {
    try {
      return new URLSearchParams(window.location.search).get(name) || '';
    } catch (e) {
      return '';
    }
  }

  function tourCountText(count) {
    if (lang() === 'te') return count + (count === 1 ? ' యాత్ర' : ' యాత్రలు');
    return count + (count === 1 ? ' Tour' : ' Tours');
  }

  var stateSearchTerm = '';
  var landingSearchTerm = '';

  function renderTourCard(tour, showStateChip) {
    var st = DATA.statesById[tour.stateId];
    var stateName = st ? pick(st.nameEn, st.nameTe) : '';
    var title = pick(tour.titleEn, tour.titleTe);
    var route = pick(tour.routeEn, tour.routeTe);
    var summary = pick(tour.summaryEn, tour.summaryTe);
    var alt = pick(tour.altEn, tour.altTe);
    var highlights = pick(tour.highlightsEn, tour.highlightsTe) || [];

    var durationBadge = '';
    if (tour.durationConfirmed) {
      var durText = lang() === 'te' && tour.durationLabelTe ? tour.durationLabelTe : tour.durationConfirmed;
      durationBadge = '<span class="si-tour-duration-chip">' + esc(durText) + '</span>';
    } else if (tour.durationConflictEn) {
      durationBadge = '<span class="si-tour-duration-chip si-chip-conflict">' +
        esc(pick(tour.durationShortBadgeEn, tour.durationShortBadgeTe)) + '</span>';
    }

    var metaRows = [];
    if (tour.priceEn) {
      metaRows.push('<strong>' + esc(pick('Advertised Price:', 'ప్రకటిత ధర:')) + '</strong> ' + esc(pick(tour.priceEn, tour.priceTe)));
    }
    if (tour.departureDatesEn) {
      metaRows.push('<strong>' + esc(pick('Travel Dates:', 'యాత్ర తేదీలు:')) + '</strong> ' + esc(pick(tour.departureDatesEn, tour.departureDatesTe)));
    }
    var metaHtml = metaRows.length
      ? '<div class="si-tour-meta-box">' + metaRows.join('<br>') + '</div>'
      : '';

    var hlHtml = highlights.slice(0, 3).map(function (item) {
      return '<li><span class="si-check-dot">&#10003;</span><span>' + esc(item) + '</span></li>';
    }).join('');

    return (
      '<article class="si-tour-card">' +
        '<div class="si-tour-media">' +
          '<img src="' + esc(tour.image) + '" alt="' + esc(alt) + '" class="si-tour-img" loading="lazy">' +
          (showStateChip ? '<span class="si-tour-state-chip">' + esc(stateName) + '</span>' : '') +
          durationBadge +
        '</div>' +
        '<div class="si-tour-body">' +
          '<div class="si-tour-route">' + esc(route) + '</div>' +
          '<h3 class="si-tour-title">' + esc(title) + '</h3>' +
          '<p class="si-tour-summary">' + esc(summary) + '</p>' +
          metaHtml +
          '<ul class="si-tour-highlights">' + hlHtml + '</ul>' +
          '<div class="si-tour-actions">' +
            '<a href="' + routeTour(tour.id) + '" class="si-btn-primary">' +
              esc(pick('View Itinerary', 'వివరాలు చూడండి')) + ' &rarr;' +
            '</a>' +
            '<a href="' + waHref(title) + '" target="_blank" rel="noopener noreferrer" class="si-btn-wa" aria-label="' + esc(pick('Enquire on WhatsApp', 'వాట్సాప్‌లో విచారించండి')) + '">' +
              esc(pick('WhatsApp', 'వాట్సాప్')) +
            '</a>' +
          '</div>' +
        '</div>' +
      '</article>'
    );
  }

  function renderLandingOrState() {
    var root = document.getElementById('specialItinerariesApp');
    if (!root) return;

    var stateParam = getParam('state').trim().toLowerCase();
    var activeState = stateParam ? DATA.statesById[stateParam] : null;

    if (stateParam && !activeState) {
      document.title = pick("Special Itineraries Across India — Dodla's Tours & Travels", "భారతదేశంలోని ప్రత్యేక యాత్రలు — దొడ్ల టూర్స్ & ట్రావెల్స్");
      root.innerHTML =
        '<section class="si-page-hero"><div class="luxury-container"><div class="si-hero-inner">' +
          '<span class="si-hero-badge">' + esc(pick('State Not Found', 'రాష్ట్రం కనుగొనబడలేదు')) + '</span>' +
          '<h1 class="si-hero-title">' + esc(pick('Explore Special Itineraries Across India', 'భారతదేశంలోని ప్రత్యేక యాత్రలు')) + '</h1>' +
          '<div class="si-breadcrumbs"><a href="' + routeHome() + '">' + esc(pick('Home', 'హోమ్')) + '</a><span>/</span><a href="' + routeLanding() + '">' + esc(pick('Special Itineraries', 'ప్రత్యేక యాత్రలు')) + '</a></div>' +
        '</div></div></section>' +
        '<section class="si-main-section"><div class="luxury-container"><div class="si-empty-box">' +
          '<h2 style="font-family:var(--font-serif);color:#0A2E20;margin-top:0;">' + esc(pick('Requested state listing was not found.', 'కోరిన రాష్ట్ర యాత్రల జాబితా కనుగొనబడలేదు.')) + '</h2>' +
          '<p style="color:#3D5247;margin-bottom:20px;">' + esc(pick('Browse all 11 states and 45 special itineraries below.', 'అన్ని 11 రాష్ట్రాలు మరియు 45 ప్రత్యేక యాత్రలను వీక్షించండి.')) + '</p>' +
          '<a href="' + routeLanding() + '" class="si-btn-primary" style="display:inline-flex;padding:12px 26px;">&larr; ' + esc(pick('View All 11 States', 'అన్ని 11 రాష్ట్రాలు చూడండి')) + '</a>' +
        '</div></div></section>';
      return;
    }

    // ==================== STATE TOUR LISTING VIEW ====================
    if (activeState) {
      var allStateTours = DATA.getToursForState(activeState.id);
      var q = stateSearchTerm.trim().toLowerCase();
      var filtered = allStateTours.filter(function (t) {
        if (!q) return true;
        return (t.titleEn + ' ' + t.titleTe + ' ' + t.routeEn + ' ' + (t.routeTe || '') + ' ' + (t.summaryEn || '') + ' ' + (t.summaryTe || '')).toLowerCase().indexOf(q) !== -1;
      });

      var stateName = pick(activeState.nameEn, activeState.nameTe);
      document.title = stateName + ' — ' + pick("Special Itineraries | Dodla's Tours & Travels", "ప్రత్యేక యాత్రలు | దొడ్ల టూర్స్ & ట్రావెల్స్");

      var statePillsHtml = DATA.states.map(function (st) {
        var isCur = st.id === activeState.id;
        return '<a href="' + routeState(st.id) + '" class="si-state-pill' + (isCur ? ' active' : '') + '">' +
          '<span>' + esc(pick(st.nameEn, st.nameTe)) + '</span>' +
          '<span class="si-state-pill-count">' + st.tourCount + '</span>' +
        '</a>';
      }).join('');

      var cardsHtml = filtered.length
        ? '<div class="si-tours-grid">' + filtered.map(function (t) { return renderTourCard(t, false); }).join('') + '</div>'
        : '<div class="si-empty-box"><p style="margin:0 0 14px;">' + esc(pick('No matching packages in this state filter.', 'ఈ శోధనకు సరిపోయే యాత్రలు లేవు.')) + '</p><button type="button" class="si-btn-outline" id="siResetStateSearch">' + esc(pick('Show All Tours', 'అన్ని యాత్రలు చూపండి')) + '</button></div>';

      root.innerHTML =
        '<section class="si-page-hero">' +
          '<div class="luxury-container"><div class="si-hero-inner">' +
            '<span class="si-hero-badge">' + esc(pick(activeState.regionTagEn, activeState.regionTagTe)) + ' &bull; ' + esc(tourCountText(activeState.tourCount)) + '</span>' +
            '<h1 class="si-hero-title">' + esc(pick(activeState.nameEn + ' — Special Itineraries', activeState.nameTe + ' — ప్రత్యేక యాత్రలు')) + '</h1>' +
            '<p class="si-hero-desc">' + esc(pick(activeState.introEn, activeState.introTe)) + '</p>' +
            '<div class="si-breadcrumbs">' +
              '<a href="' + routeHome() + '">' + esc(pick('Home', 'హోమ్')) + '</a><span>/</span>' +
              '<a href="' + routeLanding() + '">' + esc(pick('Special Itineraries', 'ప్రత్యేక యాత్రలు')) + '</a><span>/</span>' +
              '<span>' + esc(stateName) + '</span>' +
            '</div>' +
          '</div></div>' +
        '</section>' +
        '<section class="si-main-section">' +
          '<div class="luxury-container">' +
            '<div class="si-back-bar">' +
              '<a href="' + routeLanding() + '" class="si-btn-outline">&larr; ' + esc(pick('Back to All 11 States', 'అన్ని 11 రాష్ట్రాలకు వెనుకకు')) + '</a>' +
              '<span style="font-size:13.5px;font-weight:700;color:#0A2E20;">' + esc(pick('Showing ', 'చూపిస్తున్న యాత్రలు: ')) + filtered.length + ' / ' + allStateTours.length + ' ' + esc(pick('Packages in ', 'ప్యాకేజీలు — ')) + esc(stateName) + '</span>' +
            '</div>' +
            '<div class="si-state-pills" aria-label="' + esc(pick('Quick state switcher', 'రాష్ట్రాల శీఘ్ర ఎంపిక')) + '">' + statePillsHtml + '</div>' +
            '<div class="si-toolbar">' +
              '<div class="si-search-wrap">' +
                '<span class="si-search-icon">&#128269;</span>' +
                '<input type="search" id="siStateSearchInput" class="si-search-input" value="' + esc(stateSearchTerm) + '" placeholder="' + esc(pick('Filter packages inside ' + activeState.nameEn + '...', activeState.nameTe + ' యాత్రలలో వెతకండి...')) + '">' +
                (stateSearchTerm ? '<button type="button" class="si-search-clear" id="siStateSearchClear" aria-label="' + esc(pick('Clear search', 'శోధనను క్లియర్ చేయండి')) + '">&times;</button>' : '') +
              '</div>' +
              '<div class="si-toolbar-meta">' + esc(pick('Click View Itinerary for photos, route highlights & WhatsApp booking', 'ఫోటోలు & వివరాల కోసం వివరాలు చూడండి క్లిక్ చేయండి')) + '</div>' +
            '</div>' +
            cardsHtml +
          '</div>' +
        '</section>';

      var inp = document.getElementById('siStateSearchInput');
      if (inp) {
        inp.addEventListener('input', function (e) {
          stateSearchTerm = e.target.value;
          var pos = e.target.selectionStart;
          renderLandingOrState();
          var again = document.getElementById('siStateSearchInput');
          if (again) { again.focus(); if (pos != null) again.setSelectionRange(pos, pos); }
        });
      }
      var clr = document.getElementById('siStateSearchClear');
      if (clr) clr.addEventListener('click', function () { stateSearchTerm = ''; renderLandingOrState(); });
      var rst = document.getElementById('siResetStateSearch');
      if (rst) rst.addEventListener('click', function () { stateSearchTerm = ''; renderLandingOrState(); });
      return;
    }

    // ==================== 11-STATE LANDING PAGE VIEW ====================
    document.title = pick("Explore Special Itineraries Across India — Dodla's Tours & Travels", "భారతదేశంలోని ప్రత్యేక యాత్రలు — దొడ్ల టూర్స్ & ట్రావెల్స్");

    var lq = landingSearchTerm.trim().toLowerCase();
    var matchingStates = DATA.states;
    var matchingTours = [];
    if (lq) {
      matchingTours = DATA.tours.filter(function (t) {
        var st = DATA.statesById[t.stateId];
        var hay = (
          t.titleEn + ' ' + t.titleTe + ' ' +
          t.routeEn + ' ' + (t.routeTe || '') + ' ' +
          (t.summaryEn || '') + ' ' + (t.summaryTe || '') + ' ' +
          (st ? st.nameEn + ' ' + st.nameTe + ' ' + st.regionTagEn + ' ' + st.regionTagTe : '')
        ).toLowerCase();
        return hay.indexOf(lq) !== -1;
      });
      var matchedStateIds = {};
      matchingTours.forEach(function (t) { matchedStateIds[t.stateId] = true; });
      matchingStates = DATA.states.filter(function (s) {
        return matchedStateIds[s.id] ||
          (s.nameEn + ' ' + s.nameTe + ' ' + s.regionTagEn + ' ' + s.regionTagTe + ' ' + s.taglineEn + ' ' + s.taglineTe).toLowerCase().indexOf(lq) !== -1;
      });
    }

    var stateCardsHtml = matchingStates.map(function (st) {
      return (
        '<a href="' + routeState(st.id) + '" class="si-state-card" data-state-id="' + esc(st.id) + '">' +
          '<img src="' + esc(st.heroImage) + '" alt="' + esc(pick(st.heroAltEn, st.heroAltTe)) + '" class="si-state-card-img" loading="lazy">' +
          '<div class="si-state-card-overlay">' +
            '<div class="si-state-card-top">' +
              '<span class="si-state-index">' + (st.order < 10 ? '0' + st.order : st.order) + '</span>' +
              '<span class="si-tour-count-badge">' + esc(tourCountText(st.tourCount)) + '</span>' +
            '</div>' +
            '<div class="si-state-card-bottom">' +
              '<span class="si-state-tag">' + esc(pick(st.taglineEn, st.taglineTe)) + '</span>' +
              '<h2 class="si-state-name">' + esc(pick(st.nameEn, st.nameTe)) + '</h2>' +
              '<p class="si-state-desc">' + esc(pick(st.introEn, st.introTe)) + '</p>' +
              '<span class="si-state-cta">' + esc(pick('Explore ' + st.nameEn + ' Tours', st.nameTe + ' యాత్రలు చూడండి')) + ' &rarr;</span>' +
            '</div>' +
          '</div>' +
        '</a>'
      );
    }).join('');

    var searchToursSection = '';
    if (lq) {
      searchToursSection =
        '<div style="margin-top:42px;">' +
          '<h2 style="font-family:var(--font-serif);color:#0A2E20;font-size:24px;margin:0 0 18px 0;">' +
            esc(pick('Matching Special Itinerary Packages (' + matchingTours.length + ')', 'సరిపోయే ప్రత్యేక యాత్ర ప్యాకేజీలు (' + matchingTours.length + ')')) +
          '</h2>' +
          (matchingTours.length
            ? '<div class="si-tours-grid">' + matchingTours.map(function (t) { return renderTourCard(t, true); }).join('') + '</div>'
            : '<div class="si-empty-box"><p style="margin:0;">' + esc(pick('No packages matched your search.', 'మీ శోధనకు సరిపోయే యాత్రలు కనుగొనబడలేదు.')) + '</p></div>') +
        '</div>';
    }

    root.innerHTML =
      '<section class="si-page-hero">' +
        '<div class="luxury-container"><div class="si-hero-inner">' +
          '<span class="si-hero-badge">' + esc(pick('Special Itineraries • 11 States • 45 Packages', 'ప్రత్యేక యాత్రలు • 11 రాష్ట్రాలు • 45 ప్యాకేజీలు')) + '</span>' +
          '<h1 class="si-hero-title">' + esc(pick('Explore Special Itineraries Across India', 'భారతదేశంలోని ప్రత్యేక యాత్రలు')) + '</h1>' +
          '<p class="si-hero-desc">' + esc(pick(
            "Browse consecrated temple yatras, Jyotirlinga and Shakti Peetha circuits, and cultural holidays state by state under the personal stewardship of Dodla Hemanth Kumar Tours & Travels.",
            "దొడ్ల హేమంత్ కుమార్ టూర్స్ & ట్రావెల్స్ నిర్వహణలో భారతదేశంలోని 11 రాష్ట్రాలకు చెందిన 45 పవిత్ర పుణ్యక్షేత్ర మరియు సాంస్కృతిక యాత్రలను రాష్ట్రాల వారీగా సులభంగా అన్వేషించండి."
          )) + '</p>' +
          '<div class="si-kpi-strip">' +
            '<div class="si-kpi-pill"><span class="si-kpi-val">11</span><span class="si-kpi-lbl">' + esc(pick('Indian States', 'భారతీయ రాష్ట్రాలు')) + '</span></div>' +
            '<div class="si-kpi-pill"><span class="si-kpi-val">45</span><span class="si-kpi-lbl">' + esc(pick('Special Tour Circuits', 'ప్రత్యేక యాత్రా ప్యాకేజీలు')) + '</span></div>' +
            '<div class="si-kpi-pill"><span class="si-kpi-val">64+</span><span class="si-kpi-lbl">' + esc(pick('Years Trusted Heritage', 'ఏళ్ల విశ్వసనీయ సేవ')) + '</span></div>' +
          '</div>' +
          '<div class="si-breadcrumbs">' +
            '<a href="' + routeHome() + '">' + esc(pick('Home', 'హోమ్')) + '</a><span>/</span>' +
            '<span>' + esc(pick('Special Itineraries', 'ప్రత్యేక యాత్రలు')) + '</span>' +
          '</div>' +
        '</div></div>' +
      '</section>' +
      '<section class="si-main-section">' +
        '<div class="luxury-container">' +
          '<div class="si-toolbar">' +
            '<div class="si-search-wrap">' +
              '<span class="si-search-icon">&#128269;</span>' +
              '<input type="search" id="siGlobalSearchInput" class="si-search-input" value="' + esc(landingSearchTerm) + '" placeholder="' + esc(pick('Search any state or package (e.g. Rajasthan, Shirdi, Ujjain, Navagraha)...', 'రాష్ట్రం లేదా యాత్ర పేరు వెతకండి (ఉదా. రాజస్థాన్, షిర్డీ, ఉజ్జయిని)...')) + '">' +
              (landingSearchTerm ? '<button type="button" class="si-search-clear" id="siGlobalSearchClear" aria-label="' + esc(pick('Clear search', 'శోధనను క్లియర్ చేయండి')) + '">&times;</button>' : '') +
            '</div>' +
            '<div class="si-toolbar-meta">' + esc(pick('Select any state card below to view its full tour list', 'యాత్రల జాబితా చూడటానికి ఏదైనా రాష్ట్ర కార్డుపై క్లిక్ చేయండి')) + '</div>' +
          '</div>' +
          (matchingStates.length
            ? '<div class="si-states-grid">' + stateCardsHtml + '</div>'
            : '<div class="si-empty-box"><p style="margin:0;">' + esc(pick('No states match that search query.', 'సరిపోయే రాష్ట్రాలు లేవు.')) + '</p></div>') +
          searchToursSection +
        '</div>' +
      '</section>';

    var ginp = document.getElementById('siGlobalSearchInput');
    if (ginp) {
      ginp.addEventListener('input', function (e) {
        landingSearchTerm = e.target.value;
        var pos = e.target.selectionStart;
        renderLandingOrState();
        var again = document.getElementById('siGlobalSearchInput');
        if (again) { again.focus(); if (pos != null) again.setSelectionRange(pos, pos); }
      });
    }
    var gclr = document.getElementById('siGlobalSearchClear');
    if (gclr) gclr.addEventListener('click', function () { landingSearchTerm = ''; renderLandingOrState(); });
  }

  function renderTourDetail() {
    var root = document.getElementById('specialItineraryDetailApp');
    if (!root) return;

    var tourId = getParam('tour').trim().toLowerCase();
    var tour = tourId ? DATA.toursById[tourId] : null;
    if (!tour) {
      document.title = pick("Tour Itinerary Not Found — Dodla's Tours & Travels", "యాత్ర వివరాలు కనుగొనబడలేదు — దొడ్ల టూర్స్ & ట్రావెల్స్");
      root.innerHTML =
        '<section class="si-page-hero"><div class="luxury-container"><div class="si-hero-inner">' +
          '<h1 class="si-hero-title">' + esc(pick('Tour Itinerary Details', 'యాత్ర వివరాల పట్టిక')) + '</h1>' +
          '<div class="si-breadcrumbs"><a href="' + routeHome() + '">' + esc(pick('Home', 'హోమ్')) + '</a><span>/</span><a href="' + routeLanding() + '">' + esc(pick('Special Itineraries', 'ప్రత్యేక యాత్రలు')) + '</a></div>' +
        '</div></div></section>' +
        '<section class="si-main-section"><div class="luxury-container"><div class="si-empty-box">' +
          '<h2 style="font-family:var(--font-serif);color:#0A2E20;margin-top:0;">' + esc(pick('Selected package was not found.', 'కోరిన యాత్ర ప్యాకేజీ కనుగొనబడలేదు.')) + '</h2>' +
          '<a href="' + routeLanding() + '" class="si-btn-primary" style="display:inline-flex;padding:12px 26px;">&larr; ' + esc(pick('Browse All 11 States', 'అన్ని 11 రాష్ట్రాలు చూడండి')) + '</a>' +
        '</div></div></section>';
      return;
    }

    var st = DATA.statesById[tour.stateId];
    var stateName = pick(st.nameEn, st.nameTe);
    var title = pick(tour.titleEn, tour.titleTe);
    document.title = title + ' — ' + pick("Dodla's Tours & Travels", "దొడ్ల టూర్స్ & ట్రావెల్స్");

    var durationDisplay = tour.durationConfirmed
      ? (lang() === 'te' && tour.durationLabelTe ? tour.durationLabelTe : tour.durationConfirmed)
      : (tour.durationConflictEn
        ? pick('Needs Confirmation (Poster: 15D/14N vs Day 01–16)', 'నిర్ధారణ అవసరం (పోస్టర్: 15 రోజులు / 14 రాత్రులు vs 1–16వ రోజు)')
        : pick('Confirmed upon enquiry', 'విచారణపై నిర్ధారించబడుతుంది'));

    var priceDisplay = tour.priceEn
      ? pick(tour.priceEn, tour.priceTe)
      : pick('Contact for tariff', 'ధర వివరాలకు సంప్రదించండి');

    var datesDisplay = tour.departureDatesEn
      ? pick(tour.departureDatesEn, tour.departureDatesTe)
      : pick('Scheduled on enquiry / group demand', 'యాత్ర తేదీలు సంప్రదింపుపై తెలియజేయబడతాయి');

    var conflictHtml = tour.durationConflictEn
      ? '<div class="si-conflict-alert" role="note">' +
          '<p class="si-conflict-title">&#9888; ' + esc(pick('Duration Conflict Flagged for Confirmation', 'రోజుల సంఖ్య నిర్ధారణ సూచన')) + '</p>' +
          '<p class="si-conflict-text">' + esc(pick(tour.durationConflictEn, tour.durationConflictTe)) + '</p>' +
        '</div>'
      : '';

    var highlights = pick(tour.highlightsEn, tour.highlightsTe) || [];
    var highlightsHtml = highlights.map(function (h) {
      return '<li style="display:flex;gap:10px;align-items:flex-start;margin-bottom:10px;font-size:14.5px;color:#1E382B;"><span style="color:#C5A059;font-weight:800;">&#10003;</span><span>' + esc(h) + '</span></li>';
    }).join('');

    var scheduleHtml = '';
    if (tour.days && tour.days.length) {
      scheduleHtml = '<div class="itinerary-days-grid">' + tour.days.map(function (d) {
        return '<div class="itinerary-day-grid-card">' +
          '<div class="itinerary-card-body">' +
            '<span class="itinerary-day-badge-pill" style="position:static;margin-bottom:8px;display:inline-block;">' + esc(pick(d.dayEn, d.dayTe)) + '</span>' +
            '<h4 class="itinerary-card-title">' + esc(pick(d.titleEn, d.titleTe)) + '</h4>' +
            '<p class="itinerary-card-desc">' + esc(pick(d.descEn, d.descTe)) + '</p>' +
          '</div>' +
        '</div>';
      }).join('') + '</div>';
    } else {
      var statusNote = tour.itineraryStatusNoteEn
        ? pick(tour.itineraryStatusNoteEn, tour.itineraryStatusNoteTe)
        : pick('Only the confirmed package title and destination scope are published so far. Complete day-by-day timings, departure dates, and tariff sheet will be shared once confirmed by management — click below to request the latest brochure on WhatsApp.',
               'ప్రస్తుతానికి ధృవీకరించబడిన ప్యాకేజీ పేరు మరియు ముఖ్య క్షేత్ర వివరాలు మాత్రమే ప్రచురించబడ్డాయి. రోజువారీ షెడ్యూల్, తేదీలు మరియు ధర వివరాల కోసం క్రింది వాట్సాప్ బటన్ ద్వారా మమ్మల్ని సంప్రదించండి.');
      scheduleHtml = '<div class="si-schedule-notice">' +
        '<strong>' + esc(pick('Day-Wise Itinerary Status:', 'రోజువారీ ప్రణాళిక స్థితి:')) + '</strong> ' + esc(statusNote) +
      '</div>';
    }

    var galleryItems = tour.gallery || [{ src: tour.image, captionEn: tour.altEn, captionTe: tour.altTe }];
    var galleryHtml = '<div class="si-gallery-grid">' + galleryItems.map(function (g, idx) {
      var cap = pick(g.captionEn, g.captionTe);
      return '<button type="button" class="si-gallery-tile" data-gallery-idx="' + idx + '">' +
        '<img src="' + esc(g.src) + '" alt="' + esc(cap) + '" loading="lazy">' +
        '<span class="si-gallery-caption">' + esc(cap) + '</span>' +
      '</button>';
    }).join('') + '</div>';

    var siblingTours = DATA.getToursForState(tour.stateId).filter(function (t) { return t.id !== tour.id; }).slice(0, 3);
    var siblingSection = siblingTours.length
      ? '<div style="margin-top:44px;">' +
          '<h2 style="font-family:var(--font-serif);color:#0A2E20;font-size:24px;margin:0 0 18px 0;">' +
            esc(pick('More Special Itineraries in ' + st.nameEn, st.nameTe + ' లోని ఇతర ప్రత్యేక యాత్రలు')) +
          '</h2>' +
          '<div class="si-tours-grid">' + siblingTours.map(function (t) { return renderTourCard(t, false); }).join('') + '</div>' +
        '</div>'
      : '';

    root.innerHTML =
      '<section class="si-page-hero">' +
        '<div class="luxury-container"><div class="si-hero-inner">' +
          '<span class="si-hero-badge">' + esc(stateName) + ' &bull; ' + esc(pick('Special Itinerary', 'ప్రత్యేక యాత్ర')) + '</span>' +
          '<h1 class="si-hero-title">' + esc(title) + '</h1>' +
          '<p class="si-hero-desc">' + esc(pick(tour.summaryEn, tour.summaryTe)) + '</p>' +
          '<div class="si-breadcrumbs">' +
            '<a href="' + routeHome() + '">' + esc(pick('Home', 'హోమ్')) + '</a><span>/</span>' +
            '<a href="' + routeLanding() + '">' + esc(pick('Special Itineraries', 'ప్రత్యేక యాత్రలు')) + '</a><span>/</span>' +
            '<a href="' + routeState(st.id) + '">' + esc(stateName) + '</a><span>/</span>' +
            '<span>' + esc(title) + '</span>' +
          '</div>' +
        '</div></div>' +
      '</section>' +
      '<section class="si-main-section">' +
        '<div class="luxury-container">' +
          '<div class="si-back-bar">' +
            '<a href="' + routeState(st.id) + '" class="si-btn-outline">&larr; ' + esc(pick('Back to ' + st.nameEn + ' Tours', st.nameTe + ' యాత్రల జాబితాకు వెనుకకు')) + '</a>' +
            '<a href="' + routeLanding() + '" class="si-btn-outline">' + esc(pick('All 11 States', 'అన్ని 11 రాష్ట్రాలు')) + '</a>' +
          '</div>' +
          conflictHtml +
          '<div class="si-detail-facts">' +
            '<div class="si-fact-card"><span class="si-fact-lbl">' + esc(pick('State / Region', 'రాష్ట్రం / ప్రాంతం')) + '</span><span class="si-fact-val">' + esc(stateName) + '</span></div>' +
            '<div class="si-fact-card"><span class="si-fact-lbl">' + esc(pick('Duration', 'వ్యవధి')) + '</span><span class="si-fact-val">' + esc(durationDisplay) + '</span></div>' +
            '<div class="si-fact-card"><span class="si-fact-lbl">' + esc(pick('Tariff / Price', 'ప్యాకేజీ ధర')) + '</span><span class="si-fact-val">' + esc(priceDisplay) + '</span></div>' +
            '<div class="si-fact-card"><span class="si-fact-lbl">' + esc(pick('Departure Dates', 'యాత్ర తేదీలు')) + '</span><span class="si-fact-val">' + esc(datesDisplay) + '</span></div>' +
          '</div>' +
          '<div class="si-detail-layout">' +
            '<div>' +
              '<div class="si-detail-card">' +
                '<div style="border-radius:12px;overflow:hidden;margin-bottom:20px;max-height:380px;">' +
                  '<img src="' + esc(tour.image) + '" alt="' + esc(pick(tour.altEn, tour.altTe)) + '" style="width:100%;height:340px;object-fit:cover;display:block;">' +
                '</div>' +
                '<h2 class="si-detail-heading">' + esc(pick('Tour Overview & Confirmed Highlights', 'యాత్రా విశేషాలు & ప్రధాన క్షేత్రాలు')) + '</h2>' +
                '<p style="font-size:14.5px;color:#274034;line-height:1.65;margin-bottom:14px;"><strong>' + esc(pick('Circuit Route:', 'ప్రయాణ మార్గం:')) + '</strong> ' + esc(pick(tour.routeEn, tour.routeTe)) + '</p>' +
                '<ul style="list-style:none;padding:0;margin:0;">' + highlightsHtml + '</ul>' +
              '</div>' +
              '<div class="si-detail-card">' +
                '<h2 class="si-detail-heading">' + esc(pick('Day-Wise Itinerary', 'రోజువారీ ప్రయాణ ప్రణాళిక')) + '</h2>' +
                scheduleHtml +
              '</div>' +
              '<div class="si-detail-card">' +
                '<h2 class="si-detail-heading">' + esc(pick('Destination Photo Gallery', 'పవిత్ర క్షేత్ర ఫోటో గ్యాలరీ')) + '</h2>' +
                galleryHtml +
              '</div>' +
            '</div>' +
            '<aside>' +
              '<div class="si-sidebar-card">' +
                '<h3>' + esc(pick('Plan This Special Yatra', 'ఈ ప్రత్యేక యాత్రను బుక్ చేయండి')) + '</h3>' +
                '<p>' + esc(pick("Speak directly with Dodla Hemanth Kumar Tours & Travels for seat availability, confirmed departure dates, and complete yatra guidance.", "సీట్ల లభ్యత, ఖచ్చితమైన ప్రయాణ తేదీలు మరియు పూర్తి వివరాల కోసం దొడ్ల హేమంత్ కుమార్ టూర్స్ & ట్రావెల్స్‌ను నేరుగా సంప్రదించండి.")) + '</p>' +
                '<a href="' + waHref(title) + '" target="_blank" rel="noopener noreferrer" class="si-sidebar-btn-wa">' + esc(pick('WhatsApp Enquiry Now', 'వాట్సాప్‌లో విచారించండి')) + '</a>' +
                '<a href="' + routeEnquiry() + '" class="si-sidebar-btn-gold">' + esc(pick('Open Enquiry Form', 'విచారణ ఫారం తెరవండి')) + ' &rarr;</a>' +
                '<div class="si-sidebar-phones">' +
                  '<div><strong>' + esc(pick('Vijayawada Office Desk:', 'విజయవాడ ప్రధాన కార్యాలయం:')) + '</strong></div>' +
                  '<div><a href="tel:+919848124759">+91 98481 24759</a></div>' +
                  '<div><a href="tel:+919494531001">+91 94945 31001</a></div>' +
                  '<div><a href="mailto:dodlahemanth@gmail.com">dodlahemanth@gmail.com</a></div>' +
                '</div>' +
              '</div>' +
            '</aside>' +
          '</div>' +
          siblingSection +
        '</div>' +
      '</section>' +
      '<div id="siLightbox" class="si-lightbox" role="dialog" aria-modal="true" aria-label="' + esc(pick('Destination Photo Viewer', 'క్షేత్ర ఫోటో వీక్షణం')) + '">' +
        '<div class="si-lightbox-inner">' +
          '<button type="button" class="si-lightbox-close" id="siLightboxClose" aria-label="' + esc(pick('Close', 'మూసివేయండి')) + '">&times;</button>' +
          '<img id="siLightboxImg" class="si-lightbox-img" src="' + esc(tour.image) + '" alt="' + esc(pick(tour.altEn, tour.altTe)) + '">' +
          '<div id="siLightboxCap" class="si-lightbox-cap"></div>' +
        '</div>' +
      '</div>';

    var lb = document.getElementById('siLightbox');
    var lbImg = document.getElementById('siLightboxImg');
    var lbCap = document.getElementById('siLightboxCap');
    var tiles = root.querySelectorAll('.si-gallery-tile');
    tiles.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var idx = Number(btn.getAttribute('data-gallery-idx'));
        var g = galleryItems[idx];
        if (!g) return;
        lbImg.src = g.src;
        var cap = pick(g.captionEn, g.captionTe);
        lbImg.alt = cap;
        lbCap.textContent = cap;
        lb.classList.add('open');
      });
    });
    var closeBtn = document.getElementById('siLightboxClose');
    if (closeBtn) closeBtn.addEventListener('click', function () { lb.classList.remove('open'); });
    if (lb) lb.addEventListener('click', function (e) { if (e.target === lb) lb.classList.remove('open'); });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      var activeLb = document.getElementById('siLightbox');
      if (activeLb) activeLb.classList.remove('open');
    }
  });

  function renderAll() {
    renderLandingOrState();
    renderTourDetail();
  }

  window.addEventListener('dodla_lang_change', renderAll);
  window.addEventListener('popstate', renderAll);
  window.addEventListener('pageshow', renderAll);

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', renderAll);
  } else {
    renderAll();
  }
})();
