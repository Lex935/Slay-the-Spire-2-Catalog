CREATE DATABASE IF NOT EXISTS first_backend_project;
USE first_backend_project;

-- CARDS
CREATE TABLE cards (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  type VARCHAR(50),
  rarity VARCHAR(50),
  cost INT,
  character_name VARCHAR(50),
  description TEXT,
  image VARCHAR(255)
);

-- RELICS
CREATE TABLE relics (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  image VARCHAR(255),
  description TEXT,
  rarity VARCHAR(50),
  character_name VARCHAR(50),
  flavor TEXT
);

-- USERS
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- unlocked
CREATE TABLE user_unlocked (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    card_id INT DEFAULT NULL,
    relic_id INT DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (card_id) REFERENCES cards(id),
    FOREIGN KEY (relic_id) REFERENCES relics(id)
);

INSERT INTO users (username, email, password) VALUES
('charmamander', 'charmamander@hotmail.com', 'charmamander2008'),
('tristan', 'daanisgay@hotmail.com', '123');

ALTER TABLE cards ADD UNIQUE (name);
ALTER TABLE relics ADD UNIQUE (name);
