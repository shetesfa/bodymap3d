// ============================================================
// BodyMap 3D - Main JavaScript
// assets/js/main.js
// ============================================================

// ---- DARK MODE ----
const dmToggle = document.getElementById('darkModeToggle');
if (localStorage.getItem('darkMode') === 'on') {
    document.body.classList.add('dark-mode');
    if (dmToggle) dmToggle.textContent = '☀️';
}
dmToggle?.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    const on = document.body.classList.contains('dark-mode');
    localStorage.setItem('darkMode', on ? 'on' : 'off');
    dmToggle.textContent = on ? '☀️' : '🌙';
});

// ---- NAVBAR SCROLL ----
window.addEventListener('scroll', () => {
    document.getElementById('navbar')?.classList.toggle('scrolled', window.scrollY > 50);
});

// ---- MOBILE MENU ----
document.getElementById('navToggle')?.addEventListener('click', () => {
    document.getElementById('navMenu')?.classList.toggle('open');
});

// ---- SCROLL REVEAL ----
const revealEls = document.querySelectorAll('.reveal');
const io = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); io.unobserve(e.target); } });
}, { threshold: 0.12 });
revealEls.forEach(el => io.observe(el));

// ---- COUNTER ANIMATION ----
function animateCounter(el, target, duration = 1800) {
    let start = 0;
    const step = target / (duration / 16);
    const timer = setInterval(() => {
        start += step;
        if (start >= target) { start = target; clearInterval(timer); }
        el.textContent = Math.floor(start).toLocaleString();
    }, 16);
}
const counterIO = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            animateCounter(e.target, parseInt(e.target.dataset.target));
            counterIO.unobserve(e.target);
        }
    });
}, { threshold: 0.5 });
document.querySelectorAll('[data-counter]').forEach(el => counterIO.observe(el));

// ============================================================
// THREE.JS 3D VIEWER
// ============================================================
let scene, camera, renderer, model;
let isDragging = false, prevMouse = { x: 0, y: 0 };
let autoRotate = false;
let currentSpeech = null;

window.initViewer = function(canvasId, modelUrl) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) { console.error('Canvas not found:', canvasId); return; }
    if (!window.THREE) { console.error('THREE not loaded'); return; }
    if (!window.THREE.GLTFLoader) { console.error('GLTFLoader not loaded'); return; }

    scene = new THREE.Scene();
    scene.background = new THREE.Color(0x0D2144);

    const w = canvas.clientWidth || 600;
    const h = canvas.clientHeight || 550;
    camera = new THREE.PerspectiveCamera(45, w / h, 0.01, 1000);
    camera.position.set(0, 1, 5);

    renderer = new THREE.WebGLRenderer({ canvas, antialias: true });
    renderer.setSize(w, h);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;

    // Lights
    scene.add(new THREE.AmbientLight(0xffffff, 0.7));
    const dir = new THREE.DirectionalLight(0xffffff, 0.9);
    dir.position.set(5, 8, 5);
    scene.add(dir);
    const fill = new THREE.DirectionalLight(0x8899BB, 0.4);
    fill.position.set(-5, -2, -5);
    scene.add(fill);

    if (!modelUrl) {
        addPlaceholderModel();
        hideLoading();
    } else {
        console.log('[BodyMap3D] Loading:', modelUrl);
        const loader = new THREE.GLTFLoader();
        loader.load(
            modelUrl,
            (gltf) => {
                model = gltf.scene;
                const box = new THREE.Box3().setFromObject(model);
                const center = box.getCenter(new THREE.Vector3());
                const size   = box.getSize(new THREE.Vector3());
                model.position.sub(center);
                camera.position.z = size.length() * 1.5;
                scene.add(model);
                hideLoading();
                console.log('[BodyMap3D] Model loaded OK');
            },
            (xhr) => {
                if (xhr.lengthComputable) {
                    const pct = Math.round((xhr.loaded / xhr.total) * 100);
                    const el = document.querySelector('#viewer-loading p');
                    if (el) el.textContent = 'Loading model... ' + pct + '%';
                }
            },
            (err) => {
                console.warn('[BodyMap3D] Model failed, using placeholder. Error:', err);
                addPlaceholderModel();
                hideLoading();
            }
        );
    }

    addViewerControls(canvas);

    window.addEventListener('resize', () => {
        const w2 = canvas.clientWidth, h2 = canvas.clientHeight;
        camera.aspect = w2 / h2;
        camera.updateProjectionMatrix();
        renderer.setSize(w2, h2);
    });

    animate();
};

function hideLoading() {
    const el = document.getElementById('viewer-loading');
    if (el) el.style.display = 'none';
}

function addPlaceholderModel() {
    const mat = new THREE.MeshLambertMaterial({ color: 0x007A7A, transparent: true, opacity: 0.7 });
    const head  = new THREE.Mesh(new THREE.SphereGeometry(0.4, 16, 16), mat);
    head.position.y = 2.2;
    const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.45, 0.35, 1.4, 12), mat);
    torso.position.y = 1.1;
    const lArm  = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.1, 1.2, 8), mat);
    lArm.position.set(-0.65, 1.0, 0); lArm.rotation.z = 0.3;
    const rArm  = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.1, 1.2, 8), mat);
    rArm.position.set(0.65, 1.0, 0); rArm.rotation.z = -0.3;
    const lLeg  = new THREE.Mesh(new THREE.CylinderGeometry(0.15, 0.12, 1.4, 8), mat);
    lLeg.position.set(-0.25, -0.1, 0);
    const rLeg  = new THREE.Mesh(new THREE.CylinderGeometry(0.15, 0.12, 1.4, 8), mat);
    rLeg.position.set(0.25, -0.1, 0);
    const group = new THREE.Group();
    [head, torso, lArm, rArm, lLeg, rLeg].forEach(m => group.add(m));
    group.position.y = -0.5;
    scene.add(group);
    model = group;
}

function animate() {
    requestAnimationFrame(animate);
    if (autoRotate && model) model.rotation.y += 0.008;
    renderer?.render(scene, camera);
}

function addViewerControls(canvas) {
    let prevTouchDist = 0;
    canvas.addEventListener('mousedown', e => { isDragging = true; prevMouse = { x: e.clientX, y: e.clientY }; });
    window.addEventListener('mouseup', () => { isDragging = false; });
    canvas.addEventListener('mousemove', e => {
        if (!isDragging || !model) return;
        model.rotation.y += (e.clientX - prevMouse.x) * 0.008;
        model.rotation.x += (e.clientY - prevMouse.y) * 0.008;
        prevMouse = { x: e.clientX, y: e.clientY };
    });
    canvas.addEventListener('wheel', e => {
        e.preventDefault();
        camera.position.z = Math.max(0.5, Math.min(30, camera.position.z + e.deltaY * 0.05));
    }, { passive: false });
    canvas.addEventListener('touchstart', e => {
        if (e.touches.length === 2) prevTouchDist = getTouchDist(e);
        else { isDragging = true; prevMouse = { x: e.touches[0].clientX, y: e.touches[0].clientY }; }
    }, { passive: true });
    canvas.addEventListener('touchmove', e => {
        if (e.touches.length === 2) {
            const d = getTouchDist(e);
            camera.position.z = Math.max(1, Math.min(20, camera.position.z - (d - prevTouchDist) * 0.02));
            prevTouchDist = d;
        } else if (isDragging && model) {
            model.rotation.y += (e.touches[0].clientX - prevMouse.x) * 0.01;
            model.rotation.x += (e.touches[0].clientY - prevMouse.y) * 0.01;
            prevMouse = { x: e.touches[0].clientX, y: e.touches[0].clientY };
        }
    }, { passive: true });
    canvas.addEventListener('touchend', () => { isDragging = false; });
}

function getTouchDist(e) {
    const dx = e.touches[0].clientX - e.touches[1].clientX;
    const dy = e.touches[0].clientY - e.touches[1].clientY;
    return Math.sqrt(dx * dx + dy * dy);
}

window.resetView        = () => { if (model) { model.rotation.set(0,0,0); camera.position.set(0,1,5); } };
window.toggleAutoRotate = () => { autoRotate = !autoRotate; document.getElementById('btn-autorotate')?.classList.toggle('active', autoRotate); };
window.toggleFullscreen = () => {
    const wrapper = document.getElementById('viewer-wrapper');
    if (!wrapper) return;
    if (!document.fullscreenElement) {
        (wrapper.requestFullscreen || wrapper.webkitRequestFullscreen || wrapper.mozRequestFullScreen).call(wrapper);
    } else {
        (document.exitFullscreen || document.webkitExitFullscreen || document.mozCancelFullScreen).call(document);
    }
};
// Resize renderer when fullscreen changes
document.addEventListener('fullscreenchange', handleFullscreenChange);
document.addEventListener('webkitfullscreenchange', handleFullscreenChange);
function handleFullscreenChange() {
    const canvas = document.getElementById('bodymap-canvas');
    if (!canvas || !renderer) return;
    setTimeout(() => {
        const w = canvas.clientWidth || canvas.offsetWidth;
        const h = canvas.clientHeight || canvas.offsetHeight;
        if (w > 0 && h > 0) {
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        }
    }, 100);
}

// ============================================================
// VOICE NARRATION
// ============================================================
window.speakText = function(text, lang = 'en-US') {
    window.speechSynthesis.cancel();
    if (!text) return;
    const u = new SpeechSynthesisUtterance(text);
    u.lang = lang; u.rate = 0.92; u.pitch = 1.0; u.volume = 1.0;
    currentSpeech = u;
    window.speechSynthesis.speak(u);
};
window.stopSpeech  = () => window.speechSynthesis.cancel();
window.pauseSpeech = () => window.speechSynthesis.paused ? window.speechSynthesis.resume() : window.speechSynthesis.pause();

window.showOrgan = function(organData) {
    document.getElementById('info-organ-name').textContent = organData.name;
    document.getElementById('info-scientific').textContent = organData.scientific || '';
    document.getElementById('info-desc').textContent       = organData.description;
    document.getElementById('info-fun-fact').textContent   = '💡 ' + (organData.fun_fact || '');
    document.getElementById('info-panel').classList.add('visible');
    document.getElementById('info-voice-btn').onclick = () =>
        speakText(`${organData.name}. ${organData.description}. Fun fact: ${organData.fun_fact}`);
    document.querySelectorAll('.hotspot-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('hotspot-' + organData.id)?.classList.add('active');
};
window.closeInfoPanel = () => {
    document.getElementById('info-panel')?.classList.remove('visible');
    stopSpeech();
    document.querySelectorAll('.hotspot-btn').forEach(b => b.classList.remove('active'));
};
window.searchOrgans = function(query) {
    const q = query.toLowerCase();
    document.querySelectorAll('.hotspot-btn').forEach(btn => {
        btn.style.display = btn.textContent.toLowerCase().includes(q) || q === '' ? '' : 'none';
    });
};