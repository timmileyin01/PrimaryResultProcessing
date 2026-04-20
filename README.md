# Primary Result Processing System

A web-based result processing and management system built for elementary/primary schools. It enables administrators, teachers, and students to manage academic results, generate report cards, and track student performance across terms and sessions.

---

## Features

- **Authentication & access control** — Role-based login for Admins, Teachers, and Students
- **Student management** — Add, edit, and organise student records by class and arm
- **Subject management** — Define and assign subjects per class
- **Term & session management** — Manage academic sessions and multiple terms
- **Result entry & management** — Teachers enter and update scores per subject, term, and student
- **Class rankings & positions** — Automatic computation of student positions within each class
- **Report card generation** — Generate and print formatted report cards per term

---

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |

---

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- A web server — Apache (XAMPP / WAMP) or Nginx
- A modern web browser

---

## Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/primary-result-processing-system.git
   cd primary-result-processing-system
   ```

2. **Move to your web server root**
   ```bash
   # For XAMPP (Windows)
   cp -r . C:/xampp/htdocs/result-system

   # For XAMPP (Linux/macOS)
   cp -r . /opt/lampp/htdocs/result-system
   ```

3. **Create the database**
   - Open **phpMyAdmin** or your MySQL client
   - Create a new database (e.g. `result_system`)
   - Import the provided SQL file:
     ```bash
     mysql -u root -p result_system < database/result_system.sql
     ```

4. **Configure the database connection**
   - Open `config/db.php` (or your equivalent config file)
   - Update the credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', 'your_password');
     define('DB_NAME', 'result_system');
     ```

5. **Start your server and open the app**
   ```
   http://localhost/result-system/
   ```

---

## Default Login Credentials

> **Change these immediately after first login.**

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Teacher | `teacher` | `teacher123` |

---

## User Roles

### Admin
- Full access to all modules
- Manages students, teachers, classes, subjects, sessions, and terms
- Views and prints all report cards

### Teacher
- Enters and updates student scores for assigned subjects
- Views class rankings and report cards for their classes

### Student
- Views personal results and report card per term

---

## Project Structure

```
primary-result-processing-system/
├── config/
│   └── db.php              # Database connection
├── assets/
│   ├── css/                # Stylesheets
│   └── js/                 # JavaScript files
├── admin/                  # Admin panel pages
├── teacher/                # Teacher panel pages
├── student/                # Student panel pages
├── includes/               # Shared PHP includes (header, footer, auth)
├── database/
│   └── result_system.sql   # MySQL database schema & seed data
├── index.php               # Entry point / login page
└── README.md
```

---

## Contributing

Contributions, issues, and feature requests are welcome. To contribute:

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/your-feature`
3. Commit your changes: `git commit -m "add your feature"`
4. Push to the branch: `git push origin feature/your-feature`
5. Open a pull request

---

## License

This project is open source and available under the [MIT License](LICENSE).
