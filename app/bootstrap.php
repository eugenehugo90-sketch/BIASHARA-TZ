<?php
declare(strict_types=1);

/* Session cookie settings should be applied before session_start(). */
if (session_status() !== PHP_SESSION_ACTIVE) {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $https,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

function e(?string $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $url = getenv('DATABASE_URL') ?: '';
    if ($url === '') {
        throw new RuntimeException('DATABASE_URL haijawekwa kwenye mazingira ya hosting.');
    }
    $parts = parse_url($url);
    if (!$parts || empty($parts['host']) || empty($parts['path'])) {
        throw new RuntimeException('DATABASE_URL si sahihi.');
    }
    $host = $parts['host'];
    $port = $parts['port'] ?? 5432;
    $name = ltrim($parts['path'], '/');
    $user = rawurldecode($parts['user'] ?? '');
    $pass = rawurldecode($parts['pass'] ?? '');
    $dsn = "pgsql:host={$host};port={$port};dbname={$name};sslmode=require";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Ombi limeisha. Refresh ukurasa kisha jaribu tena.');
    }
}

function signed_in_business(): ?array {
    if (empty($_SESSION['business_id'])) return null;
    $stmt = db()->prepare('SELECT id, owner_name, business_name, business_type, phone, email, plan FROM businesses WHERE id = :id');
    $stmt->execute(['id' => (int)$_SESSION['business_id']]);
    $business = $stmt->fetch();
    if (!$business) {
        unset($_SESSION['business_id']);
        return null;
    }
    return $business;
}

function require_business(): array {
    $business = signed_in_business();
    if (!$business) {
        header('Location: ?page=login');
        exit;
    }
    return $business;
}

function redirect_to(string $page): never {
    header('Location: ?page=' . rawurlencode($page));
    exit;
}
