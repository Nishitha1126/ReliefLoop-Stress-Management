CREATE DATABASE IF NOT EXISTS stress_management
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE stress_management;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS stress_results (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  score TINYINT UNSIGNED NOT NULL,
  stress_level ENUM('Low', 'Moderate', 'High') NOT NULL,
  test_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_stress_user_date (user_id, test_date),
  CONSTRAINT fk_stress_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS mood_tracker (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  mood VARCHAR(20) NOT NULL,
  notes VARCHAR(1000) NULL,
  entry_date DATE NOT NULL,
  PRIMARY KEY (id),
  KEY idx_mood_user_date (user_id, entry_date),
  CONSTRAINT fk_mood_user FOREIGN KEY (user_id)
    REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
