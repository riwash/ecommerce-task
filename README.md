# Laravel 9 API Project Setup Guide

This project is a **Laravel 9 REST API** with:
- API versioning (`/api/v1`)
- Authentication using **Laravel Sanctum**
- Order management (CRUD)
- API Resources for JSON responses
- Proper validation & error handling

---

## 📋 Requirements

Make sure you have the following installed:

- PHP >= 8.0
- Composer
- MySQL / MariaDB
- Laravel CLI (optional)
- Postman (for API testing)

---

## 🚀 Project Setup

### 1️⃣ Clone the Repository

```bash
git clone git@github.com:riwash/ecommerce-task.git
```

---

### 2️⃣ Install Dependencies

```bash
composer install
```

---


Update database credentials in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Generate application key:

```bash
php artisan key:generate
```

---

### 4️⃣ Run Migrations

```bash
php artisan migrate
```

---


