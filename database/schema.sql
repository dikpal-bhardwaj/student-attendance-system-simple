-- Student Attendance System — MySQL Schema & Initial Seed Data
-- Department of Computer Science, Gauhati University
-- Import this script via XAMPP phpMyAdmin or MySQL CLI.

CREATE DATABASE IF NOT EXISTS `student_attendance_system`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `student_attendance_system`;

DROP TABLE IF EXISTS `Attendance`;
DROP TABLE IF EXISTS `Student`;
DROP TABLE IF EXISTS `Teacher`;
DROP TABLE IF EXISTS `Admin`;

-- 1. Admin Table
CREATE TABLE `Admin` (
  `Admin_ID` VARCHAR(30) NOT NULL,
  `Name` VARCHAR(100) NOT NULL,
  `Username` VARCHAR(60) NOT NULL,
  `Password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`Admin_ID`),
  UNIQUE KEY `uq_admin_username` (`Username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Teacher Table
CREATE TABLE `Teacher` (
  `Teacher_ID` VARCHAR(30) NOT NULL,
  `Name` VARCHAR(100) NOT NULL,
  `Username` VARCHAR(60) NOT NULL,
  `Password` VARCHAR(255) NOT NULL,
  `Admin_ID` VARCHAR(30) NULL,
  PRIMARY KEY (`Teacher_ID`),
  UNIQUE KEY `uq_teacher_username` (`Username`),
  CONSTRAINT `fk_teacher_admin`
    FOREIGN KEY (`Admin_ID`) REFERENCES `Admin` (`Admin_ID`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Student Table
CREATE TABLE `Student` (
  `Student_ID` VARCHAR(30) NOT NULL,
  `Roll_No` VARCHAR(20) NOT NULL,
  `Name` VARCHAR(100) NOT NULL,
  `Class` VARCHAR(60) NOT NULL,
  `Username` VARCHAR(60) NOT NULL,
  `Password` VARCHAR(255) NOT NULL,
  `Admin_ID` VARCHAR(30) NULL,
  PRIMARY KEY (`Student_ID`),
  UNIQUE KEY `uq_student_username` (`Username`),
  UNIQUE KEY `uq_student_roll_class` (`Roll_No`, `Class`),
  KEY `idx_student_class` (`Class`),
  CONSTRAINT `fk_student_admin`
    FOREIGN KEY (`Admin_ID`) REFERENCES `Admin` (`Admin_ID`)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Attendance Table
CREATE TABLE `Attendance` (
  `Attendance_ID` INT NOT NULL AUTO_INCREMENT,
  `Student_ID` VARCHAR(30) NOT NULL,
  `Teacher_ID` VARCHAR(30) NOT NULL,
  `Date` DATE NOT NULL,
  `Status` ENUM('Present', 'Absent') NOT NULL,
  PRIMARY KEY (`Attendance_ID`),
  UNIQUE KEY `uq_attendance_student_date` (`Student_ID`, `Date`),
  KEY `idx_attendance_date` (`Date`),
  KEY `idx_attendance_teacher` (`Teacher_ID`),
  CONSTRAINT `fk_attendance_student`
    FOREIGN KEY (`Student_ID`) REFERENCES `Student` (`Student_ID`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `fk_attendance_teacher`
    FOREIGN KEY (`Teacher_ID`) REFERENCES `Teacher` (`Teacher_ID`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- INITIAL SEED RECORDS
-- Demo passwords (bcrypt via password_hash):
--   Admin   : Admin@123
--   Teacher : Teacher@123
--   Student : Student@123
-- ============================================================================

INSERT INTO `Admin` (`Admin_ID`, `Name`, `Username`, `Password`) VALUES
  ('ADM-01', 'Anupam Kakati', 'admin', '$2y$12$qmFRcw4BO/yPWwvk6W207ulJqzT138CkY5uiQ3U8PDb8Urd99x7UO');

INSERT INTO `Teacher` (`Teacher_ID`, `Name`, `Username`, `Password`, `Admin_ID`) VALUES
  ('TCH-CS-01', 'Dr. Anjana Kakoti Mahanta', 'anjana.mahanta', '$2y$12$h2yYDr4BA8K479DoL79UyeRuAAkJzqwC01H2mQ8Iz9H5NYx1m0H22', 'ADM-01'),
  ('TCH-CS-02', 'Dr. Sanjib Kumar Kalita', 'sanjib.kalita', '$2y$12$h2yYDr4BA8K479DoL79UyeRuAAkJzqwC01H2mQ8Iz9H5NYx1m0H22', 'ADM-01'),
  ('TCH-CS-03', 'Dr. Pranjal Kumar Bora', 'pranjal.bora', '$2y$12$h2yYDr4BA8K479DoL79UyeRuAAkJzqwC01H2mQ8Iz9H5NYx1m0H22', 'ADM-01');

INSERT INTO `Student` (`Student_ID`, `Roll_No`, `Name`, `Class`, `Username`, `Password`, `Admin_ID`) VALUES
  ('PS-251-811-0011', 'CS-01', 'Abhinav Hazarika', 'M.Sc. CS - Sem 1', 'abhinav.hazarika', '$2y$12$L6IqegIckxJf4IwBYXtThO2WxG6K4.aiD8YskAn70GIpR.H3k3HUO', 'ADM-01'),
  ('PS-251-811-0012', 'CS-02', 'Bhargavi Baruah', 'M.Sc. CS - Sem 1', 'bhargavi.baruah', '$2y$12$L6IqegIckxJf4IwBYXtThO2WxG6K4.aiD8YskAn70GIpR.H3k3HUO', 'ADM-01'),
  ('PS-251-811-0013', 'CS-03', 'Chiranjib Das', 'M.Sc. CS - Sem 1', 'chiranjib.das', '$2y$12$L6IqegIckxJf4IwBYXtThO2WxG6K4.aiD8YskAn70GIpR.H3k3HUO', 'ADM-01'),
  ('PS-251-811-0014', 'CS-04', 'Debashree Kalita', 'M.Sc. CS - Sem 1', 'debashree.kalita', '$2y$12$L6IqegIckxJf4IwBYXtThO2WxG6K4.aiD8YskAn70GIpR.H3k3HUO', 'ADM-01'),
  ('PS-251-811-0015', 'CS-05', 'Eshanee Goswami', 'M.Sc. CS - Sem 1', 'eshanee.goswami', '$2y$12$L6IqegIckxJf4IwBYXtThO2WxG6K4.aiD8YskAn70GIpR.H3k3HUO', 'ADM-01'),
  ('PS-251-811-0016', 'CS-06', 'Farhan Ahmed', 'M.Sc. CS - Sem 3', 'farhan.ahmed', '$2y$12$L6IqegIckxJf4IwBYXtThO2WxG6K4.aiD8YskAn70GIpR.H3k3HUO', 'ADM-01'),
  ('PS-251-811-0017', 'CS-07', 'Gitashree Sarma', 'M.Sc. CS - Sem 3', 'gitashree.sarma', '$2y$12$L6IqegIckxJf4IwBYXtThO2WxG6K4.aiD8YskAn70GIpR.H3k3HUO', 'ADM-01'),
  ('PS-251-811-0018', 'CS-08', 'Hrishikesh Borah', 'M.Sc. CS - Sem 3', 'hrishikesh.borah', '$2y$12$L6IqegIckxJf4IwBYXtThO2WxG6K4.aiD8YskAn70GIpR.H3k3HUO', 'ADM-01'),
  ('PS-251-811-0019', 'CS-09', 'Jyotirmoy Nath', 'M.Sc. CS - Sem 3', 'jyotirmoy.nath', '$2y$12$L6IqegIckxJf4IwBYXtThO2WxG6K4.aiD8YskAn70GIpR.H3k3HUO', 'ADM-01'),
  ('PS-251-811-0020', 'CS-10', 'Kangkanjyoti Deka', 'M.Sc. CS - Sem 3', 'kangkanjyoti.deka', '$2y$12$L6IqegIckxJf4IwBYXtThO2WxG6K4.aiD8YskAn70GIpR.H3k3HUO', 'ADM-01');

INSERT INTO `Attendance` (`Student_ID`, `Teacher_ID`, `Date`, `Status`) VALUES
  ('PS-251-811-0011', 'TCH-CS-01', '2026-12-14', 'Present'),
  ('PS-251-811-0012', 'TCH-CS-01', '2026-12-14', 'Present'),
  ('PS-251-811-0013', 'TCH-CS-01', '2026-12-14', 'Absent'),
  ('PS-251-811-0014', 'TCH-CS-01', '2026-12-14', 'Present'),
  ('PS-251-811-0015', 'TCH-CS-01', '2026-12-14', 'Present'),
  ('PS-251-811-0016', 'TCH-CS-03', '2026-12-14', 'Present'),
  ('PS-251-811-0017', 'TCH-CS-03', '2026-12-14', 'Present'),
  ('PS-251-811-0018', 'TCH-CS-03', '2026-12-14', 'Absent'),
  ('PS-251-811-0019', 'TCH-CS-03', '2026-12-14', 'Present'),
  ('PS-251-811-0020', 'TCH-CS-03', '2026-12-14', 'Present'),
  ('PS-251-811-0011', 'TCH-CS-02', '2026-12-15', 'Present'),
  ('PS-251-811-0012', 'TCH-CS-02', '2026-12-15', 'Present'),
  ('PS-251-811-0013', 'TCH-CS-02', '2026-12-15', 'Present'),
  ('PS-251-811-0014', 'TCH-CS-02', '2026-12-15', 'Absent'),
  ('PS-251-811-0015', 'TCH-CS-02', '2026-12-15', 'Present'),
  ('PS-251-811-0016', 'TCH-CS-02', '2026-12-15', 'Present'),
  ('PS-251-811-0017', 'TCH-CS-02', '2026-12-15', 'Present'),
  ('PS-251-811-0018', 'TCH-CS-02', '2026-12-15', 'Absent'),
  ('PS-251-811-0019', 'TCH-CS-02', '2026-12-15', 'Present'),
  ('PS-251-811-0020', 'TCH-CS-02', '2026-12-15', 'Absent');
