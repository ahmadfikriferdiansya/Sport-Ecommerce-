<?php 
include 'config.php'; 
$current_page = basename($_SERVER['PHP_SELF']);
$message = "";

if (isset($_POST['register'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $check = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Email ini sudah terdaftar dalam otoritas kami.";
    } else {
        $query = "INSERT INTO users (full_name, email, password) VALUES ('$full_name', '$email', '$password')";
        if (mysqli_query($conn, $query)) {
            header("Location: login.php?status=registered");
            exit;
        }
    }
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
    <title>JOIN ELITE | New Member</title>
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
        <div class="glass w-full max-w-md p-10 rounded-[3.5rem] shadow-2xl animate__animated animate__fadeInUp">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-black italic uppercase tracking-tighter">Join <span class="text-indigo-600">Circle.</span></h2>
                <p class="text-[9px] font-bold text-gray-500 uppercase tracking-[0.3em] mt-2">Daftar untuk akses eksklusif 2026</p>
            </div>

            <?php if($message): ?>
                <p class="text-red-500 text-[10px] text-center mb-6 font-bold uppercase tracking-widest"><?= $message ?></p>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-6">
                <div>
                    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-indigo-500">Full Name</label>
                    <input type="text" name="full_name" required placeholder="John Doe" class="input-elite w-full py-2 outline-none dark:text-white text-lg">
                </div>
                <div>
                    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-indigo-500">Email Otoritas</label>
                    <input type="email" name="email" required placeholder="name@elite.com" class="input-elite w-full py-2 outline-none dark:text-white text-lg">
                </div>
                <div>
                    <label class="text-[9px] font-black uppercase tracking-[0.2em] text-indigo-500">Create Access Key</label>
                    <input type="password" name="password" required placeholder="••••••••" class="input-elite w-full py-2 outline-none dark:text-white text-lg">
                </div>
                <button name="register" class="w-full bg-indigo-600 text-white font-black py-5 rounded-2xl hover:bg-indigo-500 transition-all active:scale-95 italic uppercase text-xs tracking-widest mt-4">Generate Membership</button>
            </form>

            <p class="text-center mt-10 text-xs text-gray-500 uppercase font-bold tracking-tighter">
                Sudah punya akses? <a href="login.php" class="text-indigo-600 hover:underline italic">Sign In Here</a>
            </p>
        </div>
    </main>
</body>
</html>