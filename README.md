# Library Management REST API

REST API for managing books and categories, built with Laravel and Laravel Sanctum.

## Features

- Token authentication: register, login, profile, logout
- Categories CRUD
- Books CRUD (title, author, price, category)
- Category has many books, book belongs to one category
- Categories and books endpoints protected by Sanctum

## Tech stack

- PHP 8 / Laravel
- MySQL
- Laravel Sanctum

## Installation

git clone https://github.com/FilopaterRaafat/Library-API.git
cd Library-API
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve

## API Endpoints

### Authentication

| Method | Endpoint | Description |
| --- | --- | --- |
| POST | /api/register | Create a new account |
| POST | /api/login | Log in and receive a token |
| GET | /api/profile | Get the authenticated user |
| POST | /api/logout | Revoke the current token |

### Categories (Bearer token required)

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | /api/categories | List all categories |
| POST | /api/categories | Create a category |
| GET | /api/categories/{id} | Show one category |
| PUT | /api/categories/{id} | Update a category |
| DELETE | /api/categories/{id} | Delete a category |

### Books (Bearer token required)

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | /api/books | List all books |
| POST | /api/books | Create a book |
| GET | /api/books/{id} | Show one book |
| PUT | /api/books/{id} | Update a book |
| DELETE | /api/books/{id} | Delete a book |

## Authentication

Send the token with every protected request:
| GET | /api/user | Get the authenticated user |
Authorization: Bearer YOUR_TOKEN
