-- =====================================================================
--  EventHub database  —  eventhub.sql
--  Final owner: Dana (دانه)  — she adds the 15+ real records.
--
--  The table and column names below are the ones the team agreed on.
--  DO NOT rename them: every page depends on these names.
--
--  The 4 rows at the bottom are TEMPORARY test rows so everyone can
--  start working now. Dana will replace them with the final 15+ records.
--
--  Import: phpMyAdmin → Import → choose this file → Go
-- =====================================================================

CREATE DATABASE IF NOT EXISTS eventhub
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE eventhub;

DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;

CREATE TABLE events (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  title       VARCHAR(150) NOT NULL,
  description TEXT         NOT NULL,
  category    VARCHAR(50),              -- Tech / Business / Design / Health
  event_date  DATE,
  start_time  TIME,
  location    VARCHAR(150),
  image       VARCHAR(255),             -- e.g. images/events/ai-summit.jpg
  seats       INT
);

CREATE TABLE registrations (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  event_id    INT,
  full_name   VARCHAR(100) NOT NULL,
  email       VARCHAR(120) NOT NULL,
  phone       VARCHAR(20),
  ticket_type VARCHAR(30),              -- Student / General / VIP
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

<<<<<<< HEAD
-- Final 15 events populated (4 main events + 11 additional events) after testing CRUD and updating database
IINSERT INTO events (title, description, category, event_date, start_time, location, image, seats) VALUES
('AI & Future Tech Summit', 'Talks, workshops and networking about artificial intelligence and emerging technologies.', 'Tech', '2026-12-12', '10:00:00', 'Main Hall', 'images/events/ai-summit.jpg', 120),
('Startup Pitch Day', 'Student teams pitch their startup ideas to a panel of judges and mentors.', 'Business', '2026-12-18', '10:00:00', 'Hall B', 'images/events/startup-pitch.jpg', 80),
('UX Design Workshop', 'Hands-on workshop about user research and wireframes.', 'Design', '2026-12-22', '11:00:00', 'Lab 3', 'images/events/ux-workshop.jpg', 30),
('Healthy Campus Day', 'Health checks, sports activities and nutrition tips.', 'Health', '2027-01-05', '08:30:00', 'Courtyard', 'images/events/healthy-campus.jpg', 200),
('Cybersecurity Basics', 'Introduction to network security, common threats, and safe online practices.', 'Tech', '2026-12-15', '09:30:00', 'Lab 1', 'images/events/placeholder.svg', 45),
('Cloud Computing Seminar', 'Overview of cloud platforms, deployment models, and modern web hosting.', 'Tech', '2026-12-20', '13:00:00', 'Main Hall', 'images/events/placeholder.svg', 100),
('Web Development Bootcamp', 'Practical session covering HTML, CSS, PHP, and MySQL database integration.', 'Tech', '2026-12-27', '10:00:00', 'Lab 2', 'images/events/placeholder.svg', 40),
('Mobile App Prototyping', 'Learn how to plan and prototype mobile interfaces for iOS and Android.', 'Design', '2027-01-03', '11:30:00', 'Design Studio', 'images/events/placeholder.svg', 35),
('Digital Marketing Strategy', 'Building effective social media campaigns and analyzing audience reach.', 'Business', '2027-01-08', '14:00:00', 'Hall A', 'images/events/placeholder.svg', 90),
('Entrepreneurship Forum', 'Panel discussion with local founders on launching and scaling small businesses.', 'Business', '2027-01-12', '10:30:00', 'Auditorium', 'images/events/placeholder.svg', 150),
('Financial Literacy for Students', 'Managing personal budgets, savings, and smart financial planning.', 'Business', '2027-01-16', '12:00:00', 'Hall C', 'images/events/placeholder.svg', 75),
('Graphic Design Essentials', 'Core principles of typography, color theory, and visual branding.', 'Design', '2027-01-20', '09:00:00', 'Lab 3', 'images/events/placeholder.svg', 30),
('Mental Wellness Workshop', 'Techniques for managing exam stress, time balance, and healthy study habits.', 'Health', '2027-01-24', '11:00:00', 'Conference Room', 'images/events/placeholder.svg', 60),
('First Aid & Safety Training', 'Basic emergency response skills and campus safety awareness session.', 'Health', '2027-01-28', '09:30:00', 'Medical Center Hall', 'images/events/placeholder.svg', 50),
('Data Analytics with Python', 'Hands-on introduction to data cleaning, visualization, and basic insights.', 'Tech', '2027-02-02', '13:30:00', 'Lab 1', 'images/events/placeholder.svg', 45);
=======
-- ---------------------------------------------------------------------
-- TEMPORARY test rows (Dana: replace with the final 15+ records)
-- ---------------------------------------------------------------------
INSERT INTO events (title, description, category, event_date, start_time, location, image, seats) VALUES
('AI & Future Tech Summit', 'Talks, workshops and networking about artificial intelligence.', 'Tech', '2026-12-12', '09:00:00', 'Main Hall', 'images/events/placeholder.svg', 120),
('Startup Pitch Day', 'Student teams pitch their startup ideas to a panel of judges.', 'Business', '2026-12-18', '10:00:00', 'Hall B', 'images/events/placeholder.svg', 80),
('UX Design Workshop', 'Hands-on workshop about user research and wireframes.', 'Design', '2026-12-22', '11:00:00', 'Lab 3', 'images/events/placeholder.svg', 30),
('Healthy Campus Day', 'Health checks, sports activities and nutrition tips.', 'Health', '2027-01-05', '08:30:00', 'Courtyard', 'images/events/placeholder.svg', 200);
>>>>>>> 5406151c1f4bcbe1094dcb7dadf795b3f588d9fc
