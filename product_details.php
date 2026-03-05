<?php
include 'config.php';
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;
if ($id > 0) {
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
    $product = mysqli_fetch_assoc($res);
}
?>
<!DOCTYPE html>
<html lang="en" x-data="{ darkMode: localStorage.getItem('dark') === 'true' }" :class="{ 'dark': darkMode }" x-init="$watch('darkMode', v => localStorage.setItem('dark', v))">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELITE PRO | Product Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syncopate:wght@400;700&family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255,255,255,0.05); backdrop-filter: blur(18px); border: 1px solid rgba(255,255,255,0.08); }
        .dark .glass { background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); }
        .light .glass { background: #ffffff; border-color: #e5e7eb; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 dark:bg-[#050505] text-slate-900 dark:text-white">
    <div class="max-w-6xl mx-auto px-6 py-10">
        <div class="flex items-center justify-between mb-8" data-aos="fade-down">
            <a href="index.php" class="inline-flex items-center gap-2 px-5 py-2 rounded-full border border-white/20 bg-white/5 text-[10px] font-black uppercase tracking-widest text-slate-900 dark:text-white hover:bg-white/10 hover:border-indigo-500/40 transition-all shadow-lg">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M15 18l-6-6 6-6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Back to Home
            </a>
            <span class="font-elite text-xs uppercase tracking-[0.3em] text-indigo-600 dark:text-indigo-400">Elite Details</span>
        </div>

        <?php if ($product): ?>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="glass rounded-[2rem] overflow-hidden p-6" data-aos="zoom-in">
                <div class="relative">
                    <div class="absolute -inset-1 rounded-[1.8rem] bg-gradient-to-r from-indigo-500/10 to-transparent blur opacity-30"></div>
                    <img src="<?= htmlspecialchars($product['image']) ?>" class="relative w-full h-[420px] object-cover rounded-[1.5rem] shadow-2xl">
                </div>
            </div>
            <div class="glass rounded-[2rem] p-8" data-aos="fade-left">
                <h1 class="text-2xl md:text-3xl font-bold uppercase tracking-tighter font-elite mb-2"><?= htmlspecialchars($product['name']) ?></h1>
                <p class="text-indigo-600 dark:text-indigo-400 font-black italic text-lg mb-4">IDR <?= number_format($product['price'], 0, ',', '.') ?></p>

                <div class="grid grid-cols-2 gap-6 mt-6">
                    <div class="rounded-2xl p-5 border border-white/10 bg-white/5 dark:border-white/10 dark:bg-white/5">
                        <p class="text-[8px] uppercase font-bold tracking-widest text-slate-500 dark:text-slate-400 mb-2">Stock Available</p>
                        <p class="text-xl font-mono font-bold"><?= (int)$product['stock'] ?> <span class="text-[10px] text-slate-500 dark:text-slate-400">pcs</span></p>
                    </div>
                    <div class="rounded-2xl p-5 border border-white/10 bg-white/5 dark:border-white/10 dark:bg-white/5">
                        <p class="text-[8px] uppercase font-bold tracking-widest text-slate-500 dark:text-slate-400 mb-2">Product ID</p>
                        <p class="text-xl font-mono font-bold">#<?= (int)$product['id'] ?></p>
                    </div>
                </div>

                <div class="mt-8">
                    <a href="index.php?add=<?= (int)$product['id'] ?>" class="btn-acquire inline-block px-8 py-3 rounded-full font-bold uppercase text-[9px] tracking-widest bg-indigo-600 text-white hover:bg-indigo-500 transition-all">Add to Cart</a>
                </div>
            </div>
        </div>
        <?php else: ?>
            <div class="glass rounded-[2rem] p-10 text-center" data-aos="fade-up">
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-red-400">Product not found</p>
                <a href="index.php" class="mt-6 inline-block px-8 py-3 rounded-full font-bold uppercase text-[9px] tracking-widest bg-white text-black hover:invert transition-all">Go Back</a>
            </div>
        <?php endif; ?>
    </div>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
</body>
</html>
