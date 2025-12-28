# URL Shortner Setup Guide

## 🚀 Requirements

Make sure your system has the following installed:

- PHP >= 8.2
- Composer
- Laravel CLI (optional)

---

## 🛠️ Installation Steps

### 1. Clone the Repository

```bash
git clone https://github.com/vikramlearncoding5508/url-shortner.git

cd url-shortner
```

### 2. Install PHP Dependencies

```bash
composer install
```

### 3. Copy `.env` File

```bash
cp .env.example .env
```

> Update the `.env` file with your database and environment details.

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Configure Database

In your `.env` file update Database and Mail Credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

```
MAIL_MAILER=smtp
MAIL_HOST=127.0.0.1
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 7. Run Migrations

```bash
php artisan migrate --seed
```

### 8. Start Development Server

```bash
php artisan serve
```

Visit: [http://localhost:8000](http://localhost:8000)

---

## ✅ Common Commands

- Clear Config & Cache:

```bash
php artisan optimize:clear
```

---

## 📄 License

This project is licensed under the MIT License.