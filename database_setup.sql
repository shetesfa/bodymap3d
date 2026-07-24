-- ============================================================
-- BodyMap 3D - Complete Database Setup
-- Run this in phpMyAdmin or MySQL command line
-- ============================================================

CREATE DATABASE IF NOT EXISTS bodymap3d_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bodymap3d_db;

-- ============================================================
-- USERS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    avatar VARCHAR(255) DEFAULT 'default.png',
    role ENUM('student','admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL
);

-- ============================================================
-- BODY SYSTEMS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS body_systems (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    model_file VARCHAR(255),
    icon VARCHAR(50),
    color VARCHAR(20),
    sort_order INT DEFAULT 0
);

INSERT INTO body_systems (name, slug, description, model_file, icon, color, sort_order) VALUES
('Skin System',        'skin',        'The skin is the largest organ of the body, protecting internal organs from the environment.', 'skin.glb',        'fa-hand-paper',    '#FF8C69', 1),
('Skeletal System',    'skeletal',    'The skeletal system provides structure, protects organs, and enables movement via 206 bones.', 'skeleton.glb',    'fa-bone',          '#E8D5A3', 2),
('Circulatory System', 'circulatory', 'The circulatory system transports blood, nutrients, oxygen, and hormones throughout the body.', 'heart.glb',       'fa-heartbeat',     '#E74C3C', 3),
('Respiratory System', 'respiratory', 'The respiratory system brings oxygen into the body and removes carbon dioxide via the lungs.', 'lungs.glb',       'fa-wind',          '#85C1E9', 4),
('Digestive System',   'digestive',   'The digestive system breaks down food into nutrients that are absorbed into the bloodstream.', 'digestive.glb',   'fa-utensils',      '#F39C12', 5),
('Nervous System',     'nervous',     'The nervous system controls all body functions through electrical signals sent via neurons.', 'nervous.glb',     'fa-brain',         '#9B59B6', 6);

-- ============================================================
-- ORGANS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS organs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    system_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    scientific_name VARCHAR(100),
    description TEXT,
    function_text TEXT,
    fun_fact TEXT,
    diseases TEXT,
    position_x FLOAT DEFAULT 0,
    position_y FLOAT DEFAULT 0,
    position_z FLOAT DEFAULT 0,
    FOREIGN KEY (system_id) REFERENCES body_systems(id) ON DELETE CASCADE
);

INSERT INTO organs (system_id, name, scientific_name, description, function_text, fun_fact, diseases) VALUES
-- Skin System
(1, 'Epidermis',      'Epidermis',          'The outermost layer of skin, made of dead skin cells that form a waterproof barrier.', 'Protects against infection, UV radiation, and water loss.', 'The epidermis completely replaces itself every 2-4 weeks!', 'Psoriasis, Eczema, Melanoma'),
(1, 'Dermis',         'Dermis',             'The middle layer of skin containing collagen, blood vessels, and nerve endings.', 'Provides strength, elasticity, and sensation to the skin.', 'The dermis is 15-40 times thicker than the epidermis!', 'Dermatitis, Cellulitis'),
(1, 'Hair Follicle',  'Folliculus pili',    'Tiny pockets in the skin from which hair grows.', 'Produces hair and contains sebaceous glands that moisturize the skin.', 'The average human head has 100,000 hair follicles!', 'Alopecia, Folliculitis'),
(1, 'Sweat Gland',    'Glandula sudorifera','Coiled glands in the dermis that produce sweat to regulate body temperature.', 'Cools the body through evaporation and excretes waste products.', 'You have about 2-4 million sweat glands covering your body!', 'Hyperhidrosis, Anhidrosis'),
(1, 'Sebaceous Gland','Glandula sebacea',   'Glands attached to hair follicles that produce oily sebum.', 'Lubricates and waterproofs the skin and hair.', 'Sebum production increases dramatically during puberty!', 'Acne, Seborrhea'),
-- Skeletal System
(2, 'Skull',          'Cranium',            'The bony structure that forms the head and protects the brain, consisting of 22 bones.', 'Protects the brain, supports facial structure, and houses sensory organs.', 'Babies are born with 6 separate skull bones that fuse by age 2!', 'Fracture, Craniosynostosis'),
(2, 'Spine',          'Columna vertebralis','The vertebral column made of 33 vertebrae that supports the body and protects the spinal cord.', 'Supports body weight, enables movement, and protects the spinal cord.', 'The spine is flexible enough to bend into a two-thirds circle!', 'Scoliosis, Herniated Disc'),
(2, 'Rib Cage',       'Thorax',             'A cage of 24 ribs in 12 pairs that protects vital organs in the chest.', 'Protects the heart and lungs and assists in breathing.', 'Ribs are one of the few bones that can partially regenerate if removed!', 'Fracture, Costochondritis'),
(2, 'Femur',          'Os femoris',         'The thigh bone — the longest and strongest bone in the human body.', 'Supports the body weight and enables walking, running, and jumping.', 'The femur can support up to 30 times the weight of an adult body!', 'Fracture, Osteoporosis'),
(2, 'Pelvis',         'Pelvis',             'A bowl-shaped bony structure that connects the spine to the legs.', 'Supports the spine, protects pelvic organs, and transfers weight to the legs.', 'The pelvis shape differs between males and females for childbearing!', 'Fracture, Hip Dysplasia'),
-- Circulatory System
(3, 'Heart',          'Cor',                'A muscular organ about the size of a fist that pumps blood throughout the body.', 'Pumps oxygenated blood to the body and deoxygenated blood to the lungs.', 'The heart beats about 100,000 times per day — over 2.5 billion times in a lifetime!', 'Heart Attack, Arrhythmia, Heart Failure'),
(3, 'Arteries',       'Arteriae',           'Blood vessels that carry oxygen-rich blood away from the heart to the body.', 'Distribute oxygenated blood and nutrients to all tissues and organs.', 'The aorta, the largest artery, is about the diameter of a garden hose!', 'Atherosclerosis, Aneurysm'),
(3, 'Veins',          'Venae',              'Blood vessels that carry deoxygenated blood back to the heart from the body.', 'Return blood to the heart and contain valves to prevent backflow.', 'Veins hold about 70% of the total blood in your body at any moment!', 'Varicose Veins, Deep Vein Thrombosis'),
(3, 'Capillaries',    'Vasa capillaria',    'Tiny blood vessels connecting arteries and veins where gas exchange occurs.', 'Allow exchange of oxygen, nutrients, and waste between blood and tissues.', 'If all capillaries were laid end-to-end they would circle Earth 2.5 times!', 'Telangiectasia, Microangiopathy'),
-- Respiratory System
(4, 'Nose',           'Nasus',              'The primary organ for inhaling air, filtering dust, and warming air before it reaches the lungs.', 'Filters, warms, and humidifies air entering the respiratory tract.', 'The nose can detect over 1 trillion different scents!', 'Rhinitis, Sinusitis, Deviated Septum'),
(4, 'Trachea',        'Trachea',            'The windpipe — a tube that connects the larynx to the bronchi.', 'Conducts air from the throat to the lungs and is lined with mucus to trap particles.', 'The trachea is about 10-12 cm long and reinforced by C-shaped cartilage rings!', 'Tracheitis, Tracheomalacia'),
(4, 'Lungs',          'Pulmones',           'A pair of spongy organs in the chest that perform gas exchange between air and blood.', 'Bring oxygen into the blood and remove carbon dioxide from the body.', 'The total surface area of the lungs is roughly the size of a tennis court!', 'Pneumonia, Asthma, COPD, Lung Cancer'),
(4, 'Alveoli',        'Alveoli pulmonis',   'Tiny air sacs at the end of bronchioles where gas exchange with the blood occurs.', 'Exchange oxygen and carbon dioxide between air and the bloodstream.', 'There are about 480 million alveoli in the human lungs!', 'Emphysema, Pulmonary Fibrosis'),
-- Digestive System
(5, 'Stomach',        'Gaster',             'A muscular organ that churns food and mixes it with gastric acid for digestion.', 'Breaks down food using acid and enzymes and controls its release into the intestine.', 'The stomach can stretch to hold up to 1.5 liters of food!', 'Gastritis, Ulcer, GERD'),
(5, 'Liver',          'Hepar',              'The largest internal organ, performing over 500 functions including detoxification.', 'Detoxifies blood, produces bile, stores glycogen, and manufactures proteins.', 'The liver is the only organ that can fully regenerate from just 25% of its tissue!', 'Hepatitis, Cirrhosis, Liver Cancer'),
(5, 'Small Intestine','Intestinum tenue',   'A 6-7 meter long tube where most digestion and nutrient absorption occurs.', 'Absorbs nutrients from digested food into the bloodstream.', 'The inner surface of the small intestine has a surface area of about 30 square meters!', 'Crohn Disease, Celiac Disease'),
(5, 'Pancreas',       'Pancreas',           'A gland behind the stomach that produces digestive enzymes and regulates blood sugar.', 'Secretes digestive enzymes and hormones like insulin and glucagon.', 'The pancreas produces about 1.5 liters of digestive juice every day!', 'Pancreatitis, Diabetes, Pancreatic Cancer'),
-- Nervous System
(6, 'Brain',          'Encephalon',         'The control center of the body, containing about 86 billion neurons.', 'Controls thought, memory, emotion, movement, and all bodily functions.', 'The human brain generates about 12-25 watts of electricity — enough to power a small LED!', 'Stroke, Alzheimer, Parkinson, Brain Tumor'),
(6, 'Spinal Cord',    'Medulla spinalis',   'A bundle of nerves running through the spine that connects the brain to the body.', 'Transmits signals between the brain and the rest of the body.', 'The spinal cord is about 45 cm long and contains millions of nerve fibers!', 'Spinal Cord Injury, Myelitis'),
(6, 'Cerebrum',       'Cerebrum',           'The largest part of the brain responsible for higher functions like thought and language.', 'Controls voluntary movement, sensory processing, and conscious thought.', 'The cerebrum has about 100 billion synaptic connections!', 'Epilepsy, Dementia, Brain Tumor');

-- ============================================================
-- QUIZ QUESTIONS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS quiz_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    system_id INT NULL,
    question TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_answer ENUM('a','b','c','d') NOT NULL,
    explanation TEXT,
    difficulty ENUM('beginner','intermediate','advanced') DEFAULT 'beginner',
    question_type ENUM('multiple_choice','true_false','image') DEFAULT 'multiple_choice',
    image_url VARCHAR(255) NULL,
    FOREIGN KEY (system_id) REFERENCES body_systems(id) ON DELETE SET NULL
);

INSERT INTO quiz_questions (system_id, question, option_a, option_b, option_c, option_d, correct_answer, explanation, difficulty) VALUES
-- Beginner
(NULL,'How many bones does an adult human body have?','150','206','305','256','b','An adult human has exactly 206 bones. Babies have about 270-305 bones that fuse as they grow.','beginner'),
(NULL,'What organ pumps blood through the body?','Liver','Brain','Heart','Kidneys','c','The heart is a muscular organ that pumps blood throughout the body, beating about 100,000 times per day.','beginner'),
(NULL,'What is the largest organ of the human body?','Liver','Brain','Lungs','Skin','d','The skin is the largest organ, covering about 2 square meters and weighing 3-4 kg.','beginner'),
(NULL,'What gas do we breathe in?','Carbon Dioxide','Nitrogen','Oxygen','Hydrogen','c','We breathe in oxygen (O2) which is carried by red blood cells to all parts of the body.','beginner'),
(NULL,'Which system controls all body functions?','Digestive','Circulatory','Skeletal','Nervous','d','The nervous system uses electrical signals through neurons to control all body functions.','beginner'),
-- Intermediate
(NULL,'How many chambers does the human heart have?','2','3','4','5','c','The heart has 4 chambers: right atrium, right ventricle, left atrium, and left ventricle.','intermediate'),
(NULL,'What is the longest bone in the human body?','Humerus','Tibia','Femur','Fibula','c','The femur (thigh bone) is the longest bone and can support up to 30 times the body weight.','intermediate'),
(NULL,'How many vertebrae does the adult spine have?','26','33','40','22','b','The adult spine has 33 vertebrae: 7 cervical, 12 thoracic, 5 lumbar, 5 sacral, and 4 coccygeal.','intermediate'),
(NULL,'Which organ produces insulin?','Liver','Kidney','Stomach','Pancreas','d','The pancreas produces insulin which regulates blood sugar levels in the body.','intermediate'),
(NULL,'What percentage of blood do veins hold?','30%','50%','70%','90%','c','Veins hold about 70% of the total blood volume in the body at any given time.','intermediate'),
(NULL,'How many pairs of ribs does the human body have?','10','11','12','13','c','The human body has 12 pairs of ribs (24 total): 7 true, 3 false, and 2 floating ribs.','intermediate'),
(NULL,'What is the outer layer of skin called?','Dermis','Hypodermis','Epidermis','Subcutis','c','The epidermis is the outermost layer of skin and replaces itself every 2-4 weeks.','intermediate'),
(NULL,'How many neurons does the brain contain?','1 million','1 billion','86 billion','500 million','c','The human brain contains approximately 86 billion neurons connected by trillions of synapses.','intermediate'),
(NULL,'What carries oxygen in red blood cells?','Plasma','Hemoglobin','Platelets','Leukocytes','b','Hemoglobin is the protein in red blood cells that binds to oxygen and carries it throughout the body.','intermediate'),
(NULL,'How long is the small intestine?','2-3 meters','4-5 meters','6-7 meters','10 meters','c','The small intestine is 6-7 meters long and is where most nutrient absorption occurs.','intermediate'),
-- Advanced
(NULL,'What is the normal resting heart rate in beats per minute?','40-50','60-100','100-120','30-60','b','A normal resting heart rate for adults is between 60-100 beats per minute.','advanced'),
(NULL,'Which part of the brain controls balance and coordination?','Cerebrum','Cerebellum','Brainstem','Thalamus','b','The cerebellum coordinates movement, balance, and fine motor control.','advanced'),
(NULL,'What is the medical term for the kneecap?','Fibula','Tibia','Patella','Tarsus','c','The patella is the triangular bone at the front of the knee joint.','advanced'),
(NULL,'How many alveoli are in the human lungs?','48 million','480 million','4.8 billion','48,000','b','There are approximately 480 million alveoli providing a huge surface area for gas exchange.','advanced'),
(NULL,'What is the name of the valve between left atrium and left ventricle?','Tricuspid','Aortic','Pulmonary','Mitral','d','The mitral (bicuspid) valve controls blood flow between the left atrium and left ventricle.','advanced');

-- ============================================================
-- USER QUIZ ATTEMPTS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS quiz_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    difficulty ENUM('beginner','intermediate','advanced') NOT NULL,
    score INT DEFAULT 0,
    total_questions INT DEFAULT 0,
    percentage FLOAT DEFAULT 0,
    time_taken INT DEFAULT 0,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- GAME SCORES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS game_scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_name VARCHAR(50) NOT NULL,
    score INT DEFAULT 0,
    time_taken INT DEFAULT 0,
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- USER PROGRESS TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS user_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    system_id INT NOT NULL,
    organs_explored INT DEFAULT 0,
    completed TINYINT(1) DEFAULT 0,
    time_spent INT DEFAULT 0,
    last_visited TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_system (user_id, system_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (system_id) REFERENCES body_systems(id) ON DELETE CASCADE
);

-- ============================================================
-- BADGES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    condition_type VARCHAR(50),
    condition_value INT DEFAULT 0
);

INSERT INTO badges (name, description, icon, condition_type, condition_value) VALUES
('Anatomy Beginner',    'Complete your first quiz',             '🌱', 'quizzes_done', 1),
('Organ Explorer',      'Explore 3 different body systems',     '🔍', 'systems_explored', 3),
('Body System Expert',  'Complete all 6 body systems',          '🏅', 'systems_completed', 6),
('Quiz Champion',       'Score 100% on any quiz',               '🏆', 'perfect_score', 1),
('Human Anatomy Master','Complete all quizzes and all systems', '🎓', 'all_complete', 1);

-- ============================================================
-- USER BADGES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS user_badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    badge_id INT NOT NULL,
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_user_badge (user_id, badge_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE
);

-- ============================================================
-- CONTACT MESSAGES TABLE
-- ============================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Demo admin user (password: admin123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@bodymap3d.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Admin User', 'admin');

-- Demo student user (password: student123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('student1', 'student@bodymap3d.com', '$2y$10$TKh8H1.PVzMurZ3MrfSTde5Y5S3yMiBjJ0kU3rqOALxJ0a1lmN6gG', 'Demo Student', 'student');
