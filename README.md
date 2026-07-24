# BodyMap 3D — Installation Guide

## STEP 1: Requirements
- XAMPP (Apache + MySQL + PHP 8.x) → https://apachefriends.org
- A browser (Google Chrome recommended)
- Visual Studio Code (optional, for editing code)

## STEP 2: Setup
1. Download and install XAMPP
2. Start Apache and MySQL in XAMPP Control Panel
3. Copy the entire `bodymap3d` folder into: `C:\xampp\htdocs\bodymap3d\`

## STEP 3: Create the Database
1. Open browser → go to: http://localhost/phpmyadmin
2. Click "Databases" tab
3. Create new database: `bodymap3d_db`  (Collation: utf8mb4_unicode_ci)
4. Click on `bodymap3d_db` in the left sidebar
5. Click "Import" tab
6. Choose file: `bodymap3d/database_setup.sql`
7. Click "Go" — all tables and data will be imported

## STEP 4: Configure
Open `includes/config.php` and verify:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bodymap3d_db');
define('DB_USER', 'root');
define('DB_PASS', '');          // Leave empty for XAMPP default
define('SITE_URL', 'http://localhost/bodymap3d');
```

## STEP 5: Add 3D Models (Optional)
- Create folder: `bodymap3d/assets/models/`
- Download free GLB models from Sketchfab.com (search "human skeleton", "human heart")
- Upload them with these exact filenames:
  - `skin.glb`
  - `skeleton.glb`
  - `heart.glb`
  - `lungs.glb`
  - `digestive.glb`
  - `nervous.glb`
- If no models found, the 3D viewer shows a built-in placeholder body

## STEP 6: Launch
Open browser → http://localhost/bodymap3d

## Demo Accounts
- Admin:   username: `admin`    password: `admin123`
- Student: username: `student1` password: `student123`

## File Structure
```
bodymap3d/
├── index.php          ← Home Page
├── about.php          ← About Anatomy
├── learn.php          ← 3D Learning Center
├── games.php          ← Game Zone (4 games)
├── quiz.php           ← Quiz Zone (3 levels)
├── dashboard.php      ← Progress Dashboard
├── built.php          ← How I Built This
├── contact.php        ← Contact Page
├── login.php          ← Login
├── register.php       ← Register
├── logout.php         ← Logout
├── database_setup.sql ← Full database (run this first!)
├── includes/
│   ├── config.php     ← DB connection + helpers
│   ├── header.php     ← Navigation
│   └── footer.php     ← Footer
├── assets/
│   ├── css/style.css  ← All styles
│   ├── js/main.js     ← Three.js + games + voice
│   └── models/        ← Put your .glb files here
└── api/
    ├── save_quiz.php   ← Saves quiz scores
    ├── save_score.php  ← Saves game scores
    └── track_organ.php ← Tracks organ exploration
```
