<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/bootstrap.php';

$page = $_GET['page'] ?? 'home';
$allowed = ['home', 'features', 'pricing', 'register', 'login', 'dashboard', 'logout'];
if (!in_array($page, $allowed, true)) { http_response_code(404); $page = 'home'; }

$error = '';
$business = null;

if ($page === 'logout') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', (bool)$p['secure'], (bool)$p['httponly']);
    }
    session_destroy();
    redirect_to('home');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        if ($page === 'register') {
            $owner = trim((string)($_POST['owner_name'] ?? ''));
            $name = trim((string)($_POST['business_name'] ?? ''));
            $type = trim((string)($_POST['business_type'] ?? ''));
            $phone = preg_replace('/\s+/', '', (string)($_POST['phone'] ?? ''));
            $email = trim((string)($_POST['email'] ?? ''));
            $password = (string)($_POST['password'] ?? '');

            if ($owner === '' || $name === '' || $type === '' || $phone === '' || $password === '') {
                throw new RuntimeException('Jaza sehemu zote zenye alama ya lazima.');
            }
            if (strlen($password) < 8) throw new RuntimeException('Nenosiri liwe na angalau herufi/namba 8.');
            if (strlen($phone) > 30) throw new RuntimeException('Namba ya simu ni ndefu sana.');
            if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new RuntimeException('Barua pepe uliyoandika si sahihi.');
            }

            $stmt = db()->prepare(
                'INSERT INTO businesses (owner_name, business_name, business_type, phone, email, password_hash)
                 VALUES (:owner, :business, :type, :phone, :email, :hash) RETURNING id'
            );
            $stmt->execute([
                'owner' => $owner, 'business' => $name, 'type' => $type,
                'phone' => $phone, 'email' => $email !== '' ? $email : null,
                'hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            session_regenerate_id(true);
            $_SESSION['business_id'] = (int)$stmt->fetchColumn();
            redirect_to('dashboard');
        }

        if ($page === 'login') {
            $phone = preg_replace('/\s+/', '', (string)($_POST['phone'] ?? ''));
            $password = (string)($_POST['password'] ?? '');
            $stmt = db()->prepare('SELECT id, password_hash FROM businesses WHERE phone = :phone LIMIT 1');
            $stmt->execute(['phone' => $phone]);
            $row = $stmt->fetch();
            if (!$row || !password_verify($password, $row['password_hash'])) {
                throw new RuntimeException('Namba ya simu au nenosiri si sahihi.');
            }
            session_regenerate_id(true);
            $_SESSION['business_id'] = (int)$row['id'];
            redirect_to('dashboard');
        }
    } catch (PDOException $ex) {
        if ($ex->getCode() === '23505') {
            $error = 'Namba ya simu au barua pepe hiyo imeshatumika.';
        } else {
            error_log('BIASHARA PRO database error: ' . $ex->getMessage());
            $error = 'Kuna tatizo la database. Hakikisha DATABASE_URL na schema vimewekwa vizuri.';
        }
    } catch (RuntimeException $ex) {
        $error = $ex->getMessage();
    }
}

if ($page === 'dashboard') {
    try { $business = require_business(); }
    catch (Throwable $ex) {
        error_log('BIASHARA PRO dashboard error: ' . $ex->getMessage());
        http_response_code(503);
        $error = 'Imeshindikana kufungua dashboard. Hakikisha database imeunganishwa.';
        $page = 'login';
    }
}

function page_header(string $title): void { ?>
<!doctype html>
<html lang="sw">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="BIASHARA PRO TZ — mfumo wa kusimamia biashara Tanzania.">
  <title><?= e($title) ?> | BIASHARA PRO TZ</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head><body>
<header class="topbar">
  <a class="brand" href="?page=home"><span class="brand-mark">BP</span><span>BIASHARA <b>PRO</b><small>TANZANIA</small></span></a>
  <nav class="nav" id="nav"><a href="?page=home">Mwanzo</a><a href="?page=features">Huduma</a><a href="?page=pricing">Bei</a></nav>
  <a class="nav-cta" href="?page=register">Fungua akaunti ↗</a>
  <button class="menu-toggle" id="menuToggle" aria-label="Fungua menyu" aria-expanded="false">☰</button>
</header><main>
<?php }
function page_footer(): void { ?>
</main><footer class="footer"><a class="brand footer-brand" href="?page=home"><span class="brand-mark">BP</span><span>BIASHARA <b>PRO</b><small>TANZANIA</small></span></a><span>© <?= date('Y') ?> BIASHARA PRO TZ</span><span>Imeundwa kwa biashara za Tanzania 🇹🇿</span></footer>
<script src="assets/js/app.js"></script></body></html>
<?php }

if ($page === 'register' || $page === 'login') {
    page_header($page === 'register' ? 'Jisajili' : 'Ingia');
    ?>
    <section class="page-hero"><div class="eyebrow">AKAUNTI YAKO</div>
      <h1><?= $page === 'register' ? 'Anzisha biashara yako.' : 'Karibu tena.' ?></h1>
      <p><?= $page === 'register' ? 'Fungua akaunti ya biashara yako kwa hatua chache.' : 'Ingia ili kuendelea kusimamia biashara yako.' ?></p>
    </section>
    <section class="auth-wrap"><form class="auth-card" method="post" action="?page=<?= e($page) ?>">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <?php if ($error !== ''): ?><div class="form-error" role="alert"><?= e($error) ?></div><?php endif; ?>
      <?php if ($page === 'register'): ?>
        <label>Jina lako <span>*</span><input name="owner_name" maxlength="120" required autocomplete="name"></label>
        <label>Jina la biashara <span>*</span><input name="business_name" maxlength="160" required></label>
        <label>Aina ya biashara <span>*</span><select name="business_type" required><option value="">Chagua aina ya biashara</option><option>Duka / Supermarket</option><option>Saluni / Spa</option><option>Mkahawa / Hoteli</option><option>Boutique / Mavazi</option><option>Fundi / Huduma</option><option>Nyingine</option></select></label>
        <label>Namba ya simu <span>*</span><input name="phone" maxlength="30" required autocomplete="tel" placeholder="Mf. 07XXXXXXXX"></label>
        <label>Barua pepe (si lazima)<input type="email" name="email" maxlength="190" autocomplete="email"></label>
        <label>Nenosiri <span>*</span><input type="password" name="password" minlength="8" required autocomplete="new-password"><small>Angalau herufi/namba 8.</small></label>
        <button class="button button-primary" type="submit">Fungua akaunti →</button>
        <p class="auth-switch">Tayari una akaunti? <a href="?page=login">Ingia hapa</a></p>
      <?php else: ?>
        <label>Namba ya simu <span>*</span><input name="phone" required autocomplete="tel"></label>
        <label>Nenosiri <span>*</span><input type="password" name="password" required autocomplete="current-password"></label>
        <button class="button button-primary" type="submit">Ingia →</button>
        <p class="auth-switch">Huna akaunti? <a href="?page=register">Jisajili hapa</a></p>
      <?php endif; ?>
    </form></section>
    <?php page_footer(); exit;
}

if ($page === 'dashboard' && $business): 
    page_header('Dashboard'); ?>
    <section class="page-hero"><div class="eyebrow">DASHBOARD YA BIASHARA</div><h1>Habari, <?= e($business['owner_name']) ?> 👋</h1><p><?= e($business['business_name']) ?> · <?= e($business['business_type']) ?></p></section>
    <section class="section">
      <div class="business-grid">
        <article class="business-card"><span class="business-icon">🏪</span><h3>Biashara yako</h3><p><?= e($business['business_name']) ?></p></article>
        <article class="business-card"><span class="business-icon">📱</span><h3>Namba ya simu</h3><p><?= e($business['phone']) ?></p></article>
        <article class="business-card"><span class="business-icon">⭐</span><h3>Mpango wako</h3><p><?= e(strtoupper($business['plan'])) ?></p></article>
      </div>
      <div class="dashboard-notice"><b>Hatua ya kwanza imekamilika.</b><p>Akaunti yako imehifadhiwa. Moduli za bidhaa, mauzo, matumizi na ripoti zitaongezwa katika hatua zinazofuata.</p></div>
      <a class="button button-outline" href="?page=logout">Toka kwenye akaunti</a>
    </section>
    <?php page_footer(); exit;
endif;

page_header('BIASHARA PRO TZ');
if ($page === 'home'): ?>
<section class="hero"><div class="hero-copy"><div class="eyebrow"><span class="pulse"></span> Jukwaa la biashara Tanzania</div>
<h1>Biashara yako.<br><em>Udhibiti wako.</em></h1>
<p class="hero-lead">Simamia mauzo, bidhaa, matumizi, madeni na ripoti za biashara yako sehemu moja — kwa urahisi kupitia simu au kompyuta.</p>
<div class="hero-actions"><a class="button button-primary" href="?page=register">Anza bure <span>→</span></a><a class="text-link" href="?page=features">Angalia huduma ↗</a></div>
<div class="trust-line">Imeundwa kwa mahitaji ya wafanyabiashara Tanzania</div></div>
<div class="hero-visual"><div class="visual-glow"></div><div class="dashboard-card"><div class="dash-top"><div><span class="dash-kicker">MUHTASARI WA MFANO</span><h3>BIASHARA PRO TZ</h3></div><span class="status">● DEMO</span></div>
<div class="metric-grid"><div class="metric"><span>Mauzo ya leo</span><strong>—</strong><small>Data halisi itaonekana baada ya moduli ya mauzo</small></div><div class="metric"><span>Faida</span><strong>—</strong><small>Haijaunganishwa bado</small></div></div>
<div class="dash-bottom"><span>📦 Bidhaa na stock</span><span>↗ Ripoti za biashara</span></div></div></div></section>
<section class="proof-strip"><div><b>01</b><span>Mauzo na risiti</span></div><div><b>02</b><span>Bidhaa na stock</span></div><div><b>03</b><span>Matumizi na madeni</span></div><div><b>04</b><span>Ripoti za faida</span></div></section>
<section class="section"><div class="section-heading"><div class="eyebrow">MFUMO MMOJA, BIASHARA NYINGI</div><h2>Biashara yako ina aina yake.<br><em>Tuna mfumo unaoendana nayo.</em></h2><p>Anza na zana za msingi, kisha tumia huduma maalumu kulingana na aina ya biashara yako.</p></div>
<div class="business-grid"><article class="business-card"><span class="business-icon">🛍️</span><h3>Maduka & supermarket</h3><p>Stock, bidhaa na mauzo.</p></article><article class="business-card"><span class="business-icon">💇</span><h3>Saluni & spa</h3><p>Miadi, huduma na wateja.</p></article><article class="business-card"><span class="business-icon">🍽️</span><h3>Migahawa & hoteli</h3><p>Oda, menyu na malipo.</p></article><article class="business-card"><span class="business-icon">👗</span><h3>Boutique & mavazi</h3><p>Ukubwa, rangi na stock.</p></article><article class="business-card"><span class="business-icon">🔧</span><h3>Fundi & huduma</h3><p>Kazi, gharama na malipo.</p></article><article class="business-card"><span class="business-icon">🏪</span><h3>Biashara nyingine</h3><p>Moduli zinazoweza kupanuliwa.</p></article></div></section>
<section class="section dark-section"><div><div class="eyebrow light">HATUA YA KWANZA</div><h2>Uko tayari kuisimamia<br><em>biashara yako vizuri?</em></h2><p>Fungua akaunti yako na anza kujenga rekodi za biashara.</p></div><a class="button button-lime" href="?page=register">Jisajili sasa →</a></section>
<?php elseif ($page === 'features'): ?>
<section class="page-hero"><div class="eyebrow">HUDUMA ZETU</div><h1>Vifaa vya kuendesha<br><em>biashara kwa urahisi.</em></h1><p>Vipengele vya msingi na huduma maalumu kulingana na aina ya biashara.</p></section>
<section class="section feature-list"><?php foreach ([['01','Mauzo na risiti','Rekodi mauzo na toa risiti.'],['02','Bidhaa na stock','Ongeza bidhaa, bei na kiasi.'],['03','Matumizi na madeni','Fuatilia gharama na madeni.'],['04','Ripoti na faida','Angalia mwenendo wa biashara.'],['05','Huduma maalumu','Miadi kwa saluni, oda kwa migahawa na kazi kwa mafundi.']] as $f): ?><article class="feature-row"><b><?= e($f[0]) ?></b><div><h2><?= e($f[1]) ?></h2><p><?= e($f[2]) ?></p></div><span>↗</span></article><?php endforeach; ?></section>
<?php else: ?>
<section class="page-hero"><div class="eyebrow">BEI RAHISI</div><h1>Anza bure.<br><em>Panua unapokua.</em></h1><p>Bei ni mapendekezo ya awali; mfumo wa malipo bado haujaunganishwa.</p></section>
<section class="pricing-grid"><article class="price-card"><span class="plan">FREE</span><h2>Bure</h2><p>Kwa biashara inayoanza.</p><ul><li>Mauzo ya msingi</li><li>Usimamizi wa bidhaa</li><li>Muhtasari wa biashara</li></ul><a class="button button-outline" href="?page=register">Anza bure</a></article>
<article class="price-card featured"><span class="plan">PRO</span><h2>TSh 5,000 <small>/ mwezi</small></h2><p>Kwa biashara inayokua.</p><ul><li>Kila kitu cha Free</li><li>Ripoti na matumizi</li><li>Madeni na historia</li></ul><a class="button button-primary" href="?page=register">Chagua Pro</a></article>
<article class="price-card"><span class="plan">BUSINESS</span><h2>TSh 10,000 <small>/ mwezi</small></h2><p>Kwa timu na matawi.</p><ul><li>Kila kitu cha Pro</li><li>Watumiaji wengi</li><li>Huduma maalumu</li></ul><a class="button button-outline" href="?page=register">Chagua Business</a></article></section>
<?php endif; page_footer(); ?>
