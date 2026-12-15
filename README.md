# Library Management REST API

A REST API for a small library, built with Laravel and Laravel Sanctum. Books and categories are managed over HTTP with token authentication, and a Postman collection covers every endpoint. API only, no frontend.

## Features

- Token authentication with Sanctum: register, login, profile, logout (logout revokes the current token)
- Categories CRUD (name; the table also has a nullable `description` column)
- Books CRUD (title, author, price, category)
- Category has many books, book belongs to one category
- Related records are loaded in the responses: books come back with their category, categories come back with their books
- Validation on every write: required fields, unique email, password confirmed and at least 8 characters, `category_id` must exist, price must be 0 or more
- Deleting a category also deletes its books (foreign key cascade)
- Postman collection with all 15 requests, ready to import

## Tech stack

- PHP 8.3 / Laravel 13
- Laravel Sanctum 4 (personal access tokens)
- SQLite by default, MySQL supported
- Postman

## Getting started

```bash
git clone https://github.com/FilopaterRaafat/Library-API.git
cd Library-API

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The API runs at `http://127.0.0.1:8000/api`. `.env.example` defaults to SQLite, so no database setup is needed. The seeder creates 4 categories (Fiction, Science, History, Technology) with 3 books each.

To use MySQL, create a database and set:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_api
DB_USERNAME=root
DB_PASSWORD=
```

Then run `php artisan migrate --seed` again.
## Endpoints

### Auth

| Method | Endpoint | Description |
| --- | --- | --- |
| POST | `/api/register` | Create an account, returns the user and a token (201) |
| POST | `/api/login` | Log in, returns the user and a token (401 on wrong credentials) |
| GET | `/api/profile` | Get the authenticated user |
| GET | `/api/user` | Get the authenticated user |
| POST | `/api/logout` | Revoke the current token |

`/api/profile`, `/api/user` and `/api/logout` need a Bearer token.

### Categories (Bearer token required)

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | `/api/categories` | List all categories with their books |
| POST | `/api/categories` | Create a category |
| GET | `/api/categories/{id}` | Show one category with its books |
| PUT | `/api/categories/{id}` | Update a category |
| DELETE | `/api/categories/{id}` | Delete a category and its books |

### Books (Bearer token required)

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | `/api/books` | List all books with their category |
| POST | `/api/books` | Create a book |
| GET | `/api/books/{id}` | Show one book with its category |
| PUT | `/api/books/{id}` | Update a book |
| DELETE | `/api/books/{id}` | Delete a book |

Request bodies:

`POST /api/categories`

```json
{ "name": "Fiction" }
```

`POST /api/books`

```json
{ "title": "Clean Code", "author": "Robert C. Martin", "price": 250, "category_id": 1 }
```

`PUT` takes the same fields as `POST`. Delete requests return `{"message": "Deleted"}`.

## Authentication

Log in and take the token from the response:

```bash
curl -X POST http://127.0.0.1:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"you@example.com","password":"password123"}'
```

```json
{ "user": { "id": 1, "name": "...", "email": "..." }, "token": "1|..." }
```

Send it with every protected request:

```
Authorization: Bearer YOUR_TOKEN
```

## Postman

Import `library-api.postman_collection.json`, then:

1. Set `baseUrl` to `http://127.0.0.1:8000/api` (or `http://localhost/library-api/public/api` under XAMPP in `htdocs`).
2. Run **Auth > Register** or **Auth > Login** and copy the returned token.
3. Paste it into the `token` collection variable. Every protected request uses it as a Bearer token.
4. For Show, Update and Delete, set `categoryId` or `bookId` to an existing id.

## Project structure

```
app/Http/Controllers/AuthController.php      register, login, profile, logout
app/Http/Controllers/CategoryController.php  category CRUD
app/Http/Controllers/BookController.php      book CRUD
app/Models                                   Book, Category, User
routes/api.php                               all API routes
database/migrations                          users, personal_access_tokens, categories, books
database/seeders/DatabaseSeeder.php          4 categories, 3 books each
library-api.postman_collection.json          Postman collection
```

## Author

Filopater Raafat
- GitHub: https://github.com/FilopaterRaafat
- LinkedIn: https://www.linkedin.com/in/filopater-raafat-61664b20b
