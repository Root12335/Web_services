# Posts Management API - Day 2 Lab

This Laravel application implements the `API_Lab_2.pdf` assignment with JWT authentication through `tymon/jwt-auth`.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate --seed
php artisan serve
```

The seeder provides a login account:

```text
email: test@example.com
password: password
```

## Endpoints

| Method | URI | Access | Purpose |
| --- | --- | --- | --- |
| POST | `/api/register` | Public | Create a user and receive a JWT |
| POST | `/api/login` | Public | Receive a JWT |
| GET | `/api/posts` | Public | Fetch posts |
| GET | `/api/posts/{id}` | Public | Fetch one post |
| POST | `/api/posts` | Bearer JWT | Create the authenticated user's post |
| PUT | `/api/posts/{id}` | Bearer JWT, owner only | Update a post |
| DELETE | `/api/posts/{id}` | Bearer JWT, owner only | Delete a post |

For protected endpoints, send:

```http
Authorization: Bearer <token>
Accept: application/json
```

Create or update payload:

```json
{
  "title": "My first post",
  "content": "Post content goes here."
}
```

All successful responses contain `success`, `data`, and `message`. Errors contain `success`, `message`, and `errors`, with `401`, `403`, `404`, and `422` responses implemented for the lab cases.

## Test

```bash
php artisan test
```
