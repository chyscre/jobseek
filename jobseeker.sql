-- MySQL dump 10.13  Distrib 8.0.46, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: jobseeker
-- ------------------------------------------------------
-- Server version	8.4.3

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `listings`
--

DROP TABLE IF EXISTS `listings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `listings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` longtext,
  `salary` varchar(45) DEFAULT NULL,
  `tags` varchar(255) DEFAULT NULL,
  `company` varchar(45) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `state` varchar(45) DEFAULT NULL,
  `phone` varchar(45) DEFAULT NULL,
  `email` varchar(45) DEFAULT NULL,
  `requirements` longtext,
  `benefits` longtext,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_listings_users_idx` (`user_id`),
  CONSTRAINT `fk_listings_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `listings`
--

LOCK TABLES `listings` WRITE;
/*!40000 ALTER TABLE `listings` DISABLE KEYS */;
INSERT INTO `listings` VALUES (2,2,'Digital Marketing and Content Associate','We are looking for a creative storyteller to join our marketing team. You will be responsible for creating engaging TikTok/Reels content, writing copy for Facebook and Instagram ads, and monitoring community engagement for our lifestyle brand partners. You will also assist in photoshoots and influencer coordination across various Metro Manila locations.','22000 - 25000','Marketing, Content Creation, QC','North Star Media','Level 5, SM North EDSA Tower 1, North Avenue corner EDSA','Quezon City','Metro Manila','02-7755-1122','apply@northstar.ph','Fresh graduate of Communications, Multimedia Arts, or Marketing. Proficient in mobile video editing (CapCut/Premiere). Strong English and Tagalog writing skills. Must be comfortable staying updated on latest social media trends.','Government-mandated benefits (SSS, PhilHealth, Pag-IBIG), 15 days VL/SL, free monthly company lunch, and creative freedom in projects.','2026-05-09 07:53:54'),(3,3,'Supply Chain & Logistics Trainee','This role is perfect for fresh graduates looking to enter the fast-paced world of international logistics. You will assist in managing warehouse inventories, coordinating with customs brokers for shipping documents, and optimizing delivery routes within the Clark Freeport Zone. This is a fast-track management role with significant growth potential.','24000 - 26000','Logistics, IE, Clark, Business','Clark Logistics Corp','Phases 1 & 2, Bertaphil Industrial Compound, Jose Abad Santos Avenue, Clark Freeport Zone','Clark','Pampanga','045-599-3344','jobs@clarklogistics.ph','Graduate of Industrial Engineering, Business Administration, or Logistics Management. Advanced skills in MS Excel (Pivot tables, VLOOKUP). Strong organizational skills and the ability to work under pressure in a warehouse environment.','Free shuttle service from San Fernando and Angeles City, Rice and Meal subsidy, Life Insurance, and overtime pay.','2026-05-09 07:53:54'),(4,1,'Cyber Defense Operations Associate (Night Shift)','As a Junior Analyst in our Security Operations Center (SOC), you will monitor network traffic for suspicious activity, perform initial triage of security alerts, and assist in incident response for our North American clients. This is a technical role that requires constant learning and staying updated on the latest cyber threats.','30000 - 33000','Cybersecurity, IT, Ortigas','Global Secure BPO','18th Floor, Robinsons Cyberscape Alpha, Sapphire Road, Ortigas Center','Pasig','Metro Manila','02-8500-1122','talent@globalsecure.ph','Fresh Graduate of IT, Computer Engineering, or Electronics Engineering. Basic knowledge of Linux and Networking (TCP/IP). Willingness to work the 9:00 PM to 6:00 AM shift. CompTIA Security+ or CCNA is a major advantage.','20% Night Differential, Monthly Transportation Allowance, HMO with dental coverage, and sponsored training for security certifications.','2026-05-09 07:53:54'),(5,2,'Human Resources Assistant (Recruitment Focus)','Join our HR team in Makati and help us find the best talent. Your main tasks include screening resumes, scheduling interviews, conducting initial phone interviews, and managing the onboarding process for new employees. You will also assist in organizing company events and employee engagement activities.','21000 - 23000','HR, Recruitment, Makati','Ayala Retail Ventures','Suite 10-A, Tower One & Exchange Plaza, Ayala Triangle, Ayala Avenue','Makati','Metro Manila','02-8222-3344','hr@ayalaretail.ph','Bachelor’s Degree in Psychology, Human Resource Management, or any Behavioral Science. Excellent interpersonal and verbal communication skills. Highly organized and capable of handling confidential information.','Monthly Clothing Allowance, Birthday Leave, 14th-month pay, and an office located in the heart of the Makati Central Business District.','2026-05-09 07:53:54'),(6,3,'Junior Process Engineer','Located in our Calamba manufacturing facility, you will assist Senior Engineers in optimizing production lines, reducing material waste, and ensuring all safety protocols are followed. You will participate in Kaizen projects and learn how to operate high-tech industrial machinery used in semiconductor assembly.','26500 - 29000','Engineering, Manufacturing, Laguna','Laguna Tech Industries','Block 2, Lot 15, Carmelray Industrial Park II, Barangay Milagrosa','Calamba','Laguna','049-545-6677','recruitment@lagunatech.ph','Graduate of Mechanical, Chemical, or Electrical Engineering. No prior experience required as full training will be provided. High attention to detail and strong mathematical skills. Must be a team player.','Meal Allowance, Attendance Bonus, Annual Salary Appraisal, and comprehensive Health Insurance for the employee.','2026-05-09 07:53:54'),(8,1,'Junior Agribusiness Analyst','Join our agricultural development firm in the Rice Granary of the Philippines. You will assist in analyzing crop yield data, monitoring supply chain distributions across Central Luzon, and generating market pricing reports for local farming cooperatives.','18000 - 22000','Agribusiness, Data Analysis, Nueva Ecija','Granary Agricultural Solutions','2nd Floor, NE Pacific Corporate Building, Maharlika Highway','Cabanatuan','Nueva Ecija','044-463-1122','careers@granaryagri.ph','Graduate of Agribusiness, Agricultural Economics, or Business Administration. Strong proficiency in MS Excel for data tracking. Willingness to do occasional field visits to local farms and processing plants. Fluent in Tagalog.','Government-mandated benefits, travel allowances, free motorcycle parking, and annual performance incentives.','2026-05-18 08:07:09'),(9,2,'Associate Web Content Moderator','Work in the Summer Capital! We are looking for tech-savvy fresh graduates to review, filter, and moderate user-generated content for an international travel platform. You will ensure all uploaded media complies with global safety and community guidelines.','22000 - 25000','Content Moderation, Tech, Baguio','Highland Digital Operations','Building 3, SM City Baguio Cyberzone, Luneta Hill, Upper Session Road','Baguio','Benguet','074-422-8899','jobs@highlanddigital.ph','Bachelor\'s Degree in IT, Computer Science, English, or Communications. Excellent English reading and comprehension skills. High attention to detail and ability to handle repetitive tasks with accuracy. Comfortable working in shifting schedules.','HMO upon regularization, night shift differential, cozy office environment with heating, and free coffee/hot chocolate.','2026-05-18 08:07:09'),(10,3,'Civil Engineer Cadet (Subdivision Development)','Kickstart your engineering career with a premier real estate developer in Central Luzon. You will work on-site at our newest residential project in San Fernando, assisting the Project Manager in monitoring concrete pouring, tracking material deliveries, and updating daily construction logs.','20000 - 24000','Civil Engineering, Construction, Pampanga','Horizon Land Developers Inc.','G/F, Jose Abad Santos Avenue corner Lazatin Boulevard','San Fernando','Pampanga','045-961-3344','hr@horizonland.ph','BS Civil Engineering graduate. Passing the board exam is an advantage but fresh grads waiting for results are welcome to apply. Ability to interpret structural blueprints and CAD drawings. Strong leadership and communication skills for handling site laborers.','On-site housing/barracks option, safety gear allowance, project completion bonuses, and mentorship for board license retention.','2026-05-18 08:07:09'),(11,1,'Junior IT Helpdesk (Clark Global City)','Provide technical remote support for a multinational enterprise hub in Clark. Your duties include troubleshooting network connectivity issues for remote workers, resetting active directory passwords, setting up software access, and logging support tickets.','24000 - 27000','IT Support, Technical, Clark, Pampanga','Vanguard Global Tech Hub','Tower 2, West Aeropark, Clark Global City, Clark Freeport Zone','Mabalacat','Pampanga','045-499-7788','clarkcareers@vanguardtech.com','Graduate of BS Information Technology, Computer Science, or Computer Engineering. Familiarity with Windows OS troubleshooting, basic routing, and switching. Excellent English verbal and written communication skills.','Free 24/7 shuttle service across Pampanga, HMO on Day 1, rice and meal subsidies, and hybrid work capability after 6 months.','2026-05-18 08:07:09'),(12,2,'Hotel Operations Trainee','Start your hospitality career with one of Baguio\'s top luxury boutique hotels. You will rotate through Front Desk Management, Guest Relations, and Food & Beverage coordination to learn boutique hotel operations from the ground up.','18000 - 21000','Hospitality, Tourism, Hotel, Baguio','The Alpine Vista Boutique Hotel','Outlook Drive corner Romulo Drive (near Wright Park)','Baguio','Benguet','074-444-5566','stay@alpinevistabaguio.ph','Graduate of Hospitality Management, Tourism, or any related course. Warm, professional personality with outstanding customer service skills. Fluent in English and Tagalog (knowledge of Ilocano is a major plus). Willing to work on weekends and holidays.','Service charge share (added on top of basic salary), duty meals provided, uniform allowance, and staycation perks for family.','2026-05-18 08:07:09'),(13,3,'Management Trainee - Bank Operations','A structured fast-track program designed for business graduates in Nueva Ecija. You will undergo extensive classroom and practical training in branch banking, including cash management, account opening processes, loan processing compliance, and customer relationship building.','21000 - 23000','Banking, Finance, Trainee, Nueva Ecija','Central Luzon Rural Bank Corp','Del Pilar Street, Poblacion','Science City of Muñoz','Nueva Ecija','044-940-8877','recruitment@clrb.ph','BS Accountancy, Finance, Business Administration, or Economics graduate. High analytical capability and numerical accuracy. Clean background check record. Excellent interpersonal skills to handle local client accounts.','14th-month guaranteed pay, comprehensive medical and dental health card, clothing/uniform allowance, and low-interest employee loan perks.','2026-05-18 08:07:09'),(14,1,'Junior Software QA Specialist','Work with our dynamic global team inside Clark. You will be responsible for manual testing of our new mobile applications, executing test cases, documenting software defects, and verifying bug fixes alongside our developers.','23000 - 26000','QA, Software Testing, Tech, Clark','Pharos Software Solutions','Building 5, Berthaphil III Corporate Center, Jose Abad Santos Ave, Clark Freeport Zone','Clark','Pampanga','045-300-4411','qa-careers@pharos.ph','Degree in IT, Computer Science, or equivalent. Strong logical and analytical thinking skills. Good written documentation habits for logging clear bug reports. Team player with a passion for software quality.','HMO from Day 1, fixed weekends off, free continuous tech workshops, and conversion opportunities to automation engineering.','2026-05-18 08:07:09'),(15,4,'Technical Support Associate (Voice/Chat Hub)','Start your BPO career in the cool climate of Baguio City! You will handle inbound calls and real-time chat inquiries from international customers, helping them resolve account login issues, billing discrepancy queries, and step-by-step product installation setups.','21000 - 24000','BPO, Tech Support, Baguio, Voice','Summit Tech Solutions','4th Floor, Baguio AyalaLand TechnoHub, Ordonio Drive, Camp John Hay','Baguio','Benguet','074-424-3322','apply@summittech.ph','Any 4-year or 2-year college graduate.&#13;&#10;Outstanding English verbal and written communication skills.&#13;&#10;Tech-savvy with comfortable typing speed (at least 35 WPM).&#13;&#10;Amenable to shifting schedules.','15% Night Differential, comprehensive health card from Day 1, premium office facilities with a sleeping quarters and gym access, and free shuttle services.','2026-05-18 08:32:14');
/*!40000 ALTER TABLE `listings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `city` varchar(45) DEFAULT NULL,
  `state` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email_UNIQUE` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Jayce Suarez','jsuarez@email.com','123456','Pasig','Metro Manila','2026-05-09 07:50:30'),(2,'Cleo Mendoza','cleo.m@email.com','123456','Quezon City','Metro Manila','2026-05-09 07:50:30'),(3,'Justin Montemorte','justin@email.com','123456','Angeles','Pampanga','2026-05-09 07:50:30'),(4,'Chynna Mae Lacsa','chynnna28@gmail.com','$2y$10$ftGOBeE0ZHZMtMinjDGN9e/H1ne29vMcz1EEv8/BLYJgK0vfMHzaS','Sto. Domingo','Nueva Ecija','2026-05-18 04:19:22'),(5,'Pierre Tadeo','tadeo@gmail.com','$2y$10$pGgOWalqJVAaOs0XaQ81yefDazJweoX3pPZZzyGU4b/1ReKpIh25m','Sto. Domingo','Nueva Ecija','2026-05-18 07:14:38');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'jobseeker'
--

--
-- Dumping routines for database 'jobseeker'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-05-18 19:03:23
