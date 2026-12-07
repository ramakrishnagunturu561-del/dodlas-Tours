<?php
require_once __DIR__ . '/config.php';

$pageTitle = $pageTitle ?? "Dodla's Tours & Travels (Est. 1962)";
$pageDescription = $pageDescription ?? "Founded in 1962 by Yatra Tapasvi Dodla Ramarao, Dodla's Tours & Travels provides authentic pilgrimage yatras and holiday tours across India.";
$pageHeadExtra = $pageHeadExtra ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle, ENT_NOQUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($pageDescription, ENT_COMPAT, 'UTF-8') ?>">
  <link rel="icon" href="images/favicon-96x96.png" type="image/png" sizes="96x96">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700;800&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Telugu:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/dodla-reference-redesign.css?v=14">
  <link rel="stylesheet" href="css/upcoming-tours.css?v=7">
<?php if ($pageHeadExtra !== ''): ?>
<?= $pageHeadExtra . "\n" ?>
<?php endif; ?>
  <script>
    (function(){
      var l = localStorage.getItem('dodla_lang') || 'en';
      if(l === 'te') {
        document.documentElement.lang = 'te';
        document.documentElement.classList.add('lang-te', 'dodla-lang-te');
      }
    })();
  </script>
</head>
<body>
