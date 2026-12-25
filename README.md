# Task Manager

## About

Task Manager is a web application that helps users organize their tasks in a simple list and track each one as **To Do**, **In Progress** or **Done**. Deleted tasks can be restored, and authentication and authorization keep the app secure.

## Features

- User authentication (sign in to access your tasks)
- Authorization to controls what each user can access
- Task list with statuses: To Do, In Progress, Done
- Delete tasks and restore

## Tech Stack

- **Backend:** PHP, Laravel
- **Database:** MySQL
- **Frontend:** HTML, CSS, Tailwind CSS

## Getting Started

### Prerequisites

- PHP and Composer
- MySQL
- Node.js and npm

### Installation

```bash
git clone https://https://github.com/Rabya25/TaskManager/
cd task-manager
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database, then add its name, username and password to the `.env` file (with `DB_CONNECTION=mysql`). Then run:

```bash
php artisan migrate
npm run build
php artisan serve
```

Open http://127.0.0.1:8000 in your browser.

## Author
**Rabya** 
