# Student Attendance System (HTML, CSS, JS, PHP & MySQL)

**Department of Computer Science, Gauhati University**  
**Student:** Manash Jyoti Medhi (`PS-251-811-0020`, M.Sc. Computer Science)  
**Supervisor:** Dr. Hasin Afzal Ahmed

A straightforward web application built with **HTML5, CSS3, Vanilla JavaScript, PHP 8, and MySQL**.

---

## Project Scope (Completed vs. Upcoming)

1. **Planning & Conceptual Design — Completed (Seminar # 1)**
   - Problem statement, literature review, Use Case Diagram, Level 0 & Level 1 Data Flow Diagrams (DFD), and Entity-Relationship Diagram (ERD).
2. **Database, Authentication & Base Setup — Completed (Seminar # 2)**
   - 4-table MySQL database (`Admin`, `Teacher`, `Student`, `Attendance` in `database/schema.sql`), sample seed records, role-based **Login** (`login.php`), role-based **Signup** (`signup.php`) for Admin, Teacher, and Student, PHP session protection (`includes/auth.php`), and initial role overview portals (`admin/dashboard.php`, `teacher/dashboard.php`, `student/dashboard.php`).
3. **Remaining Website Modules & Finalization — Upcoming**
   - Role dashboards polish, Student/Teacher CRUD management, daily attendance marking, automated percentage & `< 75%` shortage report pages, end-to-end XAMPP validation testing, printable attendance registers, and final documentation.

---

## Directory Layout

- `index.php` — Entry redirect to active dashboard or `login.php`
- `login.php` — Role-tabbed login page for Admin, Teacher, and Student
- `signup.php` — Role-tabbed signup page registering Admin, Teacher, or Student accounts
- `logout.php` — Clears PHP session cleanly
- `config/db.php` — Database connection helper (`PDO` for MySQL on XAMPP)
- `database/schema.sql` — MySQL schema & seed SQL for phpMyAdmin import
- `database/seed.php` — Idempotent seed helper
- `includes/` — Shared auth guards (`auth.php`) and layout partials (`portal_header.php`, `portal_footer.php`)
- `admin/dashboard.php`, `teacher/dashboard.php`, `student/dashboard.php` — Role overview pages
- `assets/css/style.css` — Institutional academic styling
- `assets/js/main.js` — Role tabs, conditional signup fields, password toggle, and demo quick-fill
- `report/` — Seminar #2 LaTeX Report (`csreport_3rd_sem/`) and Beamer PPT (`csppt_3rd_sem/`)

---

## Running with XAMPP (Windows)

1. Install and open **XAMPP Control Panel** and start **Apache** and **MySQL**.
2. Copy this folder (`student-attendance-system-simple`) into `C:\xampp\htdocs\`.
3. Open **phpMyAdmin** at `http://localhost/phpmyadmin` and import `database/schema.sql` (creates `student_attendance_system` database with 4 tables and demo records).
4. Open `http://localhost/student-attendance-system-simple/` in your browser.

> **Default DB Settings (`config/db.php`):** Host `127.0.0.1`, Port `3306`, Database `student_attendance_system`, User `root`, Password `""` (standard XAMPP defaults; override via environment variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` if needed).

### Optional Preview Without XAMPP (PHP CLI + SQLite)

If XAMPP is not installed yet on a Windows computer that has PHP 8+, you can preview the PHP app directly with PHP's built-in server:

```powershell
$env:DB_DRIVER = "sqlite"
$phpExt = Join-Path (Split-Path (Get-Command php).Source) "ext"
php -d "extension_dir=$phpExt" -d extension=pdo_sqlite -S 127.0.0.1:8080
```

Then open `http://127.0.0.1:8080/login.php`.

---

## Demo Login Credentials

| Role | Username | Password |
| :--- | :--- | :--- |
| **Admin** | `admin` | `Admin@123` |
| **Teacher** | `anjana.mahanta` | `Teacher@123` |
| **Student** | `abhinav.hazarika` | `Student@123` |
