# Campus Reporting System — Project Documentation & Viva Guide

**Subject:** Internet and Web Technology (IWT) Mini Project (B.Tech CSE)

---

## 1. Project Introduction

The **Campus Reporting System** is a web-based college grievance and maintenance portal built using HTML5, CSS3, JavaScript, PHP, and MySQL. It provides an organized digital channel for college students to report infrastructure and facility-related issues—such as damaged classroom furniture, electrical faults, drinking water shortages, washroom cleanliness, laboratory equipment problems, and Wi-Fi outages—and allows college administrators to review, manage, and resolve them systematically.

---

## 2. Abstract

In most colleges, campus maintenance complaints are reported verbally to faculty or written in physical registers. This manual approach lacks transparency, makes tracking difficult, and often leads to delays or forgotten requests. The **Campus Reporting System** solves this problem by providing separate role-based portals for students and administrators. Students register with their enrollment details, submit categorized complaints with location information and optional photo evidence, and receive a unique Complaint ID to monitor live status updates (`Pending`, `In Progress`, `Resolved`, `Rejected`). Administrators log in through a dedicated panel to search, filter, inspect complaints, update statuses, and record timestamped remarks. The system stores all records in a normalized MySQL relational database accessed through PHP prepared statements.

---

## 3. Problem Statement

- Verbal and paper-based campus complaints are difficult to organize and prioritize.
- Students have no way to check whether their complaint has been seen or worked on.
- Administrators cannot easily filter pending issues by category or campus location.
- There is no audit trail showing when a complaint's status changed or what action was taken.

---

## 4. Objectives

1. To create a clean, responsive web application accessible on both desktop and mobile browsers.
2. To allow students to register securely and submit categorized complaints with optional images.
3. To generate a unique Complaint ID for every submitted complaint.
4. To enable administrators to view, search, filter, and update complaint statuses with remarks.
5. To calculate live complaint statistics directly from the MySQL database.
6. To maintain a timestamped status history (`complaint_updates`) for every complaint.

---

## 5. Existing System vs. Proposed System

| Aspect | Existing System (Manual / Verbal) | Proposed System (Campus Reporting System) |
| :--- | :--- | :--- |
| **Submission** | Verbal reporting or paper register | Online form available 24/7 |
| **Tracking** | No tracking ID or status visibility | Unique Complaint ID (`CMP-XXXX`) with live status |
| **Evidence** | Difficult to attach visual proof | Optional photo upload (JPG, PNG, WEBP) |
| **Filtering** | Manual searching through paper logs | Instant search & filter by status and category |
| **Accountability** | No timestamped action log | Full update history with admin name, remark, and time |
| **Data Storage** | Scattered papers prone to loss | Centralized MySQL relational database |

---

## 6. Software and Hardware Requirements

### Software Requirements
- **Operating System:** Windows 10/11, Linux, or macOS
- **Local Server Stack:** XAMPP (Apache HTTP Server + PHP 8.x + MySQL / MariaDB)
- **Database Tool:** phpMyAdmin
- **Frontend:** HTML5, CSS3, JavaScript (ES5/ES6)
- **Backend:** PHP (MySQLi extension)
- **Web Browser:** Google Chrome, Mozilla Firefox, or Microsoft Edge
- **Code Editor:** VS Code, Sublime Text, or Notepad++

### Hardware Requirements
- **Processor:** Dual-core processor (Intel i3 or equivalent) or higher
- **RAM:** Minimum 4 GB
- **Storage:** At least 500 MB free disk space (for XAMPP and project files)
- **Display:** 1024×768 resolution or higher

---

## 7. Technologies Used

- **HTML5:** Semantic structure (`<header>`, `<main>`, `<section>`, `<nav>`, `<footer>`, forms, tables).
- **CSS3:** External stylesheets (`style.css`, `dashboard.css`), Flexbox, CSS Grid, CSS variables, media queries for mobile responsiveness.
- **JavaScript:** Client-side form validation, mobile navigation toggle, alert dismissal, and live image file preview before upload.
- **PHP:** Server-side processing, form validation, `mysqli` prepared statements, `password_hash()` / `password_verify()`, session management, CSRF tokens, and secure file upload checks.
- **MySQL & phpMyAdmin:** Relational database storage, primary/foreign key constraints, and GUI database management.

---

## 8. Module Descriptions

1. **Public Portal (`index.php`, `about.php`):** Displays project introduction, 4-step workflow, features, and the 11 complaint categories loaded from MySQL.
2. **Authentication Module (`register.php`, `login.php`, `logout.php`, `includes/auth.php`):** Handles student registration with duplicate email/enrollment checks, hashed passwords, session creation, CSRF verification, and role-based route protection (`require_student()`, `require_admin()`).
3. **Student Dashboard & Profile (`student/dashboard.php`, `student/profile.php`):** Displays real-time complaint counts (Total, Pending, In Progress, Resolved), recent complaints, profile editing, and password changing.
4. **Complaint Submission & Tracking (`student/submit_complaint.php`, `student/my_complaints.php`, `student/complaint_details.php`):** Saves new complaints, validates/stores optional images in `uploads/`, lists only the logged-in student's complaints, and displays the admin action timeline.
5. **Administrator Module (`admin/login.php`, `admin/dashboard.php`, `admin/complaints.php`, `admin/complaint_details.php`, `admin/update_status.php`):** Separate admin login, 5 status summary cards, search/filter table, student info viewer, and transactional status/remark updates.

---

## 9. Database Design & Table Relationships

Database Name: `campus_reporting_system`

1. **`students`**: `student_id` (PK), `full_name`, `email` (UNIQUE), `enrollment_number` (UNIQUE), `department`, `semester`, `password`, `created_at`
2. **`admins`**: `admin_id` (PK), `name`, `email` (UNIQUE), `password`, `created_at`
3. **`categories`**: `category_id` (PK), `category_name` (UNIQUE)
4. **`complaints`**: `complaint_id` (PK), `student_id` (FK &rarr; `students.student_id`), `category_id` (FK &rarr; `categories.category_id`), `title`, `description`, `campus_location`, `room_number`, `image_path`, `status`, `created_at`, `updated_at`
5. **`complaint_updates`**: `update_id` (PK), `complaint_id` (FK &rarr; `complaints.complaint_id`), `admin_id` (FK &rarr; `admins.admin_id`), `previous_status`, `new_status`, `remarks`, `updated_at`

**Relationships Explained Simply:**
- **One-to-Many (`students` &rarr; `complaints`):** One student can submit many complaints, while each complaint belongs to exactly one student.
- **One-to-Many (`categories` &rarr; `complaints`):** One category (like *Electricity*) can be assigned to many complaints, while each complaint belongs to one category.
- **One-to-Many (`complaints` &rarr; `complaint_updates`):** One complaint can have many status update entries over its lifecycle.
- **One-to-Many (`admins` &rarr; `complaint_updates`):** One administrator can post many status updates across different complaints.

---

## 10. Entity-Relationship (ER) Diagram

```text
+------------------+          1      N  +--------------------+ N      1 +------------------+
|     students     |------------------->|     complaints     |<---------|    categories    |
+------------------+                    +--------------------+          +------------------+
| PK student_id    |                    | PK complaint_id    |          | PK category_id   |
|    full_name     |                    | FK student_id      |          |    category_name |
| UQ email         |                    | FK category_id     |          +------------------+
| UQ enrollment_no |                    |    title           |
|    department    |                    |    description     |
|    semester      |                    |    campus_location |
|    password      |                    |    room_number     |
|    created_at    |                    |    image_path      |
+------------------+                    |    status          |
                                        |    created_at      |
                                        |    updated_at      |
                                        +--------------------+
                                                  | 1
                                                  |
                                                  v N
+------------------+          1      N  +--------------------+
|      admins      |------------------->| complaint_updates  |
+------------------+                    +--------------------+
| PK admin_id      |                    | PK update_id       |
|    name          |                    | FK complaint_id    |
| UQ email         |                    | FK admin_id        |
|    password      |                    |    previous_status |
|    created_at    |                    |    new_status      |
+------------------+                    |    remarks         |
                                        |    updated_at      |
                                        +--------------------+
```

---

## 11. Basic Data Flow Diagram (DFD)

### Level 0 DFD (Context Diagram)
```text
+-----------+   Register / Login / Submit Complaint    +---------------------------+
|  Student  | ---------------------------------------> |                           |
|           | <--------------------------------------- |  Campus Reporting System  |
+-----------+   Complaint ID, Status & Update History  |                           |
                                                       |        (Process 0)        |
+-----------+   Login / View, Search & Update Status   |                           |
|   Admin   | ---------------------------------------> |                           |
|           | <--------------------------------------- |                           |
+-----------+   All Complaints & Statistics            +---------------------------+
```

### Level 1 DFD
```text
[Student] --(Signup/Login)--> (1.0 Authentication) <--> [D1: students / D2: admins]
[Student] --(Issue Data)----> (2.0 Submit Complaint) ---> [D4: complaints] (reads [D3: categories])
[Student] --(View Request)--> (3.0 Track Complaints) <--- [D4: complaints] & [D5: complaint_updates]
[Admin]   --(Filter/Update)-> (4.0 Manage Complaints) <--> [D4: complaints] & [D5: complaint_updates]
```

---

## 12. CRUD Operations in This Project

- **Create (`INSERT`):**
  - `register.php`: Inserts a new row into `students`.
  - `student/submit_complaint.php`: Inserts a new row into `complaints`.
  - `admin/update_status.php`: Inserts a status history record into `complaint_updates`.
- **Read (`SELECT`):**
  - `index.php`: Reads categories from `categories`.
  - `student/dashboard.php` & `student/my_complaints.php`: Reads statistics and complaints filtered by `student_id`.
  - `admin/dashboard.php` & `admin/complaints.php`: Reads all complaints joined with `students` and `categories`.
- **Update (`UPDATE`):**
  - `student/profile.php`: Updates student profile details or password in `students`.
  - `admin/update_status.php`: Updates `status` and `updated_at` in `complaints`.
- **Delete (`DELETE` / Cascade):**
  - Foreign keys use `ON DELETE CASCADE` on `complaints(student_id)` and `complaint_updates(complaint_id)` so relational integrity is preserved if a parent record is removed in phpMyAdmin.

---

## 13. How PHP Connects to MySQL

In `config/database.php`, PHP connects to MySQL using the **MySQLi** (`MySQL Improved`) object-oriented API:

1. Connection credentials (`DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME`) are defined as constants.
2. `$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);` opens the connection.
3. `$conn->connect_error` is checked to gracefully show a message if MySQL is stopped or the database is not imported yet.
4. `$conn->set_charset('utf8mb4');` ensures proper UTF-8 character support.
5. Every query containing user input uses **prepared statements** (`$conn->prepare()`, `bind_param()`, `execute()`) to prevent SQL Injection.

---

## 14. How the Complete Application Works (End-to-End Flow)

1. A student registers on `register.php`. PHP checks for duplicate email/enrollment number, hashes the password, and stores the student in `students`.
2. The student logs in on `login.php`. PHP verifies the password using `password_verify()` and stores `user_role = 'student'` and `student_id` in `$_SESSION`.
3. On `student/submit_complaint.php`, the student fills in the complaint details and optionally attaches an image. PHP validates the file type/size, saves the image to `uploads/`, inserts the complaint with status `Pending`, and generates a unique `complaint_id` (formatted as `CMP-0001`).
4. On `admin/login.php`, the administrator signs in (`user_role = 'admin'`).
5. On `admin/dashboard.php`, the admin sees live counts and can search/filter complaints. Opening a complaint (`admin/complaint_details.php`) allows changing the status and saving a remark via `admin/update_status.php` inside a database transaction (`complaints` update + `complaint_updates` insert).
6. When the student views `student/complaint_details.php`, they immediately see the new status and the chronological history of remarks.

---

## 15. Advantages and Limitations

### Advantages
- Eliminates paper registers and manual follow-ups.
- Transparent status tracking with unique Complaint IDs and update history.
- Simple, lightweight interface requiring no heavy frameworks.
- Secure authentication (`password_hash`, prepared statements, CSRF tokens, role checks).

### Limitations
- No automatic email/SMS notifications when status changes (kept simple for local XAMPP use).
- Single-role admin level (does not split into department-level sub-admins).
- Uploaded images are stored on the local server disk (`uploads/`) rather than cloud object storage.

---

## 16. Conclusion

The **Campus Reporting System** successfully demonstrates how HTML5, CSS3, JavaScript, PHP, and MySQL work together to solve a real-world campus management problem. By organizing complaints digitally with relational database integrity, role-based security, and full status history tracking, the application provides a practical, reliable, and easily maintainable solution suitable for college campuses.

---

## 17. 25 Important Viva Questions with Easy Answers

1. **What is the Campus Reporting System?**
   It is a PHP and MySQL web application where college students submit campus infrastructure/facility complaints online and track their status while administrators review and update them.
2. **Which technologies are used in this project?**
   HTML5 for structure, CSS3 for styling/layout, JavaScript for client-side validation and UI interactions, PHP (MySQLi) for backend logic, and MySQL (managed via phpMyAdmin on XAMPP) for the database.
3. **Why did you use plain PHP instead of a framework like Laravel?**
   Plain PHP is lightweight, runs directly on XAMPP without extra setup, and helps me understand core web concepts like sessions, prepared statements, and SQL queries clearly.
4. **How does PHP connect to MySQL in your project?**
   Through `config/database.php` using `new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME)` and setting the charset to `utf8mb4`.
5. **What is SQL Injection and how did you prevent it?**
   SQL Injection is an attack where malicious SQL is entered into input fields. I prevented it by using MySQLi prepared statements (`prepare()` and `bind_param()`), which separate SQL structure from user data.
6. **How are passwords stored securely in the database?**
   Using PHP's `password_hash($password, PASSWORD_DEFAULT)` (bcrypt) during registration, and verified using `password_verify()` during login. Passwords are never stored in plain text.
7. **What is a PHP Session and why is it used here?**
   A session (`session_start()`) stores user data on the server across page requests. I use `$_SESSION` to remember who is logged in (`student_id` or `admin_id`) and their role (`user_role`).
8. **How do you prevent students from opening admin pages?**
   Every admin page calls `require_admin()` from `includes/auth.php`, which checks `$_SESSION['user_role'] === 'admin'`. If a student tries to open it, they are redirected back to the student dashboard.
9. **How do you ensure a student can only view their own complaints?**
   In `student/complaint_details.php`, the SQL query checks `WHERE complaint_id = ? AND student_id = ?` using the logged-in student's session ID.
10. **What is XSS (Cross-Site Scripting) and how is it prevented?**
    XSS happens when malicious HTML/JavaScript entered by a user gets executed in the browser. I prevented it by escaping all database output with `htmlspecialchars()` via my `e()` helper function.
11. **What is CSRF and how does your form protect against it?**
    Cross-Site Request Forgery tricks a logged-in user's browser into submitting unauthorized requests. Each POST form includes a hidden `csrf_token` stored in `$_SESSION` and checked with `hash_equals()`.
12. **Explain the tables in your database.**
    There are 5 tables: `students`, `admins`, `categories`, `complaints`, and `complaint_updates`.
13. **What are Primary Keys and Foreign Keys in your database?**
    Primary keys uniquely identify each row (like `student_id`, `complaint_id`). Foreign keys link tables together (like `complaints.student_id` referencing `students.student_id`).
14. **Why did you create a separate `complaint_updates` table instead of putting remarks inside `complaints`?**
    If remarks were inside `complaints`, each new update would overwrite the previous remark. A separate `complaint_updates` table preserves the entire history of every status change and remark.
15. **What is `ENUM` in the `complaints.status` column?**
    `ENUM('Pending', 'In Progress', 'Resolved', 'Rejected')` restricts the `status` column to only those four valid values.
16. **How is the unique Complaint ID generated?**
    `complaint_id` is an `AUTO_INCREMENT` primary key in MySQL, and PHP formats it for display using `sprintf('CMP-%04d', $id)` (e.g., `CMP-0001`).
17. **What happens when an admin updates a complaint status?**
    `admin/update_status.php` uses a MySQL transaction (`begin_transaction()` / `commit()`) to update `status` in `complaints` and insert a history record into `complaint_updates` together.
18. **Why use a database transaction when updating status?**
    So that both queries (`UPDATE complaints` and `INSERT INTO complaint_updates`) succeed together or fail together, avoiding partial/inconsistent data.
19. **How do you handle optional image uploads securely?**
    I check `$_FILES` upload error, enforce a 2 MB size limit, verify the actual MIME type (`finfo_file` / `getimagesize`) for JPG/PNG/WEBP, generate a random filename, save it to `uploads/`, and block PHP execution via `uploads/.htaccess`.
20. **Why is `enctype="multipart/form-data"` required on the complaint form?**
    Because standard forms cannot send binary file data; `multipart/form-data` is required whenever an `<input type="file">` is submitted.
21. **How are dashboard statistics calculated?**
    Using SQL aggregate queries with `COUNT(*)` and `SUM(CASE WHEN status = ... THEN 1 ELSE 0 END)` directly on the `complaints` table, rather than hardcoding numbers.
22. **What is the difference between client-side validation and server-side validation?**
    Client-side validation (JavaScript in `script.js`) gives quick feedback in the browser, while server-side validation (PHP) is mandatory for security because users can bypass JavaScript.
23. **What is the difference between `GET` and `POST` methods in your project?**
    `GET` is used for reading/filtering data (like searching complaints or opening `complaint_details.php?id=5`), while `POST` is used for changing data (login, registration, submitting complaints, updating status).
24. **Why is there no public Admin Registration page?**
    To keep the system secure so students or visitors cannot register themselves as administrators. The initial admin account is created during database setup.
25. **How does `logout.php` work?**
    It clears `$_SESSION`, removes the session cookie, calls `session_destroy()`, and redirects the user back to the login page with a confirmation message.
