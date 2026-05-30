# Student Management System

A simple Laravel CRUD application for managing student records.

## Features

- Add student records
- View student details
- Edit student information
- Delete student records
- Form validation
- Bootstrap 5 responsive interface

# ⚙️ Setup Instructions

Follow these steps to run the Student Management System locally:

### 1. Install Dependencies

```bash
composer install
```

### 2. Create Environment File

Copy the example environment file:

```bash
copy .env.example .env
```

or

```bash
cp .env.example .env
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Create Database

Create a MySQL database named:

```text
student_management_db
```

### 5. Configure Database Connection

Open the `.env` file and update the database settings:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management_db
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Start the Development Server

```bash
php artisan serve
```

### 8. Access the Application

Open your browser and visit:

```text
http://127.0.0.1:8000
```

---

## Environment Configuration Checklist

Before running the application, update the following database connection settings in the `.env` file to match your local MySQL configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management_db
DB_USERNAME=root
DB_PASSWORD=
```

### Variable Descriptions

| Variable      | Description                     |
| ------------- | ------------------------------- |
| DB_CONNECTION | Database driver (MySQL)         |
| DB_HOST       | Database server host address    |
| DB_PORT       | MySQL server port number        |
| DB_DATABASE   | Name of the database to be used |
| DB_USERNAME   | MySQL username                  |
| DB_PASSWORD   | MySQL password                  |

Ensure that the specified database exists and that the MySQL service is running before executing database migrations.
