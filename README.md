# 🚀 Laravel Simple CRUD (Books)

A clean, beginner friendly **CRUD** (Create, Read, Update, Delete) module built with **PHP** and **Laravel** for managing book records, uploaded for quick code review.

> **Note:** Core files are placed at the repository root for easy browsing. If you run them inside a Laravel project, move each file to the path listed in the **File Map** below.

## ✨ Features
- ➕ **Create:** Add new book records (including image support from the migration).
- 📋 **Read:** View book listings and details.
- ✏️ **Update:** Edit existing book records.
- 🗑️ **Delete:** Remove records cleanly.
## 📸 Screenshots

![crud operation Screenshot 1](<Screenshot of crud operation.png>)
![crud operation Screenshot 2](<Screenshot of crud operation (2).png>)
## 🛠️ Tech Stack
- **PHP** & **Laravel**
- **MySQL** (Migrations & Eloquent ORM)
- **Blade Templates**

## 📁 File Map (Laravel Structure)
- `web.php` → `routes/web.php`
- `Book.php` → `app/Models/Book.php`
- `BookController.php` → `app/Http/Controllers/BookController.php`
- `2026_12_14_101446_create_books_table.php` → `database/migrations/`
- `2026_12_15_035537_add_image_to_books_table...` → `database/migrations/`
- `index.blade.php` → `resources/views/books/index.blade.php`
- `create.blade.php` → `resources/views/books/create.blade.php`
- `edit.blade.php` → `resources/views/books/edit.blade.php`

## ▶️ How to Run Locally
1. Create a fresh Laravel project and configure `.env` with your MySQL database.
2. Copy the files listed in **File Map** into their corresponding folders.
3. Run migrations:
   ```bash
   php artisan migrate
4. Start the Laravel development server:

```bash
php artisan serve
