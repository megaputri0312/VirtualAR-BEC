<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VirtualAR</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/marzipano@0.10.2/dist/marzipano.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <!-- Model Viewer for GLB 3D objects -->
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.3.0/model-viewer.min.js"></script>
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

        .btn-group {
            display: flex;
            gap: 35px; /* Increased gap as requested */
            justify-content: center;
        }

        .entering-dots {
            display: flex;
            gap: 15px;
            justify-content: center;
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
            gap: 35px;
            justify-content: center;
        }

        .btn-yes, .btn-no {
            padding: 16px 55px; /* Slightly larger as requested */
            font-size: 20px;
            font-weight: 700;
            border-radius: 12px;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .btn-yes:hover { transform: scale(1.05); }
        .btn-no:hover { transform: scale(1.05); }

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
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(5px);
            transition: all 0.3s;
        }
        #home-btn:hover { background: rgba(0,0,0,0.8); transform: scale(1.1); }
        #home-btn svg { width: 24px; height: 24px; fill: white; } 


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
            bottom: 165px; /* Normalized bottom position */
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
            height: 110px; /* Normalized height */
            background: white;
            z-index: 900;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr; /* Logo | Center Button | Right Button */
            align-items: center;
            padding: 0 40px 0 100px;
            box-shadow: 0 -5px 25px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }
        .footer-logo {
            display: flex;
            justify-content: flex-start;
        }
        .footer-logo img {
            height: 95px; /* Normalized BEC logo size */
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
            padding: 18px 30px; /* Reduced padding for normalized footer */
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

        /* ===== 3D Model Hotspot (Ruang 2) ===== */
        .hotspot-3d-wrapper {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
            z-index: 20;
        }
        .hotspot-3d-label-top {
            background: linear-gradient(135deg, #003399 0%, #0055cc 100%);
            color: white;
            font-family: 'Outfit', sans-serif;
            font-size: 15px;
            font-weight: 700;
            padding: 8px 20px;
            border-radius: 20px;
            margin-bottom: 8px;
            white-space: nowrap;
            box-shadow: 0 4px 14px rgba(0,51,153,0.5);
            letter-spacing: 0.5px;
            text-transform: uppercase;
            animation: floatLabel 2.5s ease-in-out infinite;
        }
        @keyframes floatLabel {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        .model-viewer-hotspot {
            width: 700px;
            height: 700px;
            border-radius: 20px;
            overflow: hidden;
            background: rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(2px);
            border: 2px solid rgba(255,255,255,0.25);
            box-shadow: 0 12px 50px rgba(0, 51, 153, 0.35), 0 0 0 1px rgba(255,255,255,0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .model-viewer-hotspot:hover {
            transform: scale(1.02);
            box-shadow: 0 20px 70px rgba(0, 51, 153, 0.5), 0 0 0 2px rgba(255,255,255,0.2);
        }
        model-viewer {
            width: 100%;
            height: 100%;
            background: transparent;
            --poster-color: transparent;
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
            transition: all 0.3s ease;
            transition: all 0.3s ease;
        }

        /* ===== Registration Modal Styles ===== */
        #registration-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.65);
            backdrop-filter: blur(12px);
            z-index: 3000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        #registration-modal-overlay.active { display: flex; }

        #registration-modal-box {
            background: #fff;
            border-radius: 28px;
            width: 100%;
            max-width: 680px;
            position: relative;
            box-shadow: 0 35px 80px rgba(0,0,0,0.5);
            overflow: hidden;
            animation: modalPopIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes modalPopIn {
            from { opacity: 0; transform: scale(0.9) translateY(40px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        .reg-modal-close {
            position: absolute;
            top: 25px;
            right: 25px;
            width: 40px;
            height: 40px;
            background: #f4f4f9;
            border: none;
            border-radius: 50%;
            font-size: 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #444;
            transition: all 0.2s;
            z-index: 10;
        }
        .reg-modal-close:hover { background: #e0e0ed; transform: rotate(90deg); }

        .reg-modal-content {
            padding: 50px 40px;
            text-align: center;
        }

        .reg-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 30px;
        }
        .reg-brand img { height: 60px; }
        .reg-brand .brand-text {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1px;
        }

        .reg-title {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
            margin: 0 0 12px 0;
        }
        .reg-subtitle {
            font-size: 16px;
            color: #64748b;
            max-width: 480px;
            margin: 0 auto 40px auto;
            line-height: 1.6;
        }

        .reg-options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 35px;
        }

        .reg-option-card {
            background: #f8fafc;
            border: 2px solid #f1f5f9;
            padding: 30px 20px;
            border-radius: 20px;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .reg-option-card:hover {
            border-color: #6366f1;
            background: #fff;
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(99, 102, 241, 0.1);
        }

        .reg-option-icon {
            width: 64px;
            height: 64px;
            background: #e0e7ff;
            color: #6366f1;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        .reg-option-icon svg { width: 32px; height: 32px; }
        .reg-option-icon.secondary { background: #fef08a; color: #a16207; }

        .reg-option-card h3 {
            font-size: 20px;
            font-weight: 700;
            color: #334155;
            margin: 0 0 10px 0;
        }
        .reg-option-card p {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .btn-reg-action {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.2s;
        }
        .btn-reg-action.primary {
            background: #003399; /* Navy matching original BEC style in screenshots */
            color: #fff;
            box-shadow: 0 10px 20px rgba(0, 51, 153, 0.25);
        }
        .btn-reg-action.primary:hover {
            background: #002d8a;
            transform: scale(1.02);
        }
        .btn-reg-action.outline {
            border: 2px solid #003399;
            color: #003399;
            background: transparent;
        }
        .btn-reg-action.outline:hover {
            background: #f0f7ff;
        }

        .reg-footer-links {
            padding-top: 20px;
            border-top: 1px solid #f1f5f9;
        }
        .reg-footer-links p {
            font-size: 14px;
            color: #64748b;
        }
        .reg-footer-links a {
            color: #6366f1;
            font-weight: 700;
            text-decoration: none;
        }
        .reg-footer-links a:hover { text-decoration: underline; }

        @media (max-width: 600px) {
            .reg-options-grid { grid-template-columns: 1fr; }
            .reg-modal-content { padding: 40px 20px; }
        }
        #tmodal-play-overlay:hover {
            filter: brightness(1.1);
        }
        #tmodal-play-overlay[data-speaking="true"] {
            cursor: wait;
        }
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
            gap: 15px;
            background: #f8f9fa;
        }
        .tcomment-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            animation: commentFade 0.3s ease;
        }
        @keyframes commentFade { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .tcomment-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e1e4e8;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #555;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
            border: 1px solid #ddd;
        }
        .tcomment-avatar.admin-av {
            background: #1a1a2e;
            color: white;
        }
        .tcomment-body { 
            flex: 1; 
            background: white; 
            padding: 12px 16px; 
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #eee;
        }
        .tcomment-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }
        .tcomment-name {
            font-weight: 700;
            font-size: 14px;
            color: #2D3436;
        }
        .tcomment-time {
            font-size: 12px;
            color: #999;
        }
        .tcomment-admin-badge {
            background: #007bff;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 4px;
            margin-left: 6px;
            text-transform: uppercase;
        }
        .tcomment-text {
            font-size: 14px;
            color: #4A4A4A;
            line-height: 1.5;
        }
        .tmodal-comment-input {
            display: flex;
            gap: 12px;
            padding: 15px 22px;
            background: white;
            border-top: 1px solid #eee;
        }

        /* ===== Registration Modal ===== */
        /* ===== Registration / Database Modal ===== */
        #registration-modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(8px);
            z-index: 2500;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
        #registration-modal-overlay.active { display: flex; }
        .registration-box {
            background: #fff;
            border-radius: 24px;
            width: 100%;
            max-width: 500px;
            position: relative;
            height: auto;
            max-height: 85vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 40px 100px rgba(0,0,0,0.6);
            animation: rModalIn 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes rModalIn {
            from { opacity: 0; transform: scale(0.95) translateY(30px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        /* Register Modal CSS */
        .register-card {
            background: white; border-radius: 24px;
            width: 100%; max-width: 560px;
            padding: 48px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.5);
            position: relative;
        }
        .register-close-x {
            background: none; border: none; cursor: pointer; color: #666; font-size: 22px; line-height: 1; padding: 2px 6px; border-radius: 6px; position: absolute; right: 20px; top: 20px; transition: 0.2s;
        }
        .register-close-x:hover { background: #f0f0f0; }

        .card-logo { display:flex; align-items:center; gap:14px; margin-bottom:32px; }
        .card-logo img { height:48px; width:auto; }
        .card-logo .bec-name { font-size:0.7rem; font-weight:800; letter-spacing:0.1em; text-transform:uppercase; color:#64748b; }
        .card-header { margin-bottom:32px; text-align: left; }
        .card-header h1 { font-size:1.6rem; font-weight:900; color:#0f172a; margin:0;}
        .card-header p  { font-size:0.9rem; color:#64748b; margin-top:8px; line-height:1.6; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:0 20px; }
        .form-group { margin-bottom:20px; }
        .form-group.full { grid-column:span 2; }
        .form-label { display:block; font-size:0.78rem; font-weight:800; color:#475569; text-transform:uppercase; letter-spacing:0.07em; margin-bottom:8px; text-align: left; }
        .form-control { width:100%; padding:13px 16px; border:1.5px solid #e2e8f0; border-radius:10px; font-family:'Inter',sans-serif; font-size:0.9rem; color:#0f172a; background:#f8fafc; transition:all 0.2s; box-sizing: border-box; }
        .form-control:focus { outline:none; border-color:#4f46e5; background:white; box-shadow:0 0 0 4px rgba(79,70,229,0.12); }
        .form-error { font-size:0.78rem; color:#ef4444; margin-top:5px; text-align: left;}
        .btn-submit { width:100%; padding:15px; background:linear-gradient(135deg,#4f46e5,#7c3aed); color:white; border:none; border-radius:10px; font-family:'Inter',sans-serif; font-size:1rem; font-weight:800; cursor:pointer; transition:all 0.3s; box-shadow:0 8px 20px rgba(79,70,229,0.35); }
        .btn-submit:hover { transform:translateY(-2px); }
        .form-footer { text-align:center; margin-top:24px; font-size:0.875rem; color:#64748b; }
        .form-footer a { color:#4f46e5; font-weight:700; text-decoration:none; }
        .step-pills { display:flex; gap:8px; margin-bottom:32px; flex-wrap:wrap; }
        .pill { padding:6px 14px; border-radius:99px; font-size:0.72rem; font-weight:800; text-transform:uppercase; letter-spacing:0.05em; }
        .pill-1 { background:rgba(79,70,229,0.1); color:#4f46e5; }
        .pill-2 { background:#f1f5f9; color:#94a3b8; }

        /* Dashboard Sidebar */
        .db-sidebar {
            width: 260px;
            background: #1a1a2e;
            color: white;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255,255,255,0.1);
        }
        .db-sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .db-sidebar-header h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .db-menu {
            flex: 1;
            padding: 20px 15px;
            overflow-y: auto;
        }
        .db-menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
            border-radius: 12px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 5px;
            transition: all 0.2s;
            cursor: pointer;
        }
        .db-menu-item:hover {
            background: rgba(255,255,255,0.05);
            color: white;
        }
        .db-menu-item.active {
            background: #007bff;
            color: white;
            box-shadow: 0 4px 15px rgba(0,123,255,0.3);
        }
        .db-menu-item svg {
            width: 20px;
            height: 20px;
            opacity: 0.9;
        }

        /* Dashboard Content */
        .db-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f8faff;
            overflow: hidden;
        }
        .db-header {
            padding: 20px 40px;
            background: white;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .db-header h3 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
        }

        .db-body {
            flex: 1;
            padding: 40px;
            overflow-y: auto;
            background: #f8fafc;
        }

        /* Premium Registration & Portal CSS */
        .registration-box {
            background: #ffffff !important;
            border-radius: 30px !important;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.15) !important;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #registration-modal-overlay.active #registration-modal-box {
            transform: scale(1);
            opacity: 1;
        }

        /* Responsive Modal Sizes */
        @media (min-width: 1200px) {
            .registration-box { width: 90vw; height: 90vh; max-width: 1400px; }
        }
        @media (max-width: 1199px) {
            .registration-box { width: 95vw; height: 95vh; }
        }

        /* Sidebar Styling */
        .db-sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: white;
            display: flex;
            flex-direction: column;
            padding: 30px 20px;
            flex-shrink: 0;
        }

        .db-sidebar-header {
            margin-bottom: 40px;
            padding: 0 10px;
        }

        .db-sidebar-header h2 {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #38bdf8;
            margin: 0;
            text-transform: uppercase;
        }

        .db-menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
            margin-bottom: 8px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s;
            color: #94a3b8;
            font-weight: 600;
        }

        .db-menu-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: white;
        }

        .db-menu-item.active {
            background: #3b82f6;
            color: white;
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3);
        }

        /* Content Area Styling */
        .db-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #f8fafc;
        }

        .db-header {
            padding: 25px 40px;
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
        }

        /* Premium Dashboard Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            display: flex;
            align-items: center;
            gap: 20px;
            border: 1px solid #f1f5f9;
            transition: transform 0.2s;
        }

        .stat-card:hover { transform: translateY(-3px); }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-card h3 { font-size: 1.5rem; font-weight: 800; margin: 4px 0 0 0; color: #1e293b; }
        .stat-card small { color: #64748b; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; }

        /* Tables & Lists */
        .db-card {
            background: white;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .db-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .db-table th {
            background: #f8fafc;
            padding: 16px 24px;
            text-align: left;
            font-size: 0.75rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid #e2e8f0;
        }

        .db-table td {
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .db-table tr:hover td { background-color: #fcfdfe; }

        /* Step Progress for Students */
        .student-steps {
            display: flex;
            justify-content: space-between;
            margin-bottom: 50px;
            position: relative;
            padding: 0 40px;
        }

        .student-steps::before {
            content: '';
            position: absolute;
            top: 24px; left: 60px; right: 60px;
            height: 3px; background: #e2e8f0;
            z-index: 1;
        }

        .s-step {
            position: relative; z-index: 2;
            display: flex; flex-direction: column; align-items: center; gap: 12px;
            width: 120px;
        }

        .s-step-circle {
            width: 48px; height: 48px; border-radius: 50%;
            background: white; border: 3px solid #e2e8f0;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; color: #94a3b8; transition: all 0.3s;
        }

        .s-step.active .s-step-circle {
            background: #3b82f6; border-color: #3b82f6; color: white;
            box-shadow: 0 0 0 8px rgba(59, 130, 246, 0.15);
        }

        .s-step.completed .s-step-circle {
            background: #10b981; border-color: #10b981; color: white;
        }

        .s-step-label { font-size: 0.875rem; font-weight: 700; color: #64748b; }
        .s-step.active .s-step-label { color: #3b82f6; }

        /* Role Portal Styling */
        .portal-login-box {
            max-width: 450px; width: 100%;
            background: white; padding: 50px; border-radius: 32px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        .portal-brand img { height: 60px; margin-bottom: 30px; }

        .btn-portal-primary {
            background: #3b82f6; color: white; border: none;
            padding: 18px; border-radius: 16px; font-weight: 800;
            width: 100%; cursor: pointer; transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-portal-primary:hover { background: #2563eb; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2); }

        .tab-pane { display: none; }
        .tab-pane.active { display: block; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }

        .badge {
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 800;
        }
        .badge-blue { background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; }
        .badge-green { background: #ecfdf5; color: #059669; border: 1px solid #d1fae5; }

        @media (max-width: 1024px) {
            .db-sidebar { width: 80px; padding: 30px 10px; }
            .db-sidebar-header h2, .db-menu-item span { display: none; }
            .db-menu-item { justify-content: center; padding: 15px; }
        }


        #tmodal-comment-field {
            flex: 1;
            padding: 12px 18px;
            border-radius: 8px;
            border: 1px solid #ddd;
            background: #444; /* Darker as per image */
            color: white;
            font-size: 14px;
            outline: none;
        }
        #tmodal-comment-field::placeholder { color: #bbb; }
        #tmodal-comment-submit {
            background: #ccc;
            color: #666;
            border: none;
            border-radius: 8px;
            padding: 0 25px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }
        #tmodal-comment-submit.active {
            background: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <div id="pano"></div>
    @include('components.audio-player')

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

    <!-- Local Audio Removed in favor of Global Audio Player -->

    <!-- Main Tour UI (Hidden Until Onboarding Complete) -->
    <div id="tour-ui" style="display: none;"> <!-- Hidden until tour starts -->
        <button id="home-btn">
            <svg viewBox="0 0 24 24"><path d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" /></svg>
        </button>

        <button id="sidebar-toggle" onclick="document.getElementById('sidebar-rooms').classList.toggle('active')">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="9" y1="3" x2="9" y2="21"></line></svg>
        </button>

        <!-- Global Audio Control will handle mute toggling -->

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
                <div class="room-item" data-id="ruang-5g" onclick="switchRoom('ruang-5g')">Ruang 5G</div>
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
            <p style="max-width: 280px; line-height: 1.5;">Klik tombol hotspot atau daftar ruangan<br>untuk berpindah ruangan</p>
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
                <button type="button" class="btn-footer" id="btn-open-registration" onclick="if(window.openRegisterIframe) { window.openRegisterIframe(); }">
                    <svg style="width:22px;height:22px" viewBox="0 0 24 24"><path fill="currentColor" d="M15,14C12.33,14 7,15.33 7,18V20H23V18C23,15.33 17.67,14 15,14M6,10V7H4V10H1V12H4V15H6V12H9V10M15,12A4,4 0 0,0 19,8A4,4 0 0,0 15,4A4,4 0 0,0 11,8A4,4 0 0,0 15,12Z" /></svg>
                    DAFTAR SEKARANG
                </button>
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
                <video id="tutorial-video-el" preload="auto" poster="{{ asset('assets/video/intro video.jpeg') }}" controls>
                    <source src="{{ asset('assets/video/video tutorial final.mp4') }}" type="video/mp4">
                </video>
                <div id="tmodal-play-overlay" style="background-image: url('{{ asset('assets/video/intro video.jpeg') }}'); background-size: cover; background-position: center; flex-direction: column;">
                    <!-- Full overlay is now clickable -->
                </div>
            </div>
            <!-- Custom progress bar removed in favor of native video controls -->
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
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 12px 22px; border-bottom: 1px solid #eee;">
                    <div id="btn-back-to-video" style="color: #007bff; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 5px; font-size: 14px;">
                        <svg style="width:18px;height:18px" viewBox="0 0 24 24"><path fill="currentColor" d="M20,11V13H8L13.5,18.5L12.08,19.92L4.16,12L12.08,4.08L13.5,5.5L8,11H20Z" /></svg>
                        Kembali ke Video
                    </div>
                    <div style="font-weight: 700; color: #1a1a2e; font-size: 14px;">Komentar (<span id="tmodal-comment-count-header">4</span>)</div>
                </div>
                <div id="tmodal-comment-list">
                    <div class="tcomment-item">
                        <div class="tcomment-avatar">BK</div>
                        <div class="tcomment-body">
                            <div class="tcomment-header">
                                <div class="tcomment-name">Budi Kurniawan</div>
                                <div class="tcomment-time">2 hari yang lalu</div>
                            </div>
                            <div class="tcomment-text">Gambarnya jernih sekali, berasa beneran di lokasi! 👍</div>
                        </div>
                    </div>
                    <div class="tcomment-item">
                        <div class="tcomment-avatar">SA</div>
                        <div class="tcomment-body">
                            <div class="tcomment-header">
                                <div class="tcomment-name">Siti Aminah</div>
                                <div class="tcomment-time">1 jam yang lalu</div>
                            </div>
                            <div class="tcomment-text">Kualitas videonya oke banget. Fitur pendaftarannya di sebelah mana ya?</div>
                        </div>
                    </div>
                    <div class="tcomment-item" style="margin-left: 48px;">
                        <div class="tcomment-avatar admin-av">Ad</div>
                        <div class="tcomment-body" style="background: #f0f7ff;">
                            <div class="tcomment-header">
                                <div class="tcomment-name">Admin<span class="tcomment-admin-badge">Admin</span></div>
                                <div class="tcomment-time">45 menit yang lalu</div>
                            </div>
                            <div class="tcomment-text">Halo Siti! Tombol pendaftaran ada di pojok kanan bawah dashboard ya.</div>
                        </div>
                    </div>
                    <div class="tcomment-item">
                        <div class="tcomment-avatar">RD</div>
                        <div class="tcomment-body">
                            <div class="tcomment-header">
                                <div class="tcomment-name">Rina Dewi</div>
                                <div class="tcomment-time">15 menit yang lalu</div>
                            </div>
                            <div class="tcomment-text">Admin, apakah ada kelas offline untuk bulan depan?</div>
                        </div>
                    </div>
                </div>
                <div class="tcomment-input-area" style="padding: 16px 22px; border-top: 1px solid #eee; display: flex; gap: 10px; background: #f8fafc; position: sticky; bottom: 0;">
                    <input type="text" id="tmodal-input-comment" placeholder="Ketik pertanyaan Anda di sini..." style="flex: 1; padding: 12px 18px; border: 1.5px solid #e2e8f0; border-radius: 99px; font-family: 'Inter', sans-serif; font-size: 0.9rem; outline: none;">
                    <button id="tmodal-send-comment" onclick="window.submitComment()" style="background: #4f46e5; color: white; border: none; border-radius: 99px; padding: 0 24px; font-weight: 700; cursor: pointer; transition: all 0.2s;">Kirim</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Native DOM Register Popup Modal -->
    <div id="register-dom-overlay" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(0,0,0,0.8); align-items:center; justify-content:center; backdrop-filter:blur(5px); overflow-y: auto; padding: 20px;">
        <div class="register-card">
            <button class="register-close-x" onclick="closeRegisterDOM()" title="Tutup">&#10005;</button>

            <div class="card-logo">
                <img src="{{ asset('assets/logo_BEC.png') }}" alt="BEC">
                <div>
                    <div style="font-size:1rem; font-weight:900; color:#0f172a;">Brilliant English Course</div>
                    <div class="bec-name">Kampung Inggris Kediri</div>
                </div>
            </div>

            <div class="step-pills">
                <span class="pill pill-1">① Buat Akun</span>
                <span class="pill pill-2">② Isi Data</span>
                <span class="pill pill-2">③ Pilih Kursus</span>
            </div>

            <div class="card-header">
                <h1>Daftar Akun Pendaftar</h1>
                <p>Langkah pertama pendaftaran BEC. Setelah membuat akun, lengkapi data diri dan pilih program kursus Anda.</p>
            </div>

            @if ($errors->any())
                <div style="background:#fee2e2;color:#991b1b;padding:14px 18px;border-radius:10px;margin-bottom:20px;font-size:0.875rem;border:1px solid #fca5a5; text-align: left;">
                    @foreach ($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="form-group full">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Sesuai kartu identitas">
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group full">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="aktif@email.com">
                        @error('email') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Min. 8 karakter">
                        @error('password') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password">
                    </div>
                </div>

                <button type="submit" class="btn-submit">BUAT AKUN &amp; LANJUTKAN →</button>
            </form>

            <div class="form-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>
    </div>

    <!-- BEC Registration / Admission Portal Modal -->
    <div id="registration-modal-overlay">
        <div class="registration-box" id="registration-modal-box">
            
            <!-- Unified Login Portal (Initial Screen) -->
            <div id="portal-entry" style="display: flex; align-items: center; justify-content: center; height: 100%; background: #f1f5f9; padding: 40px;">
                <div class="portal-login-box">
                    <button class="close-reg-x" style="position: absolute; right: 25px; top: 25px;" onclick="closeRegModal()">&#10005;</button>
                    
                    <div class="portal-brand">
                        <img src="{{ asset('assets/logo_BEC.png') }}" alt="BEC Logo">
                        <h2 style="font-size: 1.75rem; font-weight: 800; color: #1e293b; margin-top: 10px;">Portal Pendaftaran</h2>
                        <p style="color: #64748b; margin-bottom: 40px;">Silakan masuk untuk melanjutkan pendaftaran Anda.</p>
                    </div>

                    <div style="text-align: left;">
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; font-size: 0.875rem; font-weight: 700; color: #475569; margin-bottom: 8px;">Username atau Email</label>
                            <input type="text" id="portal-user" placeholder="Masukkan username anda" style="width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; transition: 0.2s;">
                        </div>
                        <div style="margin-bottom: 30px;">
                            <label style="display: block; font-size: 0.875rem; font-weight: 700; color: #475569; margin-bottom: 8px;">Password</label>
                            <input type="password" id="portal-pass" placeholder="••••••••" style="width: 100%; padding: 14px 18px; border-radius: 12px; border: 1px solid #e2e8f0; outline: none; transition: 0.2s;">
                        </div>
                        <button class="btn-portal-primary" onclick="attemptLogin()">MASUK KE PORTAL</button>
                    </div>

                    <div style="margin-top: 30px; border-top: 1px solid #f1f5f9; padding-top: 20px;">
                        <p style="font-size: 0.875rem; color: #64748b;">Belum memiliki akun? <a href="javascript:void(0)" onclick="closeRegModal(); openRegisterIframe();" style="color: #3b82f6; font-weight: 700; text-decoration: none;">Daftar Sekarang →</a></p>
                        <div style="margin-top: 15px; display: flex; align-items: center; justify-content: center; gap: 8px;">
                            <span style="font-size: 0.75rem; color: #94a3b8;">Akses Admin?</span>
                            <button onclick="document.getElementById('portal-pass').value='admin123'; attemptLogin();" style="background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 6px; padding: 4px 10px; font-size: 0.7rem; font-weight: 700; color: #64748b; cursor: pointer; transition: 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">LOGIN ADMIN</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Portal Interface (The Main Dashboard) -->
            <div id="portal-interface" style="display: none; width: 100%; height: 100%;">
                <!-- Sidebar -->
                <div class="db-sidebar">
                    <div class="db-sidebar-header">
                        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 8px;">
                            <img src="{{ asset('assets/logo_BEC.png') }}" style="height: 32px;">
                            <h2 id="sidebar-role-label">BEC PORTAL</h2>
                        </div>
                        <p style="font-size: 11px; color: #64748b; font-weight: 700; text-transform: uppercase;">Main Dashboard</p>
                    </div>
                    
                    <div class="db-menu" id="sidebar-menu-container" style="flex: 1;">
                        <!-- JS Dynamic Menu Items -->
                    </div>

                    <div style="padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.05);">
                        <button onclick="exitPortal()" style="width: 100%; display: flex; align-items: center; gap: 12px; padding: 12px 20px; border-radius: 12px; background: rgba(239, 68, 68, 0.1); color: #ef4444; border: none; cursor: pointer; font-weight: 700; transition: 0.2s;" onmouseover="this.style.background='rgba(239, 68, 68, 0.2)'" onmouseout="this.style.background='rgba(239, 68, 68, 0.1)'">
                            <svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M16,17V14H9V10H16V7L21,12L16,17M14,2A2,2 0 0,1 16,4V6H14V4H5V20H14V18H16V20A2,2 0 0,1 14,22H5A2,2 0 0,1 3,20V4A2,2 0 0,1 5,2H14Z" /></svg>
                            Ganti Akun
                        </button>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="db-content">
                    <div class="db-header">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 40px; height: 40px; background: #eff6ff; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #3b82f6;">
                                <svg id="header-icon" viewBox="0 0 24 24" style="width:24px;height:24px;"><path fill="currentColor" d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" /></svg>
                            </div>
                            <h3 id="reg-tab-title">Overview Dashboard</h3>
                        </div>
                        <button class="close-reg-x" onclick="closeRegModal()">&#10005;</button>
                    </div>
                    
                    <div class="db-body">
                        <!-- Tab: Welcome (Overview) -->
                        <div id="tab-welcome" class="tab-pane active">
                            <!-- Student Overview Inner -->
                            <div id="student-overview" style="display: none;">
                                <div style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); border-radius: 24px; padding: 40px; color: white; margin-bottom: 40px; position: relative; overflow: hidden; box-shadow: 0 10px 30px rgba(59, 130, 246, 0.2);">
                                    <div style="position: relative; z-index: 2;">
                                        <h2 style="font-size: 2.25rem; font-weight: 800; margin-bottom: 12px; letter-spacing: -1px;">Halo, Calon Siswa Brilliant! 👋</h2>
                                        <p style="font-size: 1.125rem; opacity: 0.9; max-width: 600px; line-height: 1.6;">Selamat datang di portal pendaftaran BEC. Mari lengkapi beberapa langkah sederhana untuk memulai perjalanan belajar Anda.</p>
                                        
                                        <div style="display: flex; gap: 40px; margin-top: 30px;">
                                            <div class="stat-mini">
                                                <div style="font-size: 1.5rem; font-weight: 800;">{{ count($students) }}</div>
                                                <div style="font-size: 0.8rem; opacity: 0.8; font-weight: 600;">ALUMNI BEC</div>
                                            </div>
                                            <div style="width: 1px; background: rgba(255,255,255,0.2);"></div>
                                            <div class="stat-mini">
                                                <div style="font-size: 1.5rem; font-weight: 800;">{{ count($courses) }}</div>
                                                <div style="font-size: 0.8rem; opacity: 0.8; font-weight: 600;">PILIHAN PROGRAM</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div style="position: absolute; right: -50px; bottom: -50px; font-size: 240px; opacity: 0.1; transform: rotate(-15deg);">✨</div>
                                </div>

                                <h4 style="font-size: 1.125rem; font-weight: 800; color: #1e293b; margin-bottom: 25px; display: flex; align-items: center; gap: 10px;">
                                    <span style="color: #3b82f6;">●</span> Progress Pendaftaran
                                </h4>

                                <div class="student-steps" style="margin-bottom: 60px;">
                                    <div class="s-step active">
                                        <div class="s-step-circle">1</div>
                                        <div class="s-step-label">Pilih Program</div>
                                    </div>
                                    <div class="s-step">
                                        <div class="s-step-circle">2</div>
                                        <div class="s-step-label">Data Diri</div>
                                    </div>
                                    <div class="s-step">
                                        <div class="s-step-circle">3</div>
                                        <div class="s-step-label">Bayar</div>
                                    </div>
                                    <div class="s-step">
                                        <div class="s-step-circle">4</div>
                                        <div class="s-step-label">Verifikasi</div>
                                    </div>
                                </div>

                                <div style="display: flex; justify-content: center; gap: 20px;">
                                    <a href="javascript:void(0)" onclick="if(window.closeRegModal) window.closeRegModal(); if(window.openRegisterIframe) window.openRegisterIframe(); return false;" class="btn-portal-primary" style="width: auto; padding: 18px 60px; font-size: 1.125rem; text-decoration:none;">
                                        <div style="display:flex; align-items:center; gap:10px;">
                                            <svg style="width:24px;height:24px" viewBox="0 0 24 24"><path fill="currentColor" d="M15,14C12.33,14 7,15.33 7,18V20H23V18C23,15.33 17.67,14 15,14M6,10V7H4V10H1V12H4V15H6V12H9V10M15,12A4,4 0 0,0 19,8A4,4 0 0,0 15,4A4,4 0 0,0 11,8A4,4 0 0,0 15,12Z" /></svg>
                                            DAFTAR SEKARANG
                                        </div>
                                    </a>
                                </div>
                            </div>

                            <!-- Admin Overview Inner -->
                            <div id="admin-overview" style="display: none;">
                                <div class="stats-grid">
                                    <div class="stat-card">
                                        <div class="stat-icon" style="background: #e0f2fe; color: #0369a1;">👥</div>
                                        <div>
                                            <small>Total Siswa</small>
                                            <h3>{{ $students->count() }}</h3>
                                        </div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-icon" style="background: #fef9c3; color: #a16207;">📚</div>
                                        <div>
                                            <small>Program Aktif</small>
                                            <h3>{{ $courses->count() }}</h3>
                                        </div>
                                    </div>
                                    <div class="stat-card" style="background: white; border-bottom: 4px solid #10b981;">
                                        <div class="stat-icon" style="background: #ecfdf5; color: #059669;">💰</div>
                                        <div>
                                            <small>Pendapatan Berhasil</small>
                                            <h3>Rp {{ number_format($payments->where('status', 'success')->sum('amount'), 0, ',', '.') }}</h3>
                                        </div>
                                    </div>
                                    <div class="stat-card">
                                        <div class="stat-icon" style="background: #f3f4f6; color: #374151;">📅</div>
                                        <div>
                                            <small>Periode Terdaftar</small>
                                            <h3>{{ $periods->count() }}</h3>
                                        </div>
                                    </div>
                                </div>

                                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
                                    <div class="db-card" style="padding: 30px; background: white;">
                                        <h4 style="margin:0 0 15px 0; color: #1e293b; font-weight: 800;">Manajemen Basis Data</h4>
                                        <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6;">Selamat bekerja, Admin! Anda sedang berada di panel kontrol utama <strong>adminkampunginggris</strong>. Panel ini terhubung langsung dengan sistem VirtualAR untuk memudahkan verifikasi calon pendaftar yang masuk dari pengalaman VR.</p>
                                        <div style="display: flex; gap: 15px; margin-top: 25px;">
                                            <button class="badge badge-blue" style="cursor: pointer;">Cek Review ({{ $newRegistrations->where('status', 'pending')->count() }})</button>
                                            <button class="badge badge-green" style="cursor: pointer;">Verifikasi Pembayaran</button>
                                        </div>
                                    </div>
                                    
                                    <div class="db-card" style="padding: 25px; background: #1e293b; color: white;">
                                        <h5 style="margin:0 0 10px 0; color: #38bdf8;">Tips Admin</h5>
                                        <p style="font-size: 0.85rem; opacity: 0.7; margin:0;">Gunakan fitur review untuk melihat kecocokan data calon pendaftar sebelum menekan tombol verifikasi.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab: Courses -->
                        <div id="tab-courses" class="tab-pane">
                            <div class="db-card" style="background: white; border: none; box-shadow: none;">
                                <div style="margin-bottom: 35px;">
                                    <h2 style="font-size: 1.5rem; font-weight: 800; color: #1e293b;">Daftar Program & Kursus</h2>
                                    <p style="color: #64748b;">Pilih program yang ingin Anda kelola atau lihat detailnya.</p>
                                </div>
                                
                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px;">
                                    @foreach($courses as $course)
                                    <div class="db-card" style="padding: 30px; transition: transform 0.2s; border-color: #f1f5f9;" onmouseover="this.style.borderColor='#3b82f6'" onmouseout="this.style.borderColor='#f1f5f9'">
                                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                                            <h3 style="margin:0; font-size: 1.25rem; font-weight: 800; color: #1e293b;">{{ $course->name }}</h3>
                                            <span class="badge badge-blue">Rp {{ number_format($course->price ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                        <p style="color: #64748b; font-size: 0.9rem; line-height: 1.6; margin-bottom: 25px;">{{ $course->description ?? 'Program unggulan BEC untuk penguasaan bahasa Inggris secara intensif.' }}</p>
                                        
                                        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 25px;">
                                            @if(isset($courseFeatures[$course->id]))
                                                @foreach($courseFeatures[$course->id]->take(3) as $feat)
                                                    <span style="font-size: 0.75rem; background: #f8fafc; color: #64748b; padding: 4px 10px; border-radius: 8px; font-weight: 700; border: 1px solid #e2e8f0;">{{ $feat->feature ?? $feat->name }}</span>
                                                @endforeach
                                            @endif
                                        </div>
                                        
                                        <button class="btn-portal-primary" style="padding: 12px; font-size: 0.9rem;">Kelola Detail Program</button>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <!-- Tab: Students (Admin Data) -->
                        <div id="tab-students" class="tab-pane">
                            <!-- New Registrations Section -->
                            <div class="db-card" style="margin-bottom: 40px; border-color: #dbeafe; background: #fdfdff;">
                                <div style="padding: 25px 30px; border-bottom: 1px solid #dbeafe; display: flex; justify-content: space-between; align-items: center;">
                                    <h4 style="margin:0; color: #1e40af; font-weight: 800; display: flex; align-items: center; gap: 12px;">
                                        <span style="font-size: 1.5rem;">🆕</span> Registrasi Portal Baru
                                    </h4>
                                    <span class="badge" style="background: #3b82f6; color: white;">{{ $newRegistrations->where('status', 'pending')->count() }} Menunggu Verifikasi</span>
                                </div>
                                <div style="overflow-x: auto;">
                                    <table class="db-table">
                                        <thead>
                                            <tr>
                                                <th>Nama Pendaftar</th>
                                                <th>Program Pilihan</th>
                                                <th>Waktu Daftar</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($newRegistrations->take(5) as $reg)
                                            <tr>
                                                <td>
                                                    <div style="font-weight: 800; color: #1e293b;">{{ $reg->user->name ?? 'User Unknown' }}</div>
                                                    <div style="font-size: 0.75rem; color: #64748b;">{{ $reg->user->email ?? '-' }}</div>
                                                </td>
                                                <td><span class="badge badge-blue">{{ $reg->course->name ?? 'N/A' }}</span></td>
                                                <td style="color: #64748b; font-size: 0.85rem;">{{ $reg->created_at->format('d/m/Y H:i') }}</td>
                                                <td><span class="badge {{ $reg->status == 'verified' ? 'badge-green' : 'badge-blue' }}">{{ strtoupper($reg->status) }}</span></td>
                                                <td><button class="badge" style="background: #1e293b; color: white; cursor: pointer; border: none;">Detail →</button></td>
                                            </tr>
                                            @empty
                                            <tr><td colspan="5" style="text-align:center; padding: 40px; color: #94a3b8;">Belum ada pendaftar baru yang masuk.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- Master Student Data Section (Legacy) -->
                            <div class="db-card">
                                <div style="padding: 25px 30px; border-bottom: 1px solid #e2e8f0; background: #fff;">
                                    <h4 style="margin:0; color: #1e293b; font-weight: 800;">Master Data Siswa (Legacy DB)</h4>
                                </div>
                                <div style="overflow-x: auto;">
                                    <table class="db-table">
                                        <thead>
                                            <tr>
                                                <th>Nama & Kontak</th>
                                                <th>Kursus</th>
                                                <th>Email</th>
                                                <th>Tanggal Registrasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($students->take(10) as $student)
                                            <tr>
                                                <td>
                                                    <div style="font-weight: 700; color: #1e293b;">{{ $student->fullname }}</div>
                                                    <div style="font-size: 0.75rem; color: #64748b;">{{ $student->contact_number ?? '-' }}</div>
                                                </td>
                                                <td><span class="badge badge-green">{{ $student->course->name ?? 'N/A' }}</span></td>
                                                <td style="color: #64748b;">{{ $student->email ?? '-' }}</td>
                                                <td style="color: #64748b; font-size: 0.85rem;">{{ $student->created_at->format('d M Y') }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Tab: Payments -->
                        <div id="tab-payments" class="tab-pane">
                            <div class="stats-grid" style="margin-bottom: 30px;">
                                <div class="stat-card" style="background: linear-gradient(to right, #ffffff, #f0fdf4);">
                                    <div class="stat-icon" style="background: #10b981; color: white;">💰</div>
                                    <div>
                                        <small>Total Diterima</small>
                                        <h3>Rp {{ number_format($payments->where('status', 'success')->sum('amount'), 0, ',', '.') }}</h3>
                                    </div>
                                </div>
                            </div>

                            <div class="db-card">
                                <div style="padding: 25px 30px; border-bottom: 1px solid #e2e8f0;">
                                    <h4 style="margin:0; font-weight: 800; color: #1e293b;">Log Transaksi Finansial</h4>
                                </div>
                                <div style="overflow-x: auto;">
                                    <table class="db-table">
                                        <thead>
                                            <tr>
                                                <th>Penyetor</th>
                                                <th>Keterangan</th>
                                                <th>Jumlah</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($payments->take(15) as $pay)
                                            <tr>
                                                <td style="font-weight: 700; color: #1e293b;">{{ $pay->student_name ?? 'N/A' }}</td>
                                                <td style="color: #64748b; font-size: 0.85rem;">Pembayaran Kursus - ID #{{ $pay->id }}</td>
                                                <td style="font-weight: 800; color: #10b981;">Rp {{ number_format($pay->amount ?? $pay->total ?? 0, 0, ',', '.') }}</td>
                                                <td><span class="badge {{ $pay->status == 'success' ? 'badge-green' : 'badge-blue' }}">{{ strtoupper($pay->status) }}</span></td>
                                                <td><button class="badge badge-blue" style="cursor: pointer; border: none;">Kwitansi</button></td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Add other panes as needed similar to above -->
                        <div id="tab-periods" class="tab-pane">
                             <div class="db-card">
                                <div style="padding: 25px 30px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between;">
                                    <h4 style="margin:0; font-weight: 800;">Kelola Periode Belajar</h4>
                                    <button class="btn-portal-primary" style="width: auto; padding: 10px 20px; font-size: 0.8rem;">+ Periode Baru</button>
                                </div>
                                <table class="db-table">
                                    <thead><tr><th>Nama Periode</th><th>Mulai Belajar</th><th>Estimasi Selesai</th><th>Aksi</th></tr></thead>
                                    <tbody>
                                        @foreach($periods as $p)
                                        <tr>
                                            <td style="font-weight: 700; color: #1e293b;">Periode {{ \Carbon\Carbon::parse($p->date ?? $p->start_date)->format('F Y') }}</td>
                                            <td style="color: #64748b;">{{ \Carbon\Carbon::parse($p->date ?? $p->start_date)->format('d M Y') }}</td>
                                            <td style="color: #94a3b8;">{{ \Carbon\Carbon::parse($p->date ?? $p->start_date)->addMonths(1)->format('d M Y') }}</td>
                                            <td><button class="badge badge-blue" style="cursor: pointer; border: none;">Ubah</button></td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="tab-banks" class="tab-pane">
                             <div class="db-card">
                                <div style="padding: 25px 30px; border-bottom: 1px solid #e2e8f0;">
                                    <h4 style="margin:0; font-weight: 800;">Rekening Pembayaran Kursus</h4>
                                </div>
                                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; padding: 30px;">
                                    @foreach($banks as $b)
                                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 25px; border-radius: 20px;">
                                        <div style="font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 5px;">{{ strtoupper($b->name) }}</div>
                                        <div style="font-size: 1.25rem; font-family: monospace; letter-spacing: 2px; color: #3b82f6; margin-bottom: 15px;">{{ $b->number }}</div>
                                        <div style="font-size: 0.85rem; color: #64748b; font-weight: 700; text-transform: uppercase;">A/N {{ $b->owner }}</div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                    </div> <!-- end db-body -->
                </div> <!-- end db-content -->
            </div> <!-- end portal interface -->
        </div> <!-- end registration box -->
    </div> <!-- end registration modal overlay -->

    <script src="https://cdn.jsdelivr.net/npm/marzipano@0.10.2/dist/marzipano.min.js"></script>
    <script>
        // Define global handlers before DOM traversal to ensure instantaneous availability
        window.openRegisterIframe = function() {
            var overlay = document.getElementById('register-dom-overlay');
            if(overlay) overlay.style.display = 'flex';
            try {
                var audioEl = document.getElementById('global-bg-audio');
                var iconMutedEl = document.getElementById('global-icon-muted');
                var iconUnmutedEl = document.getElementById('global-icon-unmuted');
                if (audioEl && !audioEl.paused) {
                    audioEl.pause();
                    if(iconMutedEl) iconMutedEl.style.display = 'block';
                    if(iconUnmutedEl) iconUnmutedEl.style.display = 'none';
                }
            } catch(e) {
                console.log("Audio toggle skipped in openRegisterIframe");
            }
        };
        window.closeRegisterDOM = function() {
            var overlay = document.getElementById('register-dom-overlay');
            if(overlay) overlay.style.display = 'none';
        };

        @if ($errors->any())
            // Auto open if there are validation errors from Laravel backend
            document.addEventListener('DOMContentLoaded', function() { window.openRegisterIframe(); });
        @endif
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Audio & Onboarding Modal Elements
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

            const audio = document.getElementById('global-bg-audio');
            const muteToggle = document.getElementById('global-mute-toggle');

            // Onboarding Steps
            const showWelcome = () => {
                modalAudio.style.display = 'none';
                modalWelcome.style.display = 'block';
            };
            const showCamera = () => {
                modalWelcome.style.display = 'none';
                modalCamera.style.display = 'block';
            };
            const showLoading = () => {
                modalCamera.style.display = 'none';
                modalLoading.style.display = 'block';
            };
            const showEnteringArea = () => {
                modalLoading.style.display = 'none';
                modalEntering.style.display = 'flex';
                setTimeout(() => { showDroneVideo(); }, 3000);
            };
            const showDroneVideo = () => {
                modalEntering.style.display = 'none';
                modalVideo.style.display = 'flex';
                droneVideo.play().catch(e => console.log("Auto-play blocked:", e));
                droneVideo.onended = () => { startTour(); };
            };
            const showDenied = () => {
                modalCamera.style.display = 'none';
                modalDenied.style.display = 'block';
            };
            const resetOnboarding = () => {
                modalDenied.style.display = 'none';
                modalAudio.style.display = 'block';
                audio.pause();
                audio.currentTime = 0;
            };
            const startTour = () => {
                droneVideo.pause();
                modalVideo.style.transition = 'opacity 1s ease';
                modalVideo.style.opacity = '0';
                overlay.style.transition = 'opacity 1s ease';
                overlay.style.opacity = '0';
                setTimeout(() => {
                    overlay.style.display = 'none';
                    modalVideo.style.display = 'none';
                    document.getElementById('tour-ui').style.display = 'block';
                    if (muteToggle) muteToggle.style.display = 'flex';
                    if (window.startAutorotate) window.startAutorotate();
                }, 1000);
            };

            // Audio Logic
            // Audio UI sync is handled by global component
            const syncAudioUI = () => {};

            // Onboarding Click Handlers
            btnYes.onclick = () => {
                audio.play().catch(e => console.log('Autoplay blocked:', e));
                showWelcome();
            };
            btnNo.onclick = () => {
                showWelcome();
            };
            btnStart.onclick = () => showCamera();
            btnAllow.onclick = () => {
                showLoading();
                setTimeout(() => {
                    showEnteringArea(); 
                    if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                        navigator.mediaDevices.getUserMedia({ video: true })
                            .then((stream) => { stream.getTracks().forEach(track => track.stop()); })
                            .catch((err) => { console.error("Camera access denied:", err); });
                    }
                }, 2000);
            };
            btnDeny.onclick = () => showDenied();
            btnBack.onclick = () => resetOnboarding();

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
                { id: "ruang-5g", name: "Ruang 5G", image: "5g.jpg" },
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
                "ruang-1": [ { target: "ruang-2", label: "Menuju Ruang 2", yaw: 0.5, pitch: 0 } ],
                "ruang-2": [ { target: "ruang-1", label: "Kembali ke Ruang 1", yaw: -2.5, pitch: 0 }, { target: "ruang-3", label: "Menuju Ruang 3", yaw: 0.5, pitch: 0 } ],
                "ruang-3": [ { target: "ruang-2", label: "Kembali ke Ruang 2", yaw: -2.5, pitch: 0 }, { target: "ruang-4a", label: "Menuju Ruang 4A", yaw: 0.5, pitch: 0 } ],
                "ruang-4a": [ { target: "ruang-3", label: "Kembali ke Ruang 3", yaw: -2.5, pitch: 0 }, { target: "ruang-4b", label: "Menuju Ruang 4B", yaw: 0.5, pitch: 0 } ],
                "ruang-4b": [ { target: "ruang-4a", label: "Kembali ke Ruang 4A", yaw: -2.5, pitch: 0 }, { target: "ruang-5", label: "Menuju Ruang 5", yaw: 0.5, pitch: 0 } ],
                "ruang-5": [ { target: "ruang-4b", label: "Kembali ke Ruang 4B", yaw: -2.5, pitch: 0 }, { target: "ruang-5a", label: "Menuju Ruang 5A", yaw: 0.5, pitch: 0 } ],
                "ruang-5a": [ { target: "ruang-5", label: "Kembali ke Ruang 5", yaw: -2.5, pitch: 0 }, { target: "ruang-5b", label: "Menuju Ruang 5B", yaw: 0.5, pitch: 0 } ],
                "ruang-5b": [ { target: "ruang-5a", label: "Kembali ke Ruang 5A", yaw: -2.5, pitch: 0 }, { target: "ruang-5c", label: "Menuju Ruang 5C", yaw: 0.5, pitch: 0 } ],
                "ruang-5c": [ { target: "ruang-5b", label: "Kembali ke Ruang 5B", yaw: -2.5, pitch: 0 }, { target: "ruang-5d", label: "Menuju Ruang 5D", yaw: 0.5, pitch: 0 } ],
                "ruang-5d": [ { target: "ruang-5c", label: "Kembali ke Ruang 5C", yaw: -2.5, pitch: 0 }, { target: "ruang-5e", label: "Menuju Ruang 5E", yaw: 0.5, pitch: 0 } ],
                "ruang-5e": [ { target: "ruang-5d", label: "Kembali ke Ruang 5D", yaw: -2.5, pitch: 0 }, { target: "ruang-5f", label: "Menuju Ruang 5F", yaw: 0.5, pitch: 0 } ],
                "ruang-5f": [ { target: "ruang-5e", label: "Kembali ke Ruang 5E", yaw: -2.5, pitch: 0 }, { target: "ruang-5g", label: "Menuju Ruang 5G", yaw: 0.5, pitch: 0 } ],
                "ruang-5g": [ { target: "ruang-5f", label: "Kembali ke Ruang 5F", yaw: -2.5, pitch: 0 }, { target: "ruang-6", label: "Menuju Ruang 6", yaw: 0.5, pitch: 0 } ],
                "ruang-6": [ { target: "ruang-5g", label: "Kembali ke Ruang 5G", yaw: -2.5, pitch: 0 }, { target: "ruang-6a", label: "Menuju Ruang 6A", yaw: 0.5, pitch: 0 } ],
                "ruang-6a": [ { target: "ruang-6", label: "Kembali ke Ruang 6", yaw: -2.5, pitch: 0 }, { target: "ruang-7", label: "Menuju Ruang 7", yaw: 0.5, pitch: 0 } ],
                "ruang-7": [ { target: "ruang-6a", label: "Kembali ke Ruang 6A", yaw: -2.5, pitch: 0 }, { target: "ruang-7a", label: "Menuju Ruang 7A", yaw: 0.5, pitch: 0 } ],
                "ruang-7a": [ { target: "ruang-7", label: "Kembali ke Ruang 7", yaw: -2.5, pitch: 0 }, { target: "ruang-7b", label: "Menuju Ruang 7B", yaw: 0.5, pitch: 0 } ],
                "ruang-7b": [ { target: "ruang-7a", label: "Kembali ke Ruang 7A", yaw: -2.5, pitch: 0 }, { target: "ruang-8", label: "Menuju Ruang 8", yaw: 0.5, pitch: 0 } ],
                "ruang-8": [ { target: "ruang-7b", label: "Kembali ke Ruang 7B", yaw: -2.5, pitch: 0 }, { target: "ruang-9", label: "Menuju Ruang 9", yaw: 0.5, pitch: 0 } ],
                "ruang-9": [ { target: "ruang-8", label: "Kembali ke Ruang 8", yaw: -2.5, pitch: 0 }, { target: "ruang-11", label: "Menuju Ruang 11", yaw: 0.5, pitch: 0 } ],
                "ruang-11": [ { target: "ruang-9", label: "Kembali ke Ruang 9", yaw: -2.5, pitch: 0 }, { target: "ruang-11a", label: "Menuju Ruang 11A", yaw: 0.5, pitch: 0 } ],
                "ruang-11a": [ { target: "ruang-11", label: "Kembali ke Ruang 11", yaw: -2.5, pitch: 0 }, { target: "ruang-11b", label: "Menuju Ruang 11B", yaw: 0.5, pitch: 0 } ],
                "ruang-11b": [ { target: "ruang-11a", label: "Kembali ke Ruang 11A", yaw: -2.5, pitch: 0 }, { target: "ruang-12", label: "Menuju Ruang 12", yaw: 0.5, pitch: 0 } ],
                "ruang-12": [ { target: "ruang-11b", label: "Kembali ke Ruang 11B", yaw: -2.5, pitch: 0 }, { target: "ruang-13", label: "Menuju Ruang 13", yaw: 0.5, pitch: 0 } ],
                "ruang-13": [ { target: "ruang-12", label: "Kembali ke Ruang 12", yaw: -2.5, pitch: 0 }, { target: "ruang-14", label: "Menuju Ruang 14", yaw: 0.5, pitch: 0 } ],
                "ruang-14": [ { target: "ruang-13", label: "Kembali ke Ruang 13", yaw: -2.5, pitch: 0 }, { target: "ruang-1", label: "Ke Ruang 1", yaw: 0.5, pitch: 0 } ]
            };

            const panoElement = document.getElementById('pano');
            const viewer = new Marzipano.Viewer(panoElement, { controls: { mouseViewMode: 'drag' } });
            const scenes = {};
            const dnPairs = {
                "ruang-2": "2 ( siang hari ).jpeg", "ruang-5a": "5_a ( siang hari ).jpeg", "ruang-5b": "5b ( siang hari ).jpeg",
                "ruang-5c": "5C ( siang hari ).jpeg", "ruang-5f": "5 f ( siang hari ).jpeg", "ruang-6": "6 ( siang hari ).jpeg",
                "ruang-7a": "7a ( siang hari  ).jpeg", "ruang-7b": "7b ( siang hari ).jpeg", "ruang-8": "8 ( siang hari ).jpeg"
            };

            rooms.forEach(room => {
                const source = Marzipano.ImageUrlSource.fromString(`{{ asset('assets/foto360') }}/${room.image}`);
                const geometry = new Marzipano.EquirectGeometry([{ width: 4000 }]);
                const limiter = Marzipano.RectilinearView.limit.traditional(2000, 100*Math.PI/180);
                const view = new Marzipano.RectilinearView(null, limiter);
                scenes[room.id] = viewer.createScene({ source, geometry, view, pinFirstLevel: true });
                if (dnPairs[room.id]) {
                    const daySource = Marzipano.ImageUrlSource.fromString(`{{ asset('assets/foto360') }}/${dnPairs[room.id]}`);
                    scenes[room.id + "-day"] = viewer.createScene({ source: daySource, geometry, view: new Marzipano.RectilinearView(null, limiter), pinFirstLevel: true });
                }
            });

            Object.keys(hotspotsData).forEach(roomId => {
                const scene = scenes[roomId];
                if (!scene) return;
                hotspotsData[roomId].forEach(data => {
                    const create = (s) => {
                        const container = document.createElement('div');
                        container.className = 'hotspot';
                        container.innerHTML = '<div class="hotspot-icon"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M4,11V13H16L10.5,18.5L11.92,19.92L19.84,12L11.92,4.08L10.5,5.5L16,11H4Z" /></svg></div><div class="hotspot-label">' + data.label + '</div>';
                        container.onclick = () => switchRoom(data.target);
                        s.hotspotContainer().createHotspot(container, { yaw: data.yaw, pitch: data.pitch });
                    };
                    create(scene);
                    if (scenes[roomId + "-day"]) create(scenes[roomId + "-day"]);
                });
            });

            // ===== 3D Model Hotspot untuk Ruang 2 (depan tulisan Kampung Inggris Pare) =====
            (function() {
                const scene2    = scenes['ruang-2'];
                const scene2day = scenes['ruang-2-day'];

                function create3DModelHotspot(targetScene) {
                    if (!targetScene) return;

                    // ── Teknik 0×0 anchor ──────────────────────────────
                    // Marzipano menempatkan titik anchor (0×0 div) PERSIS
                    // di posisi pitch/yaw (= level tanah). Konten nyata
                    // ditempatkan absolute dengan bottom:0 sehingga
                    // bagian BAWAH model menempel di tanah dan model
                    // tumbuh ke ATAS, menutupi tulisan Kampung Inggris Pare.
                    const anchor = document.createElement('div');
                    anchor.style.cssText = 'width:0;height:0;position:relative;overflow:visible;pointer-events:none;';

                    // Container konten — tumbuh ke atas dari anchor (tanah)
                    const content = document.createElement('div');
                    content.className = 'hotspot-3d-wrapper';
                    content.style.cssText = 'position:absolute;bottom:0;left:50%;transform:translateX(-50%);pointer-events:auto;';

                    const labelTop = document.createElement('div');
                    labelTop.className = 'hotspot-3d-label-top';
                    labelTop.textContent = '🏫 Kampung Inggris Pare - BEC';

                    const modelContainer = document.createElement('div');
                    modelContainer.className = 'model-viewer-hotspot';

                    const mv = document.createElement('model-viewer');
                    mv.setAttribute('src', '{{ asset("models/bangunan3d.glb") }}');
                    mv.setAttribute('alt', 'Bangunan BEC Kampung Inggris Pare');
                    mv.setAttribute('camera-controls', '');
                    mv.setAttribute('shadow-intensity', '1.5');
                    mv.setAttribute('shadow-softness', '1');
                    mv.setAttribute('exposure', '1.1');
                    mv.setAttribute('environment-image', 'neutral');
                    // Hampir eye-level: phi=82deg ≈ horizontal → terlihat menempel di tanah
                    mv.setAttribute('camera-orbit', '0deg 82deg 100%');
                    mv.setAttribute('min-camera-orbit', 'auto 50deg auto');
                    mv.setAttribute('max-camera-orbit', 'auto 90deg auto');
                    mv.style.width  = '100%';
                    mv.style.height = '100%';
                    mv.style.background = 'transparent';

                    modelContainer.appendChild(mv);
                    // Label di atas model → akan muncul antara tanah & tulisan KAMPUNG INGGRIS PARE
                    content.appendChild(labelTop);
                    content.appendChild(modelContainer);
                    anchor.appendChild(content);

                    // pitch: 0.12 → sedikit di bawah horizon = level tanah di depan pintu
                    targetScene.hotspotContainer().createHotspot(anchor, { yaw: 0.0, pitch: 0.12 });
                }

                create3DModelHotspot(scene2);
                create3DModelHotspot(scene2day);
            })();
            // ===== End 3D Model Hotspot =====

            window.activeSceneId = 'ruang-1';
            window.switchRoom = function(roomId) {
                if (scenes[roomId]) {
                    scenes[roomId].switchTo();
                    window.activeSceneId = roomId;
                    const r = rooms.find(i => i.id === roomId.replace('-day',''));
                    if (r) document.getElementById('current-room-name').textContent = r.name;
                    document.querySelectorAll('.room-item').forEach(el => el.classList.toggle('active', el.getAttribute('data-id') === roomId.replace('-day','')));
                    if (window.startAutorotate) window.startAutorotate();
                }
            };

            setInterval(() => {
                const c = window.activeSceneId;
                if (!c) return;
                if (dnPairs[c] && scenes[c + "-day"]) {
                    const v = scenes[c].view();
                    scenes[c + "-day"].view().setYaw(v.yaw());
                    scenes[c + "-day"].view().setPitch(v.pitch());
                    switchRoom(c + "-day");
                } else if (c.endsWith("-day")) {
                    const n = c.replace("-day", "");
                    if (scenes[n]) {
                        const v = scenes[c].view();
                        scenes[n].view().setYaw(v.yaw());
                        scenes[n].view().setPitch(v.pitch());
                        switchRoom(n);
                    }
                }
            }, 20000);

            const autorotateMovement = Marzipano.autorotate({ yawSpeed: 0.03, targetPitch: 0, targetFov: Math.PI / 2 });
            window.startAutorotate = () => { viewer.startMovement(autorotateMovement); viewer.setIdleMovement(3000, autorotateMovement); };
            switchRoom('ruang-1');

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

            // Logic moved higher up for reliability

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
            const tCommentField   = document.getElementById('tmodal-input-comment');
            const tCommentSubmit  = document.getElementById('tmodal-send-comment');
            const tStatLike       = document.getElementById('tmodal-stat-like');
            const tStatComment    = document.getElementById('tmodal-stat-comment');

            let tViews = 0, tLikes = 0, tLiked = false, tComments = 0;

            function loadTutorialData() {
                if (!tViewCount || !tLikeCount) return;
                fetch('/tutorial-data')
                    .then(res => {
                        if (!res.ok) throw new Error('DB is offline');
                        return res.json();
                    })
                    .then(data => {
                        if (!data) return;
                        tViews = data.views || 0;
                        tLikes = data.likes || 0;
                        if (data.comments) tComments = data.comments.length;
                        
                        tViewCount.textContent = tViews;
                        tLikeCount.textContent = tLikes;
                        updateCommentCounts();
                        
                        if (data.comments) renderComments(data.comments);
                    })
                    .catch(err => console.log("Database connection issue (MySQL is likely OFF). Tutorial data fetch skipped. Error:", err));
            }

            function renderComments(comments) {
                tCommentList.innerHTML = '';
                comments.forEach(comment => {
                    appendCommentUI(comment);
                });
            }

            function appendCommentUI(comment) {
                const item = document.createElement('div');
                item.className = 'tcomment-item';
                if (comment.is_admin) {
                     item.style.marginLeft = '48px';
                }
                
                const avatar = comment.is_admin ? 'Ad' : (comment.user_name ? comment.user_name.charAt(0).toUpperCase() : 'U');
                const avatarClass = comment.is_admin ? 'admin-av' : '';
                const bodyStyle = comment.is_admin ? 'background: #f0f7ff;' : '';
                const timeStr = new Date(comment.created_at).toLocaleDateString('id-ID', { hour: '2-digit', minute: '2-digit' });

                item.innerHTML = `
                    <div class="tcomment-avatar ${avatarClass}">${avatar}</div>
                    <div class="tcomment-body" style="${bodyStyle}">
                        <div class="tcomment-header">
                            <div class="tcomment-name">${comment.user_name} ${comment.is_admin ? '<span class="tcomment-admin-badge">Admin</span>' : ''}</div>
                            <div class="tcomment-time">${timeStr}</div>
                        </div>
                        <div class="tcomment-text">${comment.comment_text.replace(/</g,'&lt;').replace(/>/g,'&gt;')}</div>
                    </div>`;
                tCommentList.appendChild(item);
                tCommentList.scrollTop = tCommentList.scrollHeight;
            }

            loadTutorialData(); 

            function openTutorialModal() {
                tutorialOverlay.classList.add('active');
                if (!audio.paused) {
                    audio.pause();
                    iconMuted.style.display = 'block';
                    iconUnmuted.style.display = 'none';
                }
            }

            function speakIntro(text, callback) {
                if ('speechSynthesis' in window) {
                    window.speechSynthesis.cancel();
                    const utterance = new SpeechSynthesisUtterance(text);
                    utterance.lang = 'id-ID';
                    utterance.rate = 1.0;
                    utterance.pitch = 1.0;
                    const voices = window.speechSynthesis.getVoices();
                    const idVoice = voices.find(v => v.lang.includes('id') || v.lang.includes('ID'));
                    if (idVoice) utterance.voice = idVoice;
                    utterance.onend = () => { if (callback) callback(); };
                    window.speechSynthesis.speak(utterance);
                } else { if (callback) callback(); }
            }

            function closeTutorialModal() {
                tutorialOverlay.classList.remove('active');
                tutorialVideoEl.pause();
                tutorialVideoEl.currentTime = 0;
                tPlayOverlay.style.display = 'flex';
                tPlayOverlay.style.opacity = '1';
                tProgressFill.style.width = '0%';
                tCommentSection.classList.remove('open');
                if ('speechSynthesis' in window) window.speechSynthesis.cancel();
            }

            document.getElementById('btn-video-tutorial').addEventListener('click', openTutorialModal);
            document.getElementById('btn-close-tutorial').addEventListener('click', closeTutorialModal);
            document.getElementById('tmodal-close-x').addEventListener('click', closeTutorialModal);

            tutorialOverlay.addEventListener('click', (e) => { if (e.target === tutorialOverlay) closeTutorialModal(); });

            tPlayOverlay.addEventListener('click', function() {
                const introText = "Selamat Datang di Video Tutorial. Halo Sobat Brilliant !!! Kalian Penasaran dengan BEC AR. Tapi gak bisa membukanya dan ingin bergabung menjadi bagian Brilliant English Course. Yuk Simak videonya guys!";
                if (tPlayOverlay.getAttribute('data-speaking') === 'true') return;
                tPlayOverlay.setAttribute('data-speaking', 'true');

                fetch('/tutorial/view', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                }).then(res => res.json()).then(data => {
                    tViews = data.views;
                    tViewCount.textContent = tViews;
                });

                speakIntro(introText, function() {
                    tutorialVideoEl.play()
                        .then(() => { 
                            tPlayOverlay.style.transition = 'opacity 0.6s ease';
                            tPlayOverlay.style.opacity = '0';
                            setTimeout(() => {
                                tPlayOverlay.style.display = 'none'; 
                                tPlayOverlay.style.opacity = '1'; 
                                tPlayOverlay.setAttribute('data-speaking', 'false');
                            }, 600);
                        })
                        .catch(err => {
                            console.log('Video play error:', err);
                            tPlayOverlay.setAttribute('data-speaking', 'false');
                        });
                });
            });

            function updateStats() {
                tViewCount.textContent = tViews;
                tLikeCount.textContent = tLikes;
                updateCommentCounts();
            }

            // Like toggle
            tStatLike.addEventListener('click', function() {
                tLiked = !tLiked;
                tStatLike.classList.toggle('liked', tLiked);
                
                fetch('/tutorial/like', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ is_liked: tLiked })
                })
                .then(res => {
                    if (!res.ok) throw new Error('Like failed');
                    return res.json();
                })
                .then(data => {
                    tLikes = data.likes || tLikes;
                    tLikeCount.textContent = tLikes;
                })
                .catch(err => console.log('Like update failed:', err));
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

                const originalValue = tCommentField.value;
                tCommentField.value = '';
                tCommentSubmit.classList.remove('active');

                fetch('/tutorial/comment', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ comment_text: text })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        appendCommentUI(data.user_comment);
                        tComments++;
                        updateCommentCounts();
                        
                        // Show admin reply with delay for realism
                        setTimeout(() => {
                            appendCommentUI(data.admin_comment);
                            tComments++;
                            updateCommentCounts();
                        }, 1000);
                    }
                })
                .catch(err => {
                    console.log('Comment error:', err);
                    tCommentField.value = originalValue;
                });
            }
            window.submitComment = submitComment;

            function updateCommentCounts() {
                tCommentCount.textContent = tComments;
                const headerCount = document.getElementById('tmodal-comment-count-header');
                if (headerCount) headerCount.textContent = tComments;
            }

            tCommentField.addEventListener('input', function() {
                if (tCommentField.value.trim().length > 0) {
            tCommentSubmit.classList.add('active');
                } else {
                    tCommentSubmit.classList.remove('active');
                }
            });

            document.getElementById('btn-back-to-video').onclick = () => {
                tCommentSection.classList.remove('open');
            };

            // ===== Registration Modal Logic =====
            const regModalOverlay = document.getElementById('registration-modal-overlay');
            const btnOpenReg = document.getElementById('btn-open-registration');
            const portalEntry = document.getElementById('portal-entry');
            const portalInterface = document.getElementById('portal-interface');
            const adminAuthBox = document.getElementById('admin-auth-box');
            const adminPassInput = document.getElementById('admin-portal-pass');

            function openRegModal() {
                regModalOverlay.classList.add('active');
                if (!audio.paused) {
                    audio.pause();
                    iconMuted.style.display = 'block';
                    iconUnmuted.style.display = 'none';
                }
                exitPortal(); // Start at entry screen
            }

            function closeRegModal() {
                regModalOverlay.classList.remove('active');
            }

            const sidebarMenuContainer = document.getElementById('sidebar-menu-container');

            window.attemptLogin = function() {
                const user = document.getElementById('portal-user').value;
                const pass = document.getElementById('portal-pass').value;

                if (pass === 'admin123') {
                    enterPortal('admin');
                } else if (user !== '') {
                    enterPortal('student');
                } else {
                    alert('Mohon masukkan username atau password.');
                }
            };

            window.enterPortal = function(role) {
                portalEntry.style.display = 'none';
                portalInterface.style.display = 'flex';
                
                const roleLabel = document.getElementById('sidebar-role-label');
                const studentOverview = document.getElementById('student-overview');
                const adminOverview = document.getElementById('admin-overview');

                // Clear current menu
                if (sidebarMenuContainer) sidebarMenuContainer.innerHTML = '';

                let menuItems = [];

                if (role === 'student') {
                    roleLabel.textContent = 'BEC STUDENT';
                    studentOverview.style.display = 'block';
                    adminOverview.style.display = 'none';

                    menuItems = [
                        { id: 'menu-home', tab: 'tab-welcome', label: 'Dashboard', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" /></svg>' },
                        { id: 'menu-profile', tab: 'tab-profile', label: 'Profile', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M12,4A4,4 0 0,1 16,8A4,4 0 0,1 12,12A4,4 0 0,1 8,8A4,4 0 0,1 12,4M12,14C16.42,14 20,15.79 20,18V20H4V18C4,15.79 7.58,14 12,14Z" /></svg>' },
                        { id: 'menu-courses', tab: 'tab-courses', label: 'Pilih Kursus', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M19,19H5V8H19M16,1V3H8V1H6V3H5C3.89,3 3,3.89 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5C21,3.89 20.1,3 19,3H18V1M17,12H12V17H17V12Z" /></svg>' },
                        { id: 'menu-reg', tab: 'tab-registration', label: 'Registrasi', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M14,10H2V12H14V10M14,6H2V8H14V6M2,16H10V14H2V16M21.5,11.5L23,13L16,20L11.5,15.5L13,14L16,17L21.5,11.5Z" /></svg>' },
                        { id: 'menu-payments', tab: 'tab-payments', label: 'Pembayaran', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M21,18V19A2,2 0 0,1 19,21H5C3.89,21 3,20.1 3,19V5A2,2 0 0,1 5,3H19A2,2 0 0,1 21,5V6H12C10.89,6 10,6.9 10,8V16A2,2 0 0,0 12,18H21M12,16H22V8H12V16M16,13.5A1.5,1.5 0 1,1 17.5,12A1.5,1.5 0 0,1 16,13.5Z" /></svg>' },
                        { id: 'menu-status', tab: 'tab-status', label: 'Status', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M12,2A10,10 0 1,0 22,12A10,10 0 0,0 12,2M12,20A8,8 0 1,1 20,12A8,8 0 0,1 12,20M11,12V7H13V12H11M11,17V15H13V17H11Z" /></svg>' }
                    ];
                } else {
                    roleLabel.textContent = 'BEC ADMIN';
                    studentOverview.style.display = 'none';
                    adminOverview.style.display = 'block';

                    menuItems = [
                        { id: 'menu-home', tab: 'tab-welcome', label: 'Dashboard', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M10,20V14H14V20H19V12H22L12,3L2,12H5V20H10Z" /></svg>' },
                        { id: 'menu-data', tab: 'tab-students', label: 'Data Pendaftar', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M16,13C15.71,13 15.38,13 15.03,13.05C16.19,13.89 17,15 17,16.5V19H23V16.5C23,14.17 18.33,13 16,13M8,13C5.67,13 1,14.17 1,16.5V19H15V16.5C15,14.17 10.33,13 8,13M8,11A3,3 0 1,0 8,5A3,3 0 0,0 8,11M16,11A3,3 0 1,0 16,5A3,3 0 0,0 16,11Z" /></svg>' },
                        { id: 'menu-review', tab: 'tab-review', label: 'Review Pendaftaran ⭐', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M12,17.27L18.18,21L16.54,13.97L22,9.24L14.81,8.62L12,2L9.19,8.62L2,9.24L7.45,13.97L5.82,21L12,17.27Z" /></svg>' },
                        { id: 'menu-verify', tab: 'tab-payments', label: 'Verifikasi Pembayaran', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M12,2A10,10 0 1,0 22,12A10,10 0 0,0 12,2M12,20A8,8 0 1,1 20,12A8,8 0 0,1 12,20M11,12V7H13V12H11M11,17V15H13V17H11Z" /></svg>' },
                        { id: 'menu-courses', tab: 'tab-courses', label: 'Kelola Kursus', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M19,19H5V8H19M16,1V3H8V1H6V3H5C3.89,3 3,3.89 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5C21,3.89 20.1,3 19,3H18V1M17,12H12V17H17V12Z" /></svg>' },
                        { id: 'menu-periods', tab: 'tab-periods', label: 'Periode', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M9,10H7V12H9V10M13,10H11V12H13V10M17,10H15V12H17V10M19,3H18V1H16V3H8V1H6V3H5C3.89,3 3,3.89 3,5V19A2,2 0 0,0 5,21H19A2,2 0 0,0 21,19V5C21,3.89 20.1,3 19,3M19,19H5V8H19V19Z" /></svg>' },
                        { id: 'menu-banks', tab: 'tab-banks', label: 'Bank', icon: '<svg viewBox="0 0 24 24" style="width:20px;height:20px;"><path fill="currentColor" d="M11.5,1L2,6V8H21V6L11.5,1M2,10V12H3V20H1V22H22V20H20V12H21V10H2M5,12H8V20H5V12M10,12H13V20H10V12M15,12H18V20H15V12Z" /></svg>' }
                    ];
                }

                // Append menu items to sidebar
                if (sidebarMenuContainer) {
                    menuItems.forEach((item, index) => {
                        const menuItem = document.createElement('div');
                        menuItem.className = 'db-menu-item' + (index === 0 ? ' active' : '');
                        menuItem.id = item.id;
                        menuItem.onclick = () => switchRegTab(item.tab, menuItem);
                        menuItem.innerHTML = item.icon + `<span>${item.label}</span>`;
                        sidebarMenuContainer.appendChild(menuItem);
                    });
                }
                
                // Go to Overview tab by default
                if (sidebarMenuContainer && sidebarMenuContainer.firstChild) {
                    switchRegTab('tab-welcome', sidebarMenuContainer.firstChild);
                }
            };

            window.exitPortal = function() {
                portalEntry.style.display = 'flex';
                portalInterface.style.display = 'none';
                if (document.getElementById('portal-user')) document.getElementById('portal-user').value = '';
                if (document.getElementById('portal-pass')) document.getElementById('portal-pass').value = '';
            };

            window.switchRegTab = function(tabId, el) {
                // Update Menu Items
                document.querySelectorAll('.db-menu-item').forEach(item => {
                    item.classList.remove('active');
                });
                if (el) el.classList.add('active');

                // Update Tab Panes
                document.querySelectorAll('.tab-pane').forEach(pane => {
                    pane.classList.remove('active');
                });
                const targetPane = document.getElementById(tabId);
                if (targetPane) targetPane.classList.add('active');

                // Update Header Title
                const titles = {
                    'tab-welcome': 'Dashboard Overview',
                    'tab-profile': 'Profil Pendaftaran',
                    'tab-courses': 'Program & Kursus',
                    'tab-registration': 'Formulir Registrasi Siswa',
                    'tab-payments': 'Informasi Keuangan',
                    'tab-status': 'Status Proses Pendaftaran',
                    'tab-students': 'Database Pendaftar',
                    'tab-review': 'Review & Penilaian Dokumen',
                    'tab-periods': 'Pengaturan Periode Belajar',
                    'tab-banks': 'Database Rekening Bank'
                };
                const headerTitle = document.getElementById('reg-tab-title');
                if (headerTitle) headerTitle.textContent = titles[tabId] || 'Portal Brilliant';
            };

            // Event Listeners for Registration
            
            document.querySelectorAll('.close-reg-x').forEach(btn => {
                btn.onclick = closeRegModal;
            });
            
            if (regModalOverlay) {
                regModalOverlay.onclick = (e) => {
                    if (e.target === regModalOverlay) closeRegModal();
                };
            }

            // Tutorial Interaction logic
            const btnCloseTutorial = document.getElementById('btn-close-tutorial');
            const btnBackToVideo = document.getElementById('btn-back-to-video');
            const toggleComment = document.getElementById('tmodal-stat-comment');
            const viewCountEl = document.getElementById('tmodal-view-count');
            const likeCountEl = document.getElementById('tmodal-like-count');
            const commentCountEl = document.getElementById('tmodal-comment-count');
            const likeStatBtn = document.getElementById('tmodal-stat-like');

            if (btnCloseTutorial) {
                btnCloseTutorial.addEventListener('click', closeTutorialModal);
            }
            if (btnBackToVideo) {
                btnBackToVideo.addEventListener('click', function() {
                    const commentSection = document.getElementById('tmodal-comment-section');
                    commentSection.style.transform = 'translateY(100%)';
                });
            }
            if (toggleComment) {
                toggleComment.addEventListener('click', function() {
                    const commentSection = document.getElementById('tmodal-comment-section');
                    commentSection.style.transform = 'translateY(0)';
                });
            }
            function scrollToBottomComment() {
                if (tCommentList) tCommentList.scrollTop = tCommentList.scrollHeight;
            }
            scrollToBottomComment();

            // Scope definition removed, defined globally higher up

            @if ($errors->any())
                // Auto-open if registration had validation errors
                window.openRegisterIframe();
            @endif

            // Expose globally
            window.openRegModal = openRegModal;
            window.closeRegModal = closeRegModal;
            // Scroll utility moved higher or earlier logic removed
            // ===== End Registration Modal Logic =====

            if (tCommentField) {
                tCommentField.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter') submitComment();
                });
            }
            // ===== End Tutorial Video Modal Logic =====

            // Initial sync
            if (typeof syncAudioUI === 'function') syncAudioUI();
        });
    </script>
</body>
</html>
