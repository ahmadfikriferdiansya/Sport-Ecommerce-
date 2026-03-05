<?php 
include 'config.php'; 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// --- AJAX HANDLER ---
if (isset($_GET['ajax_update'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $act = $_GET['update'];
    
    if (isset($_SESSION['cart'][$id])) {
        if ($act == 'plus') $_SESSION['cart'][$id]++;
        if ($act == 'minus' && $_SESSION['cart'][$id] > 1) $_SESSION['cart'][$id]--;
        if ($act == 'remove') unset($_SESSION['cart'][$id]);
    }
    
    $subtotal = 0; $total_qty = 0; $item_total_price = 0; $current_qty = 0;
    
    if (!empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $pid => $qty) {
            $pid_safe = mysqli_real_escape_string($conn, $pid);
            $res = mysqli_query($conn, "SELECT price FROM products WHERE id = '$pid_safe'");
            if($p = mysqli_fetch_assoc($res)) {
                $price = (float)$p['price'];
                $subtotal += ($price * $qty);
                $total_qty += $qty;
                if($pid == $id) {
                    $item_total_price = $price * $qty;
                    $current_qty = $qty;
                }
            }
        }
    }
    
    $ongkir = ($subtotal == 0) ? 0 : ($subtotal > 6000000 ? 0 : ($total_qty == 1 ? 25000 : 50000));
    $grand_total = $subtotal + $ongkir;

    header('Content-Type: application/json');
    echo json_encode([
        'new_qty' => $current_qty,
        'item_total' => 'IDR ' . number_format($item_total_price, 0, ',', '.'),
        'subtotal' => 'IDR ' . number_format($subtotal, 0, ',', '.'),
        'ongkir' => ($ongkir == 0) ? 'IDR 0' : 'IDR ' . number_format($ongkir, 0, ',', '.'),
        'grand_total' => 'IDR ' . number_format($grand_total, 0, ',', '.'),
        'is_empty' => empty($_SESSION['cart'])
    ]);
    exit;
}

$initial_subtotal = 0;
$initial_qty = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $pid_safe = mysqli_real_escape_string($conn, $pid);
        $res = mysqli_query($conn, "SELECT price FROM products WHERE id = '$pid_safe'");
        if($p = mysqli_fetch_assoc($res)) {
            $initial_subtotal += ((float)$p['price'] * $qty);
            $initial_qty += $qty;
        }
    }
}
$ong_init = ($initial_subtotal == 0) ? 0 : ($initial_subtotal > 6000000 ? 0 : ($initial_qty == 1 ? 25000 : 50000));
?>

<!DOCTYPE html>
<html lang="id" x-data="cartSystem()" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELITE PRO | Command Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { 
                extend: { 
                    colors: { darkBg: '#020202', eliteIndigo: '#6366f1' },
                    fontFamily: { modern: ['Plus Jakarta Sans', 'sans-serif'], mono: ['JetBrains Mono', 'monospace'] }
                } 
            }
        }
    </script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; transition: background 0.4s ease; background-image: radial-gradient(circle at 2px 2px, rgba(99, 102, 241, 0.05) 1px, transparent 0); background-size: 40px 40px; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .dark .glass { background: rgba(10, 10, 10, 0.7); border: 1px solid rgba(255, 255, 255, 0.05); }
        .elite-logo { color: #6366f1; background: linear-gradient(90deg, #6366f1, #a855f7, #ffffff, #6366f1); background-size: 200% auto; -webkit-background-clip: text; -webkit-text-fill-color: transparent; animation: shine 3s linear infinite; text-shadow: 0 0 15px rgba(99, 102, 241, 0.3); }
        @keyframes shine { to { background-position: 200% center; } }
        .radar { width: 150px; height: 150px; border: 1px solid rgba(99, 102, 241, 0.2); border-radius: 50%; position: relative; overflow: hidden; }
        .radar::after { content: ""; position: absolute; width: 50%; height: 50%; background: linear-gradient(45deg, rgba(99, 102, 241, 0.4) 0%, transparent 100%); top: 0; left: 0; transform-origin: bottom right; animation: scan 3s linear infinite; }
        @keyframes scan { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .btn-commit { position: relative; background: transparent; color: #6366f1; border: 1px solid #6366f1; overflow: hidden; z-index: 1; transition: all 0.4s ease; }
        .btn-commit::after { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: #6366f1; z-index: -1; transition: left 0.5s cubic-bezier(0.8, 0, 0.2, 1); }
        .btn-commit:hover::after { left: 0; }
        .btn-commit:hover { color: white; box-shadow: 0 0 20px rgba(99, 102, 241, 0.4); }
        .qty-pop { animation: pop 0.3s ease; }
        @keyframes pop { 50% { transform: scale(1.3); color: #6366f1; } }
        .reveal-empty { animation: eliteReveal 1s cubic-bezier(0.19, 1, 0.22, 1) forwards; }
        @keyframes eliteReveal {
            0% { opacity: 0; transform: translateY(30px) scale(0.95); filter: blur(10px); }
            100% { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
        }
    </style>
</head>
<body class="bg-[#fcfcfc] dark:bg-darkBg text-slate-900 dark:text-gray-100 min-h-screen">

    <?php include '_global_loader.php'; ?>

    <nav class="fixed w-full z-50 px-8 top-8">
        <div class="max-w-5xl mx-auto flex justify-between items-center glass p-4 rounded-3xl shadow-2xl border border-indigo-500/10">
            <div class="flex items-center gap-6">
                <a href="index.php" class="text-2xl font-black uppercase tracking-[0.2em] elite-logo">Elite Pro</a>
                <div class="hidden md:flex items-center px-4 py-1.5 bg-gray-100 dark:bg-white/5 rounded-full border border-black/5 dark:border-white/5">
                    <span class="w-2 h-2 bg-indigo-500 rounded-full animate-pulse mr-3"></span>
                    <span class="font-mono text-[11px] font-bold tracking-widest opacity-70" x-data="{ time: '' }" x-init="setInterval(() => time = new Date().toLocaleTimeString(), 1000)" x-text="time"></span>
                </div>
            </div>
            
            <div class="flex items-center gap-8">
                <a href="index.php" class="hidden sm:block text-[9px] font-bold uppercase tracking-[0.4em] text-gray-400 hover:text-eliteIndigo transition-all group">
                    Back to home page
                    <span class="block h-[1px] w-0 bg-eliteIndigo group-hover:w-full transition-all duration-500"></span>
                </a>
                <button @click="toggleDark()" class="text-xl p-2 rounded-xl hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                    <span x-text="darkMode ? '☀️' : '🌙'"></span>
                </button>
            </div>
        </div>
    </nav>

    <main class="pt-40 pb-20 px-8 max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div class="lg:col-span-2 space-y-10">
            <div class="border-l-4 border-eliteIndigo pl-6">
                <p class="text-[10px] uppercase tracking-[0.5em] text-eliteIndigo font-bold mb-1">Authenticated Registry</p>
                <h1 class="text-4xl font-extrabold tracking-tight uppercase">Cart Assets</h1>
            </div>

            <div class="space-y-6" id="cart-list">
                <?php 
                $subtotal = 0; $total_qty = 0;
                if (!empty($_SESSION['cart'])):
                    foreach ($_SESSION['cart'] as $id => $qty):
                        $pid_safe = mysqli_real_escape_string($conn, $id);
                        $res = mysqli_query($conn, "SELECT * FROM products WHERE id = '$pid_safe'");
                        if($p = mysqli_fetch_assoc($res)):
                            $price = (float)$p['price'];
                            $subtotal += ($price * $qty);
                            $total_qty += $qty;
                ?>
                <div class="glass p-6 rounded-[2rem] flex flex-col md:flex-row items-center gap-8 group transition-all duration-500 hover:scale-[1.01] hover:shadow-xl" id="item-row-<?= $id ?>">
                    <div class="relative overflow-hidden rounded-2xl bg-gray-50 dark:bg-white/5">
                        <img src="<?= $p['image'] ?>" class="w-24 h-24 object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    
                    <div class="flex-1">
                        <h3 class="text-[11px] font-bold uppercase tracking-[0.3em] text-gray-500 dark:text-gray-400 mb-2"><?= $p['name'] ?></h3>
                        <p class="text-[10px] font-mono opacity-50 mb-4">Unit Price: IDR <?= number_format($price, 0, ',', '.') ?></p>
                        
                        <div class="flex items-center gap-4">
                            <button @click="updateQty('<?= $id ?>', 'minus')" class="w-9 h-9 rounded-xl border border-gray-200 dark:border-white/10 flex items-center justify-center hover:bg-eliteIndigo hover:text-white transition-all shadow-sm">-</button>
                            <span class="font-mono font-bold text-lg min-w-[30px] text-center" id="qty-<?= $id ?>"><?= $qty ?></span>
                            <button @click="updateQty('<?= $id ?>', 'plus')" class="w-9 h-9 rounded-xl border border-gray-200 dark:border-white/10 flex items-center justify-center hover:bg-eliteIndigo hover:text-white transition-all shadow-sm">+</button>
                        </div>
                    </div>

                    <div class="text-center md:text-right">
                        <p class="text-[9px] uppercase font-bold tracking-widest opacity-40 mb-1">Asset Subtotal</p>
                        <p class="font-mono font-bold text-xl mb-4 text-eliteIndigo" id="price-<?= $id ?>">IDR <?= number_format($price * $qty, 0, ',', '.') ?></p>
                        <button @click="updateQty('<?= $id ?>', 'remove')" class="text-[8px] font-bold uppercase tracking-[0.4em] px-5 py-2 border border-red-500/20 text-red-500 hover:bg-red-500 hover:text-white transition-all rounded-lg">Discard Asset</button>
                    </div>
                </div>
                <?php endif; endforeach; ?>
                <?php endif; ?>

                <div id="empty-state" class="<?= !empty($_SESSION['cart']) ? 'hidden opacity-0' : 'reveal-empty' ?> flex flex-col items-center justify-center py-28 glass rounded-[3rem] border-2 border-dashed border-indigo-500/20">
                    <div class="radar mb-8 flex items-center justify-center">
                        <div class="w-4 h-4 bg-indigo-500 rounded-full animate-ping"></div>
                    </div>
                    <div class="text-center">
                        <p class="text-[11px] font-bold uppercase tracking-[0.6em] text-eliteIndigo mb-3">Scanning for Assets...</p>
                        <p class="text-[9px] uppercase tracking-widest opacity-40 mb-10">No authorized products detected in session</p>
                    </div>
                    <a href="index.php" class="px-12 py-4 bg-eliteIndigo text-white rounded-full text-[10px] font-bold uppercase tracking-[0.3em] hover:shadow-[0_0_30px_rgba(99,102,241,0.5)] transition-all transform hover:scale-105">Re-Authorize Vault</a>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="glass p-10 rounded-[2.5rem] sticky top-40 border-t-4 border-t-eliteIndigo shadow-2xl">
                <h2 class="text-[10px] font-bold uppercase tracking-[0.5em] text-eliteIndigo mb-10">Final Settlement</h2>
                <div class="space-y-6">
                    <div class="flex justify-between items-center opacity-60">
                        <span class="text-[10px] uppercase font-bold tracking-widest">Base Asset</span>
                        <span class="font-mono font-bold text-sm" id="summ-sub">IDR <?= number_format($initial_subtotal, 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between items-center opacity-60">
                        <span class="text-[10px] uppercase font-bold tracking-widest">Logistics</span>
                        <span class="font-mono font-bold text-sm" id="summ-ship">IDR <?= number_format($ong_init, 0, ',', '.') ?></span>
                    </div>
                    <div class="pt-8 border-t border-gray-100 dark:border-white/5">
                        <p class="text-[9px] font-bold uppercase tracking-[0.4em] mb-3 opacity-40">Grand Authorization</p>
                        <span class="text-3xl font-black tracking-tighter block mb-10 font-mono text-eliteIndigo" id="summ-total">IDR <?= number_format(($initial_subtotal + $ong_init), 0, ',', '.') ?></span>
                        <button class="btn-commit w-full py-6 rounded-2xl text-[10px] font-bold uppercase tracking-[0.4em]">Commit Transaction</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function cartSystem() {
            return {
                darkMode: localStorage.getItem('dark') === 'true',
                toggleDark() {
                    this.darkMode = !this.darkMode;
                    localStorage.setItem('dark', this.darkMode);
                    document.documentElement.classList.toggle('dark', this.darkMode);
                },
                async updateQty(id, action) {
                    try {
                        const response = await fetch(`cart.php?ajax_update=1&id=${id}&update=${action}`);
                        const data = await response.json();
                        
                        const qtyElement = document.getElementById(`qty-${id}`);
                        if (qtyElement) {
                            qtyElement.classList.remove('qty-pop');
                            void qtyElement.offsetWidth;
                            qtyElement.classList.add('qty-pop');
                            qtyElement.innerText = data.new_qty;
                        }

                        if (action === 'remove' || data.is_empty) {
                            const row = document.getElementById(`item-row-${id}`);
                            if(row) {
                                row.style.opacity = '0';
                                row.style.transform = 'translateX(-50px) scale(0.9)';
                                row.style.filter = 'blur(10px)';
                                setTimeout(() => row.remove(), 500);
                            }
                        } else {
                            const priceElement = document.getElementById(`price-${id}`);
                            if (priceElement) priceElement.innerText = data.item_total;
                        }

                        document.getElementById('summ-sub').innerText = data.subtotal;
                        document.getElementById('summ-ship').innerText = data.ongkir;
                        document.getElementById('summ-total').innerText = data.grand_total;

                        if (data.is_empty) {
                            setTimeout(() => {
                                const emptyState = document.getElementById('empty-state');
                                emptyState.classList.remove('hidden');
                                void emptyState.offsetWidth;
                                emptyState.classList.add('reveal-empty');
                            }, 600);
                        }
                    } catch (e) { console.error("Elite Sync Error"); }
                }
            }
        }
    </script>
</body>
</html>