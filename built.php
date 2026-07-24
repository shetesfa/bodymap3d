<?php
require_once 'includes/config.php';
$pageTitle = 'How I Built This';
include 'includes/header.php';
?>

<div class="page-hero">
    <h1>🛠 How I Built This</h1>
    <p>A full technical breakdown of the BodyMap 3D development process</p>
</div>

<section class="section">
    <div class="container" style="max-width:900px;">

        <!-- Project Overview -->
        <div class="card reveal" style="margin-bottom:24px;">
            <h2 style="color:var(--primary);margin-bottom:16px;">📋 Project Overview</h2>
            <p style="font-size:16px;line-height:1.8;">BodyMap 3D is an interactive human anatomy learning platform built entirely with PHP, MySQL, JavaScript, Three.js, and plain CSS — no WordPress, no page builders. It was designed as a student academic project to demonstrate full-stack web development skills combined with educational technology and 3D visualization.</p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:20px;">
                <?php $meta = [
                    ['Project Type','Educational Web Application'],
                    ['Platform','PHP + MySQL (Pure Code)'],
                    ['3D Engine','Three.js (WebGL)'],
                    ['Development Time','5-10 Days'],
                    ['Total Pages','8 main pages + API'],
                    ['Database Tables','9 MySQL tables'],
                ];
                foreach ($meta as [$k,$v]): ?>
                <div style="padding:12px;background:var(--light);border-radius:8px;">
                    <div style="font-size:12px;color:var(--text-lt);text-transform:uppercase;letter-spacing:1px;"><?= $k ?></div>
                    <div style="font-weight:600;margin-top:4px;"><?= $v ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Technologies -->
        <div class="card reveal" style="margin-bottom:24px;">
            <h2 style="color:var(--primary);margin-bottom:16px;">⚙️ Technologies Used</h2>
            <div class="cards-grid" style="grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;">
                <?php $techs = [
                    ['🐘','PHP 8.x','Server-side logic, routing, session management, and database queries using PDO'],
                    ['🗄️','MySQL','Relational database with 9 tables storing users, organs, quizzes, scores, and badges'],
                    ['🎨','CSS3','Custom responsive stylesheet with CSS variables, grid, flexbox, and animations'],
                    ['📜','JavaScript','Client-side interactivity, game logic, quiz engine, and API calls'],
                    ['🧊','Three.js','WebGL-based 3D rendering engine for interactive organ models (GLB/GLTF)'],
                    ['🔊','Speech API','Web Speech Synthesis API for voice narration of organ descriptions'],
                    ['🔒','PDO','PHP Data Objects for secure, prepared SQL statements (prevents SQL injection)'],
                    ['📱','Responsive','CSS Grid/Flexbox with media queries for mobile, tablet, and desktop'],
                ];
                foreach ($techs as [$icon,$name,$desc]): ?>
                <div style="padding:14px;background:var(--light);border-radius:10px;">
                    <div style="font-size:28px;margin-bottom:8px;"><?= $icon ?></div>
                    <div style="font-weight:700;color:var(--primary);margin-bottom:4px;"><?= $name ?></div>
                    <div style="font-size:12px;color:var(--text-lt);line-height:1.5;"><?= $desc ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Development Timeline -->
        <div class="card reveal" style="margin-bottom:24px;">
            <h2 style="color:var(--primary);margin-bottom:20px;">📅 Development Timeline</h2>
            <?php $timeline = [
                ['Day 1-2','Planning & Database Design','Designed the database schema with 9 tables. Set up XAMPP local server, created MySQL database, and wrote all SQL CREATE TABLE statements and seed data for organs, quizzes, and badges.'],
                ['Day 3','Core PHP Setup','Built config.php with PDO connection, helper functions (sanitize, redirect, jsonResponse), session management, header/footer templates, and the CSS stylesheet.'],
                ['Day 4','Home & About Pages','Built the hero section, animated statistics, feature cards, body system showcase, testimonials, and responsive footer. All pulling live data from MySQL.'],
                ['Day 5','3D Learning Center','Integrated Three.js for 3D model rendering. Built the organ info panel, hotspot buttons, voice narration with SpeechSynthesis API, organ search, system tabs, and progress tracking.'],
                ['Day 6','Game Zone','Developed all 4 games: Organ Hunt (multiple choice), Time Challenge (countdown timer), Drag & Drop (HTML5 drag API), and System Match (dropdown matching). Built the leaderboard.'],
                ['Day 7','Quiz Zone','Built the 3-level quiz engine (beginner/intermediate/advanced) with progress bar, instant feedback, answer explanations, score calculation, and result page with retry options.'],
                ['Day 8','Dashboard & Auth','Built user registration, login (with password_hash), logout, and the full progress dashboard showing badges, system progress bars, quiz history, and game scores.'],
                ['Day 9-10','Testing & Polish','Cross-browser testing, mobile responsiveness fixes, dark mode, scroll animations, SEO meta tags, performance optimization, and final bug fixes.'],
            ];
            foreach ($timeline as [$day, $title, $desc]): ?>
            <div style="display:flex;gap:20px;margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid rgba(0,0,0,0.07);">
                <div style="background:var(--primary);color:#fff;padding:8px 14px;border-radius:8px;font-size:13px;font-weight:700;white-space:nowrap;height:fit-content;"><?= $day ?></div>
                <div>
                    <div style="font-weight:700;font-size:16px;color:var(--primary);margin-bottom:6px;"><?= $title ?></div>
                    <div style="font-size:14px;color:var(--text-lt);line-height:1.6;"><?= $desc ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Challenges & Solutions -->
        <div class="card reveal" style="margin-bottom:24px;">
            <h2 style="color:var(--primary);margin-bottom:20px;">🚧 Challenges &amp; Solutions</h2>
            <?php $challenges = [
                ['Finding Free 3D Anatomy Models','Most high-quality anatomy models cost money. Free models were available on Sketchfab, NIH 3D Print Exchange, and TurboSquid but needed format conversion.','Downloaded GLB/GLTF format models from Sketchfab (free license). Used the Three.js GLTFLoader. Built a placeholder body model using Three.js primitives as a fallback when no model file is present.'],
                ['Making Three.js Work with Server-Side PHP','Three.js requires JavaScript execution in the browser, but PHP generates HTML on the server. Passing organ data from PHP to JavaScript cleanly was tricky.','Used PHP json_encode() to embed organ data directly into JavaScript as a JavaScript object. Loaded Three.js and GLTFLoader from CDN dynamically after the page loads using createElement(\'script\').'],
                ['Mobile Touch Controls for 3D Viewer','Mouse events (mousedown, mousemove, wheel) do not work on mobile touchscreens. The 3D model was not rotatable on phones.','Added separate touch event listeners (touchstart, touchmove, touchend) for rotation and pinch-to-zoom gesture detection using two-finger touch distance calculation.'],
                ['Securing the Database','Without protection, the forms were vulnerable to SQL injection attacks that could delete or expose the entire database.','Used PHP PDO with prepared statements for ALL database queries. Used password_hash()/password_verify() for passwords. Used htmlspecialchars() to sanitize all user output. Never use $_GET/$_POST directly in SQL strings.'],
                ['Building 4 Different Games in One Page','Each game needed its own state, scoring system, and UI — all on the same page without page reloads.','Used a tab-switching system with display:none/block. Each game has its own JavaScript state variables (separate let declarations). Games are completely isolated — one game finishing does not affect another.'],
            ];
            foreach ($challenges as [$c, $problem, $sol]): ?>
            <div style="margin-bottom:20px;padding:16px;background:var(--light);border-radius:10px;border-left:4px solid var(--accent);">
                <div style="font-weight:700;color:var(--primary);margin-bottom:8px;">❗ <?= $c ?></div>
                <div style="font-size:14px;color:var(--text-lt);margin-bottom:8px;"><strong>Problem:</strong> <?= $problem ?></div>
                <div style="font-size:14px;color:var(--success);"><strong>✅ Solution:</strong> <?= $sol ?></div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- What I Learned -->
        <div class="card reveal" style="margin-bottom:24px;">
            <h2 style="color:var(--primary);margin-bottom:16px;">🎓 What I Learned</h2>
            <div class="cards-grid" style="grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;">
                <?php $learned = [
                    ['🐘','PHP & MySQL','Full-stack PHP development with PDO, sessions, and relational database design'],
                    ['🧊','Three.js','3D rendering in the browser using WebGL, camera, lighting, and model loading'],
                    ['🎮','Game Development','Building interactive browser games with JavaScript state management'],
                    ['📱','Responsive Design','CSS Grid, Flexbox, and media queries for truly mobile-first layouts'],
                    ['🔒','Web Security','SQL injection prevention, password hashing, and input sanitization'],
                    ['🧬','Human Anatomy','Deep knowledge of all 6 body systems, organs, and their functions'],
                ];
                foreach ($learned as [$icon,$title,$desc]): ?>
                <div style="padding:14px;border:1px solid rgba(0,122,122,0.2);border-radius:10px;text-align:center;">
                    <div style="font-size:32px;margin-bottom:8px;"><?= $icon ?></div>
                    <div style="font-weight:700;color:var(--primary);margin-bottom:4px;font-size:14px;"><?= $title ?></div>
                    <div style="font-size:12px;color:var(--text-lt);line-height:1.5;"><?= $desc ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
