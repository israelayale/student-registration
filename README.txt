CAMPUSREGISTER - PHP & MySQL student registration website

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 8+ recommended

INSTALLATION
1. Copy this folder into C:\xampp\htdocs\
   Example: C:\xampp\htdocs\student_registration_site
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Import schema.sql (creates the student_registration database and tables).
5. Check config.php database details (default XAMPP: root with empty password).
6. Open http://localhost/student_registration_site/setup_admin.php
7. Create the first administrator account. Use a unique strong password.
8. DELETE setup_admin.php after administrator creation.
9. Open http://localhost/student_registration_site/ to use the site.

PAGES
- index.php: home page
- register.php: student registration
- login.php: student/admin sign-in
- about.php: registration purpose
- contact.php: admin contact email (edit example email in contact.php)
- student/dashboard.php: student personal registration view
- admin/dashboard.php: admin student list/search

SECURITY NOTES
- Passwords are stored using PHP password_hash and verified with password_verify.
- Forms use CSRF tokens; SQL queries use PDO prepared statements.
- The admin dashboard requires an admin role.
- Change admin@example.com to the real contact email in contact.php.
- Use HTTPS and backups before deploying publicly. This sample is intended for local learning/testing.
