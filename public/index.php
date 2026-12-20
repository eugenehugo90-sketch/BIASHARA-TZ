<?php
declare(strict_types=1);
session_start();

require_once __DIR__ . '/../app/bootstrap.php';

$page = $_GET['page'] ?? 'home';
$allowed = ['home', 'features', 'pricing'];
if (!in_array($page, $allowed, true)) {
    http_response_code(404);
    $page = 'home';
}
$siteName = 'BIASHARA PRO TZ';
?>
<!doctype html>
<html lang="sw">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="BIASHARA PRO TZ — mfumo mmoja wa kusimamia biashara mbalimbali Tanzania.">
  <title><?= e($siteName) ?> | Simamia biashara kwa uelewa</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="?page=home" aria-label="BIASHARA PRO TZ mwanzo">
    <span class="brand-mark">BP</span><span>BIASHARA <b>PRO</b><small>TANZANIA</small></span>
  </a>
  <nav class="nav" id="nav">
    <a href="?page=home">Mwanzo</a><a href="?page=features">Huduma</a><a href="?page=pricing">Bei</a>
  </nav>
  <a class="nav-cta" href="#anza">Anza kutumia <span>↗</span></a>
  <button class="menu-toggle" id="menuToggle" aria-label="Fungua menyu" aria-expanded="false">☰</button>
</header>

<main>
<?php if ($page === 'home'): ?>
<section class="hero">
  <div class="hero-copy">
    <div class="eyebrow"><span class="pulse"></span> Jukwaa la biashara Tanzania</div>
    <h1>Biashara yako.<br><em>Udhibiti wako.</em></h1>
    <p class="hero-lead">Simamia mauzo, bidhaa, matumizi, madeni na ripoti za biashara yako sehemu moja — kwa urahisi kupitia simu au kompyuta.</p>
    <div class="hero-actions"><a class="button button-primary" href="#anza">Anza bure <span>→</span></a><a class="text-link" href="?page=features">Angalia huduma <span>↗</span></a></div>
    <div class="trust-line"><span class="avatars">● ● ●</span> Imeundwa kwa mahitaji ya wafanyabiashara Tanzania</div>
  </div>
  <div class="hero-visual">
    <div class="visual-glow"></div>
    <div class="dashboard-card">
      <div class="dash-top"><div><span class="dash-kicker">MUHTASARI WA BIASHARA</span><h3>Habari za leo 👋</h3></div><span class="status">● DEMO</span></div>
      <div class="metric-grid">
        <div class="metric"><span>Mauzo ya leo</span><strong>TSh 245,000</strong><small class="positive">↑ Muonekano wa mfano</small></div>
        <div class="metric"><span>Faida ya mfano</span><strong>TSh 68,500</strong><small class="positive">Makadirio ya demo</small></div>
      </div>
      <div class="chart-head"><b>Mwenendo wa mauzo</b><span>Siku 7</span></div>
      <div class="chart" aria-label="Chati ya mfano ya mauzo"><i style="height:35%"></i><i style="height:52%"></i><i style="height:43%"></i><i style="height:70%"></i><i style="height:58%"></i><i style="height:88%"></i><i style="height:76%"></i></div>
      <div class="chart-days"><span>Jt</span><span>Jp</span><span>Jt</span><span>Al</span><span>Ij</span><span>Jm</span><span>Jp</span></div>
      <div class="dash-bottom"><span>📦 Bidhaa na stock</span><span>↗ Ripoti za biashara</span></div>
    </div>
    <div class="floating-note"><span class="note-icon">✓</span><div><b>Rahisi kufuatilia</b><small>Biashara sehemu moja</small></div></div>
  </div>
</section>
<section class="proof-strip"><div><b>01</b><span>Mauzo na risiti</span></div><div><b>02</b><span>Bidhaa na stock</span></div><div><b>03</b><span>Matumizi na madeni</span></div><div><b>04</b><span>Ripoti za faida</span></div></section>
<section class="section" id="huduma">
  <div class="section-heading"><div class="eyebrow">MFUMO MMOJA, BIASHARA NYINGI</div><h2>Biashara yako ina aina yake.<br><em>Tuna mfumo unaoendana nayo.</em></h2><p>Anza na zana za msingi, kisha tumia huduma maalumu kulingana na aina ya biashara yako.</p></div>
  <div class="business-grid">
    <article class="business-card"><span class="business-icon">🛍️</span><h3>Maduka & supermarket</h3><p>Stock, barcode, mauzo ya bidhaa na tahadhari ya bidhaa kuisha.</p></article>
    <article class="business-card"><span class="business-icon">💇</span><h3>Saluni & spa</h3><p>Miadi, huduma, wateja na rekodi za malipo.</p></article>
    <article class="business-card"><span class="business-icon">🍽️</span><h3>Migahawa & hoteli</h3><p>Oda, menyu, gharama za chakula na huduma kwa wateja.</p></article>
    <article class="business-card"><span class="business-icon">👗</span><h3>Boutique & mavazi</h3><p>Ukubwa, rangi, bidhaa, mauzo na stock.</p></article>
    <article class="business-card"><span class="business-icon">🔧</span><h3>Fundi & huduma</h3><p>Kazi zinazoendelea, wateja, gharama na malipo.</p></article>
    <article class="business-card"><span class="business-icon">🏪</span><h3>Biashara nyingine</h3><p>Huduma zinazoweza kupanuliwa kulingana na mahitaji.</p></article>
  </div>
</section>
<section class="section dark-section" id="anza">
  <div><div class="eyebrow light">HATUA YA KWANZA</div><h2>Uko tayari kuisimamia<br><em>biashara yako vizuri?</em></h2><p>Hii ni ukurasa wa mwanzo wa project. Usajili, database na dashboard halisi vitaongezwa katika hatua zinazofuata.</p></div>
  <a class="button button-lime" href="?page=features">Tazama huduma <span>→</span></a>
</section>
<?php elseif ($page === 'features'): ?>
<section class="page-hero"><div class="eyebrow">HUDUMA ZETU</div><h1>Vifaa vya kuendesha<br><em>biashara kwa urahisi.</em></h1><p>Vipengele vya msingi vitafanya kazi kwa biashara nyingi; huduma maalumu zitaongezwa kulingana na aina ya biashara.</p></section>
<section class="section feature-list">
  <?php foreach ([['01','Mauzo na risiti','Rekodi mauzo, njia ya malipo na toa risiti.'],['02','Bidhaa na stock','Ongeza bidhaa, bei, kiasi na kiwango cha tahadhari.'],['03','Matumizi na madeni','Fuatilia gharama na madeni ya wateja.'],['04','Ripoti na faida','Angalia mwenendo wa mauzo na faida kwa kipindi.'],['05','Huduma maalumu','Miadi kwa saluni, oda kwa migahawa na kazi kwa mafundi.']] as $f): ?>
  <article class="feature-row"><b><?= e($f[0]) ?></b><div><h2><?= e($f[1]) ?></h2><p><?= e($f[2]) ?></p></div><span>↗</span></article>
  <?php endforeach; ?>
</section>
<?php else: ?>
<section class="page-hero"><div class="eyebrow">BEI RAHISI</div><h1>Anza bure.<br><em>Panua unapokua.</em></h1><p>Bei hizi ni mapendekezo ya awali. Hakuna malipo yanayochukuliwa katika toleo hili la mwanzo.</p></section>
<section class="pricing-grid">
  <article class="price-card"><span class="plan">FREE</span><h2>Bure</h2><p>Kwa biashara inayoanza.</p><ul><li>Mauzo ya msingi</li><li>Usimamizi wa bidhaa</li><li>Muhtasari wa biashara</li></ul><a class="button button-outline" href="?page=home#anza">Chagua Free</a></article>
  <article class="price-card featured"><span class="plan">PRO</span><h2>TSh 5,000 <small>/ mwezi</small></h2><p>Kwa biashara inayokua.</p><ul><li>Kila kitu cha Free</li><li>Ripoti na matumizi</li><li>Madeni na historia</li></ul><a class="button button-primary" href="?page=home#anza">Chagua Pro</a></article>
  <article class="price-card"><span class="plan">BUSINESS</span><h2>TSh 10,000 <small>/ mwezi</small></h2><p>Kwa timu na matawi.</p><ul><li>Kila kitu cha Pro</li><li>Watumiaji wengi</li><li>Huduma za biashara maalumu</li></ul><a class="button button-outline" href="?page=home#anza">Chagua Business</a></article>
</section>
<?php endif; ?>
</main>
<footer class="footer"><a class="brand footer-brand" href="?page=home"><span class="brand-mark">BP</span><span>BIASHARA <b>PRO</b><small>TANZANIA</small></span></a><span>© <?= date('Y') ?> BIASHARA PRO TZ. Haki zote zimehifadhiwa.</span><span>Imeundwa kwa biashara za Tanzania 🇹🇿</span></footer>
<script src="assets/js/app.js"></script>
</body></html>
