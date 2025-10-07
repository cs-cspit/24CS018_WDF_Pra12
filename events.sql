CREATE DATABASE IF NOT EXISTS event_db;
USE event_db;

CREATE TABLE IF NOT EXISTS events (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  date DATE NOT NULL,
  description TEXT,
  status ENUM('open','closed') DEFAULT 'open'
);

INSERT INTO events (name, date, description, status) VALUES
('Hackathon', '2025-11-01', '24hr coding event', 'open'),
('Tech Talk', '2025-10-15', 'Guest lecture on AI', 'closed');
