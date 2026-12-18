CultureStay - homestay and skills exchange
==========================================

Travelers stay with local hosts and share skills, language practice or a
cultural activity in return.

Run it locally (XAMPP)
----------------------
1. Copy the project to C:\xampp\htdocs\CultureStay
2. Start Apache and MySQL in the XAMPP control panel.
3. In phpMyAdmin, import sql/culturestay_db.sql
   (it creates the culturestay_db database with sample listings).
4. Open http://localhost/CultureStay/

Database settings are in include/connect.php.

Project structure
-----------------
models/       data access (one class per table, all extend Model)
controllers/  handle form posts and Ajax requests
views/        pages
include/      header, footer, helpers, auth and the database Singleton
assets/       CSS, JavaScript and images
uploads/      photos uploaded by users

Photo credits are in assets/images/CREDITS.txt.
