CREATE DATABASE IF NOT EXISTS tasklist;

USE tasklist;

DROP TABLE IF EXISTS tasks;

CREATE TABLE tasks (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    status ENUM('pending', 'in_progress', 'done') NOT NULL,
    priority ENUM('low', 'moderate', 'high'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
);