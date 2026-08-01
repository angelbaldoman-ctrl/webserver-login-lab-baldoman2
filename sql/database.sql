-- ============================================================
-- Simple Login System - Database Script
-- Run this with: psql -U postgres -f database.sql
-- ============================================================

-- 1. Create the database (run this part while connected to the
--    default "postgres" database, then reconnect to lab_login).
-- ------------------------------------------------------------
-- NOTE: CREATE DATABASE cannot run inside a transaction block
-- alongside other statements, so it's kept separate below.

-- CREATE DATABASE lab_login;
-- \c lab_login

-- 2. Create the users table
-- ------------------------------------------------------------
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id       SERIAL PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL
);

-- 3. Insert sample users
-- ------------------------------------------------------------
-- Passwords below are bcrypt hashes (compatible with PHP's
-- password_hash() / password_verify()) of the plaintext values
-- shown in the comment next to each row. Use the plaintext value
-- to log in through the application.

INSERT INTO users (username, password, fullname) VALUES
    ('admin',     '$2b$10$9ssW5j8Ie2te/cPdLn2RUuIOQKyiJUYLF/u39mi0dKgztmrkqNrNi', 'System Administrator'), -- password: admin123
    ('studentA',  '$2b$10$laHT9THSPrgNDv42LAkqwexNnEcY4xsDT8tSZEY7xt7CapW3T/4je', 'Student Account A'),    -- password: password123
    ('studentB',  '$2b$10$OJVcg1lpfW.H20B53N.JzONfwNmlA/XNYSZOpLNwEAUFAM4B/Y232', 'Student Account B');    -- password: student123

-- 4. Verify
-- ------------------------------------------------------------
SELECT id, username, fullname FROM users;
