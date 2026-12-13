-- Online Faculty Staff Directory for Multi-University (Group D4, CSC3201)
-- MySQL 8 / MariaDB 10.4+  |  Run this file first, then seed.sql
CREATE DATABASE IF NOT EXISTS faculty_directory CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE faculty_directory;

DROP TABLE IF EXISTS faculty_interest;
DROP TABLE IF EXISTS faculty_expertise;
DROP TABLE IF EXISTS faculty_course;
DROP TABLE IF EXISTS faculty_members;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS departments;
DROP TABLE IF EXISTS professional_interests;
DROP TABLE IF EXISTS expertise_areas;
DROP TABLE IF EXISTS universities;
DROP TABLE IF EXISTS admins;

CREATE TABLE universities (
  university_id INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(150) NOT NULL,
  city          VARCHAR(100),
  website       VARCHAR(255)
) ENGINE=InnoDB;

CREATE TABLE departments (
  department_id INT AUTO_INCREMENT PRIMARY KEY,
  university_id INT NOT NULL,
  name          VARCHAR(150) NOT NULL,
  CONSTRAINT fk_dep_uni FOREIGN KEY (university_id) REFERENCES universities(university_id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE faculty_members (
  faculty_id     INT AUTO_INCREMENT PRIMARY KEY,
  department_id  INT NOT NULL,
  first_name     VARCHAR(100) NOT NULL,
  last_name      VARCHAR(100) NOT NULL,
  academic_title VARCHAR(100),
  email          VARCHAR(255) NOT NULL UNIQUE,
  phone          VARCHAR(30),
  office         VARCHAR(100),
  biography      TEXT,
  CONSTRAINT fk_fac_dep FOREIGN KEY (department_id) REFERENCES departments(department_id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE courses (
  course_id     INT AUTO_INCREMENT PRIMARY KEY,
  department_id INT NOT NULL,
  course_code   VARCHAR(30)  NOT NULL,
  course_name   VARCHAR(150) NOT NULL,
  CONSTRAINT fk_crs_dep FOREIGN KEY (department_id) REFERENCES departments(department_id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE admins (
  admin_id      INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  email         VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE expertise_areas (
  expertise_id INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE professional_interests (
  interest_id INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Link tables: deleting a faculty member removes its links (CASCADE);
-- a course / expertise / interest that is still linked cannot be deleted (RESTRICT).
CREATE TABLE faculty_course (
  faculty_id INT NOT NULL,
  course_id  INT NOT NULL,
  PRIMARY KEY (faculty_id, course_id),
  CONSTRAINT fk_fc_fac FOREIGN KEY (faculty_id) REFERENCES faculty_members(faculty_id) ON DELETE CASCADE,
  CONSTRAINT fk_fc_crs FOREIGN KEY (course_id)  REFERENCES courses(course_id)          ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE faculty_expertise (
  faculty_id   INT NOT NULL,
  expertise_id INT NOT NULL,
  PRIMARY KEY (faculty_id, expertise_id),
  CONSTRAINT fk_fe_fac FOREIGN KEY (faculty_id)   REFERENCES faculty_members(faculty_id) ON DELETE CASCADE,
  CONSTRAINT fk_fe_exp FOREIGN KEY (expertise_id) REFERENCES expertise_areas(expertise_id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE faculty_interest (
  faculty_id  INT NOT NULL,
  interest_id INT NOT NULL,
  PRIMARY KEY (faculty_id, interest_id),
  CONSTRAINT fk_fi_fac FOREIGN KEY (faculty_id)  REFERENCES faculty_members(faculty_id) ON DELETE CASCADE,
  CONSTRAINT fk_fi_int FOREIGN KEY (interest_id) REFERENCES professional_interests(interest_id) ON DELETE RESTRICT
) ENGINE=InnoDB;
