# The Meridian: News App (Mid-Semester)

- **Course:** ECS303 - Web Technologies
- **University:** Chanakya University
- **Student:** Samudra Kar (Registration No. 24UG00374)

## Project description

A news portal built with plain PHP, MySQL, HTML and Bootstrap 5. Visitors read news by section and search it. Readers can sign up and log in. An administrator manages articles and categories.

## Main features

- Homepage with breaking ticker, featured stories, latest news, section blocks and trending list
- Article, category, search, About and Contact pages, with pagination
- Reader sign-up, login and logout
- Admin dashboard: create, edit, delete, publish/unpublish articles; image upload (JPG, PNG, WebP, up to 2 MB); manage categories
- Security: PDO prepared statements, output escaping, CSRF tokens, password hashing, server-side validation, login throttling (see `SECURITY_CHECKLIST.md`)

## Technologies used

PHP 8.2, MySQL / MariaDB (PDO), HTML5, Bootstrap 5.3 (CDN), CSS, XAMPP

## Folder structure

```
index.php article.php category.php search.php about.php contact.php   public pages
signup.php login.php logout.php                                       reader accounts
admin/       dashboard, article form, categories, admin login
includes/    configuration, PDO connection, functions, header and footer
assets/      CSS and placeholder images
uploads/     uploaded article pictures
db/          command-line scripts: admin password, upgrade script, sample data
database/    news_app.sql (database export)
docs/        screenshots
```

## Installation and setup

1. Install XAMPP with PHP 8.2 or later.
2. Copy this folder to `C:\xampp\htdocs\news-app`.
3. Start **Apache** and **MySQL** in the XAMPP Control Panel.

## Database configuration

1. In phpMyAdmin, create a database named `news_app` (collation `utf8mb4_unicode_ci`).
2. Open that database, choose **Import**, and select `database/news_app.sql`. It holds the tables, 5 categories and 30 sample articles. It holds no user accounts.
3. Copy `includes/config.local.example.php` to `includes/config.local.php`. Set the host, port (XAMPP default 3306), database name, user and password.
4. Create the administrator. Run this from the project folder and type a password of at least 12 characters with letters and numbers:
   ```
   C:\xampp\php\php.exe db\set_admin_password.php
   ```
   The admin email is `admin@meridian.test`.

## How to run

- With XAMPP Apache: open `http://localhost/news-app/`
- Without Apache, from the project folder:
  ```
  C:\xampp\php\php.exe -S localhost:8000
  ```
  Then open `http://localhost:8000`.

The admin login is at `admin/login.php`. The built-in PHP server ignores `.htaccess` files, so use Apache when you need those protections.

## Screenshots

| Home | Article |
|---|---|
| ![Home](docs/screenshots/home.png) | ![Article](docs/screenshots/article.png) |

| Category | Admin login | Mobile |
|---|---|---|
| ![Category](docs/screenshots/category.png) | ![Admin login](docs/screenshots/admin-login.png) | ![Mobile](docs/screenshots/home-mobile.png) |

## Limitations

- Admin and reader roles only. There is no comment feature, although the `comments` table exists.
- No HTTPS setup.
