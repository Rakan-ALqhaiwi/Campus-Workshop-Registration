-- Synthetic demo fixtures. Passwords are NULL until locally configured.
CREATE DATABASE IF NOT EXISTS campus_workshop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE campus_workshop_db;

CREATE TABLE categories (
 category_id INT AUTO_INCREMENT PRIMARY KEY,
 category_name VARCHAR(80) NOT NULL UNIQUE,
 description VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE instructors (
 instructor_id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(100) NOT NULL,
 email VARCHAR(120) NOT NULL UNIQUE,
 account_role ENUM('organizer','admin') NOT NULL DEFAULT 'organizer',
 specialty VARCHAR(100) NOT NULL,
 password VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE students (
 student_id INT AUTO_INCREMENT PRIMARY KEY,
 university_id VARCHAR(20) NOT NULL UNIQUE,
 full_name VARCHAR(100) NOT NULL,
 university_email VARCHAR(120) NOT NULL UNIQUE,
 major VARCHAR(80) NOT NULL,
 password VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE workshops (
 workshop_id INT AUTO_INCREMENT PRIMARY KEY,
 category_id INT NOT NULL,
 instructor_id INT NOT NULL,
 title VARCHAR(120) NOT NULL,
 description VARCHAR(255) NOT NULL,
 workshop_date DATE NOT NULL,
 start_time TIME NOT NULL DEFAULT '09:00:00',
 end_time TIME NOT NULL DEFAULT '10:00:00',
 location VARCHAR(100) NOT NULL,
 capacity INT NOT NULL,
 image VARCHAR(255) NULL,
 owner_id INT NOT NULL,
 FOREIGN KEY (owner_id) REFERENCES instructors(instructor_id),
 CONSTRAINT chk_workshop_capacity CHECK (capacity > 0),
 CONSTRAINT chk_workshop_time_range CHECK (end_time > start_time),
 CONSTRAINT fk_workshop_category FOREIGN KEY (category_id)
  REFERENCES categories(category_id) ON UPDATE CASCADE ON DELETE RESTRICT,
 CONSTRAINT fk_workshop_instructor FOREIGN KEY (instructor_id)
  REFERENCES instructors(instructor_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE registrations (
 registration_id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT NOT NULL,
 workshop_id INT NOT NULL,
 registration_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 status ENUM('Registered', 'Cancelled') NOT NULL DEFAULT 'Registered',
 CONSTRAINT uq_student_workshop UNIQUE(student_id,workshop_id),
 CONSTRAINT fk_registration_student FOREIGN KEY(student_id)
  REFERENCES students(student_id) ON UPDATE CASCADE ON DELETE CASCADE,
 CONSTRAINT fk_registration_workshop FOREIGN KEY(workshop_id)
  REFERENCES workshops(workshop_id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (category_name,description) VALUES
('Programming','Workshops on programming languages and logic'),
('Web Development','Workshops on building websites'),
('Artificial Intelligence','Workshops on AI concepts and applications'),
('Databases','Workshops on SQL, relational design, and MySQL'),
('Cybersecurity','Workshops on security fundamentals and safe coding');

INSERT INTO instructors (full_name,email,specialty,password) VALUES
('Demo Instructor 01','instructor1@example.com','Java Programming',NULL),
('Demo Instructor 02','instructor2@example.com','Web Development',NULL),
('Demo Instructor 03','instructor3@example.com','Artificial Intelligence',NULL),
('Demo Instructor 04','instructor4@example.com','Database Systems',NULL),
('Demo Instructor 05','instructor5@example.com','Cybersecurity',NULL);

UPDATE instructors SET account_role='admin' WHERE email='instructor1@example.com';

INSERT INTO students (university_id,full_name,university_email,major,password) VALUES
('DEMO001','Demo Student 01','student01@example.com','Software Engineering',NULL),
('DEMO002','Demo Student 02','student02@example.com','Computer Science',NULL),
('DEMO003','Demo Student 03','student03@example.com','Software Engineering',NULL),
('DEMO004','Demo Student 04','student04@example.com','Cybersecurity',NULL),
('DEMO005','Demo Student 05','student05@example.com','Computer Science',NULL),
('DEMO006','Demo Student 06','student06@example.com','Data Science',NULL),
('DEMO007','Demo Student 07','student07@example.com','Artificial Intelligence',NULL),
('DEMO008','Demo Student 08','student08@example.com','Software Engineering',NULL),
('DEMO009','Demo Student 09','student09@example.com','Cybersecurity',NULL),
('DEMO010','Demo Student 10','student10@example.com','Computer Science',NULL),
('DEMO011','Demo Student 11','student11@example.com','Data Science',NULL),
('DEMO012','Demo Student 12','student12@example.com','Software Engineering',NULL);

INSERT INTO workshops (owner_id,category_id,instructor_id,title,description,workshop_date,location,capacity,image) VALUES
(1,1,1,'Java Basics','Introduction to Java programming','2026-12-10','Lab 1',30,'uploads/java-basics.svg'),
(2,2,2,'HTML and CSS','Building web pages with HTML and CSS','2026-12-15','Lab 2',25,'uploads/html-css.svg'),
(3,3,3,'Introduction to AI','Artificial intelligence fundamentals','2026-12-28','Lab 3',40,'uploads/intro-ai.svg'),
(1,1,1,'Problem Solving','Programming problem-solving practice','2026-12-30','Lab 1',35,'uploads/problem-solving.svg'),
(2,2,2,'JavaScript Basics','Interactive web pages with JavaScript','2027-01-03','Lab 2',25,'uploads/js-basics.svg'),
(4,4,4,'MySQL Fundamentals','Relational tables, keys, and SQL queries','2027-01-06','Lab 4',20,'uploads/mysql-fundamentals.svg'),
(5,5,5,'Web Security Basics','Protecting web applications from common attacks','2027-01-09','Hall B',30,'uploads/web-security.svg'),
(4,4,4,'Database Tuning Clinic','Hands-on small-group session on indexing and queries','2027-01-12','Lab 4',4,'uploads/db-tuning.svg'),
(3,3,3,'Prompt Engineering Lab','Designing effective prompts for modern AI tools','2027-01-15','Lab 3',25,'uploads/prompt-engineering.svg'),
(5,5,5,'Network Defense Intro','Firewalls, monitoring, and campus network safety','2027-01-19','Hall A',30,'uploads/network-defense.svg');

INSERT INTO workshops (owner_id,category_id,instructor_id,title,description,workshop_date,start_time,end_time,location,capacity,image) VALUES
(1,1,1,'Schedule Test: Base Session','Reference session for testing student schedule conflicts','2027-01-20','09:00:00','10:00:00','Lab 1',20,'uploads/java-basics.svg'),
(1,1,1,'Schedule Test: Overlap','This session overlaps the base session from 09:30 to 10:30','2027-01-20','09:30:00','10:30:00','Lab 1',20,'uploads/problem-solving.svg'),
(1,1,1,'Schedule Test: Back-to-back','This session starts as the base session ends','2027-01-20','10:00:00','11:00:00','Lab 1',20,'uploads/js-basics.svg');

INSERT INTO registrations (student_id,workshop_id,status) VALUES
(1,1,'Registered'),(2,1,'Registered'),(6,1,'Registered'),
(3,2,'Registered'),(8,2,'Registered'),
(1,3,'Registered'),(4,3,'Registered'),(7,3,'Registered'),(10,3,'Registered'),
(5,4,'Registered'),(11,4,'Registered'),(12,4,'Cancelled'),
(2,5,'Cancelled'),(6,5,'Registered'),(8,5,'Registered'),(12,5,'Registered'),
(1,6,'Registered'),(3,6,'Registered'),(11,6,'Registered'),
(4,7,'Registered'),(9,7,'Registered'),
(2,8,'Registered'),(3,8,'Registered'),(6,8,'Registered'),(10,8,'Registered'),
(7,9,'Registered'),(9,9,'Cancelled'),
(5,10,'Registered'),(9,10,'Registered');

INSERT INTO registrations (student_id,workshop_id,status) VALUES
(1,11,'Registered');
