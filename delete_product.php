<?php
include 'config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$is_admin = (isset($_SESSION['email']) && $_SESSION['email'] === ADMIN_EMAIL);
if (!$is_admin) {
    header("Location: index.php?error=unauthorized");
    exit;
}

$message = "";
$error_reason = "";

// --- LOGIKA DELETE PRODUK ---
if (isset($_POST['confirm_delete'])) {
    $id_to_delete = $_POST['product_id'];
    $res = mysqli_query($conn, "SELECT image FROM products WHERE id = $id_to_delete");
    $data = mysqli_fetch_assoc($res);
    
    if ($data) {
        if (file_exists($data['image'])) { unlink($data['image']); } 
        if (mysqli_query($conn, "DELETE FROM products WHERE id = $id_to_delete")) {
            $message = "success_delete";
        } else {
            $message = "error_db";
            $error_reason = "DATABASE ERROR: Failed to remove asset.";
        }
    }
}

$selected_product = null;
if (isset($_GET['select_id'])) {
    $sid = intval($_GET['select_id']);
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $sid");
    $selected_product = mysqli_fetch_assoc($res);
}
$current_step = 1;
if ($selected_product) { $current_step = 2; }
if ($message == "success_delete") { $current_step = 3; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELITE ADMIN | Asset Deletion</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700;900&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-color: #050505;
            --nav-bg: rgba(255, 255, 255, 0.05);
            --card-bg: rgba(255, 255, 255, 0.02);
            --text-color: #ffffff;
            --text-dim: rgba(255, 255, 255, 0.4);
            --border-color: rgba(255, 255, 255, 0.1);
            --accent-red: #ef4444;
        }

        .light-mode {
            --bg-color: #f3f4f6;
            --nav-bg: rgba(255, 255, 255, 0.9);
            --card-bg: #ffffff;
            --text-color: #111827;
            --text-dim: #6b7280;
            --border-color: #d1d5db;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'Inter', sans-serif;
            margin: 0; padding: 0;
            height: 100vh;
            overflow: hidden; 
            display: flex;
            flex-direction: column;
        }

        #loader-overlay {
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%;
            background: var(--bg-color);
            display: flex; justify-content: center; align-items: center;
            z-index: 9999;
        }

        .navbar-wrapper {
            position: relative; width: 100%; height: 100px;
            display: flex; align-items: center; justify-content: center; z-index: 1000;
        }

        .navbar-container {
            width: 90%; max-width: 1100px;
            background: var(--nav-bg); backdrop-filter: blur(20px);
            border-radius: 100px; border: 1px solid var(--border-color);
            padding: 12px 30px; display: flex; align-items: center; justify-content: space-between;
        }

        .elite-pro-logo {
            font-weight: 900; font-size: 24px; letter-spacing: 2px;
            background: linear-gradient(90deg, #6366f1 25%, #fff 50%, #6366f1 75%);
            background-size: 200% auto; -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            animation: shimmer 3s linear infinite;
        }
        @keyframes shimmer { to { background-position: 200% center; } }

        .glass-card { background: var(--card-bg); border: 1px solid var(--border-color); }

        .main-wrapper {
            display: grid; grid-template-columns: 320px 1fr;
            max-width: 1150px; margin: 25px auto 40px;
            gap: 25px; padding: 0 24px;
            flex-grow: 1; overflow: hidden;
        }
        .stepper { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; margin-bottom: 12px; grid-column: 1 / -1; }
        .step { display:flex; align-items:center; gap:10px; padding:10px 14px; border-radius:14px; border:1px solid var(--border-color); background: var(--card-bg); }
        .step .dot { width: 10px; height: 10px; border-radius: 9999px; background: var(--text-dim); }
        .step.active { border-color: #6366f1; box-shadow: 0 10px 24px rgba(99,102,241,.15); }
        .step.active .dot { background: #6366f1; }
        .link-elite { position: relative; }
        .link-elite::after { content:''; position:absolute; left:0; bottom:-2px; height:2px; width:0; background: linear-gradient(90deg,#6366f1,#22d3ee,#a78bfa); transition: width .25s; border-radius:9999px; }
        .link-elite:hover::after { width:100%; }

        .selection-entry { animation: slideUpFade 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .cancel-sequence { animation: eliteExit 0.5s cubic-bezier(0.4, 0, 0.2, 1) forwards !important; }
        @keyframes eliteExit {
            to { opacity: 0; transform: scale(0.95) translateY(-20px); filter: blur(15px); }
        }

        .btn-terminate {
            position: relative; border: 1px solid var(--accent-red);
            color: var(--accent-red); overflow: hidden; transition: 0.4s;
            box-shadow: 0 0 15px rgba(239, 68, 68, 0.1);
        }
        .btn-terminate:hover {
            background: var(--accent-red); color: white;
            box-shadow: 0 0 25px rgba(239, 68, 68, 0.3);
            transform: translateY(-2px);
        }

        .asset-item { transition: 0.3s; border-bottom: 1px solid var(--border-color); }
        .asset-item:hover { background: rgba(99, 102, 241, 0.05); transform: translateX(5px); }
        .asset-item.active { border-left: 4px solid #6366f1; background: rgba(99, 102, 241, 0.1); }

        .custom-scroll { overflow-y: auto; }
        .custom-scroll::-webkit-scrollbar { width: 3px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 10px; }
        
        #standbyMode { display: none; }
        .font-mono-elite { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body>

    <?php if (!isset($_GET['select_id']) && $message == ""): ?>
    <div id="loader-overlay">
        <?php include '_global_loader.php'; ?>
    </div>
    <script>
        setTimeout(() => {
            document.getElementById('loader-overlay').style.display = 'none';
        }, 1500);
    </script>
    <?php endif; ?>

    <div class="navbar-wrapper">
        <div class="navbar-container">
            <div class="flex items-center gap-6">
                <span class="elite-pro-logo">ELITE PRO</span>
                <div class="bg-indigo-500/10 border border-indigo-500/20 px-4 py-1 rounded-full flex items-center gap-3">
                    <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                    <span id="digitalClock" class="font-mono text-sm text-indigo-400">00.00.00</span>
                </div>
            </div>
            <div class="flex items-center gap-8">
                <a href="index.php" class="link-elite text-[10px] font-black uppercase tracking-widest text-dim hover:text-indigo-500 transition-all">Back to Home Page</a>
                <button onclick="toggleTheme()" id="themeToggle" class="w-10 h-10 flex items-center justify-center rounded-full bg-white/5 border border-white/10 text-xl">☀️</button>
            </div>
        </div>
    </div>

    <div class="main-wrapper">
        <?php 
            $c1 = $current_step >= 1 ? 'active' : ''; 
            $c2 = $current_step >= 2 ? 'active' : ''; 
            $c3 = $current_step >= 3 ? 'active' : ''; 
        ?>
        <div class="stepper">
            <div class="step <?= $c1 ?>"><span class="dot"></span><span class="text-[9px] uppercase tracking-widest font-black">Select</span></div>
            <div class="step <?= $c2 ?>"><span class="dot"></span><span class="text-[9px] uppercase tracking-widest font-black">Confirm</span></div>
            <div class="step <?= $c3 ?>"><span class="dot"></span><span class="text-[9px] uppercase tracking-widest font-black">Done</span></div>
        </div>
        <div class="glass-card rounded-[2rem] p-5 flex flex-col h-full overflow-hidden">
            <div class="flex justify-between items-center mb-5">
                <h3 class="text-[9px] font-black uppercase tracking-[0.3em] text-dim">Asset Directory</h3>
                <span class="text-[8px] bg-white/5 px-2 py-1 rounded font-mono">DB_V.2.6</span>
            </div>
            <div class="flex-1 custom-scroll pr-2">
                <?php
                $all_products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
                while($row = mysqli_fetch_assoc($all_products)):
                    $isActive = (isset($_GET['select_id']) && $_GET['select_id'] == $row['id']) ? 'active' : '';
                ?>
                    <a href="?select_id=<?= $row['id'] ?>" class="asset-item <?= $isActive ?> flex items-center gap-3 p-3 rounded-xl mb-2">
                        <img src="<?= $row['image'] ?>" class="w-10 h-10 rounded-lg object-cover grayscale-[0.3] hover:grayscale-0 transition-all">
                        <div class="flex-1 overflow-hidden">
                            <h4 class="text-[9px] font-bold uppercase truncate tracking-wider"><?= $row['name'] ?></h4>
                            <p class="text-[7px] text-dim font-mono italic opacity-60">ID: <?= str_pad($row['id'], 5, '0', STR_PAD_LEFT) ?></p>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="glass-card rounded-[2.5rem] p-8 flex flex-col justify-center items-center h-full relative overflow-hidden">
            <div id="actionContainer" class="w-full max-w-lg">
                
                <div id="standbyMode" class="text-center opacity-30">
                    <div class="mb-5 mx-auto w-12 h-12 border border-white/20 rounded-full flex items-center justify-center">
                        <div class="w-2 h-2 bg-white rounded-full animate-ping"></div>
                    </div>
                    <p class="text-[9px] font-black uppercase tracking-[0.5em]">SYSTEM STANDBY</p>
                </div>

                <?php if($message == "success_delete"): ?>
                    <div class="text-center selection-entry">
                        <div class="w-16 h-16 bg-green-500/10 rounded-full flex items-center justify-center mx-auto mb-6 border border-green-500/20 shadow-[0_0_30px_rgba(34,197,94,0.1)]">
                            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <h2 class="text-xl font-black uppercase italic mb-1 tracking-tighter">Purge Complete</h2>
                        <p class="text-[9px] text-dim mb-6 tracking-[0.2em]">Data has been removed.</p>
                        <a href="delete_product.php" class="bg-white text-black px-10 py-3 rounded-full text-[9px] font-black uppercase tracking-[0.3em] hover:invert transition-all">Re-Authorize</a>
                    </div>

                <?php elseif($selected_product): ?>
                    <div id="selectionBox" class="selection-entry">
                        <div class="mb-6 flex justify-between items-end border-b border-white/5 pb-4">
                            <div>
                                <p class="text-red-500 text-[8px] font-black tracking-[0.4em] mb-1">TERMINATION</p>
                                <h2 class="text-2xl font-black italic uppercase tracking-tighter">Confirm <span class="text-white/40">Purge</span></h2>
                            </div>
                            <div class="text-right font-mono-elite text-[8px] text-dim opacity-50 leading-tight">
                                PHASE_02<br>PRE-TERMINATION
                            </div>
                        </div>

                        <div class="relative group mb-8">
                            <div class="absolute -inset-1 bg-gradient-to-r from-red-600/20 to-transparent rounded-[1.5rem] blur opacity-20"></div>
                            <div class="relative bg-black/40 border border-white/5 p-6 rounded-[1.5rem]">
                                <div class="flex items-center gap-6">
                                    <div class="relative flex-shrink-0">
                                        <img src="<?= $selected_product['image'] ?>" class="w-32 h-32 rounded-3xl object-cover border border-white/10 shadow-xl relative z-10">
                                    </div>
                                    
                                    <div class="flex-1 min-w-0">
                                        <div class="mb-4">
                                            <p class="text-[7px] text-red-500 font-black uppercase tracking-[0.3em] mb-1">Target Asset</p>
                                            <h3 class="text-xl font-black uppercase tracking-tight truncate"><?= $selected_product['name'] ?></h3>
                                            <p class="text-[8px] text-dim font-mono">UID: AS_<?= $selected_product['id'] ?></p>
                                        </div>
                                        
                                        <div class="grid grid-cols-2 gap-4 pt-4 border-t border-white/5">
                                            <div>
                                                <p class="text-[7px] text-dim font-bold uppercase mb-1">Price</p>
                                                <p class="text-sm font-mono-elite text-white">Rp<?= number_format($selected_product['price'], 0, ',', '.') ?></p>
                                            </div>
                                            <div>
                                                <p class="text-[7px] text-dim font-bold uppercase mb-1">Stock</p>
                                                <p class="text-sm font-mono-elite text-white"><?= $selected_product['stock'] ?> <span class="text-[8px] text-dim">PCS</span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form action="" method="POST" class="flex flex-col gap-4">
                            <input type="hidden" name="product_id" value="<?= $selected_product['id'] ?>">
                            <div class="flex gap-3">
                                <button type="button" onclick="cancelAction()" class="flex-1 bg-white/5 border border-white/5 py-4 rounded-xl text-[9px] font-black uppercase tracking-[0.2em] hover:bg-white/10 transition-all">Abort</button>
                                <button type="submit" name="confirm_delete" class="flex-[2] btn-terminate py-4 rounded-xl text-[10px] font-black uppercase tracking-[0.3em]">Initialize Purge</button>
                            </div>
                            <p class="text-center text-[7px] text-dim font-mono uppercase tracking-[0.2em] opacity-40 italic">System Warning: Permanent Data Removal</p>
                        </form>
                        
                        <div id="confirmModal" class="fixed inset-0 z-[2000] hidden items-center justify-center">
                            <div class="absolute inset-0 bg-black/80 backdrop-blur-sm"></div>
                            <div class="relative w-[92%] max-w-md bg-black/60 border border-white/10 rounded-3xl p-6 text-center">
                                <div class="mx-auto w-14 h-14 rounded-full border border-white/10 flex items-center justify-center mb-4">
                                    <svg class="w-7 h-7 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2"/></svg>
                                </div>
                                <h3 class="text-lg font-black uppercase tracking-tighter mb-1">Confirm Deletion</h3>
                                <p class="text-[9px] text-dim uppercase tracking-widest mb-5">Delete "<?= htmlspecialchars($selected_product['name']) ?>" permanently?</p>
                                <div class="flex gap-3">
                                    <button id="confirmNo" type="button" class="flex-1 py-3 rounded-xl bg-white/5 border border-white/10 text-[9px] font-black uppercase tracking-widest hover:bg-white/10 transition-all">Cancel</button>
                                    <button id="confirmYes" type="button" class="flex-[2] py-3 rounded-xl bg-red-600 text-white text-[10px] font-black uppercase tracking-[0.3em] hover:bg-red-500 transition-all">Delete Now</button>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <div class="text-center opacity-20" data-aos="fade-up">
                        <div class="mb-6 mx-auto w-20 h-20 border border-dashed border-white/10 rounded-full flex items-center justify-center">
                            <div class="w-2 h-2 bg-white/40 rounded-full animate-ping"></div>
                        </div>
                        <p class="text-[10px] font-black uppercase tracking-[0.5em]">Select Target</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        AOS.init({ duration: 800 });

        function updateClock() {
            const now = new Date();
            const clock = document.getElementById('digitalClock');
            if(clock) clock.innerText = now.getHours().toString().padStart(2, '0') + "." + now.getMinutes().toString().padStart(2, '0') + "." + now.getSeconds().toString().padStart(2, '0');
        }
        setInterval(updateClock, 1000); updateClock();

        function cancelAction() {
            const selectionBox = document.getElementById('selectionBox');
            const standbyMode = document.getElementById('standbyMode');
            
            if(selectionBox) {
                selectionBox.classList.add('cancel-sequence');
                setTimeout(() => {
                    selectionBox.style.display = 'none';
                    standbyMode.style.display = 'block';
                    standbyMode.classList.add('selection-entry');
                    window.history.replaceState({}, document.title, "delete_product.php");
                }, 450);
            }
        }

        function toggleTheme() {
            const body = document.body;
            const btn = document.getElementById('themeToggle');
            body.classList.toggle('light-mode');
            const isLight = body.classList.contains('light-mode');
            if (btn) { btn.innerText = isLight ? '🌙' : '☀️'; }
            localStorage.setItem('elite-theme', isLight ? 'light' : 'dark');
        }
        (function() {
            const pref = localStorage.getItem('elite-theme');
            if (pref === 'light') {
                document.body.classList.add('light-mode');
                const btn = document.getElementById('themeToggle');
                if (btn) btn.innerText = '🌙';
            } else {
                const btn = document.getElementById('themeToggle');
                if (btn) btn.innerText = '☀️';
            }
        })();
        
        (function() {
            const delBtn = document.querySelector('button[name="confirm_delete"]');
            if (!delBtn) return;
            const form = delBtn.closest('form');
            const modal = document.getElementById('confirmModal');
            const yesBtn = document.getElementById('confirmYes');
            const noBtn = document.getElementById('confirmNo');
            if (!form || !modal || !yesBtn || !noBtn) return;
            form.addEventListener('submit', function(e) {
                const confirmed = form.querySelector('input[name="confirmed"]');
                if (!confirmed || confirmed.value !== '1') {
                    e.preventDefault();
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                }
            });
            noBtn.addEventListener('click', function() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            });
            yesBtn.addEventListener('click', function() {
                let c = form.querySelector('input[name="confirmed"]');
                if (!c) {
                    c = document.createElement('input');
                    c.type = 'hidden';
                    c.name = 'confirmed';
                    c.value = '1';
                    form.appendChild(c);
                } else {
                    c.value = '1';
                }
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                form.submit();
            });
        })();
    </script>
</body>
</html>
