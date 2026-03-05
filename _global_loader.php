<div id="elite-loader-overlay">
    <div class="cyber-box">
        <div class="core-wrapper">
            <div class="core-ring ring-1"></div>
            <div class="core-ring ring-2"></div>
            <div class="core-ring ring-3"></div>
            <div class="core-logo">E</div>
        </div>

        <div class="load-stats">
            <div class="glitch-text" id="loader-status">INITIALIZING SYSTEM</div>
            <div class="progress-bar-container">
                <div class="progress-fill" id="loader-bar"></div>
            </div>
            <div class="counter-box">
                <span id="loader-percent">0</span><span class="unit">%</span>
            </div>
        </div>
    </div>
</div>

<style>
    #elite-loader-overlay {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: #020202;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 999999; /* Pastikan di atas semua elemen */
        transition: opacity 0.8s cubic-bezier(0.7, 0, 0.3, 1), visibility 0.8s;
    }

    .cyber-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 40px;
    }

    .core-wrapper {
        position: relative;
        width: 150px;
        height: 150px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .core-logo {
        font-family: 'JetBrains Mono', monospace;
        font-size: 64px;
        font-weight: 800;
        color: #fff;
        text-shadow: 0 0 20px rgba(99, 102, 241, 0.8);
        z-index: 10;
        transform: skewX(-5deg);
    }

    .core-ring {
        position: absolute;
        border-radius: 50%;
        border: 2px solid transparent;
    }

    .ring-1 {
        width: 100%; height: 100%;
        border-top-color: #6366f1;
        animation: spin-elite 2s linear infinite;
    }

    .ring-2 {
        width: 120%; height: 120%;
        border-bottom-color: #00f2ff;
        opacity: 0.3;
        animation: spin-elite 4s linear reverse infinite;
    }

    .ring-3 {
        width: 80%; height: 80%;
        border-left-color: #fff;
        animation: spin-elite 1s ease-in-out infinite;
    }

    .load-stats {
        text-align: center;
        min-width: 250px;
    }

    .glitch-text {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10px;
        letter-spacing: 5px;
        color: #6366f1;
        margin-bottom: 15px;
        font-weight: bold;
    }

    .progress-bar-container {
        width: 100%;
        height: 2px;
        background: rgba(255, 255, 255, 0.1);
        margin-bottom: 10px;
        overflow: hidden;
    }

    .progress-fill {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, #6366f1, #00f2ff);
        box-shadow: 0 0 10px #6366f1;
        transition: width 0.1s ease;
    }

    .counter-box {
        font-family: 'JetBrains Mono', monospace;
        font-size: 24px;
        font-weight: bold;
        color: #fff;
    }

    .unit { font-size: 12px; color: #6366f1; margin-left: 5px; }

    @keyframes spin-elite {
        to { transform: rotate(360deg); }
    }

    /* Kunci scroll saat loading */
    body.is-loading {
        overflow: hidden !important;
        height: 100vh !important;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('elite-loader-overlay');
    const percentTxt = document.getElementById('loader-percent');
    const bar = document.getElementById('loader-bar');
    const status = document.getElementById('loader-status');
    
    document.body.classList.add('is-loading');

    let progress = 0;
    const duration = 2500; // Total waktu loading (2.5 detik)
    const intervalTime = 30;
    const increment = 100 / (duration / intervalTime);

    const timer = setInterval(() => {
        progress += increment + (Math.random() * 2);
        
        if (progress >= 100) {
            progress = 100;
            clearInterval(timer);
            completeLoading();
        }

        percentTxt.innerText = Math.floor(progress);
        bar.style.width = progress + '%';

        // Dynamic status text
        if(progress > 30 && progress < 70) status.innerText = "DECRYPTING ASSETS";
        if(progress > 70) status.innerText = "AUTHORIZING ACCESS";
    }, intervalTime);

    function completeLoading() {
        status.innerText = "ACCESS GRANTED";
        status.style.color = "#00f2ff";
        
        setTimeout(() => {
            overlay.style.opacity = '0';
            document.body.classList.remove('is-loading');
            setTimeout(() => {
                overlay.style.visibility = 'hidden';
            }, 800);
        }, 500);
    }
});
</script>