(function (window, document) {
  'use strict';

  if (window.__dodlaUpcomingInitialized) return;
  window.__dodlaUpcomingInitialized = true;

  var WA_PHONE = '919848124759';
  var FALLBACK_IMG = 'images/slideshow/slide-1.jpg';
  var AUTO_SLIDE_MS = 4500; // 4.5 seconds smooth rotation

  // Verified tour schedules & highlights from existing Dodla's Tours & Travels pages.
  // Never invents dates, discounts, or seat availability.
  var TOUR_CATALOG = [
    {
      id: 'gangasagar',
      url: 'fixeddeparturedetails26ad.html',
      titleEn: 'Ganga Sagar Yatra & Eastern India Circuit',
      titleTe: 'గంగా సాగర్ యాత్ర & తూర్పు భారత సర్క్యూట్',
      durationEn: '16 Days / 15 Nights',
      durationTe: '16 రోజులు / 15 రాత్రులు',
      image: 'adminpanel/public/news/Gangasagar-Cruise-1-870x555.jpeg',
      dates: ['2026-01-02', '2026-12-28'],
      highlights: [
        { img: 'adminpanel/public/news/Konark_temple-_EPS.avif', labelEn: 'Konark & Puri', labelTe: 'కోణార్క్ & పూరి' },
        { img: 'adminpanel/public/news/STBK-Konark-Dance-Festival2.webp', labelEn: 'Lingaraj Temple', labelTe: 'లింగరాజ ఆలయం' },
        { img: 'adminpanel/public/news/biraja-devi-temple.jpg', labelEn: 'Biraja Devi', labelTe: 'బిరాజా దేవి' },
        { img: 'adminpanel/public/news/Victoria_Memorial_(Kolkata)-_Top_side_View.jpg', labelEn: 'Kolkata & Sagar', labelTe: 'కోల్‌కతా & సాగర్' }
      ]
    },
    {
      id: 'singapore',
      url: 'fixeddeparturedetails8083.html',
      titleEn: 'Singapore, Malaysia & Luxury Cruise Tour',
      titleTe: 'సింగపూర్, మలేషియా & లగ్జరీ క్రూజ్ టూర్',
      durationEn: '7 Days / 6 Nights',
      durationTe: '7 రోజులు / 6 రాత్రులు',
      image: 'adminpanel/public/news/Untitled-1-1.jpg',
      dates: ['2026-02-09', '2026-03-10', '2026-04-14', '2026-05-12'],
      recurringMonths: [1, 2, 3],
      scheduleEn: 'January, February, March',
      scheduleTe: 'జనవరి, ఫిబ్రవరి, మార్చి',
      scheduleBadgeEn: 'Monthly Batches',
      scheduleBadgeTe: 'నెలవారీ బ్యాచ్‌లు',
      highlights: [
        { img: 'adminpanel/public/news/2022-09-26-070124493-Jewel-Changi-Airport.jpg', labelEn: 'Jewel Changi', labelTe: 'జువెల్ చాంగి' },
        { img: 'adminpanel/public/news/singapore-city-tour.jpg', labelEn: 'Singapore City', labelTe: 'సింగపూర్ సిటీ' },
        { img: 'adminpanel/public/news/fun-things-to-do-in-Sentosa-Island-Singapore.jpg', labelEn: 'Sentosa Island', labelTe: 'సెంటోసా దీవి' },
        { img: 'adminpanel/public/news/singapore-malaysia-woodlands-causeway.avif', labelEn: 'Malaysia', labelTe: 'మలేషియా' }
      ]
    },
    {
      id: 'gangtok',
      url: 'fixeddeparturedetails7da1.html',
      titleEn: 'Gangtok Pelling Darjeeling Himalayan Tour',
      titleTe: 'గ్యాంగ్‌టక్ పెల్లింగ్ డార్జిలింగ్ హిమాలయ టూర్',
      durationEn: '8 Days / 7 Nights',
      durationTe: '8 రోజులు / 7 రాత్రులు',
      image: 'adminpanel/public/news/images (4).jpeg',
      dates: ['2026-03-12', '2026-04-08', '2026-05-14', '2026-10-10'],
      recurringMonths: [2, 4, 5, 10],
      scheduleEn: 'February Month • Spring',
      scheduleTe: 'ఫిబ్రవరి నెల • వసంతం',
      scheduleBadgeEn: 'Scheduled Tour',
      scheduleBadgeTe: 'షెడ్యూల్డ్ యాత్ర',
      highlights: [
        { img: 'adminpanel/public/news/1535367278146_IMG-20180730-WA0037.jpg', labelEn: 'Gangtok', labelTe: 'గ్యాంగ్‌టక్' },
        { img: 'adminpanel/public/news/3rd-image.jpg', labelEn: 'Rumtek', labelTe: 'రుమ్‌టెక్' },
        { img: 'adminpanel/public/news/download (7).jpeg', labelEn: 'Tsomgo Lake', labelTe: 'త్సోమ్‌గో సరస్సు' },
        { img: 'adminpanel/public/news/Pelling-Sky-Walk-With-Tusk-Travel.jpg', labelEn: 'Pelling', labelTe: 'పెల్లింగ్' }
      ]
    },
    {
      id: 'kerala',
      url: 'fixeddeparturedetails82bf.html',
      titleEn: 'Kerala Divine & Leisure Tour',
      titleTe: 'కేరళ డివైన్ & లీజర్ టూర్',
      durationEn: '7 Days / 6 Nights',
      durationTe: '7 రోజులు / 6 రాత్రులు',
      image: 'adminpanel/public/news/Kerala-2.jpg',
      dates: ['2026-02-01', '2026-02-15', '2026-03-01', '2026-03-15'],
      recurringMonths: [2, 8, 9, 10],
      scheduleEn: 'Feb, Aug, Sep, Oct',
      scheduleTe: 'ఫిబ్ర, ఆగ, సెప్టె, అక్టో',
      scheduleBadgeEn: 'Weekly Batches',
      scheduleBadgeTe: 'వారాంతపు యాత్ర',
      highlights: [
        { img: 'adminpanel/public/news/kerala-kochi-season.jpg', labelEn: 'Cochin', labelTe: 'కొచ్చిన్' },
        { img: 'adminpanel/public/news/104300123_20210820180535.jpg', labelEn: 'Munnar Hills', labelTe: 'మున్నార్' },
        { img: 'adminpanel/public/news/Munnar-Sightseen.jpg', labelEn: 'Thekkady', labelTe: 'తేక్కాడి' },
        { img: 'adminpanel/public/news/Houseboat_Allepey.jpg', labelEn: 'Alleppey', labelTe: 'అలెప్పీ' }
      ]
    },
    {
      id: 'odisha-andhra',
      url: 'fixeddeparturedetails3738.html',
      titleEn: 'Odisha Andhra Heritage Tour Ex-Bhubaneswar',
      titleTe: 'ఒడిశా ఆంధ్ర వారసత్వ యాత్ర (భువనేశ్వర్ నుండి)',
      durationEn: '11 Days / 10 Nights',
      durationTe: '11 రోజులు / 10 రాత్రులు',
      image: 'adminpanel/public/news/andhra-pradesh-1.jpg',
      dates: ['2026-01-18', '2026-02-20', '2026-03-18', '2026-04-15'],
      recurringMonths: [3, 9, 10],
      scheduleEn: 'March, September, October',
      scheduleTe: 'మార్చి, సెప్టెంబర్, అక్టోబర్',
      scheduleBadgeEn: 'Monthly Batches',
      scheduleBadgeTe: 'నెలవారీ బ్యాచ్‌లు',
      highlights: [
        { img: 'adminpanel/public/news/1618820610_image6.jpg', labelEn: 'Bhubaneswar', labelTe: 'భువనేశ్వర్' },
        { img: 'adminpanel/public/news/gallery_bb53c4a.jpg', labelEn: 'Konark', labelTe: 'కోణార్క్' },
        { img: 'adminpanel/public/news/Jagannath.webp', labelEn: 'Puri Jagannath', labelTe: 'పూరి జగన్నాథ్' },
        { img: 'adminpanel/public/news/Maa-Tara-Tarini-Temple-1.webp', labelEn: 'Tara Tarini', labelTe: 'తారా తారిణి' }
      ]
    },
    {
      id: 'amarnath',
      url: 'fixeddeparturedetailscf94.html',
      titleEn: 'Sacred Amarnath Yatra with Vaishno Devi',
      titleTe: 'పవిత్ర అమర్‌నాథ్ & వైష్ణో దేవి యాత్ర',
      durationEn: '16 Days / 15 Nights',
      durationTe: '16 రోజులు / 15 రాత్రులు',
      image: 'adminpanel/public/news/AARANATH.jpeg',
      dates: ['2026-06-27', '2026-07-12'],
      recurringMonths: [6, 7],
      scheduleEn: 'June End / July Start',
      scheduleTe: 'జూన్ చివర / జూలై ప్రారంభం',
      scheduleBadgeEn: 'Upcoming Season',
      scheduleBadgeTe: 'వచ్చే సీజన్ యాత్ర',
      highlights: [
        { img: 'adminpanel/public/news/20vij6_1529.jpg', labelEn: 'Srinagar', labelTe: 'శ్రీనగర్' },
        { img: 'adminpanel/public/news/Vaishno-Devi-Mandir-Darshan-Image.jpg', labelEn: 'Vaishno Devi', labelTe: 'వైష్ణో దేవి' },
        { img: 'adminpanel/public/news/Harmandir-Sahib-Teja-Singh-Samudri-Hall-Clock.webp', labelEn: 'Amritsar', labelTe: 'అమృత్‌సర్' },
        { img: 'adminpanel/public/news/India-War-Memorial-arch-New-Delhi-Sir.webp', labelEn: 'New Delhi', labelTe: 'న్యూఢిల్లీ' }
      ]
    },
    {
      id: 'divyadesam',
      url: 'fixeddeparturedetailsbb47.html',
      titleEn: '108 Vaishnava Divya Desala Yatra',
      titleTe: '108 వైష్ణవ దివ్య దేశాల యాత్ర',
      durationEn: '17 Days / 16 Nights',
      durationTe: '17 రోజులు / 16 రాత్రులు',
      image: 'adminpanel/public/news/SWAMY.jpeg',
      dates: ['2026-02-06', '2026-03-14', '2026-08-03', '2026-11-15'],
      highlights: [
        { img: 'adminpanel/public/news/thyagaraja-temple-tiruvottiyur-fbad1d04-88f4-492a-ac3b-ad565aa4e5f-resize-750.jpeg', labelEn: 'Thondainadu', labelTe: 'తొండైనాడు' },
        { img: 'adminpanel/public/news/heritage-1654930257_3bd4e2db17e0cee92f15.webp', labelEn: 'Nadunadu', labelTe: 'నడునాడు' },
        { img: 'adminpanel/public/news/Madurai-Temple.jpg', labelEn: 'Madurai', labelTe: 'మధురై' },
        { img: 'adminpanel/public/news/113.jpg', labelEn: 'Malainadu', labelTe: 'మలైనాడు' }
      ]
    },
    {
      id: 'patalbhuvaneshwar',
      url: 'fixeddeparturedetails05aa.html',
      titleEn: 'Patala Bhubaneswar Cave Temple & Kumaon Tour',
      titleTe: 'పాతాళ భువనేశ్వర్ గుహాలయం & కుమావోన్ యాత్ర',
      durationEn: '9 Days / 8 Nights',
      durationTe: '9 రోజులు / 8 రాత్రులు',
      image: 'adminpanel/public/news/PB.jpeg',
      dates: ['2026-03-15', '2026-04-10', '2026-05-15'],
      highlights: [
        { img: 'adminpanel/public/news/aim_bn_1316410434.jpg', labelEn: 'Ranikhet', labelTe: 'రాణీఖేట్' },
        { img: 'adminpanel/public/news/jhula-devi-temple.jpg', labelEn: 'Kausani', labelTe: 'కౌసాని' },
        { img: 'adminpanel/public/news/rudradhari-falls-255150.jpg', labelEn: 'Almora', labelTe: 'అల్మోరా' },
        { img: 'adminpanel/public/news/Patal-Bhuvaneshwar-Cave-Temple.webp', labelEn: 'Patal Cave', labelTe: 'పాతాళ గుహ' }
      ]
    },
    {
      id: 'chardham',
      url: 'chardham.html',
      titleEn: 'Uttarakhand Char Dham Yatra',
      titleTe: 'ఉత్తరాఖండ్ చార్‌ధామ్ యాత్ర',
      durationEn: '16 Days',
      durationTe: '16 రోజులు',
      image: 'adminpanel/public/news/C.avif',
      dates: ['2026-05-21', '2026-06-24', '2026-09-21'],
      highlights: [
        { img: 'images/slideshow/slide-2.jpg', labelEn: 'Kedarnath', labelTe: 'కేదార్‌నాథ్' },
        { img: 'images/slideshow/slide-3.jpg', labelEn: 'Badrinath', labelTe: 'బద్రీనాథ్' },
        { img: 'adminpanel/public/news/C.avif', labelEn: 'Gangotri', labelTe: 'గంగోత్రి' },
        { img: 'adminpanel/public/news/PB.jpeg', labelEn: 'Yamunotri', labelTe: 'యమునోత్రి' }
      ]
    },
    {
      id: 'srilanka',
      url: 'fixeddeparturedetailse6d1.html',
      titleEn: 'Sri Lanka Ramayana Trail & Shankari Devi Yatra',
      titleTe: 'శ్రీలంక రామాయణ ట్రైల్ & శంకరి దేవి యాత్ర',
      durationEn: '14 Days / 13 Nights',
      durationTe: '14 రోజులు / 13 రాత్రులు',
      image: 'adminpanel/public/news/Colombo-Sri-Lanka (2).webp',
      dates: ['2026-01-25', '2026-03-08', '2026-05-10'],
      highlights: [
        { img: 'adminpanel/public/news/Sri-Kamakshi-Amman-Temple-Kanchipuram.jpg', labelEn: 'Kanchipuram', labelTe: 'కాంచీపురం' },
        { img: 'adminpanel/public/news/manvari.jpg', labelEn: 'Munneswaram', labelTe: 'మున్నేశ్వరం' },
        { img: 'adminpanel/public/news/budh.jpg', labelEn: 'Dambulla', labelTe: 'డంబుల్లా' },
        { img: 'adminpanel/public/news/thiru.jpg', labelEn: 'Kandy', labelTe: 'కాండీ' }
      ]
    },
    {
      id: 'dubai',
      url: 'fixeddeparturedetails3a49.html',
      titleEn: 'Dubai International Spectacular Tour',
      titleTe: 'దుబాయ్ ఇంటర్నేషనల్ స్పెషల్ టూర్',
      durationEn: '6 Days / 5 Nights',
      durationTe: '6 రోజులు / 5 రాత్రులు',
      image: 'adminpanel/public/news/3597.jpg',
      dates: ['2026-01-22', '2026-02-18', '2026-03-20'],
      highlights: [
        { img: 'adminpanel/public/news/header-image-bg.webp', labelEn: 'Dubai Marina', labelTe: 'దుబాయ్ మెరీనా' },
        { img: 'adminpanel/public/news/dubai-desert-safari-with-bbq-dinner.jpg', labelEn: 'Desert Safari', labelTe: 'డెజర్ట్ సఫారీ' },
        { img: 'adminpanel/public/news/1636626021_burjframe.jpg', labelEn: 'Burj Khalifa', labelTe: 'బుర్జ్ ఖలీఫా' },
        { img: 'adminpanel/public/news/The-Grand-Palace-28-1.webp', labelEn: 'Abu Dhabi', labelTe: 'అబుదాబి' }
      ]
    },
    {
      id: 'muktinath',
      url: 'fixeddeparturedetails81aa.html',
      titleEn: 'Muktinath Flight Package & Nepal Yatra',
      titleTe: 'ముక్తినాథ్ ఫ్లైట్ ప్యాకేజీ & నేపాల్ యాత్ర',
      durationEn: '8 Days / 7 Nights',
      durationTe: '8 రోజులు / 7 రాత్రులు',
      image: 'adminpanel/public/news/pashupatinath-muktinath.jpg',
      dates: ['2026-02-01', '2026-02-15', '2026-03-01', '2026-03-15'],
      highlights: [
        { img: 'adminpanel/public/news/shutterstock_1461171485.jpg', labelEn: 'Lumbini', labelTe: 'లుంబిని' },
        { img: 'adminpanel/public/news/jomsom-airport.jpg', labelEn: 'Muktinath', labelTe: 'ముక్తినాథ్' },
        { img: 'adminpanel/public/news/Barahi-Temple-Pokhara-1.jpg', labelEn: 'Pokhara', labelTe: 'పోఖారా' },
        { img: 'adminpanel/public/news/manakamana-temple-with-cable-car.jpg', labelEn: 'Manakamana', labelTe: 'మనకామన' }
      ]
    },
    {
      id: 'karnataka',
      url: 'south.html',
      titleEn: 'Karnataka Sacred Heritage Tour',
      titleTe: 'కర్ణాటక పవిత్ర వారసత్వ యాత్ర',
      durationEn: '11 Days',
      durationTe: '11 రోజులు',
      image: 'adminpanel/public/news/Hampi.jpg',
      dates: ['2026-02-22', '2026-04-12', '2026-08-08'],
      highlights: [
        { img: 'adminpanel/public/news/Hampi.jpg', labelEn: 'Hampi', labelTe: 'హంపి' },
        { img: 'images/luxury/card_tirumala.jpg', labelEn: 'Udupi & Murdeshwar', labelTe: 'ఉడుపి' },
        { img: 'images/luxury/card_srisailam.jpg', labelEn: 'Sringeri', labelTe: 'శృంగేరి' },
        { img: 'images/slideshow/slide-1.jpg', labelEn: 'Mysuru', labelTe: 'మైసూరు' }
      ]
    },
    {
      id: 'nepal-14',
      url: 'nepalmukthinath.html',
      titleEn: 'Nepal Mukthinath & Kashi Yatra',
      titleTe: 'నేపాల్ ముక్తినాథ్ & కాశీ యాత్ర',
      durationEn: '14 Days',
      durationTe: '14 రోజులు',
      image: 'adminpanel/public/news/muktinath_temple_in_nepal.jpg',
      dates: ['2026-02-02', '2026-03-21', '2026-07-24', '2026-09-07'],
      highlights: [
        { img: 'adminpanel/public/news/muktinath_temple_in_nepal.jpg', labelEn: 'Muktinath', labelTe: 'ముక్తినాథ్' },
        { img: 'adminpanel/public/news/pashupatinath-muktinath.jpg', labelEn: 'Kathmandu', labelTe: 'ఖాట్మండు' },
        { img: 'adminpanel/public/news/shutterstock_1461171485.jpg', labelEn: 'Lumbini', labelTe: 'లుంబిని' },
        { img: 'adminpanel/public/news/Barahi-Temple-Pokhara-1.jpg', labelEn: 'Pokhara', labelTe: 'పోఖారా' }
      ]
    }
  ];

  var MONTHS_EN = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  var MONTHS_TE = ['జనవరి', 'ఫిబ్రవరి', 'మార్చి', 'ఏప్రిల్', 'మే', 'జూన్', 'జూలై', 'ఆగస్టు', 'సెప్టెంబర్', 'అక్టోబర్', 'నవంబర్', 'డిసెంబర్'];

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function getActiveLang() {
    if (window.dodlaLang && typeof window.dodlaLang.getCurrentLang === 'function') {
      return window.dodlaLang.getCurrentLang() === 'te' ? 'te' : 'en';
    }
    try {
      return localStorage.getItem('dodla_lang') === 'te' ? 'te' : 'en';
    } catch (e) {
      return 'en';
    }
  }

  function formatDisplayDate(dateObj, lang) {
    var dd = dateObj.getDate();
    var ddStr = dd < 10 ? '0' + dd : String(dd);
    var mIdx = dateObj.getMonth();
    var yyyy = dateObj.getFullYear();
    if (lang === 'te') {
      return ddStr + ' ' + MONTHS_TE[mIdx] + ' ' + yyyy;
    }
    return ddStr + ' ' + MONTHS_EN[mIdx] + ' ' + yyyy;
  }

  function formatCountdownBadge(item, lang) {
    if (item.isRecurring) {
      return lang === 'te' ? item.tour.scheduleBadgeTe : item.tour.scheduleBadgeEn;
    }
    var daysRemaining = item.daysRemaining;
    if (lang === 'te') {
      if (daysRemaining === 0) return 'నేడే ప్రారంభం!';
      if (daysRemaining === 1) return 'రేపే ప్రారంభం!';
      return daysRemaining + ' రోజుల్లో ప్రారంభం';
    }
    if (daysRemaining === 0) return 'Starting Today!';
    if (daysRemaining === 1) return 'Starting Tomorrow!';
    return 'Starting in ' + daysRemaining + ' Days';
  }

  function formatCompactCountdown(item, lang) {
    if (item.isRecurring) {
      return lang === 'te' ? item.tour.scheduleBadgeTe : item.tour.scheduleBadgeEn;
    }
    var daysRemaining = item.daysRemaining;
    if (lang === 'te') {
      if (daysRemaining === 0) return 'నేడే!';
      if (daysRemaining === 1) return 'రేపే!';
      return daysRemaining + ' రోజుల్లో';
    }
    if (daysRemaining === 0) return 'Today!';
    if (daysRemaining === 1) return 'In 1 Day';
    return 'In ' + daysRemaining + ' Days';
  }

  function parseIsoLocalMidnight(iso) {
    var p = iso.split('-');
    return new Date(parseInt(p[0], 10), parseInt(p[1], 10) - 1, parseInt(p[2], 10));
  }

  function getNextMonthOffset(monthsList, currentMonth1Based) {
    var best = 99;
    for (var i = 0; i < monthsList.length; i++) {
      var diff = (monthsList[i] - currentMonth1Based + 12) % 12;
      if (diff === 0) diff = 12; // next upcoming cycle month
      if (diff < best) best = diff;
    }
    return best;
  }

  function computeUpcomingTours(referenceDate, options) {
    var includeRecurring = !(options && options.exactOnly === true);
    var base = referenceDate ? new Date(referenceDate.getTime()) : new Date();
    var todayMid = new Date(base.getFullYear(), base.getMonth(), base.getDate());
    var curMonth = todayMid.getMonth() + 1;
    var exactResults = [];
    var recurringResults = [];

    for (var i = 0; i < TOUR_CATALOG.length; i++) {
      var tour = TOUR_CATALOG[i];
      var future = [];
      for (var j = 0; j < tour.dates.length; j++) {
        var depMid = parseIsoLocalMidnight(tour.dates[j]);
        var diffDays = Math.round((depMid.getTime() - todayMid.getTime()) / 86400000);
        if (diffDays >= 0) {
          future.push({ iso: tour.dates[j], dateObj: depMid, daysRemaining: diffDays });
        }
      }
      if (future.length > 0) {
        future.sort(function (a, b) {
          return a.dateObj.getTime() - b.dateObj.getTime();
        });
        exactResults.push({
          tour: tour,
          isRecurring: false,
          nextIso: future[0].iso,
          nextDateObj: future[0].dateObj,
          daysRemaining: future[0].daysRemaining
        });
      } else if (includeRecurring && tour.recurringMonths && tour.recurringMonths.length) {
        recurringResults.push({
          tour: tour,
          isRecurring: true,
          nextIso: null,
          nextDateObj: null,
          daysRemaining: null,
          monthOffset: getNextMonthOffset(tour.recurringMonths, curMonth)
        });
      }
    }

    exactResults.sort(function (a, b) {
      return a.daysRemaining - b.daysRemaining;
    });
    recurringResults.sort(function (a, b) {
      return a.monthOffset - b.monthOffset;
    });

    return exactResults.concat(recurringResults);
  }

  function formatTickerCountdown(item, lang) {
    if (item.isRecurring) {
      return lang === 'te' ? item.tour.scheduleBadgeTe : item.tour.scheduleBadgeEn;
    }
    var daysRemaining = item.daysRemaining;
    if (lang === 'te') {
      if (daysRemaining === 0) return 'నేడే బయలుదేరుతుంది';
      if (daysRemaining === 1) return 'రేపే బయలుదేరుతుంది';
      return daysRemaining + ' రోజుల్లో బయలుదేరుతుంది';
    }
    if (daysRemaining === 0) return 'Departing Today';
    if (daysRemaining === 1) return 'Departing Tomorrow';
    return 'Departing in ' + daysRemaining + ' Days';
  }

  function isHomepage() {
    var path = (window.location.pathname || '').toLowerCase();
    if (!path || path.charAt(path.length - 1) === '/') return true;
    var file = path.split('/').pop();
    return file === '' || file === 'index.php' || file === 'index.html' || file === 'index' || file === 'index.htm';
  }

  function clearLegacyDismissedFlags() {
    try { sessionStorage.removeItem('dodla_upcoming_popup_dismissed'); } catch (e) {}
    try { localStorage.removeItem('dodla_upcoming_popup_dismissed'); } catch (e) {}
  }

  function buildWhatsAppHref(item, lang) {
    var title = lang === 'te' ? item.tour.titleTe : item.tour.titleEn;
    var whenStr = item.isRecurring
      ? (lang === 'te' ? item.tour.scheduleTe : item.tour.scheduleEn)
      : formatDisplayDate(item.nextDateObj, lang);
    var msg = lang === 'te'
      ? "నమస్తే డోడ్లాస్ టూర్స్ & ట్రావెల్స్, " + title + " (" + whenStr + " యాత్ర) వివరాలు తెలియజేయగలరు."
      : "Namaste Dodla's Tours & Travels, I would like to enquire about " + title + " (" + whenStr + ").";
    return 'https://api.whatsapp.com/send?phone=' + WA_PHONE + '&text=' + encodeURIComponent(msg);
  }

  window.dodlaUpcomingSystem = {
    computeUpcomingTours: computeUpcomingTours,
    TOUR_CATALOG: TOUR_CATALOG
  };

  function mountUpcomingAds() {
    if (
      document.getElementById('dodlaUpcomingTicker') ||
      document.getElementById('dodlaUpcomingModal') ||
      document.getElementById('dodlaUpcomingCard')
    ) {
      return;
    }

    var upcoming = computeUpcomingTours(new Date());
    if (!upcoming.length) {
      return;
    }

    var state = {
      upcoming: upcoming,
      modalIndex: 0,
      cardIndex: 0,
      isModalOpen: false,
      isCardVisible: false,
      modalTimer: null,
      cardTimer: null,
      closeAnimTimer: null
    };

    var tickerBar = document.createElement('div');
    tickerBar.id = 'dodlaUpcomingTicker';
    tickerBar.className = 'dodla-ut-ticker';
    tickerBar.setAttribute('role', 'region');
    tickerBar.setAttribute('aria-label', 'Upcoming Tours Announcement');

    var topbarEl = document.querySelector('.luxury-topbar');
    var headerEl = document.querySelector('header.luxury-navbar-wrap, header');
    var mountAnchor = topbarEl || headerEl;
    if (mountAnchor && mountAnchor.parentNode) {
      mountAnchor.parentNode.insertBefore(tickerBar, mountAnchor);
    } else if (document.body.firstChild) {
      document.body.insertBefore(tickerBar, document.body.firstChild);
    } else {
      document.body.appendChild(tickerBar);
    }

    var modal = document.createElement('div');
    modal.id = 'dodlaUpcomingModal';
    modal.className = 'dodla-ut-modal dodla-ut-hidden';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-labelledby', 'dodlaUtModalHeading');

    var floatCard = document.createElement('div');
    floatCard.id = 'dodlaUpcomingCard';
    floatCard.className = 'dodla-ut-float-card dodla-ut-hidden';
    floatCard.setAttribute('role', 'region');
    floatCard.setAttribute('aria-label', 'Upcoming Tours Promotion');
    floatCard.tabIndex = 0;

    document.body.appendChild(modal);
    document.body.appendChild(floatCard);

    function renderAll() {
      var lang = getActiveLang();
      var isTe = lang === 'te';
      var headingText = isTe ? 'రాబోయే యాత్రలు' : 'Upcoming Tours';
      var subText = isTe
        ? "డోడ్లాస్ టూర్స్ & ట్రావెల్స్‌తో మీ తదుపరి దివ్య యాత్రను ప్లాన్ చేయండి"
        : "Plan Your Next Divine Journey with Dodla's Tours & Travels";
      var depLabel = isTe ? 'బయలుదేరు తేదీ:' : 'Departure:';
      var schedLabel = isTe ? 'షెడ్యూల్:' : 'Schedule:';
      var bookLabel = isTe ? 'టూర్ చూడండి' : 'VIEW TOUR';
      var waLabel = isTe ? 'వాట్సాప్ విచారణ' : 'WhatsApp Enquiry';
      var closeLabel = isTe ? 'మూసివేయండి' : 'Close upcoming tours popup';
      var cardOpenLabel = isTe ? 'రాబోయే యాత్రల పూర్తి వివరాలను తెరవండి' : 'Open upcoming tours popup';
      var prevLabel = isTe ? 'మునుపటి యాత్ర' : 'Previous tour';
      var nextLabel = isTe ? 'తదుపరి యాత్ర' : 'Next tour';
      var viewToursLabel = isTe ? 'యాత్రలు చూడండి' : 'View Tours';
      var total = state.upcoming.length;
      var singleTour = total <= 1;

      var slidesHtml = '';
      var dotsHtml = '';
      var cardSlidesHtml = '';
      var cardDotsHtml = '';
      var tickerItemsHtml = '';

      for (var i = 0; i < total; i++) {
        var item = state.upcoming[i];
        var t = item.tour;
        var tTitle = isTe ? t.titleTe : t.titleEn;
        var tDuration = isTe ? t.durationTe : t.durationEn;
        var tDate = item.isRecurring ? (isTe ? t.scheduleTe : t.scheduleEn) : formatDisplayDate(item.nextDateObj, lang);
        var metaPrefix = item.isRecurring ? schedLabel : depLabel;
        var countdown = formatCountdownBadge(item, lang);
        var compactCountdown = formatCompactCountdown(item, lang);
        var tickerCountdown = formatTickerCountdown(item, lang);
        var waHref = buildWhatsAppHref(item, lang);
        var recurringCls = item.isRecurring ? ' recurring' : '';

        tickerItemsHtml +=
          '<span class="dodla-ut-ticker-item">' +
            '<strong class="dodla-ut-ticker-name">' + escapeHtml(tTitle) + '</strong>' +
            '<span class="dodla-ut-ticker-dash">&ndash;</span>' +
            '<span class="dodla-ut-ticker-date">' + escapeHtml(tDate) + '</span>' +
            '<span class="dodla-ut-ticker-sep">|</span>' +
            '<span class="dodla-ut-ticker-countdown">' + escapeHtml(tickerCountdown) + '</span>' +
            '<span class="dodla-ut-ticker-sep">|</span>' +
            '<a href="' + escapeHtml(t.url) + '" class="dodla-ut-ticker-cta">' + escapeHtml(viewToursLabel) + ' &rarr;</a>' +
          '</span>' +
          '<span class="dodla-ut-ticker-star" aria-hidden="true">&#10022;</span>';

        var thumbsHtml = '';
        for (var k = 0; k < t.highlights.length; k++) {
          var h = t.highlights[k];
          var lbl = isTe ? h.labelTe : h.labelEn;
          thumbsHtml +=
            '<div class="dodla-ut-thumb">' +
              '<img src="' + escapeHtml(h.img) + '" alt="' + escapeHtml(lbl) + '" loading="lazy" onerror="this.src=\'' + FALLBACK_IMG + '\'">' +
              '<span>' + escapeHtml(lbl) + '</span>' +
            '</div>';
        }

        slidesHtml +=
          '<div class="dodla-ut-slide" data-slide-idx="' + i + '">' +
            '<div class="dodla-ut-photo-wrap">' +
              '<img class="dodla-ut-photo" src="' + escapeHtml(t.image) + '" alt="' + escapeHtml(tTitle) + '" onerror="this.src=\'' + FALLBACK_IMG + '\'">' +
            '</div>' +
            '<div class="dodla-ut-info">' +
              '<div class="dodla-ut-countdown' + recurringCls + '">' +
                '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 1.5"/><path d="M5 3L2 6"/><path d="M22 6l-3-3"/></svg>' +
                '<span>' + escapeHtml(countdown) + '</span>' +
              '</div>' +
              '<h3 class="dodla-ut-tour-title">' + escapeHtml(tTitle) + '</h3>' +
              '<div class="dodla-ut-meta">' +
                '<span class="dodla-ut-meta-item">' +
                  '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#C5A059" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>' +
                  '<span>' + escapeHtml(metaPrefix) + ' <strong>' + escapeHtml(tDate) + '</strong></span>' +
                '</span>' +
                '<span class="dodla-ut-meta-sep">|</span>' +
                '<span class="dodla-ut-meta-item">' +
                  '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#C5A059" stroke-width="2"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>' +
                  '<span>' + escapeHtml(tDuration) + '</span>' +
                '</span>' +
              '</div>' +
              '<div class="dodla-ut-thumbs">' + thumbsHtml + '</div>' +
              '<div class="dodla-ut-actions">' +
                '<a href="' + escapeHtml(t.url) + '" class="dodla-ut-btn-book">' +
                  '<span>' + escapeHtml(bookLabel) + '</span>' +
                  '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M12 5l7 7-7 7"/></svg>' +
                '</a>' +
                '<a href="' + escapeHtml(waHref) + '" target="_blank" rel="noopener noreferrer" class="dodla-ut-btn-wa">' +
                  '<svg width="16" height="16" viewBox="0 0 24 24" fill="#25D366"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m4.52 13.51c-.25-.13-1.47-.72-1.7-.81-.23-.08-.39-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.13-1.06-.39-2.03-1.25-.75-.67-1.26-1.5-1.41-1.75-.14-.25-.02-.39.11-.51.11-.11.25-.29.37-.44.13-.14.17-.25.25-.42.08-.17.04-.31-.02-.44-.06-.13-.56-1.34-.76-1.84-.2-.48-.41-.42-.56-.43h-.48c-.17 0-.44.06-.67.31-.23.25-.88.86-.88 2.1 0 1.24.9 2.44 1.03 2.61.13.17 1.78 2.72 4.31 3.81.6.26 1.07.42 1.44.54.61.19 1.16.17 1.6.1 1.16-.17 1.47-.72 1.7-.81.23-.08.39-.12.56.13z"/></svg>' +
                  '<span>' + escapeHtml(waLabel) + '</span>' +
                '</a>' +
              '</div>' +
            '</div>' +
          '</div>';

        dotsHtml +=
          '<button type="button" class="dodla-ut-dot' + (i === state.modalIndex ? ' active' : '') + '" data-dot-idx="' + i + '" aria-label="Tour ' + (i + 1) + '"></button>';

        cardSlidesHtml +=
          '<div class="dodla-ut-float-slide" data-card-slide-idx="' + i + '">' +
            '<div class="dodla-ut-float-img-wrap">' +
              '<img class="dodla-ut-float-img" src="' + escapeHtml(t.image) + '" alt="' + escapeHtml(tTitle) + '" onerror="this.src=\'' + FALLBACK_IMG + '\'">' +
              '<span class="dodla-ut-float-badge' + recurringCls + '">' +
                '<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2 1"/></svg>' +
                '<span>' + escapeHtml(compactCountdown) + '</span>' +
              '</span>' +
            '</div>' +
            '<div class="dodla-ut-float-body">' +
              '<span class="dodla-ut-float-mobile-badge' + recurringCls + '">' + escapeHtml(compactCountdown) + '</span>' +
              '<h4 class="dodla-ut-float-title">' + escapeHtml(tTitle) + '</h4>' +
              '<div class="dodla-ut-float-date">' +
                '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#C5A059" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>' +
                '<span>' + escapeHtml(tDate) + '</span>' +
              '</div>' +
              '<button type="button" class="dodla-ut-float-btn" id="dodlaUtCardViewBtn">' +
                '<span>' + escapeHtml(viewToursLabel) + '</span>' +
                '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M5 12h14M12 5l7 7-7 7"/></svg>' +
              '</button>' +
            '</div>' +
          '</div>';

        cardDotsHtml +=
          '<button type="button" class="dodla-ut-float-dot' + (i === state.cardIndex ? ' active' : '') + '" data-card-dot-idx="' + i + '" aria-label="Highlight ' + (i + 1) + '"></button>';
      }

      modal.innerHTML =
        '<div class="dodla-ut-dialog">' +
          '<button type="button" class="dodla-ut-close" id="dodlaUtCloseBtn" aria-label="' + escapeHtml(closeLabel) + '">' +
            '<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>' +
          '</button>' +
          '<div class="dodla-ut-header">' +
            '<div class="dodla-ut-title-row">' +
              '<span class="dodla-ut-ornament"></span>' +
              '<h2 class="dodla-ut-heading" id="dodlaUtModalHeading">' +
                '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#C5A059" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>' +
                '<span>' + escapeHtml(headingText) + '</span>' +
              '</h2>' +
              '<span class="dodla-ut-ornament right"></span>' +
            '</div>' +
            '<p class="dodla-ut-subtitle">' + escapeHtml(subText) + '</p>' +
          '</div>' +
          '<div class="dodla-ut-carousel-wrap" id="dodlaUtCarousel">' +
            '<button type="button" class="dodla-ut-arrow prev" id="dodlaUtPrevBtn" aria-label="' + escapeHtml(prevLabel) + '"' + (singleTour ? ' disabled aria-disabled="true"' : '') + '>' +
              '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 18l-6-6 6-6"/></svg>' +
            '</button>' +
            '<div class="dodla-ut-viewport">' +
              '<div class="dodla-ut-track" id="dodlaUtTrack" style="transform: translateX(-' + (state.modalIndex * 100) + '%);">' +
                slidesHtml +
              '</div>' +
            '</div>' +
            '<button type="button" class="dodla-ut-arrow next" id="dodlaUtNextBtn" aria-label="' + escapeHtml(nextLabel) + '"' + (singleTour ? ' disabled aria-disabled="true"' : '') + '>' +
              '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 18l6-6-6-6"/></svg>' +
            '</button>' +
          '</div>' +
          '<div class="dodla-ut-dots" id="dodlaUtDots">' + dotsHtml + '</div>' +
        '</div>';

      floatCard.innerHTML =
        '<div class="dodla-ut-float-top">' +
          '<div class="dodla-ut-float-kicker">' +
            '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#F4D06F" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>' +
            '<span>' + escapeHtml(headingText) + '</span>' +
          '</div>' +
          '<button type="button" class="dodla-ut-float-expand" id="dodlaUtCardOpenBtn" aria-label="' + escapeHtml(cardOpenLabel) + '">' +
            '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg>' +
          '</button>' +
        '</div>' +
        '<div class="dodla-ut-float-media-wrap">' +
          '<span class="dodla-ut-float-counter" id="dodlaUtCardCounter">' + (state.cardIndex + 1) + ' / ' + total + '</span>' +
          '<button type="button" class="dodla-ut-float-arrow prev" id="dodlaUtCardPrevBtn" aria-label="' + escapeHtml(prevLabel) + '"' + (singleTour ? ' disabled aria-disabled="true"' : '') + '>' +
            '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M15 18l-6-6 6-6"/></svg>' +
          '</button>' +
          '<button type="button" class="dodla-ut-float-arrow next" id="dodlaUtCardNextBtn" aria-label="' + escapeHtml(nextLabel) + '"' + (singleTour ? ' disabled aria-disabled="true"' : '') + '>' +
            '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M9 18l6-6-6-6"/></svg>' +
          '</button>' +
          '<div class="dodla-ut-float-viewport">' +
            '<div class="dodla-ut-float-track" id="dodlaUtCardTrack" style="transform: translateX(-' + (state.cardIndex * 100) + '%);">' +
              cardSlidesHtml +
            '</div>' +
          '</div>' +
        '</div>' +
        '<div class="dodla-ut-float-footer">' +
          '<div class="dodla-ut-float-dots" id="dodlaUtCardDots">' + cardDotsHtml + '</div>' +
          '<span class="dodla-ut-float-step" id="dodlaUtCardStepText">' + (state.cardIndex + 1) + ' / ' + total + '</span>' +
        '</div>';

      tickerBar.innerHTML =
        '<div class="dodla-ut-ticker-label">' +
          '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>' +
          '<span>' + escapeHtml(headingText) + '</span>' +
        '</div>' +
        '<div class="dodla-ut-ticker-viewport">' +
          '<div class="dodla-ut-ticker-track">' +
            '<div class="dodla-ut-ticker-group">' + tickerItemsHtml + '</div>' +
            '<div class="dodla-ut-ticker-group" aria-hidden="true">' + tickerItemsHtml + '</div>' +
          '</div>' +
        '</div>';

      bindEvents();
    }

    function updateModalSlidePosition() {
      var track = document.getElementById('dodlaUtTrack');
      if (track) {
        track.style.transform = 'translateX(-' + (state.modalIndex * 100) + '%)';
      }
      var dots = modal.querySelectorAll('.dodla-ut-dot');
      for (var i = 0; i < dots.length; i++) {
        dots[i].classList.toggle('active', i === state.modalIndex);
      }
    }

    function updateCardSlidePosition() {
      var track = document.getElementById('dodlaUtCardTrack');
      if (track) {
        track.style.transform = 'translateX(-' + (state.cardIndex * 100) + '%)';
      }
      var dots = floatCard.querySelectorAll('.dodla-ut-float-dot');
      for (var i = 0; i < dots.length; i++) {
        dots[i].classList.toggle('active', i === state.cardIndex);
      }
      var total = state.upcoming.length;
      var counterEl = document.getElementById('dodlaUtCardCounter');
      var stepEl = document.getElementById('dodlaUtCardStepText');
      if (counterEl) counterEl.textContent = (state.cardIndex + 1) + ' / ' + total;
      if (stepEl) stepEl.textContent = (state.cardIndex + 1) + ' / ' + total;
    }

    function goToModalSlide(nextIdx) {
      if (state.upcoming.length <= 1) return;
      var len = state.upcoming.length;
      state.modalIndex = ((nextIdx % len) + len) % len;
      updateModalSlidePosition();
    }

    function goToCardSlide(nextIdx) {
      if (state.upcoming.length <= 1) return;
      var len = state.upcoming.length;
      state.cardIndex = ((nextIdx % len) + len) % len;
      updateCardSlidePosition();
    }

    function stopModalAutoSlide() {
      if (state.modalTimer) {
        clearInterval(state.modalTimer);
        state.modalTimer = null;
      }
    }

    function startModalAutoSlide() {
      stopModalAutoSlide();
      if (!state.isModalOpen || state.upcoming.length <= 1) return;
      state.modalTimer = setInterval(function () {
        goToModalSlide(state.modalIndex + 1);
      }, AUTO_SLIDE_MS);
    }

    function stopCardAutoSlide() {
      if (state.cardTimer) {
        clearInterval(state.cardTimer);
        state.cardTimer = null;
      }
    }

    function startCardAutoSlide() {
      stopCardAutoSlide();
      if (!state.isCardVisible || state.upcoming.length <= 1) return;
      state.cardTimer = setInterval(function () {
        goToCardSlide(state.cardIndex + 1);
      }, AUTO_SLIDE_MS);
    }

    function showCard() {
      state.isCardVisible = true;
      floatCard.classList.remove('dodla-ut-hidden');
      startCardAutoSlide();
    }

    function hideCard() {
      state.isCardVisible = false;
      stopCardAutoSlide();
      floatCard.classList.add('dodla-ut-hidden');
    }

    function openModal(fromCard) {
      if (state.closeAnimTimer) {
        clearTimeout(state.closeAnimTimer);
        state.closeAnimTimer = null;
      }
      modal.classList.remove('dodla-ut-closing-to-left');
      modal.classList.toggle('dodla-ut-from-left', !!fromCard);

      if (fromCard && state.upcoming.length > 1) {
        state.modalIndex = state.cardIndex;
        updateModalSlidePosition();
      }
      state.isModalOpen = true;
      hideCard();
      modal.classList.remove('dodla-ut-hidden');
      document.body.classList.add('dodla-ut-modal-open');
      startModalAutoSlide();
    }

    function closeModal() {
      if (!state.isModalOpen) return;
      state.isModalOpen = false;
      stopModalAutoSlide();
      document.body.classList.remove('dodla-ut-modal-open');
      modal.classList.remove('dodla-ut-from-left');
      modal.classList.add('dodla-ut-closing-to-left');
      showCard();

      if (state.closeAnimTimer) {
        clearTimeout(state.closeAnimTimer);
      }
      state.closeAnimTimer = setTimeout(function () {
        state.closeAnimTimer = null;
        if (!state.isModalOpen) {
          modal.classList.add('dodla-ut-hidden');
          modal.classList.remove('dodla-ut-closing-to-left');
        }
      }, 320);
    }

    function bindEvents() {
      var closeBtn = document.getElementById('dodlaUtCloseBtn');
      var prevBtn = document.getElementById('dodlaUtPrevBtn');
      var nextBtn = document.getElementById('dodlaUtNextBtn');
      var carousel = document.getElementById('dodlaUtCarousel');
      var cardPrevBtn = document.getElementById('dodlaUtCardPrevBtn');
      var cardNextBtn = document.getElementById('dodlaUtCardNextBtn');

      if (closeBtn) {
        closeBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          closeModal();
        });
      }

      if (cardPrevBtn && state.upcoming.length > 1) {
        cardPrevBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          goToCardSlide(state.cardIndex - 1);
          startCardAutoSlide();
        });
      }

      if (cardNextBtn && state.upcoming.length > 1) {
        cardNextBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          goToCardSlide(state.cardIndex + 1);
          startCardAutoSlide();
        });
      }

      if (prevBtn && state.upcoming.length > 1) {
        prevBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          goToModalSlide(state.modalIndex - 1);
          startModalAutoSlide();
        });
      }

      if (nextBtn && state.upcoming.length > 1) {
        nextBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          goToModalSlide(state.modalIndex + 1);
          startModalAutoSlide();
        });
      }

      var dotBtns = modal.querySelectorAll('.dodla-ut-dot');
      for (var d = 0; d < dotBtns.length; d++) {
        dotBtns[d].addEventListener('click', function () {
          var idx = parseInt(this.getAttribute('data-dot-idx'), 10);
          goToModalSlide(idx);
          startModalAutoSlide();
        });
      }

      var cardDotBtns = floatCard.querySelectorAll('.dodla-ut-float-dot');
      for (var cd = 0; cd < cardDotBtns.length; cd++) {
        cardDotBtns[cd].addEventListener('click', function (e) {
          e.stopPropagation();
          var idx = parseInt(this.getAttribute('data-card-dot-idx'), 10);
          goToCardSlide(idx);
          startCardAutoSlide();
        });
      }

      if (carousel && state.upcoming.length > 1) {
        carousel.addEventListener('mouseenter', stopModalAutoSlide);
        carousel.addEventListener('mouseleave', startModalAutoSlide);
      }
    }

    modal.addEventListener('click', function (e) {
      if (e.target === modal) {
        closeModal();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && state.isModalOpen) {
        closeModal();
      }
    });

    floatCard.addEventListener('click', function (e) {
      if (e.target && e.target.closest && (
        e.target.closest('#dodlaUtCardPrevBtn') ||
        e.target.closest('#dodlaUtCardNextBtn') ||
        e.target.closest('.dodla-ut-float-dot')
      )) {
        return;
      }
      openModal(true);
    });
    floatCard.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openModal(true);
      }
    });
    floatCard.addEventListener('mouseenter', stopCardAutoSlide);
    floatCard.addEventListener('mouseleave', startCardAutoSlide);

    window.addEventListener('dodla_lang_change', function () {
      renderAll();
    });

    clearLegacyDismissedFlags();
    renderAll();

    if (isHomepage()) {
      openModal(false);
    } else {
      showCard();
    }

    // Handle browser back/forward cache (bfcache) restores consistently
    window.addEventListener('pageshow', function (e) {
      if (e.persisted) {
        if (isHomepage()) {
          openModal(false);
        } else {
          state.isModalOpen = false;
          stopModalAutoSlide();
          modal.classList.add('dodla-ut-hidden');
          modal.classList.remove('dodla-ut-closing-to-left', 'dodla-ut-from-left');
          document.body.classList.remove('dodla-ut-modal-open');
          showCard();
        }
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mountUpcomingAds);
  } else {
    mountUpcomingAds();
  }
})(window, document);
