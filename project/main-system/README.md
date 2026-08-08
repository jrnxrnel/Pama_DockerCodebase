# Hotel Reservation System (System 1 — Main System)

Full CRUD web app for hotel reservations. Served on **port 80**.

## Features

- **Create** a reservation — the Room Type dropdown is populated **live**
  from the Microservice API (`GET http://nginx:81/api.php`), never
  hardcoded
- **Read / list** all reservations
- **Update** a reservation (same live dropdown, pre-selected)
- **Delete** a reservation
- Output is HTML-escaped everywhere (XSS-safe) and all SQL uses prepared
  statements (SQL-injection-safe)

## Files

| File | Purpose |
|---|---|
| `index.php` | List all reservations (Read) |
| `create.php` | New-reservation form (Create) |
| `update.php` | Edit-reservation form (Update) |
| `delete.php` | Delete a reservation |
| `config.php` | DB connection + `fetch_room_types()` (calls the Microservice API via cURL) |
| `css/style.css` | Styling |

## Data model (`hotel_db.reservations`)

`id`, `guest_name`, `guest_email`, `checkin_date`, `checkout_date`,
`room_type_id`, `room_type_name` (snapshot from the Microservice),
`notes`, `created_at`, `updated_at`

## How it talks to the Microservice

On every load of `create.php` / `update.php`, `config.php` calls:

```
curl GET http://nginx:81/api.php
```

decodes the JSON (`{"status":"success","count":N,"data":[...]}`) and builds
the `<select>` from `data`. If the Microservice is unreachable, the form
still renders with a warning banner instead of breaking.

## Running

This app is deployed as part of the multi-container Docker stack (nginx +
php-fpm + mysql). From the parent repository:

```bash
docker compose up -d --build
# then open http://localhost:80
```

## Configuration (environment variables)

| Variable | Default | Notes |
|---|---|---|
| `DB_HOST` | `mysql` | MySQL service name on the Docker network |
| `DB_USER` | `appuser` | Least-privilege DB user (see init.sql) |
| `DB_PASS` | `apppass` | |
| `MICROSERVICE_API_URL` | `http://nginx:81/api.php` | Internal URL to the Microservice API |
