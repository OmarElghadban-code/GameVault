# GameVault

A PHP and MySQL video game library management application originally developed for a Spring 2026 web development course. This restored portfolio edition retains the procedural PHP structure and Bootstrap 4.2.1 dark theme, with updated access controls and upload handling.

## Features
- Browse games and view details.
- Register and log in using hashed passwords and PHP sessions.
- Administrators can add, edit and remove games and upload images.
- Prepared statements for database operations.

## Local setup
1. Install PHP 8+ with mysqli, mysqlnd and fileinfo, and MySQL.
2. Import `database/gamevault.sql` using a database administrator account.
3. Create a dedicated database account with SELECT, INSERT, UPDATE and DELETE privileges on GameVault. Set DB_HOST, DB_USER, DB_PASSWORD and DB_NAME environment variables for PHP.
4. Ensure images/ is writable by PHP. Configure your web server to prevent script execution in this directory.
5. From the project directory run `php -S localhost:8000` for local development and visit http://localhost:8000.
6. Register an account. To grant administrator access, run `UPDATE user SET role = 'admin' WHERE user_name = 'your_username';` as a database administrator, then log in again.

## Project structure
- index.php, gamedetails.php: library and detail views.
- addgame.php, editgame.php, removegame.php: CRUD management.
- signup.php, login.php, logout.php: authentication.
- session.php, authorizeaccess.php, navbar.php: shared session and navigation logic.
- dbconnection.php, queryutils.php: database configuration and helpers.
- gamelistingfilefunctions.php, gamelistingfileconstants.php: image handling.
- database/: reconstructed schema; no original user records included.

## Status
Restored from course development files. Original image assets and database export were unavailable. Full database and browser integration testing remains to be completed. Intended as a local educational portfolio project, not a production deployment.
