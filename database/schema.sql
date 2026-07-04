-- database/schema.sql
-- Even Tracker - Event Management System
-- Simple schema: users (auth) + events (CRUD)

CREATE DATABASE IF NOT EXISTS even_tracker
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE even_tracker;

-- ---------------------------------------------------
-- Table: users
-- Used by: auth/register.php, auth/login.php
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Table: events
-- Used by: events/create.php, list.php, view.php, edit.php, delete.php, search.php
-- ---------------------------------------------------
CREATE TABLE IF NOT EXISTS events (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    title       VARCHAR(150) NOT NULL,
    event_date  DATE NOT NULL,
    location    VARCHAR(150) DEFAULT NULL,
    description TEXT DEFAULT NULL,
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_events_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,
    KEY idx_events_user_id (user_id),
    KEY idx_events_event_date (event_date)
) ENGINE=InnoDB;

-- ---------------------------------------------------
-- Optional: sample seed data for manual testing
-- Password for the seed user below is: password123
-- (hash generated with PHP's password_hash(), bcrypt)
-- ---------------------------------------------------
-- INSERT INTO users (name, email, password_hash) VALUES
--     ('Test User', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.YeIcM6WJyqPBSK6dqDkFqbrOWmU5w0T2S');
--
-- INSERT INTO events (user_id, title, event_date, location, description) VALUES
--     (1, 'Team Standup', '2026-07-10', 'Zoom', 'Daily SCRUM standup meeting'),
--     (1, 'Sprint Review', '2026-07-17', 'Conference Room A', 'Demo Sprint 1 deliverables');