CREATE DATABASE resume CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE resume;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  lastname VARCHAR(100),
  firstname VARCHAR(100),
  email VARCHAR(150),
  phone VARCHAR(50),
  picture VARCHAR(255)
);

CREATE TABLE experiences (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(150),
  description TEXT,
  startdate DATE,
  enddate DATE,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE educations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(150),
  description TEXT,
  startdate DATE,
  enddate DATE,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(100),
  level VARCHAR(50),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE interests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  icon VARCHAR(50),=
  FOREIGN KEY (user_id) REFERENCES users(id)
);