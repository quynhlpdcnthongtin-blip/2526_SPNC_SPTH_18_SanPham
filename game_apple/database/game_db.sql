CREATE DATABASE apple_game;
USE apple_game;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  class VARCHAR(20),
  school VARCHAR(100),
  role ENUM('student','admin') DEFAULT 'student'
);

INSERT INTO users (username,password,role)
VALUES ('admin', MD5('admin123'),'admin');

CREATE TABLE questions (
  id INT AUTO_INCREMENT PRIMARY KEY,
  question TEXT NOT NULL,
  a TEXT NOT NULL,
  b TEXT NOT NULL,
  c TEXT NOT NULL,
  d TEXT NOT NULL,
  correct CHAR(1) NOT NULL
);

CREATE TABLE scores (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  score INT,
  play_time INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  FOREIGN KEY (username) REFERENCES users(username)
);