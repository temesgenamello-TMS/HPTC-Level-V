# PHP + MySQL backend installation

## Features
- Student registration form writes to the MySQL `registrations` table.
- Contact form writes to the `inquiries` table.
- Admin login and protected dashboard show both sets of submissions.

## XAMPP setup
1. Extract the folder to `C:\\xampp\\htdocs\\HPTC_Level_V_Project`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin`.
4. Import `database/schema.sql` using the Import tab.
5. Copy `config.example.php` to `config.php` in the project root.
6. Edit `config.php` with your local MySQL credentials.
7. Visit `http://localhost/HPTC_Level_V_Project/`.
8. Test `register.html` and `contact.html`.

## Create administrator
1. Edit `admin/create_admin.php` and replace the password placeholder with a unique strong password.
2. Run `php admin/create_admin.php` in a terminal from the project directory.
3. Delete `admin/create_admin.php` immediately after successful creation.
4. Visit `/admin/login.php`, sign in as `siteadmin` with your chosen password, and open the dashboard.

## SQL tables
- `registrations`: student details, program, education level, optional note and submission time.
- `inquiries`: contact details, topic, message and submission time.
- `admins`: administrator username and password hash.

## Security and limitations
PDO prepared statements, server-side validation, output escaping, CSRF tokens, password hashing and authenticated sessions are included. For a public deployment, also configure HTTPS, rate limiting, backups, privacy notices, secure secrets management and access controls. This is a learning/demo system, not an official admissions portal. Verify all program and admission information with the college.
