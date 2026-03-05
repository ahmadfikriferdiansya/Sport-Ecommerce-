<?php 
include 'config.php'; 
session_start();

$current_page = basename($_SERVER['PHP_SELF']);
$error = "";

// --- ADMIN CREDENTIALS ---
$admin_email = "ahmmadfikri32@gmail.com";
$admin_pass = "plumbon1234";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // 1. CEK OTORITAS ADMIN (Prioritas Utama)
    if ($email === $admin_email && $password === $admin_pass) {
        $_SESSION['username'] = "Master Admin";
        $_SESSION['email'] = $admin_email; // BARIS WAJIB: Agar index.php mengenali otoritas Anda
        $_SESSION['password'] = $admin_pass;
        header("Location: index.php");
        exit;
    } 

    // 2. CEK USER BIASA (Jika bukan admin)
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['full_name'];
            $_SESSION['email'] = $row['email']; // Mengisi email untuk user biasa
            header("Location: index.php");
            exit;
        }
    }
    
    $error = "Kredensial tidak ditemukan dalam sistem kami.";
}
?>

<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('dark') === 'true', currentTime: '' }" 
      :class="{ 'dark': darkMode }" 
      x-init="$watch('darkMode', val => localStorage.setItem('dark', val)); 
              setInterval(() => { 
                  const now = new Date();
                  currentTime = now.getHours().toString().padStart(2, '0') + ':' + 
                                now.getMinutes().toString().padStart(2, '0') + ':' + 
                                now.getSeconds().toString().padStart(2, '0');
              }, 1000)">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ELITE LOGIN | Secure Access</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script>tailwind.config = { darkMode: 'class', theme: { extend: { colors: { darkBg: '#050505' } } } }</script>
    <style>
        body { transition: background-color 0.5s ease; }
        .glass { background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(25px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .dark .glass { background: rgba(0, 0, 0, 0.4); }
        .logo-container:hover .wind-effect { transform: skewX(-15deg) translateX(10px); transition: 0.4s; }
        .input-elite { background: transparent; border-bottom: 2px solid rgba(99, 102, 241, 0.2); transition: 0.4s; }
        .input-elite:focus { border-bottom-color: #6366f1; transform: translateY(-2px); }
    </style>
</head>
<body class="bg-[#fcfcfc] dark:bg-darkBg text-slate-900 dark:text-slate-100 font-sans min-h-screen flex flex-col">

    <nav class="fixed w-full z-[100] glass py-5 px-6 md:px-16 flex justify-between items-center">
        <a href="index.php" class="logo-container group flex items-center gap-4">
            <div class="wind-effect w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg"><span class="text-white font-black italic">E</span></div>
            <span class="wind-effect font-black text-xl italic uppercase tracking-tighter">Elite Pro.</span>
        </a>
        <div class="flex items-center gap-6">
            <div class="hidden md:flex flex-col items-end pr-4 border-r border-indigo-500/30">
                <span class="text-[9px] text-indigo-500 font-bold uppercase tracking-widest italic">System Time</span>
                <span x-text="currentTime" class="text-sm font-black font-mono"></span>
            </div>
            <button @click="darkMode = !darkMode" class="p-2 glass rounded-full hover:rotate-90 transition-transform"><span x-show="!darkMode">🌙</span><span x-show="darkMode">☀️</span></button>
        </div>
    </nav>

    <main class="flex-1 flex items-center justify-center pt-20 px-6">
        <div class="glass w-full max-w-md p-10 rounded-[3.5rem] shadow-2xl animate__animated animate__fadeIn">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-black italic uppercase tracking-tighter">Welcome <span class="text-indigo-600">Back.</span></h2>
                <?php if(isset($_GET['status']) && $_GET['status'] == 'registered'): ?>
                    <p class="text-green-500 text-[10px] font-bold mt-2 uppercase tracking-widest animate__animated animate__pulse">Pendaftaran Sukses! Silahkan Masuk.</p>
                <?php endif; ?>
            </div>

            <?php if($error): ?>
                <p class="text-red-500 text-[10px] text-center mb-6 font-bold uppercase tracking-widest"><?= $error ?></p>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-8">
                <div>
                    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-indigo-500">Identity Email</label>
                    <input type="email" name="email" required placeholder="name@elite.com" class="input-elite w-full py-3 outline-none dark:text-white text-lg">
                </div>
                <div>
                    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-indigo-500">Access Key</label>
                    <input type="password" name="password" required placeholder="••••••••" class="input-elite w-full py-3 outline-none dark:text-white text-lg">
                </div>
                <button name="login" class="w-full bg-indigo-600 text-white font-black py-5 rounded-2xl hover:bg-indigo-500 transition-all active:scale-95 italic uppercase text-xs tracking-widest">Authorize Access</button>
            </form>

            <p class="text-center mt-10 text-xs text-gray-500 uppercase font-bold tracking-tighter">
                Belum terdaftar? <a href="singup.php" class="text-indigo-600 hover:underline italic">Create Member ID</a>
            </p>
        </div>
    </main>
</body>
</html>