👤 Author Details

Name: Aarnav Thapa

Project Title: Fitness Management System

Academic Year: 2026

Purpose: Academic Submission & Viva Examination

Server: Laragon (Localhost)

🎯 Project Objective

The objective of this project is to:

Manage gym members efficiently

Add, edit, search, and delete members

Manage workout plans for members

Automatically determine Active / Inactive membership status

Secure admin access using login & sessions

Display data dynamically from the database

🔁 High-Level System Flow (Viva Explanation)

Admin opens the website

Admin logs in using secure credentials

Dashboard loads after authentication

Members are fetched from the database

Membership status is calculated using expiry date

Admin can:

Add members

Edit members

Delete members

Search members

Add & manage workout plans

Changes are stored securely in the database

Admin logs out and session is destroyed

🚪 Where Website Flow Starts & Ends
🔹 Start:

Login page (login/login.php)

Admin authentication using sessions

Redirects to dashboard after login

🔹 End:

Admin logs out

Session is destroyed

Redirected back to login page

📁 Project Folder Structure
fitnessclub/
│
├── admin/
│   ├── login.php
│   ├── login_process.php
│   ├── logout.php
│
├── config/
│   └── db.php
│
├── public/
│   ├── index.php
│   ├── add_member.php
│   ├── edit_member.php
│   ├── delete_member.php
│   ├── search.php
│   ├── workouts.php
│   ├── add_workout.php
│   ├── edit_workout.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── assets/
│   ├── css/style.css
│   └── images/
│
├── database.sql
└── README.md

🔐 Admin Authentication

Admin login is session-based

Password is securely hashed using password_hash()

Password verification is done using password_verify()

Unauthorized users cannot access edit/delete features

⚙️ Installation & Setup (Laragon)
1️⃣ Move Project

Place the project folder inside:

C:\laragon\www\

2️⃣ Create Database

Open phpMyAdmin and run:

CREATE DATABASE fitnessclub;

3️⃣ Configure Database Connection
$host = "localhost";
$db   = "fitnessclub";
$user = "root";
$pass = "";

4️⃣ Import Tables

Import database.sql into phpMyAdmin.

✨ Features Implemented

Member management (CRUD)

Workout plan management

Search functionality

Date-based membership status (Active / Inactive)

Secure admin login & logout

Session management

Prepared statements (PDO)

Clean UI with CSS

MVC-style folder organization

⚠️ Known Limitations

No payment system

No member self-login

No attendance tracking

Designed for academic use only