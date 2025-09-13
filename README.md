# Laravel User Management System

This project is a **User Management System** built with Laravel. It includes user registration, login, role-based access, admin search functionality, and email notifications.

## Features

1. **User Registration**
   - Fields: username, email, password, location.
   - Validates input: required fields, valid email, strong password.
   - Stores passwords securely using Laravel's hashing.

2. **User Login**
   - Authenticate users with email and password.
   - Session management to keep users logged in across pages.

3. **Role-Based Access Control**
   - Roles: Admin, User.
   - Admin has access to user search and management.
   - Moderator has content moderation access.
   - Users have basic access.

4. **Admin Search Functionality**
   - Admin login system.
   - Search users by username or email.
   - Display results in a user-friendly format.

5. **Email Notifications**
   - Sends welcome email upon successful registration.
   - Uses proper SMTP email credentials.

## Installation

1. Clone the repository:
   ```bash
   git clone <repository-url>
   cd user-system
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install && npm run dev
   ```

3. Set up environment variables:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Configure your database and mail credentials in `.env`.

4. Run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```

## Usage

- Access the registration page: `/register`
- Login page: `/login`
- Admin dashboard: `/admin` (accessible only to Admin role)
- Email notifications will be sent to users upon registration.

## Seeding

- The database seeder includes default roles and admin user.
- Make sure email credentials in `.env` are valid to test email notifications.

## Roles and Permissions

| Role      | Permissions                               |
|-----------|-------------------------------------------|
| Admin     | Manage users, search users |
| User      | Basic access                             |

## Technologies

- PHP 8+
- Laravel 10
- MySQL 
- Tailwind CSS (optional)

## License

This project is open-source and free to use.

