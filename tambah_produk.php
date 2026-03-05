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

if (isset($_POST['upload'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // Validasi: Mengecek apakah angka yang diinput di form kurang dari 10
    if ($stock < 10) {
        $message = "error_logic";
        $error_reason = "ACCESS DENIED: Minimum quantity is 10. You entered: $stock.";
    } 
    elseif (empty($price) || $price <= 0) {
        $message = "error_logic";
        $error_reason = "INVALID INPUT: Product price cannot be empty.";
    } 
    else {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

        $ext = pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION);
        $new_filename = "asset_" . time() . "." . $ext; 
        $folder = $target_dir . $new_filename;
        $tempname = $_FILES["image"]["tmp_name"];

        if (move_uploaded_file($tempname, $folder)) {
            // MENGUBAH TUJUAN KE TABEL products
            $query = "INSERT INTO products (name, price, stock, image) VALUES ('$name', '$price', '$stock', '$folder')";
            if (mysqli_query($conn, $query)) {
                $message = "success";
            } else {
                $message = "error_db";
                $error_reason = "DATABASE ERROR: Failed to insert into products table.";
            }
        } else {
            $message = "error_upload";
            $error_reason = "UPLOAD ERROR: Failed to move file.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELITE ADMIN | Add New Asset</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700;900&display=swap" rel="stylesheet">
    <?php include '_global_loader.php'; ?>

    <style>
        :root {
            --bg-color: #050505;
            --nav-bg: rgba(255, 255, 255, 0.05);
            --card-bg: rgba(255, 255, 255, 0.02);
            --text-color: #ffffff;
            --text-dim: rgba(255, 255, 255, 0.4);
            --border-color: rgba(255, 255, 255, 0.1);
            --input-bg: rgba(255, 255, 255, 0.05);
        }

        .light-mode {
            --bg-color: #f3f4f6;
            --nav-bg: rgba(255, 255, 255, 0.9);
            --card-bg: #ffffff;
            --text-color: #111827;
            --text-dim: #6b7280;
            --border-color: #d1d5db;
            --input-bg: #f9fafb;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'Inter', sans-serif;
            transition: background 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .navbar-container {
            position: fixed; top: 20px; left: 50%; transform: translateX(-50%);
            width: 90%; max-width: 1100px;
            background: var(--nav-bg); backdrop-filter: blur(20px);
            border-radius: 100px; border: 1px solid var(--border-color);
            padding: 12px 30px; display: flex; align-items: center; justify-content: space-between;
            z-index: 1000; box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .elite-pro-logo {
            font-weight: 900; font-size: 24px; letter-spacing: 2px;
            background: linear-gradient(90deg, #6366f1 25%, #fff 50%, #6366f1 75%);
            background-size: 200% auto; -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            animation: shimmer 3s linear infinite;
        }
        @keyframes shimmer { to { background-position: 200% center; } }

        #themeToggle { transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
        #themeToggle:hover { transform: scale(1.1) rotate(15deg); }

        .drop-zone {
            transition: all 0.5s cubic-bezier(0.2, 1, 0.3, 1);
            border: 2px dashed var(--border-color);
            background: var(--input-bg);
        }
        .drop-zone.drag-active {
            border-style: solid; border-color: #6366f1;
            background: rgba(99, 102, 241, 0.1);
            transform: scale(0.95);
            box-shadow: 0 0 50px rgba(99, 102, 241, 0.3);
        }

        .btn-elite { transition: all 0.4s cubic-bezier(0.23, 1, 0.32, 1); }
        .btn-elite:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(99, 102, 241, 0.4); }

        .btn-manual-select { transition: all 0.3s ease; border: 1px solid var(--border-color); background: var(--input-bg); }
        .btn-manual-select:hover { background: #6366f1; color: white !important; transform: scale(1.02); }

        .glass-card { background: var(--card-bg); border: 1px solid var(--border-color); }

        input { background: var(--input-bg) !important; border: 1px solid var(--border-color) !important; color: var(--text-color) !important; }
        input:focus { border-color: #6366f1 !important; box-shadow: 0 0 15px rgba(99, 102, 241, 0.1); }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen pt-32 pb-10">

    <div class="navbar-container">
        <div class="flex items-center gap-6">
            <span class="elite-pro-logo">ELITE PRO</span>
            <div class="bg-indigo-500/10 border border-indigo-500/20 px-4 py-1 rounded-full flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                <span id="digitalClock" class="font-mono text-sm text-indigo-400">00.00.00</span>
            </div>
        </div>
        <div class="flex items-center gap-8">
            <a href="index.php" class="text-[10px] font-black uppercase tracking-widest text-dim hover:text-indigo-500 transition-all">Back to Home Page</a>
            <button onclick="toggleTheme()" id="themeToggle" class="w-10 h-10 flex items-center justify-center rounded-full bg-white/5 border border-white/10 text-xl">☀️</button>
        </div>
    </div>

    <div class="max-w-5xl w-full px-6" data-aos="fade-up">
        <div class="glass-card rounded-[3.5rem] overflow-hidden grid md:grid-cols-2">
            
            <div class="p-12 bg-black/10 flex flex-col items-center justify-center border-r border-white/5">
                <div id="dropZone" class="w-full aspect-square rounded-[3rem] drop-zone flex items-center justify-center overflow-hidden cursor-pointer relative group">
                    <div id="placeholderText" class="z-10 text-center pointer-events-none">
                        <div class="w-20 h-20 bg-indigo-500/10 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                            <svg class="w-10 h-10 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <p class="text-[10px] font-black uppercase tracking-[0.3em] text-dim">Drop Visual Asset</p>
                    </div>
                    <img id="outputImage" class="hidden absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" />
                </div>
            </div>

            <div class="p-12 flex flex-col justify-start">
                <h2 class="text-2xl font-black italic uppercase tracking-tighter mb-8">Asset <span class="text-indigo-500">Registration</span></h2>
                
                <form action="" method="POST" enctype="multipart/form-data" onsubmit="showLoader()" class="space-y-6">
                    <div>
                        <label class="text-[10px] font-bold uppercase tracking-widest text-dim mb-2 block ml-1">Identification Name</label>
                        <input type="text" name="name" required placeholder="Enter asset nomenclature..." class="w-full p-4 rounded-2xl text-sm outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-[10px] font-bold uppercase tracking-widest text-dim mb-2 block ml-1">Market Value</label>
                            <input type="number" name="price" placeholder="Price (IDR)" class="w-full p-4 rounded-2xl text-sm outline-none">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold uppercase tracking-widest text-dim mb-2 block ml-1">Total Stock</label>
                            <input type="number" name="stock" required placeholder="Min. 10" class="w-full p-4 rounded-2xl text-sm outline-none">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="button" onclick="document.getElementById('fileInput').click()" class="w-full btn-manual-select p-3 rounded-xl text-[10px] font-bold uppercase tracking-widest text-dim">
                            📁 Select Image Manually
                        </button>
                    </div>

                    <input type="file" name="image" id="fileInput" class="hidden" accept="image/*">

                    <button type="submit" name="upload" class="w-full btn-elite bg-indigo-600 text-white p-5 rounded-2xl text-[11px] font-black uppercase tracking-[0.4em] shadow-xl shadow-indigo-600/30">
                        Confirm Deployment
                    </button>

                    <?php if($message == "success"): ?>
                        <div class="p-4 bg-green-500/10 border border-green-500/20 text-green-500 text-[9px] font-bold uppercase tracking-widest text-center rounded-xl">
                            ✓ System: Data Sent to Products Table.
                        </div>
                    <?php elseif($message !== ""): ?>
                        <div class="p-4 bg-red-500/10 border border-red-500/20 text-red-400 text-[9px] font-bold uppercase tracking-widest text-center rounded-xl">
                            ✕ System: <?php echo $error_reason; ?>
                        </div>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>

    <script>
        AOS.init({ duration: 800 });

        function updateClock() {
            const now = new Date();
            document.getElementById('digitalClock').innerText = now.getHours().toString().padStart(2, '0') + "." + now.getMinutes().toString().padStart(2, '0') + "." + now.getSeconds().toString().padStart(2, '0');
        }
        setInterval(updateClock, 1000); updateClock();

        function toggleTheme() {
            const body = document.body;
            const btn = document.getElementById('themeToggle');
            body.classList.toggle('light-mode');
            const isLight = body.classList.contains('light-mode');
            btn.innerText = isLight ? '🌙' : '☀️';
            localStorage.setItem('elite-theme', isLight ? 'light' : 'dark');
        }
        
        if(localStorage.getItem('elite-theme') === 'light') {
            document.body.classList.add('light-mode');
            document.getElementById('themeToggle').innerText = '🌙';
        } else {
            document.getElementById('themeToggle').innerText = '☀️';
        }

        const dropZone = document.getElementById('dropZone');
        const fileInput = document.getElementById('fileInput');
        const outputImage = document.getElementById('outputImage');
        const placeholder = document.getElementById('placeholderText');

        dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('drag-active'); });
        ['dragleave', 'drop'].forEach(ev => { dropZone.addEventListener(ev, () => dropZone.classList.remove('drag-active')); });
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            if(e.dataTransfer.files.length) { fileInput.files = e.dataTransfer.files; handlePreview(e.dataTransfer.files[0]); }
        });
        fileInput.addEventListener('change', (e) => { if(e.target.files.length) handlePreview(e.target.files[0]); });

        function handlePreview(file) {
            outputImage.src = URL.createObjectURL(file);
            outputImage.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }

        function showLoader() { if (typeof tampilkanLoading === "function") tampilkanLoading(); }
    </script>
</body>
</html>
