# Hawassa Polytechnic Technical College — ICT Level V Project

Combined website: the finished pages plus the PHP/MySQL backend.

## Live site (GitHub Pages)

https://temesgenamello-tms.github.io/HPTC-Level-V/

Every menu item is an HTML page, so these all open on GitHub:

- Home — `index.html`
- About — `about.html`
- Departments — `departments.html`
- Programs — `programs.html`
- News — `news.html`
- Register — `register.html`
- Contact — `contact.html`

GitHub Pages cannot run PHP or MySQL. A click on `register.php` or `contact.php` is a 404 there. Use the `.html` pages on GitHub.

## PHP and MySQL (XAMPP only)

See `BACKEND_DATABASE_GUIDE.md`.

1. Copy this folder to `C:\xampp\htdocs\HPTC_Level_V_Project`.
2. Start Apache and MySQL.
3. Import `database/schema.sql`.
4. Copy `config.example.php` to `config.php`.
5. Open `register.php` and `contact.php` on localhost. Those pages save to MySQL.
6. Create an admin with `admin/create_admin.php`, then delete that file.

## Project files

```
index.html  about.html  departments.html  programs.html  news.html
contact.html  register.html
contact.php  register.php
css/style.css  js/main.js
admin/  includes/  database/schema.sql
```
