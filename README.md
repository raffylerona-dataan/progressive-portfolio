
# IT110 Final Project — Personal Portfolio with Admin Dashboard

Developed by Raffy Lerona, BS Information Technology student at Caraga State University.

## Project Overview

This project is an upgraded version of my Progressive Portfolio Website. The original static HTML and CSS portfolio was converted into a dynamic full-stack application using Laravel, Vue.js, Inertia.js, FormKit, and SQLite.

## Features

- Public portfolio with profile, skills, projects, education, and certifications.
- Database-driven project showcase.
- Owner authentication.
- Admin dashboard with project management.
- Create, read, update, and delete operations.
- Server-side validation using Laravel Form Requests.
- Owner-only access control.
- Responsive desktop and mobile layouts.

## Technologies Used

- Laravel 13
- Vue.js
- Inertia.js
- FormKit
- SQLite
- HTML and CSS
- Tailwind CSS
- Git and GitHub

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/raffylerona-dataan/progressive-portfolio.git
cd progressive-portfolio
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure the environment (Windows PowerShell)

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Ensure the database connection in `.env` is set to:

```env
DB_CONNECTION=sqlite
```

### 4. Prepare the database

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item database/database.sqlite -ItemType File
}

php artisan migrate
php artisan db:seed --class=PortfolioProjectSeeder
```

### 5. Create the portfolio owner

```bash
php artisan portfolio:owner
```

Enter the preferred owner name, email address, and password when prompted.

### 6. Build and run the application

```bash
npm run build
php artisan serve
```

Public portfolio: http://127.0.0.1:8000

Owner login: http://127.0.0.1:8000/login

## Screenshots

### Public Portfolio

![Public Portfolio](docs/screenshots/public-portfolio.png)

### Admin Dashboard

![Admin Dashboard](docs/screenshots/dashboard.png)

## Browser Testing

| Test | Result |
|---|---|
| Add project | Passed |
| Edit project | Passed |
| Delete project | Passed |
| Database persistence after refresh | Passed |
| Missing title validation | Passed |
| Signed-out visitor redirected to login | Passed |
| Unauthorized non-owner access | Passed — 403 Forbidden |
| Desktop and mobile responsiveness | Passed |

## Security

Project management routes are protected through authentication and owner-only middleware. Laravel Form Requests validate submitted project information. Passwords are hashed, and local environment credentials and database files are excluded from version control.

## Author

Raffy Lerona

BS Information Technology

Caraga State University
