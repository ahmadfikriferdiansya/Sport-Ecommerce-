<?php 
include 'config.php'; 
session_start();

$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isset($_SESSION['username']);

// Logika Tambah ke Keranjang
if (isset($_GET['add'])) {
    $id = $_GET['add'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header("Location: katalog.php?status=added");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('dark') === 'true', search: '' }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <title>THE VAULT | Elite Catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .glass { background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .dark .glass { background: rgba(0, 0, 0, 0.4); }
        .nav-active { color: #6366f1 !important; position: relative; }
        .nav-active::after { content: ''; position: absolute; bottom: -8px; left: 0; width: 100%; height: 2px; background: #6366f1; box-shadow: 0 0 12px #6366f1; }
        
        /* Wind Effect on Card Hover */
        .card-wind { position: absolute; height: 1px; background: linear-gradient(90deg, transparent, #6366f1, transparent); width: 100%; opacity: 0; pointer-events: none; }
        .group:hover .card-wind { opacity: 0.6; animation: windMove 0.5s infinite linear; }
        @keyframes windMove { 0% { transform: translateX(-100%); } 100% { transform: translateX(100%); } }
    </style>
</head>
<body class="bg-[#fcfcfc] dark:bg-[#020202] text-slate-900 dark:text-white transition-colors duration-500">

    <nav class="fixed w-full z-[100] glass py-5 px-6 md:px-16 flex justify-between items-center">
        <div class="flex items-center gap-12">
            <a href="index.php" class="flex items-center gap-4 group">
                <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg group-hover:rotate-12 transition-all">
                    <span class="text-white font-black italic">E</span>
                </div>
                <span class="font-black text-2xl italic uppercase tracking-tighter">Elite Pro</span>
            </a>
            <div class="hidden lg:flex items-center gap-10 text-[10px] font-black uppercase tracking-[0.4em]">
                <a href="index.php" class="<?= $current_page == 'index.php' ? 'nav-active' : '' ?>">Beranda</a>
                <a href="katalog.php" class="<?= $current_page == 'katalog.php' ? 'nav-active' : '' ?>">Katalog</a>
                <a href="testimoni.php" class="<?= $current_page == 'testimoni.php' ? 'nav-active' : '' ?>">Testimoni</a>
            </div>
        </div>
        <div class="flex items-center gap-6">
            <a href="cart.php" class="relative p-2.5 glass rounded-xl group hover:bg-indigo-600 transition-all">
                <svg class="w-6 h-6 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" stroke-width="2"/></svg>
                <span class="absolute -top-2 -right-2 bg-indigo-600 text-[10px] text-white w-5 h-5 flex items-center justify-center rounded-full font-bold">
                    <?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?>
                </span>
            </a>
            <button @click="darkMode = !darkMode; localStorage.setItem('dark', darkMode)" class="p-2 glass rounded-full">
                <span x-show="!darkMode">🌙</span><span x-show="darkMode">☀️</span>
            </button>
        </div>
    </nav>

    <header class="pt-40 pb-12 px-6 text-center">
        <h1 class="text-6xl md:text-8xl font-black italic uppercase tracking-tighter mb-8">The <span class="text-indigo-600">Vault</span></h1>
        <div class="max-w-xl mx-auto relative">
            <input type="text" x-model="search" placeholder="Search Masterpiece..." class="w-full glass py-5 px-10 rounded-2xl outline-none focus:border-indigo-600 transition-all italic font-bold uppercase tracking-widest text-xs">
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM products");
            while($p = mysqli_fetch_assoc($result)): ?>
                <div class="group relative" x-show="'<?= strtolower($p['name']) ?>'.includes(search.toLowerCase())">
                    <div class="relative overflow-hidden rounded-[2.5rem] glass p-3 transition-all duration-700 hover:-translate-y-4">
                        <div class="card-wind"></div>
                        <img src="<?= $p['image'] ?>" class="w-full h-80 object-cover rounded-[2rem] group-hover:scale-110 transition-transform duration-1000">
                        <div class="absolute inset-0 bg-indigo-950/40 opacity-0 group-hover:opacity-100 transition-all flex items-center justify-center p-8">
                            <a href="katalog.php?add=<?= $p['id'] ?>" class="w-full bg-white text-black py-4 rounded-xl font-black text-center uppercase italic text-[10px] hover:bg-indigo-600 hover:text-white transition-all">Acquire Item</a>
                        </div>
                    </div>
                    <div class="mt-6 px-4 flex justify-between items-start">
                        <div>
                            <h4 class="font-black uppercase italic tracking-tighter text-xl"><?= $p['name'] ?></h4>
                            <p class="text-indigo-500 font-black italic">IDR <?= number_format($p['price'], 0, ',', '.') ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </main>
</body>
</html>