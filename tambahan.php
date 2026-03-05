<?php 
include 'config.php'; 

// Inisialisasi Keranjang
if (!isset($_SESSION['cart'])) { $_SESSION['cart'] = []; }

// Logika Tambah ke Keranjang
if (isset($_GET['add'])) {
    $id = $_GET['add'];
    $_SESSION['cart'][$id] = ($_SESSION['cart'][$id] ?? 0) + 1;
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('dark') === 'true' }" 
      :class="{ 'dark': darkMode }" 
      x-init="$watch('darkMode', val => localStorage.setItem('dark', val))">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELITE PRO | Ultimate Luxury Hub</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { colors: { darkBg: '#050505', eliteIndigo: '#6366f1' } } }
        }
    </script>

    <style>
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(25px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .dark .glass { background: rgba(0, 0, 0, 0.4); }
        .logo-elite:hover { transform: rotate(-10deg) scale(1.1); filter: drop-shadow(0 0 15px #6366f1); }
        .swiper-button-next, .swiper-button-prev { color: white !important; transform: scale(0.6); }
        body { transition: background-color 0.5s; scroll-behavior: smooth; }
        .gradient-text { background: linear-gradient(to right, #6366f1, #ec4899); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    </style>
</head>
<body class="bg-[#fcfcfc] dark:bg-darkBg text-slate-900 dark:text-slate-100 font-sans">

    <nav class="fixed w-full z-[100] glass py-4 px-6 md:px-16 flex justify-between items-center transition-all duration-500">
        <a href="login.php" class="group flex items-center gap-4">
            <div class="logo-elite w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
                <span class="text-white font-black italic">E</span>
            </div>
            <div class="hidden md:block">
                <h1 class="font-black text-xl italic uppercase tracking-tighter">Elite Pro.</h1>
            </div>
        </a>

        <div class="hidden lg:flex flex-1 max-w-md mx-10">
            <input type="text" placeholder="Search luxury items..." class="w-full bg-gray-100 dark:bg-white/5 border border-transparent focus:border-indigo-500 py-2 px-6 rounded-full text-sm outline-none transition-all">
        </div>

        <div class="flex items-center gap-6">
            <button @click="darkMode = !darkMode" class="p-2 glass rounded-full shadow-lg">
                <span x-show="!darkMode">🌙</span><span x-show="darkMode">☀️</span>
            </button>
            
            <a href="cart.php" class="relative group p-2 glass rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span class="absolute -top-1 -right-1 bg-indigo-600 text-[9px] text-white w-4 h-4 flex items-center justify-center rounded-full font-bold">
                    <?= array_sum($_SESSION['cart']) ?>
                </span>
            </a>

            <?php if(isset($_SESSION['username'])): ?>
                <div class="flex flex-col text-right hidden md:block">
                    <span class="text-[10px] text-indigo-500 font-bold uppercase italic tracking-widest">Active Member</span>
                    <span class="text-xs font-black uppercase"><?= explode(' ', $_SESSION['username'])[0] ?></span>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <div class="pt-24 pb-10 px-6 md:px-16 relative group">
        <div class="absolute inset-0 z-10 flex items-center px-16 md:px-32 pointer-events-none">
            <div class="max-w-2xl text-white animate__animated animate__fadeInLeft">
                <h2 class="text-6xl md:text-8xl font-black italic uppercase leading-none drop-shadow-2xl">
                    Elite <br> <span class="gradient-text">Selection.</span>
                </h2>
                <p class="mt-4 text-gray-200 font-medium italic tracking-[0.3em] uppercase hidden md:block">Masterpiece of 2026 Collection</p>
                <button class="mt-8 bg-white text-black px-10 py-4 rounded-2xl font-black uppercase italic text-xs hover:bg-indigo-600 hover:text-white transition pointer-events-auto">Shop Now →</button>
            </div>
        </div>

        <div class="swiper eliteSwiper rounded-[3.5rem] overflow-hidden shadow-2xl h-[450px] md:h-[650px]">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=1600" class="w-full h-full object-cover brightness-[0.6]"></div>
                <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1600" class="w-full h-full object-cover brightness-[0.6]"></div>
                <div class="swiper-slide"><img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=1600" class="w-full h-full object-cover brightness-[0.6]"></div>
            </div>
            <div class="swiper-button-next opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="swiper-button-prev opacity-0 group-hover:opacity-100 transition-opacity"></div>
            <div class="swiper-pagination"></div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 mb-16">
        <div class="bg-indigo-600 rounded-[2rem] p-8 flex flex-col md:flex-row justify-between items-center text-white gap-6">
            <div class="flex items-center gap-6">
                <span class="text-4xl">⚡</span>
                <div>
                    <h4 class="font-black italic uppercase text-2xl tracking-tighter">Elite Flash Sale</h4>
                    <p class="text-indigo-200 text-sm">Berakhir dalam kurun waktu terbatas</p>
                </div>
            </div>
            <div class="flex gap-4 text-center">
                <div class="bg-black/20 px-6 py-2 rounded-xl border border-white/10"><span class="block text-xl font-bold">12</span><span class="text-[10px] uppercase">Jam</span></div>
                <div class="bg-black/20 px-6 py-2 rounded-xl border border-white/10"><span class="block text-xl font-bold">45</span><span class="text-[10px] uppercase">Min</span></div>
                <div class="bg-black/20 px-6 py-2 rounded-xl border border-white/10"><span class="block text-xl font-bold">30</span><span class="text-[10px] uppercase">Det</span></div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 mb-12 flex gap-4 overflow-x-auto pb-4 no-scrollbar">
        <button class="bg-indigo-600 text-white px-8 py-3 rounded-2xl font-black text-xs uppercase italic whitespace-nowrap">All Items</button>
        <button class="glass px-8 py-3 rounded-2xl font-black text-xs uppercase italic whitespace-nowrap hover:bg-indigo-600 hover:text-white transition">Watches</button>
        <button class="glass px-8 py-3 rounded-2xl font-black text-xs uppercase italic whitespace-nowrap hover:bg-indigo-600 hover:text-white transition">Fashion</button>
        <button class="glass px-8 py-3 rounded-2xl font-black text-xs uppercase italic whitespace-nowrap hover:bg-indigo-600 hover:text-white transition">Tech</button>
    </div>

    <section class="max-w-7xl mx-auto px-6 py-10">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <?php
            $result = mysqli_query($conn, "SELECT * FROM products");
            while($p = mysqli_fetch_assoc($result)): ?>
                <div class="group" data-aos="fade-up">
                    <div class="relative overflow-hidden rounded-[2.5rem] glass p-3 transition-all duration-700 hover:-translate-y-3">
                        <img src="<?= $p['image'] ?>" class="w-full h-72 object-cover rounded-[2rem] transition-transform duration-1000 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-all flex flex-col items-center justify-center p-6 gap-3">
                            <a href="index.php?add=<?= $p['id'] ?>" class="w-full bg-white text-black py-4 rounded-xl font-black text-center uppercase italic text-xs hover:bg-indigo-600 hover:text-white transition">Add To Bag</a>
                            <button class="w-full glass text-white py-4 rounded-xl font-black text-center uppercase italic text-xs border border-white/20">Quick View</button>
                        </div>
                    </div>
                    <div class="mt-4 px-2">
                        <h4 class="font-black uppercase italic tracking-tighter text-lg truncate"><?= $p['name'] ?></h4>
                        <p class="text-indigo-500 font-black text-sm">IDR <?= number_format($p['price'], 0, ',', '.') ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-32">
        <div class="glass rounded-[4rem] p-12 md:p-20 text-center relative overflow-hidden">
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-indigo-600/20 rounded-full blur-[80px]"></div>
            <div class="relative z-10">
                <h2 class="text-4xl md:text-5xl font-black italic uppercase tracking-tighter mb-4">Elite Newsletter.</h2>
                <p class="text-gray-500 mb-10 uppercase tracking-[0.3em] text-[10px] font-bold">Dapatkan info koleksi terbatas sebelum orang lain.</p>
                <div class="max-w-md mx-auto flex gap-4 bg-white dark:bg-black/20 p-2 rounded-3xl border border-gray-100 dark:border-white/10 shadow-xl">
                    <input type="email" placeholder="Email elit anda..." class="bg-transparent flex-1 px-6 outline-none text-sm">
                    <button class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black text-xs uppercase italic hover:bg-indigo-500 transition">Join</button>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
        const swiper = new Swiper(".eliteSwiper", {
            loop: true,
            navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
            pagination: { el: ".swiper-pagination", clickable: true },
            autoplay: false, // Mematikan autoplay agar user slide manual
            effect: 'fade', // Efek transisi yang lebih mewah
            fadeEffect: { crossFade: true }
        });
    </script>
</body>
</html>