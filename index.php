<?php 
include 'config.php'; 

// --- AUTO CREATE TABLE FEATURE ---
$checkTable = mysqli_query($conn, "SHOW TABLES LIKE 'products'");
if (mysqli_num_rows($checkTable) == 0) {
    $createTableSql = "CREATE TABLE products (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        price DECIMAL(10,2) NOT NULL,
        stock INT(11) NOT NULL,
        image VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    mysqli_query($conn, $createTableSql);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- ADMIN CREDENTIALS ---
$admin_email = "ahmmadfikri32@gmail.com";
$admin_pass = "plumbon1234";

// Fungsi cek otoritas admin
$is_admin = (isset($_SESSION['email']) && $_SESSION['email'] === $admin_email && isset($_SESSION['password']) && $_SESSION['password'] === $admin_pass);

// --- DELETE PRODUCT FEATURE (PROTECTED) ---
if (isset($_GET['delete'])) {
    if ($is_admin) {
        $id_to_delete = $_GET['delete'];
        mysqli_query($conn, "DELETE FROM products WHERE id = $id_to_delete");
        header("Location: index.php");
        exit;
    } else {
        header("Location: index.php?error=unauthorized");
        exit;
    }
}

$is_logged_in = isset($_SESSION['username']);
$user_name = $is_logged_in ? $_SESSION['username'] : '';
$user_email = $is_logged_in ? ($_SESSION['email'] ?? 'No Email') : '';
$user_pass = $is_logged_in ? ($_SESSION['password'] ?? '********') : '';
$current_page = basename($_SERVER['PHP_SELF']);

if (isset($_GET['add'])) {
    $id = intval($_GET['add']);
    $valid = false;
    $chk = mysqli_query($conn, "SELECT id FROM products WHERE id = $id");
    if ($chk && mysqli_num_rows($chk) > 0) {
        $valid = true;
    }
    if ($valid) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    }
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en" x-data="{ 
    darkMode: localStorage.getItem('dark') === 'true', 
    currentTime: '', 
    openFab: false,
    showDelete: false,
    isLoading: true,
    showAdminAlert: <?= isset($_GET['error']) && $_GET['error'] == 'unauthorized' ? 'true' : 'false' ?>,
    showAccountModal: false,
    showPassword: false,
    loadProgress: 0,
    showMobileMenu: false,
    battery: { level: 0, charging: false, saver: false } 
}" 
      :class="{ 'dark': darkMode }" 
      x-init="
              $watch('darkMode', val => localStorage.setItem('dark', val)); 
              
              let loadInterval = setInterval(() => {
                  if(loadProgress < 100) {
                      loadProgress += Math.floor(Math.random() * 10) + 2;
                      if(loadProgress > 100) loadProgress = 100;
                  } else {
                      setTimeout(() => { isLoading = false }, 500);
                      clearInterval(loadInterval);
                  }
              }, 100);

              setInterval(() => { 
                  const now = new Date();
                  currentTime = now.getHours().toString().padStart(2, '0') + ':' + 
                                now.getMinutes().toString().padStart(2, '0') + ':' + 
                                now.getSeconds().toString().padStart(2, '0');
              }, 1000);
              if ('getBattery' in navigator) {
                  navigator.getBattery().then(bat => {
                      const updateBat = () => {
                          battery.level = Math.floor(bat.level * 100);
                          battery.charging = bat.charging;
                      };
                      updateBat();
                      bat.addEventListener('levelchange', updateBat);
                      bat.addEventListener('chargingchange', updateBat);
                  });
              }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELITE PRO | Premium Experience</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { 
                extend: { 
                    colors: { darkBg: '#050505', eliteIndigo: '#6366f1' },
                    fontFamily: { 'elite': ['Syncopate', 'sans-serif'] }
                } 
            }
        }
    </script>

    <style>
        body { 
            transition: background-color 0.5s ease, color 0.5s ease; 
            overflow-x: hidden; 
            /* Memberikan background abu-abu tipis di luar container utama */
            background-color: #f1f5f9;
        }
        .dark body { background-color: #000; }

        /* Container Pembatas agar tidak full screen */
        .main-wrapper {
            max-width: 1280px;
            margin: 0 auto;
            min-height: 100vh;
            position: relative;
            background: inherit;
            box-shadow: 0 0 50px rgba(0,0,0,0.1);
        }
        .dark .main-wrapper { box-shadow: 0 0 50px rgba(0,0,0,0.5); }
        
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(15px); border: 1px solid rgba(0, 0, 0, 0.05); transition: background 0.5s ease, border 0.5s ease; }
        .dark .glass { background: rgba(10, 10, 10, 0.6); border: 1px solid rgba(255, 255, 255, 0.05); }

        .logo-container { position: relative; width: 180px; height: 50px; overflow: hidden; display: flex; align-items: center; }
        .text-layer { position: absolute; transition: all 0.5s cubic-bezier(0.23, 1, 0.32, 1); font-weight: 700; text-transform: uppercase; font-family: 'Syncopate', sans-serif; letter-spacing: -1px; }
        .text-signin { transform: translateX(-150%) skewX(-20deg); opacity: 0; color: #6366f1; }
        
        .wind-sweep {
            position: absolute; inset: 0;
            background: linear-gradient(90deg, transparent, rgba(99, 102, 241, 0.3), transparent);
            transform: translateX(-100%) skewX(-20deg);
            pointer-events: none;
        }
        .logo-group:hover .wind-sweep { animation: windEffect 0.5s ease-out; }
        @keyframes windEffect {
            0% { transform: translateX(-100%) skewX(-20deg); }
            100% { transform: translateX(200%) skewX(-20deg); }
        }

        .logo-group:hover .text-elite { transform: translateX(150%) skewX(20deg); opacity: 0; }
        .logo-group:hover .text-signin { transform: translateX(0) skewX(0); opacity: 1; }
        
        .swiper-pagination-bullet { background: white !important; opacity: 0.4; box-shadow: none !important; }
        .swiper-pagination-bullet-active { background: #6366f1 !important; opacity: 1; width: 25px !important; border-radius: 10px !important; transition: all 0.3s; }

        .hero-gradient { background: linear-gradient(to right, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.4) 50%, transparent 100%); }
        .floating { animation: floating 3s ease-in-out infinite; }
        @keyframes floating { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        
        .btn-acquire {
            position: relative; background: transparent; color: #6366f1; border: 1px solid #6366f1;
            overflow: hidden; z-index: 1; transition: all 0.4s ease;
        }
        .btn-acquire::after {
            content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%;
            background: #6366f1; z-index: -1; transition: left 0.4s cubic-bezier(0.8, 0, 0.2, 1);
        }
        .btn-acquire:hover::after { left: 0; }
        .btn-acquire:hover { color: white; box-shadow: 0 0 20px rgba(99, 102, 241, 0.4); }

        .scan-line {
            position: absolute;
            top: -100%; left: 0; width: 100%; height: 4px;
            background: linear-gradient(to right, transparent, #6366f1, transparent);
            box-shadow: 0 0 15px #6366f1; z-index: 20; pointer-events: none; opacity: 0;
        }
        .group:hover .scan-line { animation: scanAnim 1.5s cubic-bezier(0.4, 0, 0.2, 1) infinite; opacity: 1; }
        @keyframes scanAnim { 0% { top: -10%; } 100% { top: 110%; } }

        .perfect-circle-sm {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 48px !important;
            height: 48px !important;
            border-radius: 9999px !important;
            padding: 0 !important;
        }

        .bat-shell { 
            width: 44px; height: 22px; border-radius: 6px; padding: 2px; position: relative; 
            border: 1.5px solid rgba(0,0,0,0.15); transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;
        }
        .dark .bat-shell { border: 1.5px solid rgba(255,255,255,0.25); }
        .bat-level-inner { height: 100%; border-radius: 3px; transition: all 0.7s cubic-bezier(0.4, 0, 0.2, 1); position: relative; }
        .bat-tip { position: absolute; right: -5px; top: 50%; transform: translateY(-50%); width: 3px; height: 8px; border-radius: 0 2px 2px 0; background: rgba(0,0,0,0.2); }
        .dark .bat-tip { background: rgba(255,255,255,0.3); }

        .bat-saver-active {
            animation: saver-glow 1.5s infinite alternate;
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.5);
            border-color: #3b82f6 !important;
            transform: scale(1.05);
        }
        @keyframes saver-glow {
            from { box-shadow: 0 0 5px rgba(59, 130, 246, 0.3); }
            to { box-shadow: 0 0 15px rgba(59, 130, 246, 0.7); }
        }

        .elite-label {
            position: relative;
            overflow: hidden;
            background: rgba(128, 128, 128, 0.4);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .elite-label::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 50%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transform: skewX(-20deg);
            animation: lightSweep 3s infinite;
        }
        @keyframes lightSweep {
            0% { left: -100%; }
            50% { left: 150%; }
            100% { left: 150%; }
        }

        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            width: 0;
            height: 2px;
            background: #6366f1;
            transition: all 0.3s ease;
            transform: translateX(-50%);
            box-shadow: 0 0 10px rgba(99, 102, 241, 0.6);
        }
        .nav-link:hover::after {
            width: 100%;
        }
        .nav-link:hover {
            transform: translateY(-1px);
            text-shadow: 0 0 8px rgba(99, 102, 241, 0.3);
        }

        .swiper-button-next, .swiper-button-prev {
            width: 30px !important;
            height: 30px !important;
            background: rgba(255,255,255,0.1) !important;
            backdrop-filter: blur(5px);
            border-radius: 50%;
        }
        .swiper-button-next::after, .swiper-button-prev::after {
            font-size: 12px !important;
            font-weight: bold;
        }

        /* CUSTOM ELITE ALERT STYLES */
        .elite-alert-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.8);
            backdrop-filter: blur(10px); z-index: 1000;
            display: flex; align-items: center; justify-content: center;
        }
        .elite-alert-box {
            background: #0a0a0a; border: 1px solid #6366f1;
            padding: 3rem; border-radius: 2rem; width: 90%; max-width: 500px;
            text-align: center; box-shadow: 0 0 50px rgba(99, 102, 241, 0.2);
        }
    </style>
    <style>
        .main-wrapper .bat-level-inner.bg-emerald-500 { background-color: #10b981 !important; background-image: none !important; }
        .main-wrapper .bat-level-inner.bg-yellow-400 { background-color: #f59e0b !important; background-image: none !important; }
        .main-wrapper .bat-level-inner.bg-rose-500 { background-color: #ef4444 !important; background-image: none !important; }
        .main-wrapper .bat-level-inner.bg-blue-500 { background-color: #3b82f6 !important; background-image: none !important; }
    </style>
    <style>
        /* Enhanced Elite Battery Styling (additive) */
        .main-wrapper .bat-shell {
            width: 88px; height: 22px; border-radius: 10px;
            border-color: rgba(99,102,241,0.25);
            background: linear-gradient(180deg, rgba(255,255,255,0.35), rgba(255,255,255,0.12));
            box-shadow: 0 10px 28px rgba(99,102,241,0.22);
        }
        .dark .main-wrapper .bat-shell {
            border-color: rgba(255,255,255,0.14);
            background: rgba(255,255,255,0.06);
            box-shadow: 0 12px 34px rgba(99,102,241,0.3);
        }
        .main-wrapper .bat-shell:hover { transform: translateY(-1px); }
        
        .main-wrapper .bat-level-inner {
            background: linear-gradient(90deg, rgba(99,102,241,.35), rgba(34,211,238,.6), rgba(167,139,250,.35));
            background-size: 200% 100%;
            animation: batShimmer 2.2s linear infinite;
        }
        @keyframes batShimmer { 0%{background-position:0 0} 100%{background-position:200% 0} }
        
        .main-wrapper .bat-saver-active { border-color: rgba(34,211,238,0.45); }
        .main-wrapper .bat-saver-active .bat-level-inner { animation-duration: 4s; filter: saturate(1.15) brightness(1.05); }
        
        .main-wrapper .bat-tip {
            width: 6px; height: 12px; right: -6px; top: 5px; border-radius: 2px;
            background: linear-gradient(180deg, #6366f1, #22d3ee);
            box-shadow: 0 0 8px rgba(99,102,241,0.45);
        }
        
        .main-wrapper .bat-shell .absolute { mix-blend-mode: screen; }
        .main-wrapper .bat-shell::before {
            content:''; position:absolute; inset:0; border-radius:10px; 
            background: linear-gradient(180deg, rgba(255,255,255,0.15), transparent);
            pointer-events:none;
        }
    </style>
    <style>
        /* Elite Battery UI: segments + tooltip */
        .bat-segments {
            position: absolute; inset: 2px 6px 2px 2px; 
            background: repeating-linear-gradient(to right, rgba(255,255,255,0.08) 0, rgba(255,255,255,0.08) 6px, transparent 6px, transparent 10px);
            border-radius: 8px; pointer-events: none; mix-blend-mode: overlay;
        }
        .dark .bat-segments { background: repeating-linear-gradient(to right, rgba(255,255,255,0.06) 0, rgba(255,255,255,0.06) 6px, transparent 6px, transparent 10px); }
        .bat-tooltip { color: inherit; }
        
        /* Mobile-inspired styling */
        .main-wrapper .bat-charging {
            border-color: #10b981 !important;
            box-shadow: 0 12px 40px rgba(16,185,129,.35);
        }
        .main-wrapper .bat-charging .bat-level-inner {
            background: linear-gradient(90deg,#10b981, #22d3ee);
            background-size: 200% 100%;
            animation: chargeFlow 1.2s linear infinite;
        }
        @keyframes chargeFlow { 0%{background-position:0 0} 100%{background-position:200% 0} }
        
        .main-wrapper .bat-low {
            border-color:#ef4444 !important;
            box-shadow:0 0 24px rgba(239,68,68,.35);
        }
        .main-wrapper .bat-low .bat-level-inner {
            background: linear-gradient(90deg,#ef4444,#f97316);
            animation: lowPulse 1.2s ease-in-out infinite;
        }
        @keyframes lowPulse { 0%{filter:brightness(.9)}50%{filter:brightness(1.18)}100%{filter:brightness(.9)} }
        
        .main-wrapper .bat-stripes {
            position:absolute; inset:2px; border-radius:8px; opacity:0; pointer-events:none;
            background-image: linear-gradient(45deg, rgba(255,255,255,.12) 25%, transparent 25%, transparent 50%, rgba(255,255,255,.12) 50%, rgba(255,255,255,.12) 75%, transparent 75%, transparent);
            background-size: 10px 10px;
            transition: opacity .3s;
        }
        .main-wrapper .bat-charging .bat-stripes { opacity:.8; }
        
        .main-wrapper .bat-percent-inline {
            position:absolute; inset:0; display:flex; align-items:center; justify-content:center;
            font-size:10px; font-weight:800; letter-spacing:.08em; color:#fff; 
            mix-blend-mode: difference; text-shadow:0 0 6px rgba(0,0,0,.35);
            pointer-events:none;
        }
        .dark .main-wrapper .bat-percent-inline { mix-blend-mode:normal; opacity:.85; }

        /* Aura + reflection for a luxurious feel */
        .main-wrapper .bat-shell::after {
            content:''; position:absolute; inset:-2px; border-radius:12px;
            background: linear-gradient(120deg, rgba(99,102,241,.35), rgba(34,211,238,.25), rgba(167,139,250,.35));
            opacity:.0; transition: opacity .3s;
            filter: blur(4px);
        }
        .main-wrapper .bat-shell:hover::after, 
        .main-wrapper .bat-charging::after { opacity:.45; }
        
        .main-wrapper .bat-aura {
            position:absolute; inset:-6px; border-radius:14px; 
            box-shadow: 0 0 30px rgba(99,102,241,.25), 0 0 18px rgba(34,211,238,.18);
            opacity:.0; transition: opacity .3s;
            pointer-events:none;
        }
        .main-wrapper .bat-charging .bat-aura { opacity:.6; }
        .main-wrapper .bat-low .bat-aura { 
            box-shadow: 0 0 26px rgba(239,68,68,.35), 0 0 16px rgba(249,115,22,.18);
            opacity:.5;
        }
        
        .main-wrapper .bat-reflection {
            position:absolute; inset:2px; border-radius:8px;
            background: linear-gradient(180deg, rgba(255,255,255,.22), rgba(255,255,255,.05));
            opacity:.18; transition: opacity .2s;
            pointer-events:none;
        }
        .main-wrapper .bat-shell:hover .bat-reflection { opacity:.28; }

        /* iPhone-like outline */
        .main-wrapper .bat-ios {
            position:absolute; inset:0; width:100%; height:100%; pointer-events:none;
            filter: drop-shadow(0 0 8px rgba(99,102,241,.25));
        }
        .main-wrapper .bat-charging .bat-ios rect { stroke:#10b981 !important; }
        .main-wrapper .bat-low .bat-ios rect { stroke:#ef4444 !important; }
    </style>
    <style>
        /* Simplified battery tuning (retain features, softer visuals) */
        .main-wrapper .bat-ios rect { stroke: rgba(255,255,255,.65); stroke-width: 2; }
        .dark .main-wrapper .bat-ios rect { stroke: rgba(255,255,255,.75); }
        .main-wrapper .bat-level-inner { animation-duration: 3.2s; filter: saturate(.95); }
        .main-wrapper .bat-percent-inline { font-size: 9px; text-shadow: 0 0 3px rgba(0,0,0,.25); }
        .main-wrapper .bat-aura { opacity: .25; }
        .main-wrapper .bat-shell:hover .bat-aura { opacity: .35; }
        .main-wrapper .bat-reflection { opacity: .12; }
        .main-wrapper .bat-shell:hover .bat-reflection { opacity: .18; }
        .main-wrapper .bat-tooltip { background: rgba(255,255,255,.06); border-color: rgba(255,255,255,.08); }
    </style>
    <style>
        /* Simple Elite Battery overrides */
        .main-wrapper .bat-shell {
            width: 84px; height: 20px; border-radius: 8px;
            border-width: 1px; border-color: rgba(255,255,255,.18);
            background: linear-gradient(180deg, rgba(255,255,255,0.22), rgba(255,255,255,0.08));
            box-shadow: 0 6px 16px rgba(99,102,241,.18);
        }
        .dark .main-wrapper .bat-shell {
            border-color: rgba(255,255,255,.14);
            background: rgba(255,255,255,.06);
            box-shadow: 0 8px 18px rgba(99,102,241,.24);
        }
        .main-wrapper .bat-tip {
            width: 5px; height: 10px; right: -5px; top: 5px; border-radius: 2px;
            background: rgba(99,102,241,.65);
            box-shadow: 0 0 6px rgba(99,102,241,.35);
        }
        .main-wrapper .bat-level-inner {
            background: linear-gradient(90deg, rgba(34,211,238,.5), rgba(99,102,241,.4));
            background-size: 200% 100%;
            animation: batShimmer 3.4s linear infinite;
        }
        .main-wrapper .bat-stripes { opacity: .6; background-size: 8px 8px; }
        .main-wrapper .bat-percent-inline { font-size: 9px; letter-spacing: .06em; }
        .main-wrapper .bat-aura { opacity: .22; box-shadow: 0 0 20px rgba(99,102,241,.18); }
        .main-wrapper .bat-reflection { opacity: .10; }
        .main-wrapper .bat-tooltip { background: rgba(255,255,255,.05); border-color: rgba(255,255,255,.06); }
    </style>
    <style>
        /* Normal battery icon: hide iOS overlay, keep features */
        .main-wrapper .bat-ios { display: none !important; }
    </style>
    <style>
        .main-wrapper nav .pl-4.border-l.border-slate-200 { display: none !important; }
        .main-wrapper .bat-tooltip { display: none !important; }
    </style>
    <style>
        .elite-nav { background: rgba(255,255,255,.65); backdrop-filter: blur(14px); border-bottom: 1px solid rgba(0,0,0,.04); }
        .dark .elite-nav { background: rgba(10,10,10,.6); border-bottom: 1px solid rgba(255,255,255,.06); }
        .nav-link { position: relative; display: inline-block; padding-bottom: 6px; }
        .nav-link::after { 
            content: ''; position: absolute; left: 0; right: 0; bottom: 0; 
            height: 2px; border-radius: 9999px;
            background: linear-gradient(90deg,#6366f1,#22d3ee,#a78bfa);
            transform: scaleX(0); transform-origin: left;
            opacity: .0;
            transition: transform .9s cubic-bezier(.2,.7,0,1), opacity .9s cubic-bezier(.2,.7,0,1);
            will-change: transform, opacity;
        }
        .nav-link:hover::after { transform: scaleX(1); opacity: 1; }
        .nav-link.active::after { transform: scaleX(1); opacity: 1; }
        @media (max-width: 1024px) {
            .nav-link { padding-bottom: 4px; }
            .nav-link::after { bottom: -1px; height: 1.5px; }
        }
        @media (min-width: 1024px) {
            .nav-link { padding-bottom: 10px; }
            .nav-link::after { height: 3px; bottom: 0; }
        }
        @media (prefers-reduced-motion: reduce) {
            .nav-link::after { transition: none; }
        }
    </style>
    <style>
        @media (max-width: 640px) {
            .hero-img { object-position: center top !important; }
        }
        @media (min-width: 1024px) {
            .hero-img { object-position: center !important; }
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-darkBg text-slate-900 dark:text-white font-sans">

    <div class="main-wrapper bg-slate-50 dark:bg-darkBg relative">

        <div x-show="showAccountModal" x-transition.opacity class="elite-alert-overlay">
            <div class="glass dark:bg-[#0a0a0a] border border-indigo-600/30 p-8 rounded-[2.5rem] w-[90%] max-w-[450px]" @click.away="showAccountModal = false" data-aos="zoom-in">
                <div class="flex flex-col items-center mb-6">
                    <div class="w-24 h-24 rounded-2xl overflow-hidden border-2 border-indigo-600 mb-4 shadow-2xl shadow-indigo-600/20">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($user_name) ?>&background=6366f1&color=fff&size=128" class="w-full h-full">
                    </div>
                    <h2 class="font-elite text-xl text-indigo-500 tracking-tighter uppercase">Elite Profile</h2>
                </div>

                <div class="space-y-4">
                    <div class="bg-white/5 dark:bg-white/5 p-4 rounded-2xl border border-white/10">
                        <p class="text-[8px] text-slate-400 uppercase font-black tracking-widest mb-1">Username Authority</p>
                        <p class="font-bold text-sm text-slate-900 dark:text-white"><?= htmlspecialchars($user_name) ?></p>
                    </div>
                    <div class="bg-white/5 dark:bg-white/5 p-4 rounded-2xl border border-white/10">
                        <p class="text-[8px] text-slate-400 uppercase font-black tracking-widest mb-1">Email Identification</p>
                        <p class="font-bold text-sm text-slate-900 dark:text-white"><?= htmlspecialchars($user_email) ?></p>
                    </div>
                    <div class="bg-white/5 dark:bg-white/5 p-4 rounded-2xl border border-white/10">
                        <p class="text-[8px] text-slate-400 uppercase font-black tracking-widest mb-1">Secret Access Key</p>
                        <div class="flex items-center justify-between">
                            <p class="font-bold text-sm text-slate-900 dark:text-white font-mono tracking-widest" x-text="showPassword ? '<?= htmlspecialchars($user_pass) ?>' : '••••••••'"></p>
                            <button @click="showPassword = !showPassword" class="text-indigo-500 hover:text-indigo-400 transition-colors">
                                <template x-if="!showPassword">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-width="2"/></svg>
                                </template>
                                <template x-if="showPassword">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 1.274-4.057 5.064-7 9.542-7 1.225 0 2.39.213 3.475.604M15 12a3 3 0 11-6 0 3 3 0 016 0zm6.364.364L12 12" stroke-width="2" stroke-linecap="round"/><path d="M3 3l18 18" stroke-width="2" stroke-linecap="round"/></svg>
                                </template>
                            </button>
                        </div>
                    </div>
                </div>

                <button @click="showAccountModal = false" class="w-full mt-8 btn-acquire py-3 rounded-xl font-elite text-[10px] uppercase tracking-[0.2em]">Close Terminal</button>
            </div>
        </div>

        <div x-show="showAdminAlert" x-transition.opacity class="elite-alert-overlay">
            <div class="elite-alert-box" @click.away="showAdminAlert = false" data-aos="zoom-in">
                <div class="w-20 h-20 bg-indigo-600/10 border border-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 15v2m0-6V7m0-4a9 9 0 110 18 9 9 0 010-18z" stroke-width="2" stroke-linecap="round"/></svg>
                </div>
                <h2 class="font-elite text-2xl text-white mb-4 tracking-tighter">ACCESS RESTRICTED</h2>
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest leading-relaxed mb-8">This action requires <span class="text-indigo-500">Master Authority</span> credentials. Your current clearance is insufficient.</p>
                <button @click="showAdminAlert = false" class="btn-acquire px-10 py-3 rounded-full font-elite text-[10px] uppercase tracking-widest">Acknowledge</button>
            </div>
        </div>

        <div x-show="isLoading" class="fixed inset-0 z-[1000] bg-white dark:bg-darkBg flex flex-col items-center justify-center">
            <?php include '_global_loader.php'; ?>
            <div class="mt-4 flex flex-col items-center">
                <div class="w-48 h-1 bg-slate-200 dark:bg-white/10 rounded-full overflow-hidden">
                    <div class="h-full bg-indigo-600 transition-all duration-300" :style="`width: ${loadProgress}%`"></div>
                </div>
                <p class="font-mono text-[10px] font-black italic mt-2" x-text="loadProgress + '%'"></p>
            </div>
        </div>
<!--  -->
        <nav class="sticky top-0 w-full z-[100] glass elite-nav py-4 px-6 md:px-16 flex justify-between items-center transition-all duration-500">
            <div class="flex items-center gap-10">
                <?php if(!$is_logged_in): ?>
                    <a href="login.php" class="logo-group flex items-center gap-3 relative overflow-hidden">
                        <div class="wind-sweep"></div>
                        <div class="w-9 h-9 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg group-hover:rotate-12 transition-all">
                            <span class="text-white font-black italic">E</span>
                        </div>
                        <div class="logo-container">
                            <span class="text-layer text-elite text-sm tracking-widest text-slate-900 dark:text-white">Elite Pro</span>
                            <span class="text-layer text-signin text-sm tracking-widest">Sign In →</span>
                        </div>
                    </a>
                <?php else: ?>
                    <a href="index.php" class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg">
                            <span class="text-white font-black italic">E</span>
                        </div>
                        <span class="font-bold text-sm uppercase tracking-widest text-slate-900 dark:text-white font-elite">Elite Pro</span>
                    </a>
                <?php endif; ?>

                <div class="hidden lg:flex items-center gap-8 text-[9px] font-bold uppercase tracking-[0.3em]">
                    <a href="index.php" class="nav-link <?= $current_page == 'index.php' ? 'active text-indigo-500' : 'text-slate-500 dark:text-slate-400' ?> hover:text-indigo-500">Home</a>
                    <a href="katalog.php" class="nav-link <?= $current_page == 'katalog.php' ? 'active text-indigo-500' : 'text-slate-500 dark:text-slate-400' ?> hover:text-indigo-500">Catalog</a>
                    <a href="testimoni.php" class="nav-link <?= $current_page == 'testimoni.php' ? 'active text-indigo-500' : 'text-slate-500 dark:text-slate-400' ?> hover:text-indigo-500">Testimonials</a>
                </div>
                
                <button class="lg:hidden p-2 rounded-lg border border-white/10 hover:bg-white/10 transition-all active:scale-95"
                        @click="showMobileMenu = !showMobileMenu" aria-label="Toggle Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
            </div>

            <div class="flex items-center gap-5">
                <button @click="darkMode = !darkMode" class="p-2 glass rounded-full hover:bg-indigo-600 hover:text-white transition-all duration-500 shadow-sm relative active:scale-90 overflow-hidden">
                    <div class="relative w-5 h-5">
                        <div :class="darkMode ? 'translate-y-10 opacity-0' : 'translate-y-0 opacity-100'" class="transition-all duration-500 absolute inset-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" stroke-width="2"/></svg>
                        </div>
                        <div :class="!darkMode ? '-translate-y-10 opacity-0' : 'translate-y-0 opacity-100'" class="transition-all duration-500 absolute inset-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M16.95 16.95l.707.707M7.05 7.05l.707.707M12 8a4 4 0 100 8 4 4 0 000-8z" stroke-width="2"/></svg>
                        </div>
                    </div>
                </button>

                <a href="cart.php" class="relative p-2 glass rounded-lg hover:bg-indigo-600 hover:text-white transition group">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-width="2"/></svg>
                    <span class="absolute -top-1 -right-1 bg-indigo-600 text-[9px] text-white w-4 h-4 flex items-center justify-center rounded-full font-bold">
                        <?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>
                    </span>
                </a>

                <div class="flex items-center gap-3 pl-4 border-l border-slate-200 dark:border-indigo-500/20">
                    <div class="flex items-center gap-2">
                        <div class="relative">
                            <div class="bat-shell bg-slate-100 dark:bg-white/5" @click="battery.saver = !battery.saver" :class="(battery.saver ? 'bat-saver-active ' : '') + (battery.charging ? 'bat-charging ' : '') + (battery.level <= 20 ? 'bat-low ' : '')">
                                <svg class="bat-ios" viewBox="0 0 100 36" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="iosBatteryGrad" x1="0" y1="0" x2="100" y2="36">
                                            <stop offset="0" stop-color="#6366f1"/>
                                            <stop offset="0.5" stop-color="#22d3ee"/>
                                            <stop offset="1" stop-color="#a78bfa"/>
                                        </linearGradient>
                                    </defs>
                                    <rect x="2" y="2" width="96" height="32" rx="9" stroke="url(#iosBatteryGrad)" stroke-width="3" opacity="0.9"/>
                                </svg>
                                <div class="bat-level-inner shadow-sm" :style="`width: ${battery.level}%`"
                                    :class="battery.saver ? 'bg-blue-500' : (battery.level >= 70 ? 'bg-emerald-500' : (battery.level >= 20 ? 'bg-yellow-400' : 'bg-rose-500'))">
                                </div>
                                
                                <div class="absolute left-0 top-0 h-full flex items-center justify-center pointer-events-none transition-all duration-700" 
                                     :style="`width: ${battery.level}%`" 
                                     style="padding: 2px;">
                                    <template x-if="battery.charging">
                                        <svg class="w-3 h-3 text-white shrink-0 drop-shadow-sm" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    </template>
                                    <template x-if="battery.saver && !battery.charging">
                                        <svg class="w-3 h-3 text-white shrink-0 drop-shadow-sm" fill="currentColor" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" stroke-width="2.5" stroke="white" fill="none"/></svg>
                                    </template>
                                </div>

                                <div class="bat-segments"></div>
                                <div class="bat-stripes"></div>
                                <div class="bat-aura"></div>
                                <div class="bat-reflection"></div>
                                <div class="bat-tip"></div>
                                <div class="bat-percent-inline" x-text="battery.level + '%'"></div>
                            </div>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-[10px] font-black font-elite leading-none" x-text="battery.level + '%'"></span>
                            <span x-show="battery.saver" x-transition.opacity class="text-[6px] text-blue-500 font-bold uppercase tracking-tighter mt-0.5">SAVER</span>
                        </div>
                        <div class="bat-tooltip hidden md:flex items-center gap-2 px-3 py-1 rounded-full border border-white/10 bg-white/5 text-[9px] font-bold uppercase tracking-widest ml-2">
                            <span x-text="battery.charging ? 'Charging' : (battery.saver ? 'Saver Mode' : 'Battery')"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400" x-show="battery.charging"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400" x-show="battery.saver && !battery.charging"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400" x-show="!battery.saver && !battery.charging"></span>
                        </div>
                    </div>
                </div>

                <div class="ml-2">
                    <?php if($is_logged_in): ?>
                        <div @click="showAccountModal = true" class="cursor-pointer flex items-center gap-3 bg-indigo-600/5 dark:bg-indigo-600/10 p-1 pr-3 rounded-xl border border-indigo-600/10 hover:border-indigo-600 transition-all group">
                            <div class="w-8 h-8 rounded-lg overflow-hidden border border-indigo-600 group-hover:scale-95 transition-transform">
                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($user_name) ?>&background=6366f1&color=fff" class="w-full h-full">
                            </div>
                            <p class="text-[10px] font-black uppercase italic hidden sm:block"><?= explode(' ', $user_name)[0] ?></p>
                            <a href="logout.php" @click.stop class="ml-1 text-red-500 hover:scale-110 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7" stroke-width="2" stroke-linecap="round"/></svg>
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="signup.php" class="bg-indigo-600 text-white px-5 py-2 rounded-lg font-black text-[9px] uppercase italic hover:bg-indigo-700 transition-all font-elite">Join Elite</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
        
        <div class="lg:hidden" x-show="showMobileMenu" x-transition.origin.top>
            <div class="px-6 md:px-16 py-3 bg-white/70 dark:bg-black/60 backdrop-blur-xl border-t border-black/5 dark:border-white/10">
                <div class="grid grid-cols-3 gap-3 text-[10px] font-black uppercase tracking-widest">
                    <a href="index.php" class="flex items-center justify-center gap-2 py-2 rounded-lg border border-white/10 hover:bg-white/10 transition <?= $current_page == 'index.php' ? 'text-indigo-500' : 'text-slate-600 dark:text-slate-300' ?>">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 11l9-7 9 7v8a2 2 0 01-2 2h-4a2 2 0 01-2-2V14H9v5a2 2 0 01-2 2H3v-8z" stroke-width="2"/></svg>
                        Home
                    </a>
                    <a href="katalog.php" class="flex items-center justify-center gap-2 py-2 rounded-lg border border-white/10 hover:bg-white/10 transition <?= $current_page == 'katalog.php' ? 'text-indigo-500' : 'text-slate-600 dark:text-slate-300' ?>">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 4h18M3 10h18M3 16h18" stroke-width="2"/></svg>
                        Catalog
                    </a>
                    <a href="testimoni.php" class="flex items-center justify-center gap-2 py-2 rounded-lg border border-white/10 hover:bg-white/10 transition <?= $current_page == 'testimoni.php' ? 'text-indigo-500' : 'text-slate-600 dark:text-slate-300' ?>">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 7h14M5 12h9M5 17h14" stroke-width="2"/></svg>
                        Testimonials
                    </a>
                </div>
            </div>
        </div>

        <section class="pt-12 pb-12 px-6 md:px-16">
            <div class="swiper eliteHeroSwiper rounded-[2.5rem] overflow-hidden h-[340px] sm:h-[360px] md:h-[440px] lg:h-[460px] xl:h-[480px] shadow-2xl relative">
                <div class="swiper-wrapper">
                    <?php 
                    $slides = [
                        ['title' => 'Signature', 'sub' => 'Collection', 'img' => 'https://i.pinimg.com/1200x/a5/99/22/a599222f37071e85b16b2d0d645a5fe5.jpg'],
                        ['title' => 'Futuristic', 'sub' => 'Design', 'img' => 'https://www.soccerbible.com/media/159417/f50-8-min.jpg?_gl=1*ve7fv1*_up*MQ..*_ga*NjM3MzAyMTI4LjE3NzA4NjAzOTE.*_ga_Y4X5CXH0G7*czE3NzA4NjAzODkkbzEkZzAkdDE3NzA4NjAzODkkajYwJGwwJGgxMjA4NTM2OTg2'],
                        ['title' => 'Unmatched', 'sub' => 'Quality', 'img' => 'https://ortuseightdev.id:8030/assets/dist/magazine/21x21_catalyst-series.jpg']
                    ];
                    foreach($slides as $i => $s): ?>
                    <div class="swiper-slide relative overflow-hidden group">
                        <div class="absolute inset-0 z-10 hero-gradient flex flex-col justify-center px-10 md:px-20">
                            <div class="floating">
                                <h2 class="text-indigo-400 font-bold uppercase tracking-[0.4em] text-[10px] mb-2 font-elite">Exclusive Release 2026</h2>
                                <h1 class="text-white text-4xl md:text-6xl font-bold uppercase leading-none tracking-tighter font-elite">
                                    <?= $s['title'] ?><br><span class="text-transparent" style="-webkit-text-stroke: 1px white;"><?= $s['sub'] ?></span>
                                </h1>
                            </div>
                        </div>
                        <picture>
                            <source media="(max-width: 640px)" srcset="<?= $s['img'] ?>?auto=format&fit=crop&w=800&q=80">
                            <img 
                                src="<?= $s['img'] ?>?auto=format&fit=crop&w=1600&q=80"
                                srcset="<?= $s['img'] ?>?auto=format&fit=crop&w=800&q=80 800w, <?= $s['img'] ?>?auto=format&fit=crop&w=1600&q=80 1600w"
                                sizes="100vw"
                                loading="<?= $i === 0 ? 'eager' : 'lazy' ?>"
                                decoding="async"
                                alt="<?= htmlspecialchars($s['title'].' '.$s['sub']) ?>"
                                class="w-full h-full object-cover object-center transition-transform duration-[2000ms] group-hover:scale-110 hero-img"
                            >
                        </picture>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="swiper-pagination"></div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
            </div>
        </section>

        <section class="max-w-full mx-auto px-6 pb-24">
            <div class="flex items-end justify-between mb-12" data-aos="fade-up">
                <div>
                    <h3 class="text-indigo-500 font-bold uppercase tracking-widest text-xs font-elite">Curated Assets</h3>
                    <h2 class="text-2xl md:text-3xl font-bold uppercase tracking-tighter text-slate-900 dark:text-white font-elite">New Arrivals</h2>
                </div>
                <div class="h-[1px] flex-1 mx-10 bg-gradient-to-r from-indigo-500/50 to-transparent hidden md:block"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
                <?php
                $res = mysqli_query($conn, "SELECT * FROM products ORDER BY id ASC");
                if ($res && mysqli_num_rows($res) > 0):
                    while ($p = mysqli_fetch_assoc($res)): ?>
                        <div class="group" data-aos="fade-up">
                            <div class="relative overflow-hidden rounded-[2rem] glass p-4 transition-all duration-500 hover:shadow-2xl">
                                <div class="relative h-64 overflow-hidden rounded-[1.5rem] mb-5">
                                    <div class="scan-line"></div> 
                                    <img src="<?= $p['image'] ?>" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                                    <div class="elite-label absolute top-3 right-3 text-white text-[7px] font-bold px-3 py-1 rounded-full uppercase italic shadow-lg font-elite">Elite Item</div>
                                    <a href="product_details.php?id=<?= $p['id'] ?>" aria-label="View Details"
                                       class="absolute bottom-3 left-3 w-11 h-11 rounded-full bg-white/10 dark:bg-white/10 border border-white/20 backdrop-blur-sm flex items-center justify-center text-white shadow-xl transition-all hover:scale-110 active:scale-95">
                                        <svg class="w-6 h-6 transition-transform duration-500 group-hover:rotate-12" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <defs>
                                                <linearGradient id="eliteGrad" x1="0" y1="0" x2="24" y2="24">
                                                    <stop offset="0" stop-color="#6366f1"/>
                                                    <stop offset="0.5" stop-color="#22d3ee"/>
                                                    <stop offset="1" stop-color="#a78bfa"/>
                                                </linearGradient>
                                            </defs>
                                            <circle cx="12" cy="12" r="9" stroke="url(#eliteGrad)" stroke-width="1.8" opacity="0.9"/>
                                            <circle cx="12" cy="12" r="3.5" fill="url(#eliteGrad)" opacity="0.6" class="animate-pulse"/>
                                            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7-10-7-10-7z" stroke="url(#eliteGrad)" stroke-width="1.6" fill="none" stroke-linecap="round" stroke-linejoin="round" opacity="0.85"/>
                                        </svg>
                                    </a>
                                </div>
                                <div class="px-2">
                                    <h4 class="font-bold uppercase tracking-tighter text-[10px] mb-1 text-slate-900 dark:text-white font-elite"><?= htmlspecialchars($p['name']) ?></h4>
                                    <p class="text-indigo-500 font-bold text-xs italic mb-1">IDR <?= number_format($p['price'], 0, ',', '.') ?></p>
                                    <p class="text-slate-400 font-bold text-[8px] uppercase tracking-widest mb-5 italic">Availability: <?= $p['stock'] ?> Units Left</p>
                                    <a @click="isLoading = true" href="index.php?add=<?= $p['id'] ?>" class="btn-acquire w-full block py-3 rounded-full font-bold text-center uppercase text-[8px] tracking-widest transition-all font-elite">Acquire Asset</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; 
                endif; ?>
            </div>
        </section>

        <div class="fixed bottom-8 right-8 z-[150]">
            <div x-show="openFab" x-transition class="absolute bottom-16 right-0 flex flex-col items-end gap-3">
                <a href="<?= $is_admin ? 'delete_product.php' : 'javascript:void(0)' ?>" 
                   @click="<?= !$is_admin ? 'showAdminAlert = true; openFab = false' : '' ?>"
                   class="perfect-circle-sm bg-indigo-600 text-white shadow-xl transition-all hover:scale-110 active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2" stroke-linecap="round"/></svg>
                </a>
                <a href="<?= $is_admin ? 'tambah_produk.php' : 'javascript:void(0)' ?>" 
                   @click="<?= !$is_admin ? 'showAdminAlert = true; openFab = false' : '' ?>"
                   class="perfect-circle-sm bg-indigo-600 text-white shadow-xl transition-all hover:scale-110 active:scale-95">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4" stroke-width="2.5" stroke-linecap="round"/></svg>
                </a>
            </div>

            <button @click="openFab = !openFab" 
                    :class="openFab ? 'rotate-[135deg]' : ''"
                    class="perfect-circle-sm bg-indigo-600 text-white shadow-2xl transition-all duration-500">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 6v12m6-6H6" stroke-width="3" stroke-linecap="round"/></svg>
            </button>
        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
        new Swiper('.eliteHeroSwiper', {
            loop: true,
            speed: 1000,
            autoplay: { delay: 5000 },
            pagination: { el: '.swiper-pagination', clickable: true },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
        });
    </script>
</body>
</html>
