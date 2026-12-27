-- Database structure for the Student Registration Module.

-- Create the database only if it doesn't already exist.
-- utf8mb4 lets us store any character, including accented names.
CREATE DATABASE IF NOT EXISTS student_registration
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

-- Work inside this database from here on.
USE student_registration;

CREATE TABLE IF NOT EXISTS students (
    -- A unique number the database assigns to each row automatically.
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- UNIQUE stops two students having the same admission number.
    admission_number VARCHAR(30) NOT NULL UNIQUE,

    -- NOT NULL means a value must be supplied.
    first_name    VARCHAR(100) NOT NULL,
    last_name     VARCHAR(100) NOT NULL,
    date_of_birth DATE         NOT NULL,
    class_name    VARCHAR(50)  NOT NULL,

    -- Email is optional, so it may be empty (NULL).
    email VARCHAR(255) NULL,

    -- Filled in automatically to record when changes happen.
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);