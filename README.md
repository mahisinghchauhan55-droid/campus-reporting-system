# Campus Reporting System

**B.Tech CSE Mini Project – Internet and Web Technology (IWT)**

A practical, student-friendly web application that allows college students to submit campus maintenance and facility complaints online and track their resolution status, while enabling college administrators to review complaints, update statuses, and record action remarks.

---

## Project Folder Structure

```text
campus-reporting-system/
├── index.php                       # Public homepage (intro, how it works, features, categories)
├── about.php                       # About page (overview, objectives, technologies)
├── login.php                       # Student login page
├── register.php                    # Student registration page
├── logout.php                      # Session logout handler (student & admin)
├── README.md                       # Setup, deployment, and quick reference guide
├── config/
│   └── database.php                # MySQLi connection and dynamic BASE_URL helper
├── includes/
│   ├── auth.php                    # Session management, CSRF, flash messages, role checks
│   ├── admin_helpers.php           # Shared admin statistics and filter/search queries
│   ├── header.php                  # Shared HTML5 header and responsive navigation
│   └── footer.php                  # Shared footer
├── student/
│   ├── dashboard.php               # Student stats + recent complaints
│   ├── submit_complaint.php        # New complaint form + optional image upload
│   ├── my_complaints.php           # Full list of student's own complaints + filter
│   ├── complaint_details.php       # Full details + admin status update timeline
│   └── profile.php                 # Update student profile and change password
├── admin/
│   ├── login.php                   # Separate administrator login page
│   ├── dashboard.php               # Admin stats + searchable/filterable complaint table
│   ├── complaints.php              # All complaints listing with search & filters
│   ├── complaint_details.php       # Full complaint + student details + status update form
│   └── update_status.php           # POST handler saving status change & history remark
├── assets/
│   ├── css/
│   │   ├── style.css               # Main layout, navigation, forms, and responsive rules
│   │   └── dashboard.css           # Dashboard stat cards, filters, details, and timeline
│   └── js/
│       └── script.js               # Mobile menu toggle, alert close, form validation & image preview
├── uploads/
│   ├── .htaccess                   # Blocks script execution inside uploads/
│   └── .gitkeep                    # Keeps uploads directory in version control
├── database/
│   └── campus_reporting_system.sql # MySQL schema + 11 predefined complaint categories
└── docs/
    └── PROJECT_DOCUMENTATION_AND_VIVA.md  # Full report content, ER/DFD, and 25 Viva Q&A
```

---

## Database Relationships (Simple Explanation for Viva)

The database `campus_reporting_system` uses **5 relational tables**:

1. **`students`**: Stores registered students (`student_id` is the Primary Key). `email` and `enrollment_number` are `UNIQUE` so duplicates are rejected.
2. **`admins`**: Stores college administrator accounts (`admin_id` is the Primary Key).
3. **`categories`**: Stores the 11 predefined complaint categories (`category_id` is the Primary Key).
4. **`complaints`**: Stores every complaint (`complaint_id` is the Primary Key).
   - `student_id` is a **Foreign Key** referencing `students(student_id)` (**One-to-Many**: one student can submit many complaints).
   - `category_id` is a **Foreign Key** referencing `categories(category_id)` (**One-to-Many**: one category can have many complaints).
5. **`complaint_updates`**: Stores the audit trail of every status change (`update_id` is the Primary Key).
   - `complaint_id` is a **Foreign Key** referencing `complaints(complaint_id)` (**One-to-Many**: one complaint can have multiple updates over time).
   - `admin_id` is a **Foreign Key** referencing `admins(admin_id)` (**One-to-Many**: one admin can update many complaints).

---

## Local Setup and Running Instructions (XAMPP)

Follow these steps to run the project on your Windows computer:

### 1. Install XAMPP
1. Download XAMPP (with PHP 8.x and MySQL/MariaDB) from [https://www.apachefriends.org/](https://www.apachefriends.org/).
2. Run the installer and install it in the default path `C:\xampp`.

### 2. Start Apache and MySQL
1. Open the **XAMPP Control Panel**.
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL**.
4. Wait until both module names turn green.

### 3. Place the Project Inside `htdocs`
1. Copy the entire `campus-reporting-system` folder into:
   `C:\xampp\htdocs\campus-reporting-system`
2. Verify that `C:\xampp\htdocs\campus-reporting-system\index.php` exists.

### 4. Open phpMyAdmin
1. Open your browser and go to: `http://localhost/phpmyadmin`

### 5. Create and Import the Database
1. In phpMyAdmin, click the **Import** tab at the top.
2. Click **Choose File** and select:
   `C:\xampp\htdocs\campus-reporting-system\database\campus_reporting_system.sql`
3. Scroll down and click **Import** (or **Go**).
4. Confirm that the `campus_reporting_system` database and all 5 tables (`students`, `admins`, `categories`, `complaints`, `complaint_updates`) appear on the left sidebar.

### 6. Configure the PHP Database Connection
Open `config/database.php`. For default XAMPP settings, no change is needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'campus_reporting_system');
```
*(If your XAMPP MySQL `root` user has a password, enter it in `DB_PASS`.)*

### 7. Default Administrator Account
- No public admin registration page is exposed.
- The first time you open `http://localhost/campus-reporting-system/admin/login.php`, the system checks if the `admins` table is empty and automatically creates the initial administrator account using PHP's `password_hash()`:
  - **Email:** `admin@campus.edu`
  - **Password:** `Admin@123`
- *(Tip: After logging in or during viva prep, you can explain that this guarantees a valid bcrypt hash for your PHP version without exposing a public signup form.)*

### 8. Open the Website Through Localhost
1. Visit `http://localhost/campus-reporting-system/` in your browser.
2. Check the homepage, About page, and categories loaded from MySQL.

### 9. Test Student Registration and Login
1. Click **Register** and fill in Full Name, College Email, Enrollment Number, Department, Semester, Password, and Confirm Password.
2. Submit the form and log in via `http://localhost/campus-reporting-system/login.php`.
3. Verify you are redirected to `student/dashboard.php`.

### 10. Submit a Complaint
1. Click **Submit New Complaint**.
2. Fill in the title, category, campus location, optional room number, description, and optionally upload a JPG/PNG/WEBP image (max 2 MB).
3. Submit and note the generated Complaint ID (e.g., `CMP-0001`).

### 11. Log In as Administrator
1. Log out of the student account (or open a separate private/incognito browser window).
2. Open `http://localhost/campus-reporting-system/admin/login.php`.
3. Sign in using `admin@campus.edu` and `Admin@123`.

### 12. Update a Complaint Status
1. On the Admin Dashboard, locate the submitted complaint and click **Manage**.
2. Review the student details, complaint description, and uploaded image.
3. Change the status (e.g., from `Pending` to `In Progress` or `Resolved`), write a remark, and click **Save Status Update**.
4. Log back in as the student and open the complaint details to see the updated status and timestamped admin remark.

---

## Free Online Deployment Guide (InfinityFree)

If you want to host this PHP + MySQL project online for free without a paid subscription, **InfinityFree** ([https://www.infinityfree.com/](https://www.infinityfree.com/)) is a currently available free hosting provider that supports PHP 8.x, MySQL, phpMyAdmin, and free subdomains with no forced ads. *(Note: Older hosts like 000webhost have been discontinued.)*

### Important Limitations of InfinityFree's Free Plan
- **Daily Hits Limit:** Capped at roughly 30,000–50,000 hits/day (every HTML, CSS, JS, and image file request counts as 1 hit). Exceeding this suspends the site for 24 hours.
- **Inode Limit:** Maximum 30,000 files/folders total.
- **Storage & Database Limits:** Up to 5 GB disk space, shared CPU/I/O limits (heavy scripts can trigger temporary `508` / `429` throttling).
- **No Custom Email Hosting:** Free tier does not include email inboxes or native PHP `mail()` delivery (this project does not rely on `mail()`, so it works cleanly).
- **Support:** Community forum support only.

### Step-by-Step Deployment on InfinityFree
1. **Create an Account:** Sign up at [https://www.infinityfree.com/](https://www.infinityfree.com/) and create a new hosting account with a free subdomain (e.g., `yourcampusportal.infinityfreeapp.com`).
2. **Create a MySQL Database:**
   - Open your InfinityFree **Control Panel (VistaPanel)** &rarr; **MySQL Databases**.
   - Create a database (InfinityFree prefixes it automatically, e.g., `if0_12345678_campus`).
   - Note down your **MySQL Hostname** (e.g., `sqlXXX.infinityfree.com`), **MySQL Username**, **MySQL Password**, and **Database Name**.
3. **Import the SQL File:**
   - In VistaPanel, open **phpMyAdmin** for your newly created database.
   - Before importing, open `database/campus_reporting_system.sql` in Notepad and remove/comment out the `CREATE DATABASE ...;` and `USE campus_reporting_system;` lines (because shared hosts assign a fixed database name and disallow `CREATE DATABASE`).
   - Import the modified SQL file into your InfinityFree database.
4. **Update `config/database.php`:**
   Replace the 4 constants with your InfinityFree MySQL credentials:
   ```php
   define('DB_HOST', 'sqlXXX.infinityfree.com');
   define('DB_USER', 'if0_12345678');
   define('DB_PASS', 'your_vpanel_mysql_password');
   define('DB_NAME', 'if0_12345678_campus');
   ```
5. **Upload Project Files:**
   - Open **Online File Manager** in InfinityFree (or use FileZilla FTP) and navigate to the `htdocs/` folder.
   - Upload all files and folders from `campus-reporting-system/` directly inside `htdocs/` (so `htdocs/index.php` exists).
   - Ensure the `uploads/` folder exists inside `htdocs/uploads/`.
6. **Test the Live Website:**
   - Open `https://yourcampusportal.infinityfreeapp.com/`.
   - Register a student account, submit a complaint with an image, and log in at `/admin/login.php` (`admin@campus.edu` / `Admin@123`) to test status updates.

*(Alternative free PHP/MySQL host: **AwardSpace** free tier, which also provides PHP, MySQL, and a file manager, though with smaller storage quotas.)*

---

## Documentation & Viva Preparation

See [docs/PROJECT_DOCUMENTATION_AND_VIVA.md](docs/PROJECT_DOCUMENTATION_AND_VIVA.md) for the complete academic report sections (Abstract, Problem Statement, ER Diagram, DFD, CRUD breakdown) and 25 Viva Questions with clear answers.
