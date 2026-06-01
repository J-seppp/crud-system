# CRUD System

# Tech Stack
- PHP 8.2
- Laravel 12
- MySQL
- Tailwind CSS

## Features
- User registration and login with session authentication
- Role-based access control (admin and user)
- Admin can create, read, update, and delete users
- Regular users can view and edit their own profile only
- CSRF protection on all forms
- Password hashing with bcrypt
- XSS protection via Blade's {{ }} escaping
- Session timeout and secure cookie handling

## Setup Instructions
1. Clone the repository
2. Run `composer install`
3. Run `npm install && npm run build`
4. Copy `.env.example` to `.env` and configure your database
5. Run `php artisan key:generate`
6. Run `php artisan migrate`
7. Run `php artisan serve`
8. Visit `http://localhost:8000`

## Default Roles
- **admin** — full CRUD access
- **user** — profile edit only


## Sample Accounts

--Admin
- username: john@gmail.com
- Password: admin123

--User
- username: joseph@gmail.com
- password: joseph123