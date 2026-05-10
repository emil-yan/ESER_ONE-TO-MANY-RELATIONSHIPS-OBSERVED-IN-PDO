# 🐾 Pet Clinic Management System

A simple, responsive web application demonstrating a **One-to-Many (1:N)** database relationship using **PHP (PDO)** and **MySQL**. 

This project was built to illustrate how a single parent record can be associated with multiple child records. In this system, **One Registered Owner** can have **Many Pets** associated with their profile.

---

## ✨ Features
* **Owner Registration:** Register new pet owners into the system.
* **Pet Management (CRUD):** * Add multiple pets linked to a specific owner.
  * View a list of pets belonging to a selected owner.
  * Update existing pet details (Name, Species, Breed, Birth Date).
  * Delete a pet record from the database.
* **Modern UI:** Clean, responsive design built rapidly using Tailwind CSS via CDN.
* **Secure Database Operations:** Utilizes PHP Data Objects (PDO) with prepared statements to prevent SQL injection.

---

## 🛠️ Technology Stack
* **Frontend:** HTML5, Tailwind CSS
* **Backend:** PHP 8.x
* **Database:** MySQL
* **Environment:** XAMPP (Localhost)

---

## 🗂️ Folder Structure
```text
pet-clinic/
├── includes/
│   └── db_connect.php       # PDO Database connection and settings
├── index.php                # Owner registration and dashboard
├── manage_pets.php          # Add and view pets for a specific owner
├── edit_pet.php             # Update existing pet records
├── delete_pet.php           # Logic for deleting a pet (Redirects back)
└── README.md                # Project documentation
