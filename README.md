# AI Portfolio Hub — Yokeshwaran P

A full-stack personal developer portfolio web application built with **PHP**, **MySQL**, **Bootstrap 5**, and **Vanilla CSS**.

Developed as part of the **Anti Gravity Internship – Task 2**.

---

## 🚀 Features

- 🏠 **Portfolio Homepage** — Hero, About Me, Skills, Projects, Certificates, Resume Download, Contact Form
- 🔐 **User Authentication** — Register, Login, Logout with PHP Sessions & password hashing (`password_hash`)
- 📁 **Project CRUD** — Create, Read, Update, Delete AI/Development projects stored in MySQL
- 🛡️ **Role-Based Access** — Admin sees and manages all projects; users manage only their own
- 🎨 **Professional Dark Theme** — GitHub-inspired dark palette, blue accent, clean typography (Inter)
- 📱 **Fully Responsive** — Mobile-first layout with Bootstrap 5

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.x |
| Database | MySQL (via PDO) |
| Frontend | HTML5, CSS3, Bootstrap 5, JavaScript |
| Local Server | XAMPP / PHP Built-in Server |
| Version Control | Git & GitHub |

---

## 📂 Project Structure

```
Anti-Gravity-AI-Portfolio-Hub/
├── assets/
│   └── css/style.css          # Custom premium dark theme
├── auth/
│   ├── login.php              # User login
│   ├── register.php           # User registration
│   └── logout.php             # Session destroy & redirect
├── config/
│   └── config.php             # DB constants, session, helpers
├── database/
│   ├── connection.php         # PDO connection singleton
│   ├── schema.sql             # Database & table definitions
│   └── seed.php               # Sample data seeder
├── projects/
│   ├── index.php              # Dashboard (list projects)
│   ├── create.php             # Add new project
│   ├── edit.php               # Edit existing project
│   ├── view.php               # View project details
│   └── delete.php             # Delete project
└── index.php                  # Main portfolio homepage
```

---

## ⚙️ Setup Instructions

### 1. Prerequisites
- XAMPP (or any PHP + MySQL environment)
- PHP 8.0+
- MySQL 5.7+

### 2. Clone the Repository
```bash
git clone https://github.com/1234yokeshwaran-bit/ai-project-showcase-platform.git
cd ai-project-showcase-platform/Anti-Gravity-AI-Portfolio-Hub
```

### 3. Import the Database
Run the schema SQL to create the database and tables:
```bash
# Using MySQL CLI (XAMPP)
C:\xampp\mysql\bin\mysql.exe -u root < database/schema.sql
```
Or import `database/schema.sql` via **phpMyAdmin**.

### 4. Seed Sample Data
```bash
C:\xampp\php\php.exe database\seed.php
```
This creates:
- **Admin**: `username=yokesh` | `password=admin123`
- 4 sample AI projects

### 5. Run the Application

**Option A — PHP Built-in Server:**
```bash
C:\xampp\php\php.exe -S localhost:8000
```
Visit: `http://localhost:8000/`

**Option B — XAMPP Apache:**
Copy the folder to `C:\xampp\htdocs\` and visit:
`http://localhost/Anti-Gravity-AI-Portfolio-Hub/`

---

## 👤 Default Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | `yokesh` | `admin123` |

---

## 📋 Projects Included

1. **Smart Home Automation System** — IoT + Python + Raspberry Pi
2. **FAQ Chatbot** — NLP + TF-IDF + Flask
3. **AI Portfolio Hub** — PHP + MySQL + Bootstrap (this project)
4. **Real-Time Object Detection** — YOLOv8 + OpenCV + PyTorch

---

## 🎓 Developer

**Yokeshwaran P**
B.Tech Artificial Intelligence & Data Science (2024–2028)
Erode, Tamil Nadu, India

[![GitHub](https://img.shields.io/badge/GitHub-1234yokeshwaran--bit-181717?logo=github)](https://github.com/1234yokeshwaran-bit)

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).
