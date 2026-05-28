<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio Saya</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- NAV DOT -->
    <div class="nav-dots">
        <a href="#home"></a>
        <a href="#biodata"></a>
        <a href="#portfolio"></a>
    </div>

    <!-- HALAMAN 1 -->
    <section id="home" class="section home-section">
        <h1 class="main-headline">PORTOFOLIO</h1>

        <div class="left-content">
            <div class="photo-box">
                <img src="{{ asset('images/Foto-formal.jpeg') }}" alt="Foto Profil">
            </div>
        </div>

        <div class="right-content">

    <div id="canvas-container"></div>

</div>

    </section>

    <!-- HALAMAN 2 -->
    <section id="biodata" class="section biodata-section">

        <div class="biodata-card">

            <h1>BIODATA</h1>

            <div class="bio-item">
                <span>Nama : Ryan Hakim Firmansyah</span>
            </div>

            <div class="bio-item">
                <span>Umur : 20 Tahun</span>
            </div>

            <div class="bio-item">
                <span>Pendidikan : D3 Teknologi Multimedia Broadcasting</span>
            </div>

            <div class="bio-item">
                <span>Keahlian : Desain Grafis, 3d Modeling, Fotografi</span>
            </div>
             <div class="social-icons">

            <a href="https://instagram.com/ryan199a" target="_blank">
                <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png" alt="Instagram   ">
             </a>

            <a href="https://wa.me/6281252428992" target="_blank">
                <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png" alt="">
            </a>
 
</div>
        </div>

    </section>

    <!-- HALAMAN 3 -->
    <section id="portfolio" class="section portfolio-section">

        <h1 class="porto-title">MY PORTFOLIO</h1>

        <div class="portfolio-wrapper">

            <div class="portfolio-track">

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-1.jpeg') }}" alt="">
                    <div class="overlay">Poster</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-2.jpg') }}" alt="">
                    <div class="overlay">Poster</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-3.png') }}" alt="">
                    <div class="overlay">Poster</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-4.jpeg') }}" alt="">
                    <div class="overlay">Poster</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-5.jpeg') }}" alt="">
                    <div class="overlay">Poster</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-6.jpg') }}" alt="">
                    <div class="overlay">Character Design</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-7.jpeg') }}" alt="">
                    <div class="overlay">Photography</div>
                </div>
                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-1.jpeg') }}" alt="">
                    <div class="overlay">Poster</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-2.jpg') }}" alt="">
                    <div class="overlay">Poster</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-3.png') }}" alt="">
                    <div class="overlay">Poster</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-4.jpeg') }}" alt="">
                    <div class="overlay">Poster</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-5.jpeg') }}" alt="">
                    <div class="overlay">Poster</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-6.jpg') }}" alt="">
                    <div class="overlay">Character Design</div>
                </div>

                <div class="portfolio-item">
                    <img src="{{ asset('images/Porto-7.jpeg') }}" alt="">
                    <div class="overlay">Photography</div>
                </div>


            </div>

        </div>
        

    </section>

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

/* SCENE */

const scene = new THREE.Scene();

/* CAMERA */

const camera = new THREE.PerspectiveCamera(
    45,
    container.clientWidth / container.clientHeight,
    0.1,
    1000
);

camera.position.set(0, 1, 5);

/* RENDERER */

const renderer = new THREE.WebGLRenderer({
    antialias:true,
    alpha:true
});

renderer.setSize(
    container.clientWidth,
    container.clientHeight
);

renderer.setPixelRatio(window.devicePixelRatio);

container.appendChild(renderer.domElement);

/* LIGHT */

const ambientLight = new THREE.AmbientLight(0xffffff, 2);

scene.add(ambientLight);

const directionalLight = new THREE.DirectionalLight(0xffffff, 3);

directionalLight.position.set(5,5,5);

scene.add(directionalLight);

/* CONTROLS */

const controls = new OrbitControls(
    camera,
    renderer.domElement
);

controls.enableDamping = true;

/* LOAD MODEL */

const loader = new GLTFLoader();

loader.load(

    '/model/Karakter.glb',

    function(gltf){

        const model = gltf.scene;

        scene.add(model);

        model.scale.set(3,3,3);

        model.position.set(0,-1.5,0);

        console.log("MODEL BERHASIL DIMUAT");

    },

    undefined,

    function(error){

        console.error("ERROR MODEL:", error);

    }

);

/* ANIMATION */

function animate(){

    requestAnimationFrame(animate);

    controls.update();

    renderer.render(scene, camera);

}

animate();

/* RESPONSIVE */

window.addEventListener('resize', () => {

    camera.aspect =
        container.clientWidth /
        container.clientHeight;

    camera.updateProjectionMatrix();

    renderer.setSize(
        container.clientWidth,
        container.clientHeight
    );

});

</script>
<div class="lightbox" id="lightbox">

    <span class="close">&times;</span>

    <img class="lightbox-content" id="lightbox-img">

</div>
</body>
</html>