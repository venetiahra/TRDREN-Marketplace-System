<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config/config.php';

// Read and clear flash message (set by AuthController on login/register failure)
$landingFlash = null;
if (!empty($_SESSION['flash'])) {
    $landingFlash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
// Determine which modal tab to auto-open (login or register)
$authAutoOpen = $_GET['auth'] ?? null; // 'login' or 'register'

// Detect logged-in user (used by navbar to show Browse Products / dashboard)
$landingUser = $_SESSION['user'] ?? null;
$landingRole = $landingUser['role'] ?? null;
$landingDashUrl = APP_URL . '/index.php?url=shop';
if ($landingRole === 'seller')  $landingDashUrl = APP_URL . '/index.php?url=dashboard';
if ($landingRole === 'admin')   $landingDashUrl = APP_URL . '/index.php?url=dashboard';

$featuredProducts = [];
$dbReady = false;

try {
    require_once __DIR__ . '/app/Models/Database.php';
    $db = Database::connect();
    $stmt = $db->query("SELECT p.*, u.username AS seller_name FROM products p LEFT JOIN users u ON p.seller_id = u.id WHERE p.status='Active' ORDER BY CASE WHEN p.image != 'default-product.svg' AND p.image != '' AND p.image IS NOT NULL THEN 0 ELSE 1 END, p.created_at DESC LIMIT 12");
    $featuredProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $dbReady = true;
} catch (Throwable $e) {
    $featuredProducts = [];
}

if (empty($featuredProducts)) {
    $featuredProducts = [
        ['name' => 'TRDREN Tote Bag',      'description' => 'Durable everyday tote bag for school and errands.', 'price' => 249.00, 'seller_name' => "Mamang's Merch", 'image' => ''],
        ['name' => 'TRDREN Notebook Set',   'description' => 'Minimal notebook set for organized notes.',          'price' => 159.00, 'seller_name' => "Mamang's Merch", 'image' => ''],
        ['name' => 'TRDREN Desk Organizer', 'description' => 'Clean desk organizer for any workspace.',            'price' => 399.00, 'seller_name' => "Mamang's Merch", 'image' => ''],
    ];
}

function landing_e($v){ return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8'); }
function landing_img($image){
    $image = trim($image ?? '');
    if ($image === '' || $image === 'default-product.svg') return '';
    return APP_URL . '/assets/uploads/' . rawurlencode($image);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TRDREN Market</title>
    <link rel="icon" href="<?= APP_URL ?>/assets/img/logo-shield.png" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
    <style>
        /* Override body gradient + blobs so bg.png shows cleanly */
        body { background: transparent !important; }
        body::before, body::after { display: none !important; }

        /* ══ FULL-PAGE BACKGROUND IMAGE ══ */
        .lp-bg {
            position: fixed; inset: 0; z-index: -1;
            background: url('<?= APP_URL ?>/assets/img/bg.png') center center / cover no-repeat;
            filter: brightness(.90) saturate(.85);
        }
        .lp-bg::after {
            content: ''; position: absolute; inset: 0;
            background: rgba(255,255,255,.38);
        }
        body.dark-mode .lp-bg::after { background: rgba(10,15,30,.50); }

        /* ── NAVBAR ── */
        .lp-nav {
            position: sticky; top: 0; z-index: 100;
            background: transparent;
            border-bottom: none;
        }
        .lp-nav-inner {
            max-width: 1200px; margin: 0 auto;
            display: flex; align-items: center; gap: 1rem;
            padding: .75rem 1.5rem;
        }
        .lp-brand {
            display: flex; align-items: center; gap: .6rem;
            text-decoration: none; flex-shrink: 0;
        }
        .lp-brand img { height: 42px; width: auto; object-fit: contain; }
        .lp-nav-links {
            display: flex; align-items: center; gap: .25rem;
            margin-left: auto;
        }
        .lp-nav-links a {
            padding: .42rem .9rem; border-radius: 6px;
            font-weight: 600; font-size: .88rem; color: var(--ink);
            text-decoration: none; transition: .18s;
            position: relative;
        }
        .lp-nav-links a::after {
            content: ''; position: absolute; bottom: 2px; left: .9rem; right: .9rem;
            height: 2px; background: var(--primary); border-radius: 2px;
            transform: scaleX(0); transition: transform .2s;
        }
        .lp-nav-links a:hover { background: rgba(255,255,255,.18); color: var(--primary); }
        .lp-nav-links a:hover::after { transform: scaleX(1); }
        .lp-nav-actions { display: flex; align-items: center; gap: .5rem; margin-left: .75rem; }
        .lp-theme-btn {
            background: rgba(255,255,255,.90);
            border: 1px solid rgba(0,0,0,.13);
            border-radius: 999px; width: 42px; height: 42px;
            display: grid; place-items: center; cursor: pointer; font-size: 1rem;
            box-shadow: 0 4px 18px rgba(0,0,0,.10);
            transition: background .2s, box-shadow .2s;
        }
        .lp-theme-btn:hover {
            background: #fff;
            box-shadow: 0 6px 22px rgba(0,0,0,.14);
        }
        .lp-nav-actions .btn-light {
            background: rgba(255,255,255,.90) !important;
            border: 2px solid rgba(13,27,42,.25) !important;
            border-radius: 999px !important;
            padding: .45rem 1.2rem !important;
            font-weight: 700 !important; font-size: .88rem !important;
            color: #0d1b2a !important;
            box-shadow: 0 4px 18px rgba(0,0,0,.10) !important;
            transition: background .2s, box-shadow .2s, border-color .2s !important;
        }
        .lp-nav-actions .btn-light:hover {
            background: #fff !important;
            border-color: rgba(13,27,42,.45) !important;
            box-shadow: 0 6px 22px rgba(0,0,0,.14) !important;
        }
        body.dark-mode .lp-nav-actions .btn-light {
            background: rgba(255,255,255,.12) !important;
            border-color: rgba(255,255,255,.30) !important;
            color: #f1f5f9 !important;
        }
        body.dark-mode .lp-nav-actions .btn-light:hover {
            background: rgba(255,255,255,.22) !important;
        }
        .lp-nav-actions .btn-primary {
            border-radius: 999px !important;
            padding: .45rem 1.2rem !important;
            font-weight: 800 !important; font-size: .88rem !important;
            background: linear-gradient(135deg, #14b8a6, #0d9488) !important;
            border: 2px solid transparent !important;
            color: #fff !important;
            box-shadow: 0 4px 18px rgba(20,184,166,.30) !important;
            transition: box-shadow .2s, transform .16s !important;
        }
        .lp-nav-actions .btn-primary:hover {
            box-shadow: 0 6px 22px rgba(20,184,166,.40) !important;
            transform: scale(1.04);
        }

        /* ── HERO ── */
        .lp-hero {
            max-width: 1200px; margin: 3.5rem auto 0; padding: 0 1.5rem;
            display: flex; flex-direction: column;
            align-items: center; text-align: center;
        }
        .lp-hero-btns { justify-content: center; }
        .lp-hero-badge {
            display: inline-flex; align-items: center; gap: .45rem;
            background: rgba(255,255,255,.60); border: 1px solid rgba(255,255,255,.72);
            border-radius: 999px; padding: .3rem .85rem;
            font-size: .78rem; font-weight: 700; color: var(--primary);
            margin-bottom: 1.1rem; backdrop-filter: blur(12px);
        }
        .lp-hero h1 {
            font-size: clamp(2.6rem, 6vw, 4rem);
            font-weight: 900; line-height: 1.06;
            color: var(--ink); margin-bottom: 1rem;
            letter-spacing: -.05em;
            text-shadow: 0 2px 24px rgba(0,0,0,.13), 0 1px 0 rgba(255,255,255,.55);
            /* Gradient text */
            background: linear-gradient(135deg, #0d1b2a 0%, #14b8a6 55%, #0d9488 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            /* Override dark-mode text fill */
            filter: drop-shadow(0 2px 8px rgba(0,0,0,.10));
        }
        body.dark-mode .lp-hero h1 {
            background: linear-gradient(135deg, #f1f5f9 0%, #5eead4 55%, #2dd4bf 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .lp-hero p.lead {
            font-size: 1.05rem; color: var(--muted); max-width: 520px; margin: 0 auto 1.6rem;
            text-align: justify; text-align-last: center;
        }
        
        .lp-demo {
            font-size: .78rem; color: var(--muted); font-weight: 600;
        }
        

        /* ── FEATURE CARDS ── */
        .lp-features {
            max-width: 1200px; margin: 3rem auto 0; padding: 0 1.5rem;
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem;
        }
        .lp-feature-card {
            background: rgba(255,255,255,.22); border: 1px solid rgba(255,255,255,.50);
            border-radius: 20px; padding: 1.2rem 1.1rem;
            backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            transition: .25s;
        }
        .lp-feature-card:hover { transform: translateY(-4px); box-shadow: 0 14px 40px rgba(0,0,0,.14); }
        .lp-feature-icon {
            width: 44px; height: 44px; border-radius: 14px;
            display: grid; place-items: center; font-size: 1.4rem;
            margin-bottom: .75rem;
        }
        .lp-feature-card h5 { font-size: .92rem; font-weight: 800; margin-bottom: .2rem; }
        .lp-feature-card p { font-size: .78rem; color: var(--muted); margin: 0; }

        /* ── ROLES ── */
        .lp-roles {
            max-width: 1200px; margin: 2.5rem auto 0; padding: 0 1.5rem;
        }
        .lp-roles-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;
        }
        .lp-role-card {
            background: rgba(255,255,255,.22); border: 1px solid rgba(255,255,255,.50);
            border-radius: 22px; padding: 1.5rem;
            backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            display: flex; align-items: flex-start; gap: 1rem;
        }
        .lp-role-icon {
            width: 48px; height: 48px; border-radius: 16px; flex-shrink: 0;
            display: grid; place-items: center; font-size: 1.5rem;
        }
        .lp-role-card h4 { font-size: 1rem; font-weight: 800; margin-bottom: .2rem; }
        .lp-role-card p  { font-size: .82rem; color: var(--muted); margin: 0; }

        /* ── SECTION LABEL ── */
        .lp-section-label {
            max-width: 1200px; margin: 3rem auto 0; padding: 0 1.5rem;
        }
        .lp-section-label .label-pill {
            display: inline-block; background: rgba(255,255,255,.40);
            border: 1px solid rgba(255,255,255,.60); border-radius: 999px;
            padding: .25rem .9rem; font-size: .78rem; font-weight: 700;
            color: var(--primary); margin-bottom: .6rem;
        }
        .lp-section-label h2 { font-size: 1.85rem; font-weight: 900; margin-bottom: .4rem; }
        .lp-section-label p  { font-size: .9rem; color: var(--muted); }

        /* ── PRODUCTS ── */
        .lp-products {
            max-width: 1200px; margin: 1.5rem auto 0; padding: 0 1.5rem;
        }
        .lp-product-bar {
            display: flex; justify-content: space-between; align-items: center;
            background: rgba(255,255,255,.22); border: 1px solid rgba(255,255,255,.50);
            border-radius: 18px; padding: .85rem 1.2rem;
            backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); margin-bottom: 1.25rem;
        }
        .lp-product-bar strong { font-size: .9rem; }
        .lp-product-bar small  { color: var(--muted); font-size: .78rem; }
        .lp-product-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.1rem; }
        .lp-product-card {
            background: rgba(255,255,255,.22); border: 1px solid rgba(255,255,255,.50);
            border-radius: 24px; padding: 1.3rem;
            backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 4px 20px rgba(0,0,0,.08);
            transition: .25s;
        }
        .lp-product-card:hover { transform: translateY(-4px); }
        .lp-product-img {
            width: 100%; height: 190px; object-fit: cover;
            border-radius: 16px; margin-bottom: .9rem;
            border: 1px solid rgba(255,255,255,.64);
        }
        .lp-product-placeholder {
            width: 100%; height: 190px; border-radius: 16px; margin-bottom: .9rem;
            display: grid; place-items: center; font-size: 4rem;
            background: linear-gradient(135deg,rgba(255,158,207,.55),rgba(192,132,252,.44),rgba(125,211,252,.54));
            border: 1px solid rgba(255,255,255,.64);
        }
        .lp-product-card h5 { font-size: .95rem; font-weight: 800; margin-bottom: .2rem; }
        .lp-product-card .seller { font-size: .78rem; color: var(--muted); margin-bottom: .4rem; }
        .lp-product-card .desc  { font-size: .82rem; color: var(--muted); margin-bottom: .85rem; }
        .lp-product-footer { display: flex; align-items: center; justify-content: space-between; }
        .lp-price { font-weight: 900; color: var(--primary); font-size: 1.05rem; }

        /* ── FOOTER SPACER ── */
        .lp-footer { max-width: 1200px; margin: 3rem auto; padding: 1.5rem 1.5rem; text-align: center; color: var(--muted); font-size: .8rem; }

        /* ── AUTH MODAL ── */
        .auth-backdrop { position:fixed;inset:0;background:rgba(10,15,30,.45);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);z-index:1050;display:none;align-items:center;justify-content:center; }
        .auth-backdrop.show { display:flex; }
        .auth-card { background:rgba(255,255,255,.22);border:1px solid rgba(255,255,255,.38);backdrop-filter:blur(28px);-webkit-backdrop-filter:blur(28px);border-radius:24px;padding:1.6rem;width:100%;max-width:460px;box-shadow:0 32px 80px rgba(0,0,0,.22);position:relative;animation:aIn .22s cubic-bezier(.4,0,.2,1); }
        @keyframes aIn{from{opacity:0;transform:translateY(16px) scale(.97)}to{opacity:1;transform:none}}
        body.dark-mode .auth-card { background:rgba(15,23,42,.64);border-color:rgba(255,255,255,.14); }
        .auth-close { position:absolute;top:.7rem;right:.7rem;background:rgba(255,255,255,.22);border:none;border-radius:50%;width:28px;height:28px;cursor:pointer;display:grid;place-items:center;font-size:1rem;color:inherit; }
        .auth-tabs { display:flex;gap:6px;margin-bottom:1rem; }
        .auth-tab { flex:1;padding:.38rem;border:1px solid rgba(255,255,255,.3);border-radius:12px;background:transparent;font-weight:700;font-size:.84rem;cursor:pointer;opacity:.6;transition:.15s;color:inherit; }
        .auth-tab.active { background:rgba(255,255,255,.30);opacity:1; }
        .auth-panel { display:none; } .auth-panel.active { display:block; }
        .auth-card .form-control { background:rgba(255,255,255,.22);border:1px solid rgba(255,255,255,.36);border-radius:10px;color:inherit;padding:.38rem .8rem;font-size:.87rem; }
        body.dark-mode .auth-card .form-control { background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.16);color:#f1f5f9; }
        .auth-card .form-label { font-size:.8rem;margin-bottom:.2rem; }
        .auth-card .mb-3 { margin-bottom:.55rem!important; }
        .auth-logo { width:46px;height:auto;display:block;margin:0 auto .65rem; }
        .auth-2col { display:grid;grid-template-columns:1fr 1fr;gap:.55rem; }
        .acct-grid { display:grid;grid-template-columns:1fr 1fr;gap:.45rem;margin-bottom:.5rem; }
        .acct-card { border:1.5px solid rgba(255,255,255,.3);border-radius:12px;padding:.55rem;cursor:pointer;transition:.15s;background:rgba(255,255,255,.10); }
        .acct-card:has(input:checked) { border-color:#14b8a6;background:rgba(20,184,166,.10); }
        .acct-card input { display:none; }

        /* ── RESPONSIVE ── */
        @media(max-width:900px){
            .lp-features { grid-template-columns:repeat(2,1fr); }
            .lp-roles-grid { grid-template-columns:1fr; }
            .lp-product-grid { grid-template-columns:repeat(2,1fr); }
        }
        @media(max-width:600px){
            .lp-features { grid-template-columns:1fr 1fr; }
            .lp-product-grid { grid-template-columns:1fr; }
            .lp-nav-links { display:none; }
        }

        /* ══ PRODUCT SHOWCASE CARD ══ */
        .lp-showcase-wrap { max-width:860px;margin:3rem auto 0;padding:0 1.5rem; }
        .lp-showcase-card { background:rgba(255,255,255,.28);border:1px solid rgba(255,255,255,.60);border-radius:28px;padding:1.6rem 1.8rem 1.4rem;backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);box-shadow:0 8px 32px rgba(0,0,0,.10); }
        .lp-showcase-search { display:flex;align-items:center;gap:.7rem;background:rgba(255,255,255,.60);border:1px solid rgba(255,255,255,.72);border-radius:999px;padding:.55rem .55rem .55rem 1.1rem;margin-bottom:1.4rem;box-shadow:0 4px 18px rgba(20,184,166,.08); }
        .lp-search-icon { width:18px;height:18px;flex-shrink:0;color:var(--muted); }
        .lp-search-input { flex:1;border:none;background:transparent;font-size:.9rem;color:var(--ink);outline:none;cursor:text; }
        .lp-search-input::placeholder { color:var(--muted); }
        .lp-search-btn { padding:.46rem 1.3rem;border-radius:999px;border:none;background:linear-gradient(135deg,#14b8a6,#0d9488);color:#fff;font-weight:800;font-size:.85rem;cursor:pointer;transition:.2s;flex-shrink:0; }
        .lp-search-btn:hover { transform:translateY(-1px);box-shadow:0 8px 22px rgba(20,184,166,.28); }
        .lp-showcase-strip { display:flex;gap:.6rem;align-items:stretch;justify-content:space-between;flex-wrap:nowrap;overflow-x:auto;overflow-y:hidden;scrollbar-width:none; }
        .lp-showcase-strip::-webkit-scrollbar { display:none; }
        .lp-showcase-thumb { display:flex;flex-direction:column;align-items:center;gap:.4rem;transition:transform .3s ease,opacity .3s ease;opacity:.55;flex:1 1 0;min-width:0; }
        .lp-showcase-thumb.active { opacity:1;transform:scale(1.08); }
        .lp-showcase-thumb img { width:100%;max-width:80px;height:88px;border-radius:12px;object-fit:cover;border:2px solid rgba(255,255,255,.70);box-shadow:0 8px 24px rgba(0,0,0,.10); }
        .lp-showcase-placeholder { width:100%;max-width:80px;height:88px;border-radius:12px;display:grid;place-items:center;font-size:1.6rem;background:linear-gradient(135deg,rgba(20,184,166,.18),rgba(13,148,136,.14));border:2px solid rgba(255,255,255,.70); }
        .lp-showcase-dot { width:6px;height:6px;border-radius:50%;background:rgba(20,184,166,.28);transition:.3s; }
        .lp-showcase-thumb.active .lp-showcase-dot { background:#14b8a6;box-shadow:0 0 6px rgba(20,184,166,.60); }
        body.dark-mode .lp-showcase-card { background:rgba(15,23,42,.58);border-color:rgba(255,255,255,.12); }
        body.dark-mode .lp-showcase-search { background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.14); }
        body.dark-mode .lp-search-input { color:#f1f5f9; }

        /* ══ SHOP BY CATEGORY ══ */
        .lp-cat-section { max-width:1100px;margin:3rem auto 0;padding:0 1.5rem; }
        .lp-cat-label { font-size:.78rem;font-weight:900;text-transform:uppercase;letter-spacing:.10em;color:var(--primary);margin-bottom:.9rem; }
        .lp-cat-strip { display:flex;gap:.6rem;flex-wrap:wrap;justify-content:center;align-items:center; }
        .lp-cat-btn {
            display:flex;align-items:center;gap:.5rem;
            padding:.5rem 1rem;border-radius:999px;
            background:rgba(255,255,255,.25);border:1px solid rgba(255,255,255,.52);
            backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);font-weight:800;font-size:.82rem;
            color:var(--ink);cursor:pointer;transition:.2s;
            box-shadow:0 2px 10px rgba(0,0,0,.07);
        }
        .lp-cat-btn:hover,.lp-cat-btn.active {
            background:linear-gradient(135deg,#14b8a6,#0d9488);
            color:#fff;border-color:transparent;
            box-shadow:0 8px 22px rgba(20,184,166,.28);transform:translateY(-2px);
        }
        .lp-cat-btn span { font-size:.95rem; }
        .lp-cat-icon { display:inline-flex;align-items:center;vertical-align:middle; }
        .lp-cat-icon svg { display:block; }
        .lp-cat-count { font-size:.7rem;opacity:.65;font-weight:700; }

        /* ══ NEW ARRIVALS GRID ══ */
        .lp-arrivals-section { max-width:1100px;margin:2.5rem auto 0;padding:0 1.5rem 0; }
        .lp-arrivals-heading { display:flex;align-items:center;justify-content:space-between;margin-bottom:1.2rem;flex-wrap:wrap;gap:.5rem; }
        .lp-arrivals-heading h3 { font-size:1.15rem;font-weight:900;margin:0; }
        .lp-arrivals-wrap { overflow:hidden;position:relative; }
        .lp-arrivals-wrap::before,.lp-arrivals-wrap::after { content:'';position:absolute;top:0;bottom:0;width:60px;z-index:2;pointer-events:none; }
        .lp-arrivals-wrap::before { left:0;background:linear-gradient(to right,rgba(15,23,42,.55),transparent); }
        .lp-arrivals-wrap::after  { right:0;background:linear-gradient(to left,rgba(15,23,42,.55),transparent); }
        .lp-arrivals-scroll { display:flex;gap:1rem;padding-bottom:.5rem;
            overflow-x:auto;scroll-snap-type:x mandatory;
            cursor:grab;user-select:none;-webkit-overflow-scrolling:touch; }
        .lp-arrivals-scroll:active { cursor:grabbing; }
        .lp-arrivals-scroll::-webkit-scrollbar { height:4px; }
        .lp-arrivals-scroll::-webkit-scrollbar-track { background:rgba(0,0,0,.06);border-radius:99px; }
        .lp-arrivals-scroll::-webkit-scrollbar-thumb { background:rgba(20,184,166,.45);border-radius:99px; }
        .lp-arrivals-arrow {
            width:38px;height:38px;border-radius:50%;border:0;cursor:pointer;
            background:rgba(255,255,255,.22);backdrop-filter:blur(12px);
            border:1px solid rgba(255,255,255,.40);
            display:grid;place-items:center;
            color:var(--ink);transition:.18s;
            box-shadow:0 4px 14px rgba(20,184,166,.14);
            flex-shrink:0;
        }
        .lp-arrivals-arrow:hover { background:rgba(20,184,166,.22);border-color:rgba(20,184,166,.50);transform:scale(1.08); }
        .lp-arrivals-arrow:disabled { opacity:.32;cursor:default;transform:none; }
        .lp-arrivals-arrow-group { display:flex;gap:.4rem; }
        .lp-arrival-card {
            min-width:175px;max-width:175px;scroll-snap-align:start;
            background:rgba(255,255,255,.28);border:1px solid rgba(255,255,255,.55);
            border-radius:20px;overflow:hidden;backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
            box-shadow:0 4px 20px rgba(0,0,0,.10);transition:.25s;flex-shrink:0;
        }
        .lp-arrival-card:hover { transform:translateY(-5px);box-shadow:0 18px 50px rgba(20,184,166,.20); }
        .lp-arrival-img { width:100%;height:200px;object-fit:cover; }
        .lp-arrival-placeholder {
            width:100%;height:200px;display:grid;place-items:center;font-size:3.2rem;
            background:linear-gradient(135deg,rgba(255,158,207,.45),rgba(192,132,252,.35),rgba(125,211,252,.45));
        }
        .lp-arrival-body { padding:10px 12px 12px; }
        .lp-arrival-cat { font-size:.68rem;font-weight:800;color:var(--primary);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.2rem; }
        .lp-arrival-name { font-size:.82rem;font-weight:900;margin-bottom:.15rem;line-height:1.25;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden; }
        .lp-arrival-seller { font-size:.7rem;color:var(--muted);margin-bottom:.4rem; }
        .lp-arrival-footer { display:flex;align-items:center;justify-content:space-between;gap:.3rem;margin-top:.5rem; }
        .lp-arrival-price { font-size:.88rem;font-weight:900;color:var(--primary); }
        .lp-arrival-atc {
            padding:.28rem .7rem;border-radius:999px;border:none;font-size:.7rem;font-weight:800;
            background:linear-gradient(135deg,#14b8a6,#0d9488);color:#fff;cursor:pointer;
            transition:.2s;white-space:nowrap;
        }
        .lp-arrival-atc:hover { transform:scale(1.05);box-shadow:0 5px 14px rgba(20,184,166,.30); }
        body.dark-mode .lp-arrival-card { background:rgba(15,23,42,.55);border-color:rgba(255,255,255,.10); }
        body.dark-mode .lp-cat-btn { background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.12);color:#f1f5f9; }
        /* ══ CLASSIC H&M-STYLE SECTION ══ */
        .hm-classic-section {
            max-width: 1100px; margin: 4rem auto 0; padding: 0 1.5rem;
        }

        /* Bold centered headline */
        .hm-classic-header {
            text-align: center; margin-bottom: 2.2rem;
        }
        .hm-classic-eyebrow {
            display: block; font-size: .72rem; font-weight: 700;
            letter-spacing: .18em; text-transform: uppercase;
            color: var(--muted); margin-bottom: .5rem;
        }
        .hm-classic-title {
            font-size: clamp(2rem, 5vw, 3.4rem); font-weight: 900;
            letter-spacing: -.02em; line-height: 1.05;
            color: var(--ink); margin: 0 0 .75rem; text-transform: uppercase;
        }
        .hm-classic-sub {
            font-size: .9rem; color: var(--muted); margin: 0;
        }

        /* 4-column grid */
        .hm-classic-grid {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 1px;
            background: rgba(0,0,0,.08);
            border: 1px solid rgba(0,0,0,.08); border-radius: 12px; overflow: hidden;
        }
        body.dark-mode .hm-classic-grid { background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.06); }

        .hm-col-item {
            display: flex; flex-direction: column;
            background: rgba(255,255,255,.30);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            cursor: pointer; border: none; padding: 0; text-align: left;
            transition: background .2s;
        }
        .hm-col-item:hover { background: rgba(255,255,255,.55); }
        body.dark-mode .hm-col-item { background: rgba(15,23,42,.50); }
        body.dark-mode .hm-col-item:hover { background: rgba(20,184,166,.10); }

        .hm-col-img-wrap {
            position: relative; width: 100%; aspect-ratio: 3/4; overflow: hidden;
        }
        .hm-col-img-wrap img {
            width: 100%; height: 100%; object-fit: cover; display: block;
            transition: transform .5s ease;
        }
        .hm-col-item:hover .hm-col-img-wrap img { transform: scale(1.05); }
        .hm-col-placeholder {
            width: 100%; height: 100%; display: grid; place-items: center;
            font-size: 3.5rem;
            background: linear-gradient(160deg, rgba(20,184,166,.15) 0%, rgba(13,148,136,.08) 100%);
        }
        .hm-col-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(to top, rgba(0,0,0,.18) 0%, transparent 40%);
            pointer-events: none;
        }

        .hm-col-label {
            padding: .85rem 1rem .9rem;
            font-size: .78rem; font-weight: 800;
            letter-spacing: .06em; text-transform: uppercase;
            color: var(--ink); border-top: 1px solid rgba(0,0,0,.07);
            display: flex; align-items: center; gap: .4rem;
            transition: color .2s;
        }
        body.dark-mode .hm-col-label { border-top-color: rgba(255,255,255,.07); }
        .hm-col-item:hover .hm-col-label { color: #14b8a6; }
        .hm-col-arrow { font-size: .65rem; }

        @media(max-width: 700px) {
            .hm-classic-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media(max-width: 400px) {
            .hm-classic-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
<div class="lp-bg"></div>

<!-- ══ NAVBAR ══ -->
<nav class="lp-nav">
    <div class="lp-nav-inner">
        <a class="lp-brand" href="./">
            <img src="<?= APP_URL ?>/assets/img/logo-shield.png" alt="TRDREN Market">
        </a>
        <div class="lp-nav-links">
            <a href="#features">Features</a>
            <a href="#featured-items">Products</a>
        </div>
        <div class="lp-nav-actions">
            <button class="lp-theme-btn" data-theme-toggle title="Toggle dark mode">🌙</button>
            <?php if ($landingUser && $landingRole === 'customer'): ?>
                <a class="btn btn-primary btn-sm" href="<?= landing_e($landingDashUrl) ?>">Browse Products</a>
            <?php elseif ($landingUser): ?>
                <a class="btn btn-primary btn-sm" href="<?= landing_e($landingDashUrl) ?>">Go to Dashboard</a>
            <?php else: ?>
                <button class="btn btn-light btn-sm" onclick="openAuth('login')">Login</button>
                <button class="btn btn-primary btn-sm" onclick="openAuth('register')">Register</button>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- smooth scroll for anchor links -->
<style>html { scroll-behavior: smooth; }</style>

<!-- ══ HERO ══ -->
<div class="lp-hero">
    <div class="lp-hero-left">
        <h1>TRDREN Market — Finds for school, style, and everyday life.</h1>
        <p class="lead">Browse practical and trendy picks across your favorite categories.</p>
    </div>
</div>

<!-- ══ PRODUCT SHOWCASE CARD ══ -->
<div class="lp-showcase-wrap" id="features">
    <div class="lp-showcase-card">
        <div class="lp-showcase-search">
            <svg class="lp-search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" class="lp-search-input" id="lpSearchInput" placeholder="Search products..." autocomplete="off">
            <button class="lp-search-btn" id="lpSearchBtn" type="button">Search</button>
        </div>
        <div class="lp-showcase-strip">
            <?php foreach ($featuredProducts as $idx => $sp):
                $spImg = landing_img($sp['image'] ?? ''); ?>
            <div class="lp-showcase-thumb <?= $idx === 0 ? 'active' : '' ?>">
                <?php if ($spImg): ?>
                    <img src="<?= landing_e($spImg) ?>" alt="<?= landing_e($sp['name']) ?>">
                <?php else: ?>
                    <div class="lp-showcase-placeholder"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div>
                <?php endif; ?>
                <span class="lp-showcase-dot"></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ══ SHOP BY CATEGORY ══ -->
<div class="lp-cat-section" id="featured-items">
    <div class="lp-cat-label">Shop by Category</div>
    <div class="lp-cat-strip">
        <?php
        $allCats = ['All','Bags','Stationery','Accessories','Gadgets','Clothing','Beauty','Home','Others'];
        $catIcons = [
            'All'         => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
            'Bags'        => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>',
            'Stationery'  => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>',
            'Accessories' => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="4"/><line x1="12" y1="2" x2="12" y2="6"/><line x1="12" y1="18" x2="12" y2="22"/><line x1="2" y1="12" x2="6" y2="12"/><line x1="18" y1="12" x2="22" y2="12"/></svg>',
            'Gadgets'     => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>',
            'Clothing'    => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.57a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.57a2 2 0 0 0-1.34-2.23z"/></svg>',
            'Beauty'      => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2a5 5 0 0 1 5 5c0 5-5 13-5 13S7 12 7 7a5 5 0 0 1 5-5z"/><circle cx="12" cy="7" r="2"/></svg>',
            'Home'        => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
            'Others'      => '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>',
        ];
        if ($dbReady) {
            try {
                $catStmt = $db->query("SELECT category, COUNT(*) as cnt FROM products WHERE status='Active' GROUP BY category ORDER BY cnt DESC");
                $dbCats = $catStmt->fetchAll(PDO::FETCH_KEY_PAIR);
            } catch(Throwable $e) { $dbCats = []; }
        } else { $dbCats = []; }
        foreach ($allCats as $cat):
            $cnt = ($cat === 'All') ? array_sum($dbCats) : ($dbCats[$cat] ?? 0);
        ?>
        <button class="lp-cat-btn <?= $cat==='All'?'active':'' ?>" data-cat="<?= $cat ?>">
            <span class="lp-cat-icon"><?= $catIcons[$cat] ?? '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/></svg>' ?></span>
            <?= $cat ?>
            <span class="lp-cat-count"><?= $cnt ?></span>
        </button>
        <?php endforeach; ?>
    </div>
</div>

<!-- ══ NEW ARRIVALS ══ -->
<div class="lp-arrivals-section">
    <div class="lp-arrivals-heading">
        <h3>New Arrivals</h3>
        <div style="display:flex;align-items:center;gap:.6rem;">
            <div class="lp-arrivals-arrow-group">
                <button class="lp-arrivals-arrow" id="arrivalsLeft" aria-label="Scroll left">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
                </button>
                <button class="lp-arrivals-arrow" id="arrivalsRight" aria-label="Scroll right">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
            </div>
            <button class="lp-cat-btn" style="font-size:.78rem;padding:.38rem .9rem;" onclick="openAuth('login')">View All →</button>
        </div>
    </div>
    <div class="lp-arrivals-wrap" id="arrivalsWrap">
    <div class="lp-arrivals-scroll" id="arrivalsScroll">
        <?php foreach ($featuredProducts as $p):
            $img = landing_img($p['image'] ?? ''); ?>
        <div class="lp-arrival-card" data-cat="<?= landing_e($p['category'] ?? 'Others') ?>" data-name="<?= landing_e($p['name'] ?? '') ?>" data-seller="<?= landing_e($p['seller_name'] ?? '') ?>">
            <?php if ($img): ?>
                <img class="lp-arrival-img" src="<?= landing_e($img) ?>" alt="<?= landing_e($p['name']) ?>">
            <?php else: ?>
                <div class="lp-arrival-placeholder"><svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div>
            <?php endif; ?>
            <div class="lp-arrival-body">
                <div class="lp-arrival-cat"><?= landing_e($p['category'] ?? 'Product') ?></div>
                <div class="lp-arrival-name"><?= landing_e($p['name']) ?></div>
                <div class="lp-arrival-seller"><?= landing_e($p['seller_name'] ?? 'TRDREN Seller') ?></div>
                <div class="lp-arrival-footer">
                    <span class="lp-arrival-price">₱<?= number_format((float)$p['price'], 2) ?></span>
                    <button class="lp-arrival-atc" onclick="openAuth('login')" title="Login to add to cart">Add to Cart</button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    </div><!-- /lp-arrivals-wrap -->
    <p class="lp-no-products" id="lpNoProducts" style="display:none;text-align:center;color:var(--muted);padding:2rem;font-size:.9rem;">No products in this category yet.</p>
</div>

<!-- ══ CLASSIC H&M-STYLE SECTION ══ -->
<div class="hm-classic-section">

    <!-- Bold headline -->
    <div class="hm-classic-header">
        <p class="hm-classic-eyebrow">Welcome to TRDREN Market</p>
        <h2 class="hm-classic-title">SHOP OUR<br>LATEST COLLECTION</h2>
        <p class="hm-classic-sub">Find quality products from local sellers — all in one place.</p>
    </div>

    <!-- 4-column image grid -->
    <div class="hm-classic-grid">
        <?php
        $hmCols = [
            ['cat' => 'Gadgets',  'label' => 'SHOP GADGETS',  'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="2" width="14" height="20" rx="2" ry="2"/><line x1="12" y1="18" x2="12.01" y2="18"/></svg>'],
            ['cat' => 'Clothing', 'label' => 'SHOP CLOTHING', 'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.57a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.57a2 2 0 0 0-1.34-2.23z"/></svg>'],
            ['cat' => 'Beauty',   'label' => 'SHOP BEAUTY',   'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>'],
            ['cat' => 'Home',     'label' => 'SHOP HOME',     'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>'],
        ];
        foreach ($hmCols as $col):
            $colImg = null;
            foreach ($featuredProducts as $fp) {
                if (($fp['category'] ?? '') === $col['cat'] && !empty(landing_img($fp['image'] ?? ''))) {
                    $colImg = landing_img($fp['image']);
                    $colProduct = $fp;
                    break;
                }
            }
        ?>
        <button class="hm-col-item" onclick="(() => { _activeCat='<?= $col['cat'] ?>'; document.querySelectorAll('.lp-cat-strip .lp-cat-btn').forEach(b=>b.classList.remove('active')); var t=document.querySelector('.lp-cat-btn[data-cat=\'<?= $col['cat'] ?>\']'); if(t)t.classList.add('active'); applyFilters(); document.querySelector('.lp-arrivals-section').scrollIntoView({behavior:'smooth',block:'start'}); })()">
            <div class="hm-col-img-wrap">
                <?php if ($colImg): ?>
                    <img src="<?= landing_e($colImg) ?>" alt="<?= $col['cat'] ?>">
                <?php else: ?>
                    <div class="hm-col-placeholder"><?= $col['icon'] ?></div>
                <?php endif; ?>
                <div class="hm-col-overlay"></div>
            </div>
            <div class="hm-col-label">
                <span class="hm-col-arrow">▶</span> <?= $col['label'] ?>
            </div>
        </button>
        <?php endforeach; ?>
    </div>

</div>

<div class="lp-footer">
    © <?= date('Y') ?> TRDREN Market · Built with PHP MVC
</div>

<!-- ══ AUTH MODAL ══ -->
<div class="auth-backdrop" id="authBackdrop" onclick="closeAuth(event)">
    <div class="auth-card" onclick="event.stopPropagation()">
        <button class="auth-close" onclick="closeAuth()">&times;</button>
        <img src="<?= APP_URL ?>/assets/img/logo-wide.png" alt="TRDREN Market" class="auth-logo">
        <div class="auth-tabs">
            <button class="auth-tab active" id="tabLogin" onclick="switchAuth('login')">Login</button>
            <button class="auth-tab" id="tabRegister" onclick="switchAuth('register')">Register</button>
        </div>
        <div class="auth-panel active" id="panelLogin">
            <h5 class="fw-bold text-center mb-1">Welcome Back</h5>
            <p class="text-center small mb-3" style="opacity:.65">Login as Admin, Seller, or Customer.</p>
            <?php if ($landingFlash && in_array($authAutoOpen, ['login', null])): ?>
            <div id="authFlashMsg" style="background:<?= $landingFlash['type']==='danger'?'rgba(239,68,68,.18)':($landingFlash['type']==='warning'?'rgba(251,191,36,.18)':'rgba(34,197,94,.18)') ?>;border:1px solid <?= $landingFlash['type']==='danger'?'rgba(239,68,68,.45)':($landingFlash['type']==='warning'?'rgba(251,191,36,.45)':'rgba(34,197,94,.45)') ?>;border-radius:10px;padding:.55rem .85rem;margin-bottom:.75rem;font-size:.82rem;display:flex;align-items:center;justify-content:space-between;gap:.5rem;">
                <span><?= htmlspecialchars($landingFlash['message'], ENT_QUOTES, 'UTF-8') ?></span>
                <button onclick="document.getElementById('authFlashMsg').remove()" style="background:none;border:none;cursor:pointer;font-size:1rem;opacity:.6;line-height:1;padding:0;">&times;</button>
            </div>
            <?php endif; ?>
            <form method="post" action="<?= APP_URL ?>/index.php?url=login">
                <label class="form-label fw-bold">Username</label>
                <input class="form-control mb-3" name="username" required autocomplete="username">
                <label class="form-label fw-bold">Password</label>
                <input class="form-control mb-3" type="password" name="password" required autocomplete="current-password">
                <button class="btn btn-primary w-100 fw-bold" type="submit">Login</button>
            </form>
            <p class="text-center small mt-3 mb-1">No account? <a href="#" onclick="switchAuth('register')">Register</a></p>
            <p class="text-center small mt-1 mb-0" style="opacity:.55">Demo: admin/admin123 · seller/seller123 · customer/customer123</p>
        </div>
        <div class="auth-panel" id="panelRegister">
            <h5 class="fw-bold text-center mb-1">Create Account</h5>
            <p class="text-center small mb-3" style="opacity:.65">Choose how you want to use TRDREN.</p>
            <?php if ($landingFlash && $authAutoOpen === 'register'): ?>
            <div id="authFlashMsgReg" style="background:<?= $landingFlash['type']==='danger'?'rgba(239,68,68,.18)':($landingFlash['type']==='warning'?'rgba(251,191,36,.18)':'rgba(34,197,94,.18)') ?>;border:1px solid <?= $landingFlash['type']==='danger'?'rgba(239,68,68,.45)':($landingFlash['type']==='warning'?'rgba(251,191,36,.45)':'rgba(34,197,94,.45)') ?>;border-radius:10px;padding:.55rem .85rem;margin-bottom:.75rem;font-size:.82rem;display:flex;align-items:center;justify-content:space-between;gap:.5rem;">
                <span><?= htmlspecialchars($landingFlash['message'], ENT_QUOTES, 'UTF-8') ?></span>
                <button onclick="document.getElementById('authFlashMsgReg').remove()" style="background:none;border:none;cursor:pointer;font-size:1rem;opacity:.6;line-height:1;padding:0;">&times;</button>
            </div>
            <?php endif; ?>
            <form method="post" action="<?= APP_URL ?>/index.php?url=register">
                <div class="auth-2col">
                    <div>
                        <label class="form-label fw-bold">Username</label>
                        <input class="form-control mb-3" name="username" required autocomplete="username">
                    </div>
                    <div>
                        <label class="form-label fw-bold">Email</label>
                        <input class="form-control mb-3" type="email" name="email" required autocomplete="email">
                    </div>
                </div>
                <label class="form-label fw-bold">Password</label>
                <input class="form-control mb-3" type="password" name="password" required autocomplete="new-password">
                <label class="form-label fw-bold">Account Type</label>
                <div class="acct-grid">
                    <label class="acct-card">
                        <input type="radio" name="account_type" value="customer" checked>
                        <div class="text-center"><div style="font-size:1.3rem"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg></div><strong class="d-block small">Customer</strong><small style="opacity:.7">Browse &amp; buy</small></div>
                    </label>
                    <label class="acct-card">
                        <input type="radio" name="account_type" value="seller">
                        <div class="text-center"><div style="font-size:1.3rem"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div><strong class="d-block small">Seller</strong><small style="opacity:.7">Sell products</small></div>
                    </label>
                </div>
                <button class="btn btn-primary w-100 fw-bold mt-1" type="submit">Create Account</button>
            </form>
            <p class="text-center small mt-2 mb-0">Have an account? <a href="#" onclick="switchAuth('login')">Login</a></p>
        </div>
    </div>
</div>

<script src="<?= APP_URL ?>/assets/js/app.js"></script>
<script>
function openAuth(tab) {
    document.getElementById('authBackdrop').classList.add('show');
    document.body.style.overflow = 'hidden';
    switchAuth(tab || 'login');
}
function closeAuth(e) {
    if (!e || e.target === document.getElementById('authBackdrop')) {
        document.getElementById('authBackdrop').classList.remove('show');
        document.body.style.overflow = '';
    }
}
function switchAuth(tab) {
    document.querySelectorAll('.auth-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.auth-tab').forEach(b => b.classList.remove('active'));
    const key = tab.charAt(0).toUpperCase() + tab.slice(1);
    document.getElementById('panel' + key).classList.add('active');
    document.getElementById('tab' + key).classList.add('active');
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeAuth(); });
<?php if ($authAutoOpen): ?>
// Auto-open modal after redirect from login/register failure
document.addEventListener('DOMContentLoaded', function() {
    openAuth('<?= htmlspecialchars($authAutoOpen, ENT_QUOTES) ?>');
});
<?php endif; ?>
</script>
<script>
/* ── Showcase cycler ── */
(function(){
    var thumbs = document.querySelectorAll('.lp-showcase-thumb');
    if (!thumbs.length) return;
    var i = 0;
    setInterval(function(){
        thumbs[i].classList.remove('active');
        i = (i + 1) % thumbs.length;
        thumbs[i].classList.add('active');
    }, 2000);
})();
/* ── Shared filter function (used by both category and search) ── */
var _activeCat = 'All';
var _searchQ   = '';
function applyFilters() {
    var cards = document.querySelectorAll('#arrivalsScroll .lp-arrival-card');
    var visible = 0;
    cards.forEach(function(card) {
        var catMatch = (_activeCat === 'All' || card.dataset.cat === _activeCat);
        var q = _searchQ.toLowerCase().trim();
        var nameMatch = !q
            || (card.dataset.name  || '').toLowerCase().includes(q)
            || (card.dataset.cat   || '').toLowerCase().includes(q)
            || (card.dataset.seller|| '').toLowerCase().includes(q);
        var show = catMatch && nameMatch;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });
    var noMsg = document.getElementById('lpNoProducts');
    if (noMsg) noMsg.style.display = visible === 0 ? '' : 'none';
}

/* ── Category filter ── */
/* ── Mouse-drag scroll for New Arrivals ── */
(function(){
    var el = document.getElementById('arrivalsScroll');
    if (!el) return;
    var isDown=false, startX, scrollLeft;
    el.addEventListener('mousedown', function(e){
        isDown=true; el.classList.add('active');
        startX=e.pageX-el.offsetLeft; scrollLeft=el.scrollLeft;
    });
    el.addEventListener('mouseleave', function(){ isDown=false; });
    el.addEventListener('mouseup',    function(){ isDown=false; });
    el.addEventListener('mousemove',  function(e){
        if(!isDown) return; e.preventDefault();
        var x=e.pageX-el.offsetLeft;
        el.scrollLeft=scrollLeft-(x-startX)*1.5;
    });
})();

/* ── Arrow buttons for New Arrivals ── */
(function(){
    var el   = document.getElementById('arrivalsScroll');
    var btnL = document.getElementById('arrivalsLeft');
    var btnR = document.getElementById('arrivalsRight');
    if (!el || !btnL || !btnR) return;
    var cardW = function(){
        var c = el.querySelector('.lp-arrival-card');
        return c ? c.offsetWidth + 16 : 260;
    };
    btnL.addEventListener('click', function(){
        el.scrollBy({ left: -cardW() * 2, behavior: 'smooth' });
    });
    btnR.addEventListener('click', function(){
        el.scrollBy({ left: cardW() * 2, behavior: 'smooth' });
    });
    /* Disable buttons at scroll limits */
    function updateArrows(){
        btnL.disabled = el.scrollLeft <= 2;
        btnR.disabled = el.scrollLeft + el.clientWidth >= el.scrollWidth - 2;
    }
    el.addEventListener('scroll', updateArrows, { passive:true });
    updateArrows();
})();

document.querySelectorAll('.lp-cat-strip .lp-cat-btn[data-cat]').forEach(function(btn) {
    btn.addEventListener('click', function() {
        _activeCat = this.dataset.cat;
        document.querySelectorAll('.lp-cat-strip .lp-cat-btn').forEach(function(b){ b.classList.remove('active'); });
        this.classList.add('active');
        applyFilters();
    });
});

/* ── Search bar ── */
(function() {
    var input = document.getElementById('lpSearchInput');
    var btn   = document.getElementById('lpSearchBtn');
    if (!input || !btn) return;

    function doSearch() {
        _searchQ = input.value;
        // Reset category to All when searching
        if (_searchQ.trim()) {
            _activeCat = 'All';
            document.querySelectorAll('.lp-cat-strip .lp-cat-btn').forEach(function(b){ b.classList.remove('active'); });
            var allBtn = document.querySelector('.lp-cat-strip .lp-cat-btn[data-cat="All"]');
            if (allBtn) allBtn.classList.add('active');
            // Scroll to arrivals section
            var arrivals = document.querySelector('.lp-arrivals-section');
            if (arrivals) arrivals.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        applyFilters();
    }

    btn.addEventListener('click', doSearch);
    input.addEventListener('input', doSearch);
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') doSearch();
    });
})();
</script>
</body>
</html>
