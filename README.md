# Task Manager

Simple PHP + MySQL task manager with authentication and task CRUD.

## Features

- Session-based login/logout
- Task create, read, update, and delete
- Task filtering by status and search query
- PDO prepared statements and escaped output
- Bootstrap-based responsive UI

## Prerequisites

- PHP 8.1+
- MySQL 8+
- XAMPP (or equivalent Apache/PHP/MySQL stack)

## Setup

1. Clone the repository into your web root.
2. Create the database and tables:
   - Open MySQL client
   - Run `sql/database.sql`
3. Configure DB credentials in `config/database.php` if needed.
4. Start Apache and MySQL.
5. Open:
   - `http://localhost/task-manager-coderabbit/`

## Default Login

- Email: `admin@example.com`
- Password: `password123`

## Project Structure

- `auth/` - login/logout pages
- `config/` - database configuration
- `includes/` - shared layout/auth helpers
- `tasks/` - task CRUD pages
- `sql/` - database schema
