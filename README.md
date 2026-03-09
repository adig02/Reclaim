# Reclaim: Lost & Found Management System

## 📖 Project Purpose

Reclaim is a Lost & Found web application designed to help institutions such as colleges, offices, or community centers efficiently manage misplaced and recovered items.

The system provides two key user experiences:

- **Public users** can report lost items through an online form and browse verified found items.
- **Administrators** can securely log in to post, manage, and verify found items, as well as review claims submitted by users.

The main goal of Reclaim is to streamline communication between item owners and administrators, reduce lost-item tracking inefficiencies, and create a transparent digital solution for an otherwise manual process.

---

# ⚙️ Technologies Used

**Frontend**
- HTML5
- CSS3

**Backend**
- PHP 7.x or newer

**Database**
- MySQL

**Database Access**
- PDO (prepared statements for security)

**Other**
- Secure Image Uploads
- PHP Sessions for authentication
- Input validation and sanitization

---

# 🧱 Database Setup

Run the following SQL to create the database tables.

```sql
CREATE TABLE Reclaim_admins (
    -- This table verifies admin access when users register
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE Reclaim_lost_items (
    -- Admins log found items here
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(120) NOT NULL,
    description TEXT NULL,
    category ENUM('electronics','clothing','jewelry','ids','bags','keys','other') NOT NULL,
    location_found VARCHAR(120) NOT NULL,
    date_found DATE NOT NULL,
    image_path VARCHAR(255) NULL,
    item_status ENUM('open','returned','archived') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE Reclaim_lost_reports (
    -- Public users submit lost reports here
    report_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(120) NOT NULL,
    category ENUM('electronics','clothing','jewelry','ids','bags','keys','other') NOT NULL,
    lost_date DATE NOT NULL,
    location_lost VARCHAR(120) NOT NULL,
    description TEXT NULL,
    proof_notes TEXT NULL,
    image_path VARCHAR(255) NULL,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(120) NOT NULL,
    phone VARCHAR(40) NULL,
    status ENUM('open','matched','archived') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

# ⚙️ Local Setup Instructions

Follow these steps to run Reclaim on your local machine.

## 1️⃣ Install a Local Server

Install one of the following:

- XAMPP
- WAMP
- MAMP

Make sure **Apache**, **PHP**, and **MySQL** are running.

---

## 2️⃣ Download the Project

Place the project folder inside your server web directory.

Example locations:

```
XAMPP → htdocs/
WAMP → www/
MAMP → htdocs/
```

Example project path:

```
htdocs/reclaim
```

---

## 3️⃣ Create the Database

1. Open **phpMyAdmin** or MySQL CLI.
2. Create a new database:

```
reclaim_db
```

3. Run the SQL script above to create the required tables.

---

# ⚙️ Database Configuration (`config.php`)

Before running the application, you must update the database credentials.

Open the file:

```
/inc/config.php
```

You will see placeholder values like this:

```php
<?php
// defining connection info
define('DB_HOST', 'ENTER_DB_HOST');
define('DB_USER', 'ENTER USER');
define('DB_PASS', 'ENTER PASS');
define('DB_NAME', 'ENTER DB NAME');
?>
```

Replace them with your actual database credentials.

### Example Configuration (Typical XAMPP Setup)

```php
<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'reclaim_db');
?>
```

### Explanation

| Variable | Description |
|--------|-------------|
| DB_HOST | Database server location (usually `localhost`) |
| DB_USER | MySQL username |
| DB_PASS | MySQL password |
| DB_NAME | Name of the database you created |

⚠️ The application **will not run** until these credentials are updated correctly.

---

## 4️⃣ Start Apache & MySQL

Start both services in your server control panel.

---

## 5️⃣ Open the Application

In your browser go to:

```
http://localhost/reclaim/index.php
```

You can now:

- Browse found items
- Submit lost reports
- Register and log in as an admin

---

# 🔐 Security Practices

The application includes several security best practices:

- Passwords are hashed using `password_hash()`
- Login verification uses `password_verify()`
- All database queries use PDO prepared statements
- User input is sanitized using `trim()` and `htmlspecialchars()`
- Admin-only routes are protected with session validation
- Image upload validation prevents unsafe file types

---

# 🧩 Main Features

### Lost Item Reports
Public users can submit detailed lost item reports.

### Found Items Management
Admins can upload verified found items with descriptions and photos.

### Secure Admin Login
Authentication system using password hashing and sessions.

### Admin Dashboard
Admins can:

- Mark items as **returned**
- **Archive** completed cases
- Manage found items
- Review lost reports

---

# 📂 Project Structure

```
reclaim/
│
├── inc/
│   ├── config.php
│   ├── Database.php
│   ├── CRUD.php
│   ├── Sessions.php
│
├── uploads/
│
├── index.php
├── login.php
├── logout.php
├── register.php
├── dashboard.php
│
└── README.md
```

---

# 🚀 Future Improvements

Possible enhancements for future development:

- Automated matching between lost and found items
- Email notifications when a match is detected
- Pagination for large datasets
- Advanced search and filtering
- Analytics dashboard for administrators