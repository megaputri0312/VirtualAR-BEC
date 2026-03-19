<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Virtual AR-BEC</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/marzipano@0.10.2/dist/marzipano.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: 'Outfit', sans-serif;
        }
        #pano {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        /* Onboarding Styles */
        #audio-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1000;
            display: flex; /* ACTIVE - shows the onboarding overlay */
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
        }

        .bg-slider-track {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: #000;
            overflow: hidden;
        }
        .bg-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
        }
        .bg-slide.overlay {
            animation: crossFade 8s ease-in-out infinite alternate;
        }
        @keyframes crossFade {
            0% { opacity: 0; }
            45% { opacity: 0; }
            55% { opacity: 1; }
            100% { opacity: 1; }
        }

        .modal-box {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 24px;
            text-align: center;
            max-width: 500px; 
            width: 90%;
            box-shadow: 0 20px 45px rgba(0,0,0,0.3);
            border: 1px solid rgba(255, 255, 255, 0.5);
            animation: modalFadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .modal-box h2 {
            margin-top: 0;
            font-weight: 600;
            font-size: 28px;
            color: #2D2D2D;
            margin-bottom: 20px;
        }
        .modal-box h2.welcome-title {
            background: linear-gradient(90deg, #007bff 0%, #FFD700 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            color: transparent;
            font-size: 32px;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .btn-start, .btn-allow, .btn-back {
            background: #007bff;
            color: white;
            padding: 12px 40px;
            font-size: 18px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 10px;
            border: none;
            cursor: pointer;
        }

        .btn-deny {
            background: #6c757d;
            color: white;
            padding: 12px 40px;
            font-size: 18px;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 10px;
            border: none;
            cursor: pointer;
        }

        .spinner {
            width: 80px;
            height: 80px;
            border: 8px solid rgba(0, 123, 255, 0.1);
            border-left-color: #007bff;
            border-radius: 50%;
            margin: 30px auto;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .loading-text {
            color: #555;
            font-size: 18px;
            font-weight: 500;
        }

        #modal-entering {
            background: #000;
            width: 100vw;
            height: 100vh;
            max-width: none;
            border-radius: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .entering-text {
            color: #fff;
            font-size: 48px;
            font-weight: 800;
            letter-spacing: 12px;
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.4);
            margin-bottom: 20px;
            animation: glow 2s ease-in-out infinite alternate;
        }

        @keyframes glow {
            from { text-shadow: 0 0 10px rgba(255, 255, 255, 0.4); }
            to { text-shadow: 0 0 30px rgba(255, 255, 255, 0.8), 0 0 40px rgba(255, 255, 255, 0.4); }
        }

        .dot {
            width: 12px;
            height: 12px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: dotWave 1.4s infinite ease-in-out both;
        }
        .dot:nth-child(1) { animation-delay: -0.32s; }
        .dot:nth-child(2) { animation-delay: -0.16s; }
        
        @keyframes dotWave {
            0%, 80%, 100% { transform: scale(0.6); opacity: 0.3; }
            40% { transform: scale(1); opacity: 1; }
        }

        #modal-video {
            background: #000;
            width: 100vw;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1100;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        #drone-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        .btn-yes { background: #007BFF; color: white; }
        .btn-no { background: #5A5A5A; color: white; }

        /* Main Tour UI Components */
        #home-btn {
            position: fixed;
            top: 25px;
            left: 25px;
            z-index: 800;
            background: rgba(0,0,0,0.6);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
            transition: all 0.3s;
        }
        #home-btn:hover { background: #007bff; transform: scale(1.1); }
        #home-btn svg { width: 22px; height: 22px; fill: white; }

        #sidebar-toggle {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 800;
            background: rgba(0,0,0,0.6);
            color: white;
            border: none;
            width: 45px;
            height: 45px;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }

        #sidebar-rooms {
            position: fixed;
            top: 0;
            right: -350px;
            width: 320px;
            height: 100vh;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            z-index: 1500;
            box-shadow: -5px 0 25px rgba(0,0,0,0.2);
            transition: right 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
        }
        #sidebar-rooms.active { right: 0; }

        .sidebar-header {
            padding: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        .sidebar-header h3 {
            margin: 0;
            font-size: 22px;
            color: #003366;
            font-weight: 700;
        }
        .btn-close-sidebar {
            background: #f1f1f1;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
        }

        .room-list {
            flex: 1;
            overflow-y: auto;
            padding: 15px;
        }
        .room-item {
            padding: 18px 25px;
            margin-bottom: 10px;
            background: white;
            border: 1px solid #eee;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            color: #444;
            transition: all 0.2s;
        }
        .room-item:hover { background: #f8f9fa; border-color: #ddd; }
        .room-item.active {
            background: #007bff;
            color: white;
            border-color: #007bff;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
        }

        /* Sidebar Footer Buttons */
        .sidebar-footer {
            padding: 20px;
            background: #000;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .btn-sidebar-opt {
            padding: 12px 20px;
            border-radius: 8px;
            border: none;
            font-weight: 700;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-sidebar-opt svg { width: 18px; height: 18px; }
        .btn-sidebar-close {
            background: white;
            color: #003399;
        }
        .btn-sidebar-home {
            background: #003399;
            color: white;
        }
        .btn-sidebar-opt:hover { opacity: 0.9; transform: translateY(-2px); }

        #room-info-card {
            position: fixed;
            bottom: 160px; /* Raised further as per latest feedback */
            left: 25px;
            z-index: 800;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            min-width: 280px;
        }
        #room-info-card h4 {
            margin: 0 0 8px 0;
            font-size: 24px;
            color: #003366;
            font-weight: 700;
        }
        #room-info-card p {
            margin: 0;
            font-size: 15px;
            color: #555;
            font-weight: 400;
        }

        #footer-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px; /* Restored to taller height for prominent logo */
            background: white;
            z-index: 900;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr; /* Logo | Center Button | Right Button */
            align-items: center;
            padding: 0 40px;
            box-shadow: 0 -5px 25px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }
        .footer-logo {
            display: flex;
            justify-content: flex-start;
        }
        .footer-logo img {
            height: 95px;
            width: auto;
        }
        .footer-center {
            display: flex;
            justify-content: center;
        }
        .footer-right {
            display: flex;
            justify-content: flex-end;
        }
        .btn-footer {
            padding: 14px 30px;
            border-radius: 8px;
            border: none;
            font-weight: 700;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
            color: white;
            background: #003399;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(0, 51, 153, 0.2);
        }
        .btn-footer:hover { transform: translateY(-3px); background: #002d8a; box-shadow: 0 8px 25px rgba(0, 51, 153, 0.3); }
        .btn-footer i { font-size: 20px; }
        .btn-footer.primary { background: #0044cc; } /* Slightly different shade for primary action if needed */

        /* Mute Toggle Adjustment */
        #mute-toggle {
            position: fixed;
            bottom: 15px;
            left: 20px;
            z-index: 1000; /* Above footer */
            background: rgba(0,0,0,0.4);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
        }
        /* Hotspots Styling */
        .hotspot {
            cursor: pointer;
            z-index: 10;
        }
        .hotspot-icon {
            width: 50px;
            height: 50px;
            background: #007bff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            box-shadow: 0 4px 15px rgba(0, 51, 153, 0.4);
            transition: all 0.3s ease;
            border: 3px solid white;
        }
        .hotspot:hover .hotspot-icon {
            transform: scale(1.2);
            background: #0056b3;
        }
        .hotspot-label {
            position: absolute;
            bottom: -35px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.3s;
            pointer-events: none;
        }
        .hotspot:hover .hotspot-label {
            opacity: 1;
        }

        /* ===== Tutorial Video Modal ===== */
        #tutorial-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 2000;
            display: none;
            align-items: center;
            justify-content: center;
        }
        #tutorial-modal-overlay.active {
            display: flex;
        }
        #tutorial-modal-box {
            background: #fff;
            border-radius: 16px;
            width: 90%;
            max-width: 640px;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.4);
            animation: tModalIn 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes tModalIn {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        .tmodal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 22px 14px;
            border-bottom: 1px solid #eee;
        }
        .tmodal-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #1a1a2e;
        }
        .tmodal-close-x {
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            font-size: 22px;
            line-height: 1;
            padding: 2px 6px;
            border-radius: 6px;
            transition: background 0.2s;
        }
        .tmodal-close-x:hover { background: #f0f0f0; }
        .tmodal-video-wrap {
            position: relative;
            background: #000;
            aspect-ratio: 16/9;
            flex-shrink: 0;
        }
        #tutorial-video-el {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
        }
        #tmodal-play-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        #tmodal-play-btn {
            background: linear-gradient(135deg, #007bff, #0056d2);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 16px 36px;
            font-size: 18px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            box-shadow: 0 8px 30px rgba(0,123,255,0.5);
            transition: transform 0.2s, box-shadow 0.2s;
            pointer-events: auto;
        }
        #tmodal-play-btn:hover {
            transform: scale(1.07);
            box-shadow: 0 12px 40px rgba(0,123,255,0.6);
        }
        #tmodal-play-btn svg { width: 22px; height: 22px; fill: white; }
        .tmodal-progress-bar {
            height: 4px;
            background: #222;
            position: relative;
            flex-shrink: 0;
        }
        #tmodal-progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #007bff, #00c6ff);
            border-radius: 2px;
            transition: width 0.4s linear;
        }
        .tmodal-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 22px;
            border-top: 1px solid #f0f0f0;
            flex-shrink: 0;
            flex-wrap: wrap;
            gap: 10px;
        }
        .tmodal-stats {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .tmodal-stat {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #555;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
            user-select: none;
            transition: color 0.2s;
        }
        .tmodal-stat:hover { color: #007bff; }
        .tmodal-stat.liked { color: #e53935; }
        .tmodal-stat svg { width: 20px; height: 20px; }
        .tmodal-stat-comment { cursor: pointer; }
        #btn-close-tutorial {
            background: #1a1a2e;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 11px 22px;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            transition: background 0.2s, transform 0.2s;
        }
        #btn-close-tutorial:hover { background: #007bff; transform: translateY(-2px); }
        /* Comment Section */
        #tmodal-comment-section {
            display: none;
            flex-direction: column;
            border-top: 1px solid #eee;
            max-height: 260px;
            flex-shrink: 0;
            overflow: hidden;
        }
        #tmodal-comment-section.open { display: flex; }
        #tmodal-comment-list {
            overflow-y: auto;
            flex: 1;
            padding: 14px 22px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .tcomment-item {
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }
        .tcomment-avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, #007bff, #00c6ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }
        .tcomment-avatar.admin-av {
            background: linear-gradient(135deg, #1a1a2e, #003399);
        }
        .tcomment-body { flex: 1; }
        .tcomment-name {
            font-weight: 700;
            font-size: 13px;
            color: #1a1a2e;
            margin-bottom: 3px;
        }
        .tcomment-text {
            font-size: 14px;
            color: #444;
            line-height: 1.5;
        }
        .tmodal-comment-input {
            display: flex;
            gap: 10px;
            padding: 12px 22px;
            border-top: 1px solid #f0f0f0;
            flex-shrink: 0;
        }
        #tmodal-comment-field {
            flex: 1;
            padding: 10px 14px;
            border-radius: 22px;
            border: 1.5px solid #ddd;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
        }
        #tmodal-comment-field:focus { border-color: #007bff; }
        #tmodal-comment-submit {
            background: #007bff;
            color: white;
            border: none;
            border-radius: 22px;
            padding: 10px 20px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: background 0.2s;
            white-space: nowrap;
        }
        #tmodal-comment-submit:hover { background: #0056d2; }
    </style>
</head>
<body>
    <div id="pano"></div>

    <!-- Onboarding Elements (Kept for future use, but hidden temporarily) -->
    <div id="audio-modal-overlay">
        <div class="bg-slider-track">
            <div class="bg-slide" style="background-image: url('{{ asset('assets/foto360/1.jpg') }}');"></div>
            <div class="bg-slide overlay" style="background-image: url('{{ asset('assets/foto360/2.jpg') }}');"></div>
        </div>

        <div id="modal-audio" class="modal-box">
            <h2>Aktifkan Audio?</h2>
            <p>Apakah Anda ingin mengaktifkan suara saat menjelajahi BEC-AR?</p>
            <div class="btn-group">
                <button id="btn-yes" class="btn btn-yes">YES</button>
                <button id="btn-no" class="btn btn-no">NO</button>
            </div>
        </div>

        <div id="modal-welcome" class="modal-box" style="display: none;">
            <h2 class="welcome-title">Selamat Datang di BEC-AR</h2>
            <p>"Jelajahi ruangan dan Bayangkan muncul nyata di hadapan Anda."</p>
            <button id="btn-start" class="btn btn-start">START</button>
        </div>

        <div id="modal-camera" class="modal-box" style="display: none;">
            <h2>Izinkan Kamera</h2>
            <p>BEC-AR membutuhkan akses kamera untuk menjalankan AR.</p>
            <div class="btn-group">
                <button id="btn-allow" class="btn btn-allow">Izinkan Kamera</button>
                <button id="btn-deny" class="btn btn-deny">Tidak Izinkan</button>
            </div>
        </div>

        <div id="modal-loading" class="modal-box" style="display: none;">
            <p class="loading-text">Mohon tunggu sebentar</p>
            <div class="spinner"></div>
        </div>

        <div id="modal-denied" class="modal-box" style="display: none;">
            <h2>Akses Kamera Ditolak</h2>
            <p>Anda tidak mengizinkan akses kamera. BEC-AR tidak dapat dijalankan tanpa kamera.</p>
            <button id="btn-back" class="btn btn-back">Kembali ke Beranda</button>
        </div>

        <div id="modal-entering" style="display: none;">
            <p class="entering-text">MEMASUKI AREA</p>
            <div class="entering-dots">
                <div class="dot"></div>
                <div class="dot"></div>
                <div class="dot"></div>
            </div>
        </div>

        <div id="modal-video" style="display: none;">
            <video id="drone-video" preload="auto">
                <source src="{{ asset('assets/video/Drone final HD.mp4') }}" type="video/mp4">
            </video>
        </div>
    </div>

    <!-- Main Tour UI (Hidden Until Onboarding Complete) -->
    <div id="tour-ui" style="display: none;"> <!-- Hidden until tour starts -->
        <button id="home-btn">
            <svg viewBox="0 0 24 24"><path d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" /></svg>
        </button>

        <button id="sidebar-toggle" onclick="document.getElementById('sidebar-rooms').classList.toggle('active')">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="9" y1="3" x2="9" y2="21"></line></svg>
        </button>

        <div id="sidebar-rooms" class="active">
            <div class="sidebar-header">
                <h3>Daftar Ruangan</h3>
                <button class="btn-close-sidebar" id="close-sidebar" onclick="document.getElementById('sidebar-rooms').classList.remove('active')">✕</button>
            </div>
            <div class="room-list" id="room-list-container">
                <div class="room-item active" data-id="ruang-1" onclick="switchRoom('ruang-1')">Ruang 1</div>
                <div class="room-item" data-id="ruang-2" onclick="switchRoom('ruang-2')">Ruang 2</div>
                <div class="room-item" data-id="ruang-3" onclick="switchRoom('ruang-3')">Ruang 3</div>
                <div class="room-item" data-id="ruang-4a" onclick="switchRoom('ruang-4a')">Ruang 4A</div>
                <div class="room-item" data-id="ruang-4b" onclick="switchRoom('ruang-4b')">Ruang 4B</div>
                <div class="room-item" data-id="ruang-5" onclick="switchRoom('ruang-5')">Ruang 5</div>
                <div class="room-item" data-id="ruang-5a" onclick="switchRoom('ruang-5a')">Ruang 5A</div>
                <div class="room-item" data-id="ruang-5b" onclick="switchRoom('ruang-5b')">Ruang 5B</div>
                <div class="room-item" data-id="ruang-5c" onclick="switchRoom('ruang-5c')">Ruang 5C</div>
                <div class="room-item" data-id="ruang-5d" onclick="switchRoom('ruang-5d')">Ruang 5D</div>
                <div class="room-item" data-id="ruang-5e" onclick="switchRoom('ruang-5e')">Ruang 5E</div>
                <div class="room-item" data-id="ruang-5f" onclick="switchRoom('ruang-5f')">Ruang 5F</div>
                <div class="room-item" data-id="ruang-6" onclick="switchRoom('ruang-6')">Ruang 6</div>
                <div class="room-item" data-id="ruang-6a" onclick="switchRoom('ruang-6a')">Ruang 6A</div>
                <div class="room-item" data-id="ruang-7" onclick="switchRoom('ruang-7')">Ruang 7</div>
                <div class="room-item" data-id="ruang-7a" onclick="switchRoom('ruang-7a')">Ruang 7A</div>
                <div class="room-item" data-id="ruang-7b" onclick="switchRoom('ruang-7b')">Ruang 7B</div>
                <div class="room-item" data-id="ruang-8" onclick="switchRoom('ruang-8')">Ruang 8</div>
                <div class="room-item" data-id="ruang-9" onclick="switchRoom('ruang-9')">Ruang 9</div>
                <div class="room-item" data-id="ruang-11" onclick="switchRoom('ruang-11')">Ruang 11</div>
                <div class="room-item" data-id="ruang-11a" onclick="switchRoom('ruang-11a')">Ruang 11A</div>
                <div class="room-item" data-id="ruang-11b" onclick="switchRoom('ruang-11b')">Ruang 11B</div>
                <div class="room-item" data-id="ruang-12" onclick="switchRoom('ruang-12')">Ruang 12</div>
                <div class="room-item" data-id="ruang-13" onclick="switchRoom('ruang-13')">Ruang 13</div>
                <div class="room-item" data-id="ruang-14" onclick="switchRoom('ruang-14')">Ruang 14</div>
            </div>
            <div class="sidebar-footer">
                <button class="btn-sidebar-opt btn-sidebar-close" id="btn-close-sidebar-bottom" onclick="document.getElementById('sidebar-rooms').classList.remove('active')">
                    <svg viewBox="0 0 24 24"><path fill="currentColor" d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z" /></svg>
                    Tutup Daftar Ruangan
                </button>
                <button class="btn-sidebar-opt btn-sidebar-home" id="btn-back-home" onclick="window.location.href='/'">
                    <svg viewBox="0 0 24 24"><path fill="currentColor" d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" /></svg>
                    Kembali ke Beranda
                </button>
            </div>
        </div>

        <div id="room-info-card">
            <h4 id="current-room-name">Ruang 1</h4>
            <p>Klik daftar ruangan untuk berpindah</p>
        </div>

        <div id="footer-bar">
            <div class="footer-logo">
                <img src="{{ asset('assets/logo_BEC.png') }}" alt="BEC Logo">
            </div>
            <div class="footer-center">
                <button class="btn-footer" id="btn-video-tutorial">
                    <svg style="width:22px;height:22px" viewBox="0 0 24 24"><path fill="currentColor" d="M10,15.5V9.5L14.5,12.5L10,15.5M12,2C6.48,2 2,6.48 2,12C2,17.52 6.48,22 12,22C17.52,22 22,17.52 22,12C22,6.48 17.52,2 12,2Z" /></svg>
                    VIDEO TUTORIAL
                </button>
            </div>
            <div class="footer-right">
                <a href="#" class="btn-footer">
                    <svg style="width:22px;height:22px" viewBox="0 0 24 24"><path fill="currentColor" d="M15,14C12.33,14 7,15.33 7,18V20H23V18C23,15.33 17.67,14 15,14M6,10V7H4V10H1V12H4V15H6V12H9V10M15,12A4,4 0 0,0 19,8A4,4 0 0,0 15,4A4,4 0 0,0 11,8A4,4 0 0,0 15,12Z" /></svg>
                    DAFTAR SEKARANG
                </a>
            </div>
        </div>
    </div>

    <!-- Tutorial Video Modal -->
    <div id="tutorial-modal-overlay">
        <div id="tutorial-modal-box">
            <div class="tmodal-header">
                <h3>Tutorial Video</h3>
                <button class="tmodal-close-x" id="tmodal-close-x" title="Tutup">&#10005;</button>
            </div>
            <div class="tmodal-video-wrap">
                <video id="tutorial-video-el" preload="auto" poster="{{ asset('assets/video/intro video.jpeg') }}">
                    <source src="{{ asset('assets/video/tutorial.mp4') }}" type="video/mp4">
                </video>
                <div id="tmodal-play-overlay" style="background-image: url('{{ asset('assets/video/intro video.jpeg') }}'); background-size: cover; background-position: center;">
                    <button id="tmodal-play-btn">
                        <svg viewBox="0 0 24 24"><path d="M8,5.14V19.14L19,12.14L8,5.14Z"/></svg>
                        Klik Play
                    </button>
                </div>
            </div>
            <div class="tmodal-progress-bar">
                <div id="tmodal-progress-fill"></div>
            </div>
            <div class="tmodal-footer">
                <div class="tmodal-stats">
                    <div class="tmodal-stat" id="tmodal-stat-views" title="Ditonton">
                        <svg viewBox="0 0 24 24"><path fill="currentColor" d="M12,4.5C7,4.5 2.73,7.61 1,12C2.73,16.39 7,19.5 12,19.5C17,19.5 21.27,16.39 23,12C21.27,7.61 17,4.5 12,4.5M12,17A5,5 0 0,1 7,12A5,5 0 0,1 12,7A5,5 0 0,1 17,12A5,5 0 0,1 12,17M12,9A3,3 0 0,0 9,12A3,3 0 0,0 12,15A3,3 0 0,0 15,12A3,3 0 0,0 12,9Z"/></svg>
                        <span id="tmodal-view-count">0</span>
                    </div>
                    <div class="tmodal-stat" id="tmodal-stat-like" title="Suka">
                        <svg viewBox="0 0 24 24"><path fill="currentColor" d="M12.1,18.55L12,18.65L11.89,18.55C7.14,14.24 4,11.39 4,8.5C4,6.5 5.5,5 7.5,5C9.04,5 10.54,6 11.07,7.36H12.93C13.46,6 14.96,5 16.5,5C18.5,5 20,6.5 20,8.5C20,11.39 16.86,14.24 12.1,18.55M16.5,3C14.76,3 13.09,3.81 12,5.08C10.91,3.81 9.24,3 7.5,3C4.42,3 2,5.41 2,8.5C2,12.27 5.4,15.36 10.55,20.03L12,21.35L13.45,20.03C18.6,15.36 22,12.27 22,8.5C22,5.41 19.58,3 16.5,3Z"/></svg>
                        <span id="tmodal-like-count">0</span> Suka
                    </div>
                    <div class="tmodal-stat tmodal-stat-comment" id="tmodal-stat-comment" title="Komentar">
                        <svg viewBox="0 0 24 24"><path fill="currentColor" d="M9,22A1,1 0 0,1 8,21V18H4A2,2 0 0,1 2,16V4C2,2.89 2.9,2 4,2H20A2,2 0 0,1 22,4V16A2,2 0 0,1 20,18H13.9L10.2,21.71C10,21.9 9.75,22 9.5,22V22H9Z"/></svg>
                        Komentar (<span id="tmodal-comment-count">3</span>)
                    </div>
                </div>
                <button id="btn-close-tutorial">
                    <svg style="width:16px;height:16px" viewBox="0 0 24 24"><path fill="currentColor" d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"/></svg>
                    Tutup Tutorial
                </button>
            </div>
            <!-- Comment Section (toggleable) -->
            <div id="tmodal-comment-section">
                <div id="tmodal-comment-list">
                    <div class="tcomment-item">
                        <div class="tcomment-avatar">A</div>
                        <div class="tcomment-body">
                            <div class="tcomment-name">Anisa</div>
                            <div class="tcomment-text">Videonya sangat membantu, terima kasih BEC! 🙏</div>
                        </div>
                    </div>
                    <div class="tcomment-item">
                        <div class="tcomment-avatar" style="background:linear-gradient(135deg,#6a1b9a,#ab47bc)">R</div>
                        <div class="tcomment-body">
                            <div class="tcomment-name">Rizky</div>
                            <div class="tcomment-text">Menarik sekali, langsung daftar ah!</div>
                        </div>
                    </div>
                    <div class="tcomment-item">
                        <div class="tcomment-avatar admin-av">Ad</div>
                        <div class="tcomment-body">
                            <div class="tcomment-name">Admin BEC</div>
                            <div class="tcomment-text">Terima kasih atas antusias kamu! Silakan hubungi kami untuk info lebih lanjut 😊</div>
                        </div>
                    </div>
                </div>
                <div class="tmodal-comment-input">
                    <input type="text" id="tmodal-comment-field" placeholder="Tulis komentar..." maxlength="200">
                    <button id="tmodal-comment-submit">Kirim</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mute Toggle Button -->
    <button id="mute-toggle" style="display: flex !important;"> <!-- Visible by default -->
        <svg id="icon-unmuted" viewBox="0 0 24 24"><path d="M14,3.23V5.29C16.89,6.15 19,8.83 19,12C19,15.17 16.89,17.85 14,18.71V20.77C18.03,19.86 21,16.28 21,12C21,7.72 18.03,4.14 14,3.23M16.5,12C16.5,10.23 15.5,8.71 14,7.97V16.02C15.5,15.29 16.5,13.77 16.5,12M3,9V15H7L12,20V4L7,9H3Z" /></svg>
        <svg id="icon-muted" style="display: none;" viewBox="0 0 24 24"><path d="M12,4L9.91,6.09L12,8.18M4.27,3L3,4.27L7.73,9H3V15H7L12,20V13.27L16.25,17.53C15.58,18.04 14.83,18.46 14,18.7V20.77C15.38,20.45 16.63,19.82 17.68,18.96L19.73,21L21,19.73L12,10.73M19,12C19,12.94 18.8,13.82 18.46,14.63L19.97,16.14C20.63,14.91 21,13.5 21,12C21,7.72 18.03,4.14 14,3.23V5.29C16.89,6.15 19,8.83 19,12M16.5,12C16.5,10.23 15.5,8.71 14,7.97V10.18L16.45,12.63C16.48,12.43 16.5,12.22 16.5,12Z" /></svg>
    </button>

    <audio id="bg-audio" loop>
        <source src="{{ asset('assets/audio/audiobec.mp3') }}" type="audio/mpeg">
    </audio>

    <script src="https://cdn.jsdelivr.net/npm/marzipano@0.10.2/dist/marzipano.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Room Data
            const rooms = [
                { id: "ruang-1", name: "Ruang 1", image: "1.jpg" },
                { id: "ruang-2", name: "Ruang 2", image: "2.jpg" },
                { id: "ruang-3", name: "Ruang 3", image: "3.jpg" },
                { id: "ruang-4a", name: "Ruang 4A", image: "4a.jpg" },
                { id: "ruang-4b", name: "Ruang 4B", image: "4b.jpg" },
                { id: "ruang-5", name: "Ruang 5", image: "5.jpg" },
                { id: "ruang-5a", name: "Ruang 5A", image: "5_a.jpg" },
                { id: "ruang-5b", name: "Ruang 5B", image: "5b.jpg" },
                { id: "ruang-5c", name: "Ruang 5C", image: "5c.jpg" },
                { id: "ruang-5d", name: "Ruang 5D", image: "5d.jpg" },
                { id: "ruang-5e", name: "Ruang 5E", image: "5e.jpg" },
                { id: "ruang-5f", name: "Ruang 5F", image: "5f.jpg" },
                { id: "ruang-6", name: "Ruang 6", image: "6.jpg" },
                { id: "ruang-6a", name: "Ruang 6A", image: "6a.jpg" },
                { id: "ruang-7", name: "Ruang 7", image: "7.jpg" },
                { id: "ruang-7a", name: "Ruang 7A", image: "7a.jpg" },
                { id: "ruang-7b", name: "Ruang 7B", image: "7b.jpg" },
                { id: "ruang-8", name: "Ruang 8", image: "8.jpg" },
                { id: "ruang-9", name: "Ruang 9", image: "9.jpg" },
                { id: "ruang-11", name: "Ruang 11", image: "11.jpg" },
                { id: "ruang-11a", name: "Ruang 11A", image: "11a.jpg" },
                { id: "ruang-11b", name: "Ruang 11B", image: "11b.jpg" },
                { id: "ruang-12", name: "Ruang 12", image: "12.jpg" },
                { id: "ruang-13", name: "Ruang 13", image: "13.jpg" },
                { id: "ruang-14", name: "Ruang 14", image: "14.jpg" }
            ];

            const hotspotsData = {
                "ruang-1": [
                    { target: "ruang-2", label: "Menuju Ruang 2", yaw: 0.5, pitch: 0 }
                ],
                "ruang-2": [
                    { target: "ruang-1", label: "Kembali ke Ruang 1", yaw: -2.5, pitch: 0 },
                    { target: "ruang-3", label: "Menuju Ruang 3", yaw: 0.5, pitch: 0 }
                ],
                "ruang-3": [
                    { target: "ruang-2", label: "Kembali ke Ruang 2", yaw: -2.5, pitch: 0 },
                    { target: "ruang-4a", label: "Menuju Ruang 4A", yaw: 0.5, pitch: 0 }
                ],
                "ruang-4a": [
                    { target: "ruang-3", label: "Kembali ke Ruang 3", yaw: -2.5, pitch: 0 },
                    { target: "ruang-4b", label: "Menuju Ruang 4B", yaw: 0.5, pitch: 0 }
                ],
                "ruang-4b": [
                    { target: "ruang-4a", label: "Kembali ke Ruang 4A", yaw: -2.5, pitch: 0 },
                    { target: "ruang-5", label: "Menuju Ruang 5", yaw: 0.5, pitch: 0 }
                ],
                "ruang-5": [
                    { target: "ruang-4b", label: "Kembali ke Ruang 4B", yaw: -2.5, pitch: 0 },
                    { target: "ruang-5a", label: "Menuju Ruang 5A", yaw: 0.5, pitch: 0 }
                ],
                "ruang-5a": [
                    { target: "ruang-5", label: "Kembali ke Ruang 5", yaw: -2.5, pitch: 0 },
                    { target: "ruang-5b", label: "Menuju Ruang 5B", yaw: 0.5, pitch: 0 }
                ],
                "ruang-5b": [
                    { target: "ruang-5a", label: "Kembali ke Ruang 5A", yaw: -2.5, pitch: 0 },
                    { target: "ruang-5c", label: "Menuju Ruang 5C", yaw: 0.5, pitch: 0 }
                ],
                "ruang-5c": [
                    { target: "ruang-5b", label: "Kembali ke Ruang 5B", yaw: -2.5, pitch: 0 },
                    { target: "ruang-5d", label: "Menuju Ruang 5D", yaw: 0.5, pitch: 0 }
                ],
                "ruang-5d": [
                    { target: "ruang-5c", label: "Kembali ke Ruang 5C", yaw: -2.5, pitch: 0 },
                    { target: "ruang-5e", label: "Menuju Ruang 5E", yaw: 0.5, pitch: 0 }
                ],
                "ruang-5e": [
                    { target: "ruang-5d", label: "Kembali ke Ruang 5D", yaw: -2.5, pitch: 0 },
                    { target: "ruang-5f", label: "Menuju Ruang 5F", yaw: 0.5, pitch: 0 }
                ],
                "ruang-5f": [
                    { target: "ruang-5e", label: "Kembali ke Ruang 5E", yaw: -2.5, pitch: 0 },
                    { target: "ruang-6", label: "Menuju Ruang 6", yaw: 0.5, pitch: 0 }
                ],
                "ruang-6": [
                    { target: "ruang-5f", label: "Kembali ke Ruang 5F", yaw: -2.5, pitch: 0 },
                    { target: "ruang-6a", label: "Menuju Ruang 6A", yaw: 0.5, pitch: 0 }
                ],
                "ruang-6a": [
                    { target: "ruang-6", label: "Kembali ke Ruang 6", yaw: -2.5, pitch: 0 },
                    { target: "ruang-7", label: "Menuju Ruang 7", yaw: 0.5, pitch: 0 }
                ],
                "ruang-7": [
                    { target: "ruang-6a", label: "Kembali ke Ruang 6A", yaw: -2.5, pitch: 0 },
                    { target: "ruang-7a", label: "Menuju Ruang 7A", yaw: 0.5, pitch: 0 }
                ],
                "ruang-7a": [
                    { target: "ruang-7", label: "Kembali ke Ruang 7", yaw: -2.5, pitch: 0 },
                    { target: "ruang-7b", label: "Menuju Ruang 7B", yaw: 0.5, pitch: 0 }
                ],
                "ruang-7b": [
                    { target: "ruang-7a", label: "Kembali ke Ruang 7A", yaw: -2.5, pitch: 0 },
                    { target: "ruang-8", label: "Menuju Ruang 8", yaw: 0.5, pitch: 0 }
                ],
                "ruang-8": [
                    { target: "ruang-7b", label: "Kembali ke Ruang 7B", yaw: -2.5, pitch: 0 },
                    { target: "ruang-9", label: "Menuju Ruang 9", yaw: 0.5, pitch: 0 }
                ],
                "ruang-9": [
                    { target: "ruang-8", label: "Kembali ke Ruang 8", yaw: -2.5, pitch: 0 },
                    { target: "ruang-11", label: "Menuju Ruang 11", yaw: 0.5, pitch: 0 }
                ],
                "ruang-11": [
                    { target: "ruang-9", label: "Kembali ke Ruang 9", yaw: -2.5, pitch: 0 },
                    { target: "ruang-11a", label: "Menuju Ruang 11A", yaw: 0.5, pitch: 0 }
                ],
                "ruang-11a": [
                    { target: "ruang-11", label: "Kembali ke Ruang 11", yaw: -2.5, pitch: 0 },
                    { target: "ruang-11b", label: "Menuju Ruang 11B", yaw: 0.5, pitch: 0 }
                ],
                "ruang-11b": [
                    { target: "ruang-11a", label: "Kembali ke Ruang 11A", yaw: -2.5, pitch: 0 },
                    { target: "ruang-12", label: "Menuju Ruang 12", yaw: 0.5, pitch: 0 }
                ],
                "ruang-12": [
                    { target: "ruang-11b", label: "Kembali ke Ruang 11B", yaw: -2.5, pitch: 0 },
                    { target: "ruang-13", label: "Menuju Ruang 13", yaw: 0.5, pitch: 0 }
                ],
                "ruang-13": [
                    { target: "ruang-12", label: "Kembali ke Ruang 12", yaw: -2.5, pitch: 0 },
                    { target: "ruang-14", label: "Menuju Ruang 14", yaw: 0.5, pitch: 0 }
                ],
                "ruang-14": [
                    { target: "ruang-13", label: "Kembali ke Ruang 13", yaw: -2.5, pitch: 0 }
                ]
            };

            // Marzipano Setup
            const panoElement = document.getElementById('pano');
            const viewerOpts = { controls: { mouseViewMode: 'drag' } };
            const viewer = new Marzipano.Viewer(panoElement, viewerOpts);
            const scenes = {};
            
            // Initialize scenes
            rooms.forEach(room => {
                const source = Marzipano.ImageUrlSource.fromString(`{{ asset('assets/foto360') }}/${room.image}`);
                const geometry = new Marzipano.EquirectGeometry([{ width: 4000 }]);
                const limiter = Marzipano.RectilinearView.limit.traditional(2000, 100*Math.PI/180);
                const view = new Marzipano.RectilinearView(null, limiter);
                scenes[room.id] = viewer.createScene({ source, geometry, view, pinFirstLevel: true });
            });

            // Create Hotspots
            Object.keys(hotspotsData).forEach(roomId => {
                const scene = scenes[roomId];
                hotspotsData[roomId].forEach(data => {
                    const container = document.createElement('div');
                    container.className = 'hotspot';
                    
                    const icon = document.createElement('div');
                    icon.className = 'hotspot-icon';
                    icon.innerHTML = '<svg style="width:24px;height:24px" viewBox="0 0 24 24"><path fill="currentColor" d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z" /></svg>';
                    
                    const label = document.createElement('div');
                    label.className = 'hotspot-label';
                    label.textContent = data.label;
                    
                    container.appendChild(icon);
                    container.appendChild(label);
                    
                    container.onclick = () => switchRoom(data.target);
                    
                    scene.hotspotContainer().createHotspot(container, { yaw: data.yaw, pitch: data.pitch });
                });
            });

            // Global function for accessibility
            function switchRoom(roomId) {
                if (scenes[roomId]) {
                    scenes[roomId].switchTo();
                    const room = rooms.find(r => r.id === roomId);
                    if (room) {
                        document.getElementById('current-room-name').textContent = room.name;
                    }
                    
                    // Update active item in sidebar
                    document.querySelectorAll('.room-item').forEach(el => {
                        el.classList.toggle('active', el.getAttribute('data-id') === roomId);
                    });

                    // Start/Maintain Auto-Rotation
                    if (typeof window.startAutorotate === 'function') {
                        window.startAutorotate();
                    }
                }
            }

            // Make it global for the sidebar (hardcoded onclick)
            window.switchRoom = switchRoom;
            window.rooms = rooms;
            window.scenes = scenes;
            window.viewer = viewer;

            // Auto-rotation Logic - slow left-to-right rotation for all rooms
            const autorotateMovement = Marzipano.autorotate({
                yawSpeed: 0.03,      // slow and steady left-to-right
                targetPitch: 0,
                targetFov: Math.PI / 2
            });

            window.startAutorotate = function() {
                if (viewer) {
                    viewer.startMovement(autorotateMovement);
                    // Resume after 3 seconds if user stops dragging
                    viewer.setIdleMovement(3000, autorotateMovement);
                }
            };

            // Initialize first room
            switchRoom('ruang-1');

            // Audio & Modal Elements
            const overlay = document.getElementById('audio-modal-overlay');
            const modalAudio = document.getElementById('modal-audio');
            const modalWelcome = document.getElementById('modal-welcome');
            const modalCamera = document.getElementById('modal-camera');
            const modalLoading = document.getElementById('modal-loading');
            const modalDenied = document.getElementById('modal-denied');
            const modalEntering = document.getElementById('modal-entering');
            const modalVideo = document.getElementById('modal-video');
            
            const btnYes = document.getElementById('btn-yes');
            const btnNo = document.getElementById('btn-no');
            const btnStart = document.getElementById('btn-start');
            const btnAllow = document.getElementById('btn-allow');
            const btnDeny = document.getElementById('btn-deny');
            const btnBack = document.getElementById('btn-back');
            
            const droneVideo = document.getElementById('drone-video');
            const audio = document.getElementById('bg-audio');
            const muteToggle = document.getElementById('mute-toggle');
            const iconMuted = document.getElementById('icon-muted');
            const iconUnmuted = document.getElementById('icon-unmuted');

            function showWelcome() {
                modalAudio.style.display = 'none';
                modalWelcome.style.display = 'block';
            }

            function showCamera() {
                modalWelcome.style.display = 'none';
                modalCamera.style.display = 'block';
            }

            function showLoading() {
                modalCamera.style.display = 'none';
                modalLoading.style.display = 'block';
                
                // Proceed to Entering Area after the simulated loading time
                setTimeout(() => {
                    showEnteringArea();
                }, 2000);
            }

            function showEnteringArea() {
                modalLoading.style.display = 'none';
                modalEntering.style.display = 'flex';
                
                // Transition to Drone Video after 3s
                setTimeout(() => {
                    showDroneVideo();
                }, 3000);
            }

            function showDroneVideo() {
                modalEntering.style.display = 'none';
                modalVideo.style.display = 'flex';
                droneVideo.play().catch(e => console.log("Auto-play blocked:", e));
                
                // Auto transition when video ends
                droneVideo.onended = () => {
                    startTour();
                };
            }

            function showDenied() {
                modalCamera.style.display = 'none';
                modalDenied.style.display = 'block';
            }

            function resetOnboarding() {
                modalDenied.style.display = 'none';
                modalAudio.style.display = 'block';
                // Reset audio state if needed
                audio.pause();
                audio.currentTime = 0;
            }

            function startTour() {
                droneVideo.pause(); // Ensure video is stopped
                modalVideo.style.transition = 'opacity 1s ease';
                modalVideo.style.opacity = '0';
                overlay.style.transition = 'opacity 1s ease';
                overlay.style.opacity = '0';
                setTimeout(() => {
                    overlay.style.display = 'none';
                    modalVideo.style.display = 'none';
                    document.getElementById('tour-ui').style.display = 'block';
                    muteToggle.style.display = 'flex';
                    startAutorotate(); // Start rotation as soon as tour UI appears
                }, 1000);
            }

            // Auto-rotation Removed

            // Sidebar and Footer Logic
            const sidebar = document.getElementById('sidebar-rooms');
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const closeSidebar = document.getElementById('close-sidebar');
            const roomListContainer = document.getElementById('room-list-container');
            const homeBtn = document.getElementById('home-btn');

            // Room list is now pre-rendered via Blade for reliability
            // switchRoom(id) is called from onclick attribute

            sidebarToggle.onclick = () => sidebar.classList.toggle('active');
            closeSidebar.onclick = () => sidebar.classList.remove('active');
            document.getElementById('btn-close-sidebar-bottom').onclick = () => sidebar.classList.remove('active');
            
            const backHome = () => window.location.reload();
            homeBtn.onclick = backHome;
            document.getElementById('btn-back-home').onclick = backHome;

            // ONBOARDING FLOW - starts here
            // btnYes: enable audio then go to welcome
            btnYes.onclick = () => {
                audio.play().catch(e => console.log('Autoplay blocked:', e));
                showWelcome();
            };
            // btnNo: skip audio, still go to welcome
            btnNo.onclick = () => {
                showWelcome();
            };

            // btnStart: from welcome screen, go to camera permission
            btnStart.onclick = () => showCamera();

            btnAllow.onclick = () => {
                showLoading();
                if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                    navigator.mediaDevices.getUserMedia({ video: true })
                        .then((stream) => {
                            stream.getTracks().forEach(track => track.stop());
                            setTimeout(() => showEnteringArea(), 2000);
                        })
                        .catch((err) => {
                            console.error("Camera access denied:", err);
                            setTimeout(() => showDenied(), 500);
                        });
                } else {
                    setTimeout(() => showEnteringArea(), 2000);
                }
            };
            btnDeny.onclick = () => showDenied();
            btnBack.onclick = () => resetOnboarding();

            // ===== Tutorial Video Modal Logic =====
            const tutorialOverlay = document.getElementById('tutorial-modal-overlay');
            const tutorialVideoEl = document.getElementById('tutorial-video-el');
            const tPlayOverlay    = document.getElementById('tmodal-play-overlay');
            const tPlayBtn        = document.getElementById('tmodal-play-btn');
            const tProgressFill   = document.getElementById('tmodal-progress-fill');
            const tViewCount      = document.getElementById('tmodal-view-count');
            const tLikeCount      = document.getElementById('tmodal-like-count');
            const tCommentCount   = document.getElementById('tmodal-comment-count');
            const tCommentSection = document.getElementById('tmodal-comment-section');
            const tCommentList    = document.getElementById('tmodal-comment-list');
            const tCommentField   = document.getElementById('tmodal-comment-field');
            const tCommentSubmit  = document.getElementById('tmodal-comment-submit');
            const tStatLike       = document.getElementById('tmodal-stat-like');
            const tStatComment    = document.getElementById('tmodal-stat-comment');

            let tViews = 0, tLikes = 0, tLiked = false, tComments = 3;

            function openTutorialModal() {
                tutorialOverlay.classList.add('active');
                tViews++;
                tViewCount.textContent = tViews;
            }

            function closeTutorialModal() {
                tutorialOverlay.classList.remove('active');
                tutorialVideoEl.pause();
                tutorialVideoEl.currentTime = 0;
                tPlayOverlay.style.display = 'flex';
                tProgressFill.style.width = '0%';
                tCommentSection.classList.remove('open');
            }

            document.getElementById('btn-video-tutorial').addEventListener('click', openTutorialModal);
            document.getElementById('btn-close-tutorial').addEventListener('click', closeTutorialModal);
            document.getElementById('tmodal-close-x').addEventListener('click', closeTutorialModal);

            // Close on overlay background click
            tutorialOverlay.addEventListener('click', function(e) {
                if (e.target === tutorialOverlay) closeTutorialModal();
            });

            // Play button
            tPlayBtn.addEventListener('click', function() {
                tutorialVideoEl.play()
                    .then(() => { tPlayOverlay.style.display = 'none'; })
                    .catch(err => console.log('Video play error:', err));
            });
            tPlayOverlay.addEventListener('click', function(e) {
                if (e.target === tPlayOverlay) {
                    tutorialVideoEl.play()
                        .then(() => { tPlayOverlay.style.display = 'none'; })
                        .catch(err => console.log('Video play error:', err));
                }
            });

            // Show play overlay when video is paused/ended
            tutorialVideoEl.addEventListener('pause', function() {
                tPlayOverlay.style.display = 'flex';
                tPlayBtn.innerHTML = '<svg viewBox="0 0 24 24" style="width:22px;height:22px;fill:white"><path d="M8,5.14V19.14L19,12.14L8,5.14Z"/></svg> Klik Play';
            });
            tutorialVideoEl.addEventListener('play', function() {
                tPlayOverlay.style.display = 'none';
            });

            // Progress bar update
            tutorialVideoEl.addEventListener('timeupdate', function() {
                if (tutorialVideoEl.duration) {
                    const pct = (tutorialVideoEl.currentTime / tutorialVideoEl.duration) * 100;
                    tProgressFill.style.width = pct + '%';
                }
            });

            // Like toggle
            tStatLike.addEventListener('click', function() {
                tLiked = !tLiked;
                tLikes += tLiked ? 1 : -1;
                tLikeCount.textContent = tLikes;
                tStatLike.classList.toggle('liked', tLiked);
            });

            // Toggle comment section
            tStatComment.addEventListener('click', function() {
                tCommentSection.classList.toggle('open');
                if (tCommentSection.classList.contains('open')) {
                    tCommentField.focus();
                }
            });

            // Submit comment
            function submitComment() {
                const text = tCommentField.value.trim();
                if (!text) return;

                // User comment
                const userItem = document.createElement('div');
                userItem.className = 'tcomment-item';
                userItem.innerHTML = `
                    <div class="tcomment-avatar" style="background:linear-gradient(135deg,#007bff,#0056d2)">U</div>
                    <div class="tcomment-body">
                        <div class="tcomment-name">Anda</div>
                        <div class="tcomment-text">${text.replace(/</g,'&lt;').replace(/>/g,'&gt;')}</div>
                    </div>`;
                tCommentList.appendChild(userItem);

                tComments++;
                tCommentCount.textContent = tComments;
                tCommentField.value = '';
                tCommentList.scrollTop = tCommentList.scrollHeight;

                // Admin reply
                setTimeout(() => {
                    const lower = text.toLowerCase();
                    let reply = 'Terima kasih atas komentarmu! Ada yang bisa kami bantu? 😊';
                    if (lower.includes('daftar') || lower.includes('register')) {
                        reply = 'Untuk daftar, silakan klik tombol DAFTAR SEKARANG di bawah ya! 🎉';
                    } else if (lower.includes('harga') || lower.includes('biaya')) {
                        reply = 'Info harga bisa langsung ditanyakan ke tim kami. Hubungi kami sekarang!';
                    } else if (lower.includes('jadwal') || lower.includes('kelas')) {
                        reply = 'Jadwal kelas tersedia setiap hari, silakan hubungi admin untuk detail!';
                    } else if (lower.includes('bagus') || lower.includes('keren') || lower.includes('mantap')) {
                        reply = 'Terima kasih! Yuk gabung bersama kami di BEC Kampung Inggris! 💪';
                    }
                    const adminItem = document.createElement('div');
                    adminItem.className = 'tcomment-item';
                    adminItem.innerHTML = `
                        <div class="tcomment-avatar admin-av">Ad</div>
                        <div class="tcomment-body">
                            <div class="tcomment-name">Admin BEC</div>
                            <div class="tcomment-text">${reply}</div>
                        </div>`;
                    tCommentList.appendChild(adminItem);
                    tComments++;
                    tCommentCount.textContent = tComments;
                    tCommentList.scrollTop = tCommentList.scrollHeight;
                }, 1200);
            }
            tCommentSubmit.addEventListener('click', submitComment);
            tCommentField.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') submitComment();
            });
            // ===== End Tutorial Video Modal Logic =====

            // Mute/Unmute Logic
            muteToggle.onclick = () => {
                if (audio.paused) {
                    audio.play();
                    iconMuted.style.display = 'none';
                    iconUnmuted.style.display = 'block';
                } else {
                    audio.pause();
                    iconMuted.style.display = 'block';
                    iconUnmuted.style.display = 'none';
                }
            };
        });
    </script>
</body>
</html>
