# Simple Login System

A basic PHP + PostgreSQL web application demonstrating PHP sessions, PDO
prepared statements, secure password hashing (`password_hash()` /
`password_verify()`), input validation, and error handling.

> **Course:** System Integration and Architecture 1
> **Student Name:** _[Your Full Name]_
> **Section:** _[Your Section]_

---

## 1. Software Requirements

| Component  | Version / Notes                     |
|------------|--------------------------------------|
| OS         | Ubuntu Linux (recommended) or Windows 10/11 |
| Web Server | Apache **or** Nginx (installed manually) |
| PHP        | Latest stable version |
| Database   | PostgreSQL |
| Admin tool | pgAdmin (optional) |

> ⚠️ Bundled stacks such as XAMPP, Laragon, WAMP, EasyPHP, and Docker
> containers are **not** used in this project. All components below are
> installed and configured individually.

---

## 2. Project Structure

```
login-system/
├── config/
│   └── database.php      # PDO connection to PostgreSQL
├── public/
│   ├── index.php          # Login page + authentication logic
│   ├── dashboard.php      # Protected page shown after login
│   └── logout.php         # Destroys the session
├── assets/
│   └── css/
│       └── style.css      # Styling
├── sql/
│   └── database.sql       # Table creation + sample data
├── screenshots/            # Documentation screenshots
└── README.md
```

---

## 3. Installation Instructions (Ubuntu example)

```bash
# 1. Update packages
sudo apt update

# 2. Install Apache
sudo apt install apache2 -y

# 3. Install PHP and required extensions
sudo apt install php libapache2-mod-php php-pgsql -y

# 4. Install PostgreSQL
sudo apt install postgresql postgresql-contrib -y

# 5. Verify installations
apache2 -v
php -v
psql --version
```

On Windows, install PHP, Apache (or Nginx), and PostgreSQL individually
from their official sites, and enable the `pdo_pgsql` extension in
`php.ini`.

---

## 4. Database Configuration

1. Switch to the `postgres` user and open the PostgreSQL shell:
   ```bash
   sudo -u postgres psql
   ```
2. Create the database:
   ```sql
   CREATE DATABASE lab_login;
   \c lab_login
   ```
3. Run the provided script to create the table and seed sample users:
   ```bash
   psql -U postgres -d lab_login -f sql/database.sql
   ```
4. Update the credentials in `config/database.php` to match your local
   PostgreSQL setup:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_PORT', '5432');
   define('DB_NAME', 'lab_login');
   define('DB_USER', 'postgres');
   define('DB_PASS', 'your_postgres_password');
   ```

### `users` Table

| Field    | Type              |
|----------|-------------------|
| id       | SERIAL PRIMARY KEY|
| username | VARCHAR(50) UNIQUE|
| password | VARCHAR(255)      |
| fullname | VARCHAR(100)      |

Passwords are stored using PHP's `password_hash()` (bcrypt) and verified
with `password_verify()` — never in plain text.

---

## 5. Running the Application

Point your web server's document root to the `public/` folder, or for a
quick local test using PHP's built-in server:

```bash
php -S localhost:8000 -t public
```

Then open `http://localhost:8000` in your browser.

---

## 6. Login Credentials for Testing

| Username  | Password    |
|-----------|-------------|
| admin     | admin123    |
| studentA  | password123 |
| studentB  | student123  |

---

## 7. Screenshots

See the [`screenshots/`](./screenshots) folder and the accompanying PDF
documentation for:
- PHP / Apache / PostgreSQL installation and version verification
- The `users` table with sample records
- The login page
- An invalid login attempt
- A successful login
- The dashboard
- Logout behavior

---

## 8. Technical Notes

- **Sessions:** `session_start()` is used on every protected page;
  `session_regenerate_id(true)` is called on login to prevent session
  fixation, and `logout.php` fully destroys the session and its cookie.
- **Prepared Statements:** All queries use PDO parameter binding
  (`:username`) — no string concatenation of user input into SQL.
- **Input Validation:** Username format and required-field checks are
  performed server-side before any query runs.
- **Error Handling:** Database exceptions are logged server-side via
  `error_log()` and never expose raw error details to the browser.
