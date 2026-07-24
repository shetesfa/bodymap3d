-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: bodymap3d_db
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `bodymap3d_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `bodymap3d_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `bodymap3d_db`;

--
-- Table structure for table `badges`
--

DROP TABLE IF EXISTS `badges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `badges` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `condition_type` varchar(50) DEFAULT NULL,
  `condition_value` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `badges`
--

LOCK TABLES `badges` WRITE;
/*!40000 ALTER TABLE `badges` DISABLE KEYS */;
INSERT INTO `badges` VALUES (1,'Anatomy Beginner','Complete your first quiz','≡ƒî▒','quizzes_done',1),(2,'Organ Explorer','Explore 3 different body systems','≡ƒöì','systems_explored',3),(3,'Body System Expert','Complete all 6 body systems','≡ƒÅà','systems_completed',6),(4,'Quiz Champion','Score 100% on any quiz','≡ƒÅå','perfect_score',1),(5,'Human Anatomy Master','Complete all quizzes and all systems','≡ƒÄô','all_complete',1);
/*!40000 ALTER TABLE `badges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `body_systems`
--

DROP TABLE IF EXISTS `body_systems`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `body_systems` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `model_file` varchar(255) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `color` varchar(20) DEFAULT NULL,
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `body_systems`
--

LOCK TABLES `body_systems` WRITE;
/*!40000 ALTER TABLE `body_systems` DISABLE KEYS */;
INSERT INTO `body_systems` VALUES (1,'Skin System','skin','The skin is the largest organ of the body, protecting internal organs from the environment.','skin.glb','fa-hand-paper','#FF8C69',1),(2,'Skeletal System','skeletal','The skeletal system provides structure, protects organs, and enables movement via 206 bones.','skeleton.glb','fa-bone','#E8D5A3',2),(3,'Circulatory System','circulatory','The circulatory system transports blood, nutrients, oxygen, and hormones throughout the body.','heart.glb','fa-heartbeat','#E74C3C',3),(4,'Respiratory System','respiratory','The respiratory system brings oxygen into the body and removes carbon dioxide via the lungs.','lungs.glb','fa-wind','#85C1E9',4),(5,'Digestive System','digestive','The digestive system breaks down food into nutrients that are absorbed into the bloodstream.','digestive.glb','fa-utensils','#F39C12',5),(6,'Nervous System','nervous','The nervous system controls all body functions through electrical signals sent via neurons.','nervous.glb','fa-brain','#9B59B6',6);
/*!40000 ALTER TABLE `body_systems` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_messages`
--

LOCK TABLES `contact_messages` WRITE;
/*!40000 ALTER TABLE `contact_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `contact_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `game_scores`
--

DROP TABLE IF EXISTS `game_scores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `game_scores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `game_name` varchar(50) NOT NULL,
  `score` int(11) DEFAULT 0,
  `time_taken` int(11) DEFAULT 0,
  `played_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `game_scores_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `game_scores`
--

LOCK TABLES `game_scores` WRITE;
/*!40000 ALTER TABLE `game_scores` DISABLE KEYS */;
/*!40000 ALTER TABLE `game_scores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `organs`
--

DROP TABLE IF EXISTS `organs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `organs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `system_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `scientific_name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `function_text` text DEFAULT NULL,
  `fun_fact` text DEFAULT NULL,
  `diseases` text DEFAULT NULL,
  `position_x` float DEFAULT 0,
  `position_y` float DEFAULT 0,
  `position_z` float DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `system_id` (`system_id`),
  CONSTRAINT `organs_ibfk_1` FOREIGN KEY (`system_id`) REFERENCES `body_systems` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `organs`
--

LOCK TABLES `organs` WRITE;
/*!40000 ALTER TABLE `organs` DISABLE KEYS */;
INSERT INTO `organs` VALUES (1,1,'Epidermis','Epidermis','The outermost layer of skin, made of dead skin cells that form a waterproof barrier.','Protects against infection, UV radiation, and water loss.','The epidermis completely replaces itself every 2-4 weeks!','Psoriasis, Eczema, Melanoma',0,0,0),(2,1,'Dermis','Dermis','The middle layer of skin containing collagen, blood vessels, and nerve endings.','Provides strength, elasticity, and sensation to the skin.','The dermis is 15-40 times thicker than the epidermis!','Dermatitis, Cellulitis',0,0,0),(3,1,'Hair Follicle','Folliculus pili','Tiny pockets in the skin from which hair grows.','Produces hair and contains sebaceous glands that moisturize the skin.','The average human head has 100,000 hair follicles!','Alopecia, Folliculitis',0,0,0),(4,1,'Sweat Gland','Glandula sudorifera','Coiled glands in the dermis that produce sweat to regulate body temperature.','Cools the body through evaporation and excretes waste products.','You have about 2-4 million sweat glands covering your body!','Hyperhidrosis, Anhidrosis',0,0,0),(5,1,'Sebaceous Gland','Glandula sebacea','Glands attached to hair follicles that produce oily sebum.','Lubricates and waterproofs the skin and hair.','Sebum production increases dramatically during puberty!','Acne, Seborrhea',0,0,0),(6,2,'Skull','Cranium','The bony structure that forms the head and protects the brain, consisting of 22 bones.','Protects the brain, supports facial structure, and houses sensory organs.','Babies are born with 6 separate skull bones that fuse by age 2!','Fracture, Craniosynostosis',0,0,0),(7,2,'Spine','Columna vertebralis','The vertebral column made of 33 vertebrae that supports the body and protects the spinal cord.','Supports body weight, enables movement, and protects the spinal cord.','The spine is flexible enough to bend into a two-thirds circle!','Scoliosis, Herniated Disc',0,0,0),(8,2,'Rib Cage','Thorax','A cage of 24 ribs in 12 pairs that protects vital organs in the chest.','Protects the heart and lungs and assists in breathing.','Ribs are one of the few bones that can partially regenerate if removed!','Fracture, Costochondritis',0,0,0),(9,2,'Femur','Os femoris','The thigh bone ΓÇö the longest and strongest bone in the human body.','Supports the body weight and enables walking, running, and jumping.','The femur can support up to 30 times the weight of an adult body!','Fracture, Osteoporosis',0,0,0),(10,2,'Pelvis','Pelvis','A bowl-shaped bony structure that connects the spine to the legs.','Supports the spine, protects pelvic organs, and transfers weight to the legs.','The pelvis shape differs between males and females for childbearing!','Fracture, Hip Dysplasia',0,0,0),(11,3,'Heart','Cor','A muscular organ about the size of a fist that pumps blood throughout the body.','Pumps oxygenated blood to the body and deoxygenated blood to the lungs.','The heart beats about 100,000 times per day ΓÇö over 2.5 billion times in a lifetime!','Heart Attack, Arrhythmia, Heart Failure',0,0,0),(12,3,'Arteries','Arteriae','Blood vessels that carry oxygen-rich blood away from the heart to the body.','Distribute oxygenated blood and nutrients to all tissues and organs.','The aorta, the largest artery, is about the diameter of a garden hose!','Atherosclerosis, Aneurysm',0,0,0),(13,3,'Veins','Venae','Blood vessels that carry deoxygenated blood back to the heart from the body.','Return blood to the heart and contain valves to prevent backflow.','Veins hold about 70% of the total blood in your body at any moment!','Varicose Veins, Deep Vein Thrombosis',0,0,0),(14,3,'Capillaries','Vasa capillaria','Tiny blood vessels connecting arteries and veins where gas exchange occurs.','Allow exchange of oxygen, nutrients, and waste between blood and tissues.','If all capillaries were laid end-to-end they would circle Earth 2.5 times!','Telangiectasia, Microangiopathy',0,0,0),(15,4,'Nose','Nasus','The primary organ for inhaling air, filtering dust, and warming air before it reaches the lungs.','Filters, warms, and humidifies air entering the respiratory tract.','The nose can detect over 1 trillion different scents!','Rhinitis, Sinusitis, Deviated Septum',0,0,0),(16,4,'Trachea','Trachea','The windpipe ΓÇö a tube that connects the larynx to the bronchi.','Conducts air from the throat to the lungs and is lined with mucus to trap particles.','The trachea is about 10-12 cm long and reinforced by C-shaped cartilage rings!','Tracheitis, Tracheomalacia',0,0,0),(17,4,'Lungs','Pulmones','A pair of spongy organs in the chest that perform gas exchange between air and blood.','Bring oxygen into the blood and remove carbon dioxide from the body.','The total surface area of the lungs is roughly the size of a tennis court!','Pneumonia, Asthma, COPD, Lung Cancer',0,0,0),(18,4,'Alveoli','Alveoli pulmonis','Tiny air sacs at the end of bronchioles where gas exchange with the blood occurs.','Exchange oxygen and carbon dioxide between air and the bloodstream.','There are about 480 million alveoli in the human lungs!','Emphysema, Pulmonary Fibrosis',0,0,0),(19,5,'Stomach','Gaster','A muscular organ that churns food and mixes it with gastric acid for digestion.','Breaks down food using acid and enzymes and controls its release into the intestine.','The stomach can stretch to hold up to 1.5 liters of food!','Gastritis, Ulcer, GERD',0,0,0),(20,5,'Liver','Hepar','The largest internal organ, performing over 500 functions including detoxification.','Detoxifies blood, produces bile, stores glycogen, and manufactures proteins.','The liver is the only organ that can fully regenerate from just 25% of its tissue!','Hepatitis, Cirrhosis, Liver Cancer',0,0,0),(21,5,'Small Intestine','Intestinum tenue','A 6-7 meter long tube where most digestion and nutrient absorption occurs.','Absorbs nutrients from digested food into the bloodstream.','The inner surface of the small intestine has a surface area of about 30 square meters!','Crohn Disease, Celiac Disease',0,0,0),(22,5,'Pancreas','Pancreas','A gland behind the stomach that produces digestive enzymes and regulates blood sugar.','Secretes digestive enzymes and hormones like insulin and glucagon.','The pancreas produces about 1.5 liters of digestive juice every day!','Pancreatitis, Diabetes, Pancreatic Cancer',0,0,0),(23,6,'Brain','Encephalon','The control center of the body, containing about 86 billion neurons.','Controls thought, memory, emotion, movement, and all bodily functions.','The human brain generates about 12-25 watts of electricity ΓÇö enough to power a small LED!','Stroke, Alzheimer, Parkinson, Brain Tumor',0,0,0),(24,6,'Spinal Cord','Medulla spinalis','A bundle of nerves running through the spine that connects the brain to the body.','Transmits signals between the brain and the rest of the body.','The spinal cord is about 45 cm long and contains millions of nerve fibers!','Spinal Cord Injury, Myelitis',0,0,0),(25,6,'Cerebrum','Cerebrum','The largest part of the brain responsible for higher functions like thought and language.','Controls voluntary movement, sensory processing, and conscious thought.','The cerebrum has about 100 billion synaptic connections!','Epilepsy, Dementia, Brain Tumor',0,0,0);
/*!40000 ALTER TABLE `organs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quiz_attempts`
--

DROP TABLE IF EXISTS `quiz_attempts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quiz_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `difficulty` enum('beginner','intermediate','advanced') NOT NULL,
  `score` int(11) DEFAULT 0,
  `total_questions` int(11) DEFAULT 0,
  `percentage` float DEFAULT 0,
  `time_taken` int(11) DEFAULT 0,
  `completed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `quiz_attempts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_attempts`
--

LOCK TABLES `quiz_attempts` WRITE;
/*!40000 ALTER TABLE `quiz_attempts` DISABLE KEYS */;
/*!40000 ALTER TABLE `quiz_attempts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `quiz_questions`
--

DROP TABLE IF EXISTS `quiz_questions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `quiz_questions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `system_id` int(11) DEFAULT NULL,
  `question` text NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_answer` enum('a','b','c','d') NOT NULL,
  `explanation` text DEFAULT NULL,
  `difficulty` enum('beginner','intermediate','advanced') DEFAULT 'beginner',
  `question_type` enum('multiple_choice','true_false','image') DEFAULT 'multiple_choice',
  `image_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `system_id` (`system_id`),
  CONSTRAINT `quiz_questions_ibfk_1` FOREIGN KEY (`system_id`) REFERENCES `body_systems` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `quiz_questions`
--

LOCK TABLES `quiz_questions` WRITE;
/*!40000 ALTER TABLE `quiz_questions` DISABLE KEYS */;
INSERT INTO `quiz_questions` VALUES (1,NULL,'How many bones does an adult human body have?','150','206','305','256','b','An adult human has exactly 206 bones. Babies have about 270-305 bones that fuse as they grow.','beginner','multiple_choice',NULL),(2,NULL,'What organ pumps blood through the body?','Liver','Brain','Heart','Kidneys','c','The heart is a muscular organ that pumps blood throughout the body, beating about 100,000 times per day.','beginner','multiple_choice',NULL),(3,NULL,'What is the largest organ of the human body?','Liver','Brain','Lungs','Skin','d','The skin is the largest organ, covering about 2 square meters and weighing 3-4 kg.','beginner','multiple_choice',NULL),(4,NULL,'What gas do we breathe in?','Carbon Dioxide','Nitrogen','Oxygen','Hydrogen','c','We breathe in oxygen (O2) which is carried by red blood cells to all parts of the body.','beginner','multiple_choice',NULL),(5,NULL,'Which system controls all body functions?','Digestive','Circulatory','Skeletal','Nervous','d','The nervous system uses electrical signals through neurons to control all body functions.','beginner','multiple_choice',NULL),(6,NULL,'How many chambers does the human heart have?','2','3','4','5','c','The heart has 4 chambers: right atrium, right ventricle, left atrium, and left ventricle.','intermediate','multiple_choice',NULL),(7,NULL,'What is the longest bone in the human body?','Humerus','Tibia','Femur','Fibula','c','The femur (thigh bone) is the longest bone and can support up to 30 times the body weight.','intermediate','multiple_choice',NULL),(8,NULL,'How many vertebrae does the adult spine have?','26','33','40','22','b','The adult spine has 33 vertebrae: 7 cervical, 12 thoracic, 5 lumbar, 5 sacral, and 4 coccygeal.','intermediate','multiple_choice',NULL),(9,NULL,'Which organ produces insulin?','Liver','Kidney','Stomach','Pancreas','d','The pancreas produces insulin which regulates blood sugar levels in the body.','intermediate','multiple_choice',NULL),(10,NULL,'What percentage of blood do veins hold?','30%','50%','70%','90%','c','Veins hold about 70% of the total blood volume in the body at any given time.','intermediate','multiple_choice',NULL),(11,NULL,'How many pairs of ribs does the human body have?','10','11','12','13','c','The human body has 12 pairs of ribs (24 total): 7 true, 3 false, and 2 floating ribs.','intermediate','multiple_choice',NULL),(12,NULL,'What is the outer layer of skin called?','Dermis','Hypodermis','Epidermis','Subcutis','c','The epidermis is the outermost layer of skin and replaces itself every 2-4 weeks.','intermediate','multiple_choice',NULL),(13,NULL,'How many neurons does the brain contain?','1 million','1 billion','86 billion','500 million','c','The human brain contains approximately 86 billion neurons connected by trillions of synapses.','intermediate','multiple_choice',NULL),(14,NULL,'What carries oxygen in red blood cells?','Plasma','Hemoglobin','Platelets','Leukocytes','b','Hemoglobin is the protein in red blood cells that binds to oxygen and carries it throughout the body.','intermediate','multiple_choice',NULL),(15,NULL,'How long is the small intestine?','2-3 meters','4-5 meters','6-7 meters','10 meters','c','The small intestine is 6-7 meters long and is where most nutrient absorption occurs.','intermediate','multiple_choice',NULL),(16,NULL,'What is the normal resting heart rate in beats per minute?','40-50','60-100','100-120','30-60','b','A normal resting heart rate for adults is between 60-100 beats per minute.','advanced','multiple_choice',NULL),(17,NULL,'Which part of the brain controls balance and coordination?','Cerebrum','Cerebellum','Brainstem','Thalamus','b','The cerebellum coordinates movement, balance, and fine motor control.','advanced','multiple_choice',NULL),(18,NULL,'What is the medical term for the kneecap?','Fibula','Tibia','Patella','Tarsus','c','The patella is the triangular bone at the front of the knee joint.','advanced','multiple_choice',NULL),(19,NULL,'How many alveoli are in the human lungs?','48 million','480 million','4.8 billion','48,000','b','There are approximately 480 million alveoli providing a huge surface area for gas exchange.','advanced','multiple_choice',NULL),(20,NULL,'What is the name of the valve between left atrium and left ventricle?','Tricuspid','Aortic','Pulmonary','Mitral','d','The mitral (bicuspid) valve controls blood flow between the left atrium and left ventricle.','advanced','multiple_choice',NULL);
/*!40000 ALTER TABLE `quiz_questions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_badges`
--

DROP TABLE IF EXISTS `user_badges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_badges` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `badge_id` int(11) NOT NULL,
  `earned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_badge` (`user_id`,`badge_id`),
  KEY `badge_id` (`badge_id`),
  CONSTRAINT `user_badges_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_badges_ibfk_2` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_badges`
--

LOCK TABLES `user_badges` WRITE;
/*!40000 ALTER TABLE `user_badges` DISABLE KEYS */;
/*!40000 ALTER TABLE `user_badges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_progress`
--

DROP TABLE IF EXISTS `user_progress`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_progress` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `system_id` int(11) NOT NULL,
  `organs_explored` int(11) DEFAULT 0,
  `completed` tinyint(1) DEFAULT 0,
  `time_spent` int(11) DEFAULT 0,
  `last_visited` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_user_system` (`user_id`,`system_id`),
  KEY `system_id` (`system_id`),
  CONSTRAINT `user_progress_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_progress_ibfk_2` FOREIGN KEY (`system_id`) REFERENCES `body_systems` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_progress`
--

LOCK TABLES `user_progress` WRITE;
/*!40000 ALTER TABLE `user_progress` DISABLE KEYS */;
INSERT INTO `user_progress` VALUES (1,3,2,0,0,0,'2026-06-07 20:56:43'),(2,3,3,0,0,0,'2026-06-07 20:42:47'),(3,3,4,0,0,0,'2026-06-07 20:19:31'),(11,3,1,0,0,0,'2026-06-07 20:54:16');
/*!40000 ALTER TABLE `user_progress` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'default.png',
  `role` enum('student','admin') DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','admin@bodymap3d.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Admin User','default.png','admin','2026-06-07 20:03:26',NULL),(2,'student1','student@bodymap3d.com','$2y$10$TKh8H1.PVzMurZ3MrfSTde5Y5S3yMiBjJ0kU3rqOALxJ0a1lmN6gG','Demo Student','default.png','student','2026-06-07 20:03:26',NULL),(3,'tesfa','tesfa@gmail.com','$2y$10$4MB8jZbrxCwi3pu9QySQBu0HvWXvKC8NM.dJO6HDMJDx8yxcxtAgC','tesfahun bayih','default.png','student','2026-06-07 20:07:25',NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'bodymap3d_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-07-25  2:07:23
