<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfolio Ryan Hakim Firmansyah - Desain Grafis, 3D Modeling, dan Fotografi">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Ryan Hakim — Portofolio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <canvas id="particles-canvas"></canvas>

    <nav class="main-nav" id="main-nav">
        <div class="nav-brand">
            <span class="nav-logo">RH</span>
        </div>
        <div class="nav-links">
            <a href="#home" class="nav-link active" data-section="home">Home</a>
            <a href="#biodata" class="nav-link" data-section="biodata">About</a>
            <a href="#portfolio" class="nav-link" data-section="portfolio">Portfolio</a>
        </div>
        <div class="nav-dots-desktop">
            <a href="#home" class="dot active" data-section="home"></a>
            <a href="#biodata" class="dot" data-section="biodata"></a>
            <a href="#portfolio" class="dot" data-section="portfolio"></a>
        </div>
    </nav>

    <section id="home" class="section hero-section">
        <div class="hero-content">
            <div class="hero-left">
                <div class="hero-photo-wrapper">
                    <div class="photo-glow"></div>
                    <div class="photo-frame">
                        <img src="{{ asset('images/Foto-formal.jpeg') }}" alt="Ryan Hakim Firmansyah" id="hero-photo">
                    </div>
                    <div class="photo-badge">
                        <span class="badge-dot"></span>
                        Available for Work
                    </div>
                </div>
            </div>
            <div class="hero-right">
                <p class="hero-greeting">Halo, saya</p>
                <h1 class="hero-name">
                    <span class="name-line" id="typing-text"></span>
                    <span class="typing-cursor">|</span>
                </h1>
                <p class="hero-tagline">Creative Designer &bull; 3D Artist &bull; Photographer</p>
                <p class="hero-desc">Mahasiswa Politeknik Elektronika Negeri Surabaya jurusan Multimedia dan Broadcasting dengan passion di bidang desain grafis, 3D modeling, dan fotografi.</p>
                <div class="hero-cta">
                    <a href="#portfolio" class="btn btn-primary">
                        <span>Lihat Portfolio</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </a>
                    <a href="https://wa.me/6281252428992" target="_blank" class="btn btn-outline">
                        <span>Hubungi Saya</span>
                    </a>
                </div>
                <div class="hero-social">
                    <a href="https://instagram.com/ryan199a" target="_blank" class="social-link" aria-label="Instagram">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="https://wa.me/6281252428992" target="_blank" class="social-link" aria-label="WhatsApp">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="hero-3d-section">
            <div class="model-container">
                <div id="canvas-container"></div>
                <div class="model-label">
                    <span class="model-dot"></span>
                    3D Character — Interactive Model
                </div>
            </div>
        </div>

        <div class="scroll-indicator">
            <div class="scroll-mouse">
                <div class="scroll-wheel"></div>
            </div>
            <span>Scroll Down</span>
        </div>
    </section>

    <section id="biodata" class="section biodata-section">
        <div class="section-header">
            <span class="section-tag">About Me</span>
            <h2 class="section-title">Biodata & Riwayat</h2>
            <div class="section-line"></div>
        </div>

        <div class="biodata-content">
            <div class="biodata-card glass-card">
                <div class="bio-grid">
                    <div class="bio-item">
                        <div class="bio-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <div class="bio-info">
                            <span class="bio-label">Nama</span>
                            <span class="bio-value">Ryan Hakim Firmansyah</span>
                        </div>
                    </div>
                    <div class="bio-item">
                        <div class="bio-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 6 3 6 3s3 0 6-3v-5"/></svg>
                        </div>
                        <div class="bio-info">
                            <span class="bio-label">Pendidikan</span>
                            <span class="bio-value">Politeknik Elektronika Negeri Surabaya<br><small style="opacity:0.8;">Multimedia dan Broadcasting</small><br><br>SMK Negeri 13 Surabaya<br><small style="opacity:0.8;">Desain Komunikasi Visual</small></span>
                        </div>
                    </div>
                    <div class="bio-item">
                        <div class="bio-icon">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        </div>
                        <div class="bio-info">
                            <span class="bio-label">Pengalaman Kerja</span>
                            <span class="bio-value">Desainer di Cakramedia 52</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="skills-section">
                <h3 class="skills-title">Keahlian</h3>
                <div class="skills-grid">
                    <div class="skill-card glass-card">
                        <div class="skill-icon-wrap">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19l7-7 3 3-7 7-3-3z"/><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="M2 2l7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>
                        </div>
                        <h4>Desain Grafis & UI</h4>
                        <p>Web Interaktif, Poster, Branding</p>
                        <div class="skill-bar"><div class="skill-fill" data-width="90"></div></div>
                    </div>
                    <div class="skill-card glass-card">
                        <div class="skill-icon-wrap">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                        </div>
                        <h4>3D Modeling</h4>
                        <p>Character, Environment, Assets</p>
                        <div class="skill-bar"><div class="skill-fill" data-width="85"></div></div>
                    </div>
                    <div class="skill-card glass-card">
                        <div class="skill-icon-wrap">
                            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        </div>
                        <h4>Multimedia</h4>
                        <p>Fotografi, Video Editing</p>
                        <div class="skill-bar"><div class="skill-fill" data-width="80"></div></div>
                    </div>
                </div>
            </div>

            <div class="social-section">
                <h3 class="skills-title">Connect With Me</h3>
                <div class="social-cards">
                    <a href="https://instagram.com/ryan199a" target="_blank" class="social-card glass-card">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        <span>@ryan199a</span>
                    </a>
                    <a href="https://wa.me/6281252428992" target="_blank" class="social-card glass-card">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        <span>WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="portfolio" class="section portfolio-section">
        <div class="section-header">
            <span class="section-tag">My Works</span>
            <h2 class="section-title">Portfolio</h2>
            <div class="section-line"></div>
        </div>

        <div class="portfolio-grid">
            @foreach($portfolios as $portfolio)
            <div class="portfolio-card" data-category="{{ Str::slug($portfolio->category) }}">
                <div class="portfolio-img-wrap">
                    <img src="{{ asset('images/' . basename($portfolio->image)) }}" alt="{{ $portfolio->title }}" loading="lazy">
                    <div class="portfolio-overlay">
                        <div class="portfolio-overlay-content">
                            <span class="portfolio-category-badge">{{ $portfolio->category }}</span>
                            <h3 class="portfolio-card-title">{{ $portfolio->title }}</h3>
                            <p class="portfolio-card-desc">{{ $portfolio->description }}</p>
                            <button class="portfolio-view-btn" data-src="{{ asset('images/' . basename($portfolio->image)) }}" data-title="{{ $portfolio->title }}">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
                                Lihat Detail
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="portfolio-marquee">
            <div class="marquee-track">
                @foreach($portfolios as $portfolio)
                <div class="marquee-item">
                    <img src="{{ asset('images/' . basename($portfolio->image)) }}" alt="{{ $portfolio->title }}" loading="lazy">
                </div>
                @endforeach
                @foreach($portfolios as $portfolio)
                <div class="marquee-item">
                    <img src="{{ asset('images/' . basename($portfolio->image)) }}" alt="{{ $portfolio->title }}" loading="lazy">
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="site-footer">
        <div class="footer-content">
            <div class="footer-brand">
                <span class="footer-logo">RH</span>
                <p>&copy; {{ date('Y') }} Ryan Hakim Firmansyah. All rights reserved.</p>
            </div>
            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#biodata">About</a>
                <a href="#portfolio">Portfolio</a>
            </div>
        </div>
    </footer>

    <div class="lightbox" id="lightbox">
        <div class="lightbox-backdrop"></div>
        <button class="lightbox-close" id="lightbox-close">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
        <div class="lightbox-content-wrap">
            <img class="lightbox-img" id="lightbox-img" alt="">
            <p class="lightbox-caption" id="lightbox-caption"></p>
        </div>
    </div>

    <div class="chatbot-widget" id="chatbot-widget">
        <button class="chatbot-toggle" id="chatbot-toggle" aria-label="Open Chat">
            <svg class="chat-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            <svg class="close-icon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            <span class="chatbot-badge">1</span>
        </button>

        <div class="chatbot-window" id="chatbot-window">
            <div class="chatbot-header">
                <div class="chatbot-header-info">
                    <div class="chatbot-avatar">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"/><rect x="2" y="2" width="20" height="8" rx="2"/><path d="M2 14h20"/><rect x="2" y="14" width="20" height="8" rx="2"/><path d="M6 18h.01"/><path d="M18 18h.01"/></svg>
                    </div>
                    <div>
                        <h4>AI Assistant</h4>
                        <span class="chatbot-status">
                            <span class="status-dot"></span>
                            Online
                        </span>
                    </div>
                </div>
                <button class="chatbot-minimize" id="chatbot-minimize">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 14 10 14 10 20"/><polyline points="20 10 14 10 14 4"/><line x1="14" y1="10" x2="21" y2="3"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                </button>
            </div>
            <div class="chatbot-messages" id="chatbot-messages">
                <div class="chat-message bot">
                    <div class="message-avatar">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8"/><rect x="2" y="2" width="20" height="8" rx="2"/><path d="M2 14h20"/><rect x="2" y="14" width="20" height="8" rx="2"/></svg>
                    </div>
                    <div class="message-bubble">
                        Halo! 👋 Saya asisten virtual Ryan Hakim. Ada yang ingin kamu tanyakan tentang portfolio atau keahlian Ryan?
                    </div>
                </div>
            </div>
            <div class="chatbot-input-area">
                <div class="chatbot-suggestions">
                    <button class="suggestion-chip" data-msg="Siapa Ryan Hakim?">Siapa Ryan?</button>
                    <button class="suggestion-chip" data-msg="Apa keahlian Ryan?">Keahlian</button>
                    <button class="suggestion-chip" data-msg="Bagaimana cara menghubungi Ryan?">Kontak</button>
                </div>
                <form class="chatbot-form" id="chatbot-form">
                    <input type="text" class="chatbot-input" id="chatbot-input" placeholder="Ketik pesan..." autocomplete="off" maxlength="500">
                    <button type="submit" class="chatbot-send" id="chatbot-send">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script async src="https://unpkg.com/es-module-shims@1.6.3/dist/es-module-shims.js"></script>
    <script type="importmap">
    {
        "imports": {
            "three": "https://unpkg.com/three@0.158.0/build/three.module.js",
            "three/addons/": "https://unpkg.com/three@0.158.0/examples/jsm/"
        }
    }
    </script>

    <script type="module">
    import * as THREE from 'three';
    import { OrbitControls } from 'three/addons/controls/OrbitControls.js';
    import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';

    const container = document.getElementById('canvas-container');
    if (container) {
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.1, 1000);
        camera.position.set(0, 1, 5);

        const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
        renderer.setSize(container.clientWidth, container.clientHeight);
        renderer.setPixelRatio(window.devicePixelRatio);
        container.appendChild(renderer.domElement);

        const ambientLight = new THREE.AmbientLight(0xffffff, 2);
        scene.add(ambientLight);

        const directionalLight = new THREE.DirectionalLight(0xffffff, 3);
        directionalLight.position.set(5, 5, 5);
        scene.add(directionalLight);

        const rimLight = new THREE.DirectionalLight(0x00d4ff, 1.5);
        rimLight.position.set(-5, 3, -5);
        scene.add(rimLight);

        const controls = new OrbitControls(camera, renderer.domElement);
        controls.enableDamping = true;
        controls.dampingFactor = 0.05;
        controls.enableZoom = false;

        const loader = new GLTFLoader();
        loader.load('/model/karakter.glb', function(gltf) {
            const model = gltf.scene;
            scene.add(model);
            model.scale.set(3, 3, 3);
            model.position.set(0, -1.5, 0);
        }, undefined, function(error) {
            console.error("Error loading model:", error);
        });

        function animate() {
            requestAnimationFrame(animate);
            controls.update();
            renderer.render(scene, camera);
        }
        animate();

        window.addEventListener('resize', () => {
            camera.aspect = container.clientWidth / container.clientHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(container.clientWidth, container.clientHeight);
        });
    }
    </script>

    <script src="{{ asset('js/script.js') }}"></script>
<!-- SCRIPT UNTUK CHATBOT AI -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatbotToggle = document.getElementById('chatbot-toggle');
            const chatbotWindow = document.getElementById('chatbot-window');
            const chatbotMinimize = document.getElementById('chatbot-minimize');
            const chatbotForm = document.getElementById('chatbot-form');
            const chatbotInput = document.getElementById('chatbot-input');
            const chatbotMessages = document.getElementById('chatbot-messages');
            const suggestionChips = document.querySelectorAll('.suggestion-chip');

            // Buka/Tutup Chatbot
            chatbotToggle.addEventListener('click', () => {
                chatbotWindow.style.display = chatbotWindow.style.display === 'flex' ? 'none' : 'flex';
            });
            chatbotMinimize.addEventListener('click', () => {
                chatbotWindow.style.display = 'none';
            });

            // Fungsi mencetak pesan ke layar
            function appendMessage(sender, text) {
                const msgDiv = document.createElement('div');
                msgDiv.classList.add('chat-message', sender);
                
                if(sender === 'bot') {
                    msgDiv.innerHTML = `
                        <div class="message-avatar">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 8V4H8"/><rect x="2" y="2" width="20" height="8" rx="2"/><path d="M2 14h20"/><rect x="2" y="14" width="20" height="8" rx="2"/></svg>
                        </div>
                        <div class="message-bubble">${text}</div>
                    `;
                } else {
                    // Pesan User (Biru / Rapat kanan)
                    msgDiv.innerHTML = `<div class="message-bubble" style="background: #4A00E0; color:white; margin-left: auto;">${text}</div>`;
                    msgDiv.style.display = 'flex';
                    msgDiv.style.justifyContent = 'flex-end';
                }
                
                chatbotMessages.appendChild(msgDiv);
                chatbotMessages.scrollTop = chatbotMessages.scrollHeight; // Auto-scroll
            }

            // Aksi saat form dikirim
            chatbotForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                const message = chatbotInput.value.trim();
                if (!message) return;

                // 1. Tampilkan pesan user
                appendMessage('user', message);
                chatbotInput.value = '';

                // 2. Tampilkan efek loading
                appendMessage('bot', '<span style="font-style:italic; opacity:0.7;">Memikirkan jawaban...</span>');
                const loadingMsg = chatbotMessages.lastElementChild;

                try {
                    // 3. Panggil Controller via Fetch API
                    const response = await fetch('/chatbot', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({ message: message })
                    });

                    const data = await response.json();
                    
                    // 4. Hapus tulisan loading & tampilkan jawaban AI
                    loadingMsg.remove();
                    if(data.reply) {
                        appendMessage('bot', data.reply);
                    }
                } catch (error) {
                    loadingMsg.remove();
                    appendMessage('bot', 'Maaf, koneksiku terputus. Coba kirim ulang ya!');
                }
            });

            // Klik cepat dari tombol saran
            suggestionChips.forEach(chip => {
                chip.addEventListener('click', () => {
                    chatbotInput.value = chip.getAttribute('data-msg');
                    chatbotForm.dispatchEvent(new Event('submit'));
                });
            });
        });
    </script>
</body>
</html>