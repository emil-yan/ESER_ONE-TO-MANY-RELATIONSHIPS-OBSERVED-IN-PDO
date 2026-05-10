-- 1. Create the Database
CREATE DATABASE pet_clinic_db;
USE pet_clinic_db;

-- 2. Create the Owners Table (The "One")
CREATE TABLE owners (
    owner_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone_number VARCHAR(20),
    email VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Create the Pets Table (The "Many")
CREATE TABLE pets (
    pet_id INT AUTO_INCREMENT PRIMARY KEY,
    owner_id INT NOT NULL, -- This links to owners.owner_id
    pet_name VARCHAR(50) NOT NULL,
    species VARCHAR(30), -- e.g., Dog, Cat, Bird
    breed VARCHAR(50),
    birth_date DATE,
    -- Foreign Key Constraint
    FOREIGN KEY (owner_id) REFERENCES owners(owner_id) 
    ON DELETE CASCADE ON UPDATE CASCADE
);