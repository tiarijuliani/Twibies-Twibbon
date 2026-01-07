<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heartstrings Twibbon</title>

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    <style>
        #webcam { 
            cursor: move; 
            touch-action: none; 
            transition: transform 0.05s linear; 
        }
        .twibbon-viewer { overflow: hidden; position: relative; }
        
        /* --- Desain Zoom Wrapper Baru sesuai Referensi --- */
        .zoom-wrapper {
            margin-top: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .zoom-container {
            background: white; 
            padding: 10px 20px;
            border-radius: 50px; /* Bentuk Kapsul */
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 4px 15px rgba(255, 136, 168, 0.2); 
            border: 1px solid #ffe0e9;
        }

        .zoom-icon {
            color: #ff88a8;
            font-size: 24px;
            user-select: none;
            cursor: default;
        }

        /* Styling Input Slider agar menyesuaikan Twibies */
        #zoom-slider {
            -webkit-appearance: none;
            appearance: none; 
            width: 180px;
            height: 6px;
            background: #ffe0e9;
            border-radius: 5px;
            outline: none;
            margin: 0;
        }

        #zoom-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 20px;
            height: 20px;
            background: #ff88a8;
            border-radius: 50%;
            cursor: pointer;
            border: 3px solid white;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }

        #zoom-slider::-webkit-slider-thumb:hover {
            transform: scale(1.2);
        }

        #twibbon-canvas {
            cursor: move;
            background-color: #000;
            border-radius: 10px;
        }

        .upload-section {
            text-align: center;
            margin: 40px auto 20px auto; 
            padding: 25px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            border: 2px dashed #ff88a8;
            max-width: 500px; 
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body> 

<div class="wrapper">

    <header class="navbar-container">
        <nav class="navbar">
            <span class="nav-item brand-item">Twibies</span>

            <button type="button" class="nav-item active" id="nav-home"
                onclick="navigateTo('home')">Home</button>

            <button type="button" class="nav-item" id="nav-about"
                onclick="navigateTo('about')">About</button>

            <button type="button" class="nav-item" id="nav-choose-layout"
                onclick="navigateTo('choose-layout')">Choose Layout</button>
        </nav>
    </header>

    <main class="content-container">

        <section id="home-page" class="page">
            <div class="home-card">
                <h1 class="main-title">Twibies</h1>
                <p>
                    Make creating twibbons easy and fun.<br>
                    Choose a frame, take a photo, and share your best moments with <strong>Twibies</strong>
                </p>
                <button class="btn-primary" onclick="navigateTo('choose-layout')">
                    Start
                </button>
            </div>
        </section>

        <section id="about-page" class="page hidden">
            <div class="home-card">
                <h2 class="section-title">Who We Are</h2>

                <p class="section-subtitle" style="margin-top:20px; line-height:1.7;">
                    Twibies is a simple and fun platform that helps you create twibbons
                    easily by combining photos and frames instantly. This app is developed by a small creative team who love design and technology.
                </p>

                <div style="
                    display: flex;
                    justify-content: center;
                    gap: 25px;
                    margin-top: 35px;
                    flex-wrap: wrap;
                ">
                    <div style="text-align:center;">
                        <img src="{{ asset('assets/team/tiari.jpeg') }}"
                             alt="Tiari"
                             style="width:120px; height:120px; border-radius:50%; object-fit:cover;">
                        <p style="margin-top:10px; font-weight:600;">Tiari</p>
                    </div>

                    <div style="text-align:center;">
                        <img src="{{ asset('assets/team/dela.jpeg') }}"
                             alt="Della"
                             style="width:120px; height:120px; border-radius:50%; object-fit:cover;">
                        <p style="margin-top:10px; font-weight:600;">Della</p>
                    </div>

                    <div style="text-align:center;">
                        <img src="{{ asset('assets/team/risya.jpeg') }}"
                             alt="Risya"
                             style="width:120px; height:120px; border-radius:50%; object-fit:cover;">
                        <p style="margin-top:10px; font-weight:600;">Risya</p>
                    </div>

                    <div style="text-align:center;">
                        <img src="{{ asset('assets/team/bintang.jpeg') }}"
                             alt="Bintang"
                             style="width:120px; height:120px; border-radius:50%; object-fit:cover;">
                        <p style="margin-top:10px; font-weight:600;">Bintang</p>
                    </div>
                </div>

                <button class="btn-secondary" style="margin-top:35px;"
                    onclick="navigateTo('home')">
                    Back to Home
                </button>
            </div>
        </section>

        <section id="choose-layout-page" class="page hidden">
            <h2 class="section-title">Choose Your Layout</h2>

            <div class="carousel-container">
                <button class="carousel-arrow left-arrow" id="left-arrow">&lt;</button>
                <div class="layout-list" id="layout-list"></div>
                <button class="carousel-arrow right-arrow" id="right-arrow">&gt;</button>
            </div>

            <div class="upload-section">
                <p style="margin-bottom: 10px; font-weight: 600;">Atau punya frame sendiri?</p>
                <input type="file" id="user-frame-upload" accept="image/png" style="display: none;">
                <button class="btn-secondary" onclick="document.getElementById('user-frame-upload').click()">
                    Upload PNG Frame
                </button>
                <p style="font-size: 11px; color: #777; margin-top: 5px;">*Gunakan format PNG transparan untuk hasil terbaik</p>
            </div>
        </section>

        <section id="processing-page" class="page hidden">
            <div class="processing-area">
                <div class="twibbon-viewer">

                    <div id="countdown-overlay" class="hidden"></div>

                    <video id="webcam"
                        autoplay
                        playsinline
                        width="600"
                        height="600"
                        style="border-radius:10px; background:#000;">
                    </video>

                    <canvas id="twibbon-canvas"
                        width="600"
                        height="600"
                        class="hidden">
                    </canvas>

                    <div id="zoom-controls" class="hidden zoom-wrapper">
                        <div class="zoom-container">
                            <span class="material-symbols-outlined zoom-icon">zoom_out</span>
                            <input type="range" id="zoom-slider" min="1" max="3" step="0.01" value="1">
                            <span class="material-symbols-outlined zoom-icon">zoom_in</span>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button id="capture-btn" class="btn-primary">
                            Ambil Foto
                        </button>

                        <div id="after-capture-btns" class="hidden"
                            style="display:flex; gap:10px;">
                            <button id="retake-btn" class="btn-tertiary">Ulangi</button>
                            <button id="done-btn" class="btn-primary">Selesai</button>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section id="result-page" class="page hidden">
            <div class="result-display-area">
                <img id="final-twibbon-image" alt="Hasil Twibbon" />
                <div class="result-actions" style="display:flex; gap:15px;">
                    <button class="btn-primary" id="download-btn">Download</button>
                    <button class="btn-secondary" onclick="location.reload()">Reset</button>
                </div>
            </div>
        </section>

    </main>

    <footer class="site-footer">
        <p>&copy; 2025 Heartstrings Twibbon. All rights reserved.</p>
    </footer>

</div>

<script src="{{ asset('js/twibbon.js') }}"></script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const uploadInput = document.getElementById('user-frame-upload');
        if (uploadInput) {
            uploadInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        selectedFrameUrl = event.target.result; 
                        navigateTo('processing');
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>

</body>
</html>