# Library Management System (Core PHP + MySQL)

A simple web-based Library Management System built using **Core PHP**, **MySQL**, and basic **HTML/CSS**.

## Features
- Admin/Student login with password hashing (`password_hash` / `password_verify`)
- Session-based authentication and role-based access
- Admin: CRUD for books
- Admin: Add/remove students and view users
- Admin: Issue/return books with fine calculation (`₹5/day`) for overdue returns
- Student: Search books by title/author/category
- Student/Admin dashboards with key stats
- Prepared statements via PDO for all database operations

## Folder Structure
```
/config      # app config + PDO connection
/includes    # auth helpers, utility functions, layout partials
/admin       # admin pages
/user        # student pages
/assets/css  # styles
```

## Setup (XAMPP/WAMP/LAMP)
1. Copy project to your web root (`htdocs` in XAMPP), e.g. `quotationapp`.
2. Create DB tables by importing `database.sql` in phpMyAdmin or:
   ```bash
   mysql -u root -p < database.sql
   ```
3. Update DB credentials in `config/config.php` if needed.
   - On shared hosting/cPanel, `DB_HOST` is usually `localhost`.
   - cPanel database/user names are usually prefixed (example: `cpaneluser_library_management`).
4. If the app is inside a subfolder (example: `public_html/LibManagementSystem`), set:
   - `BASE_URL` in `config/config.php` to `/LibManagementSystem`
5. Start Apache + MySQL.
6. Open:
   - `http://localhost/quotationapp/index.php`

## Default Login
- **Admin**
  - Email: `admin@library.local`
  - Password: `admin123`

> The inserted admin password hash in `database.sql` corresponds to `admin123`.

## Notes
- This project uses basic modular structure and comments are included where logic is important.
- You can enhance with optional features (CSV export, pagination, image upload, emails).
