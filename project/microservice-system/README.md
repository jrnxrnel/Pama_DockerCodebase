# Room Type Service (System 2 — Microservice)

API-only microservice that manages room types and exposes them as JSON.
Served on **port 81**.

## Features

- `GET /api.php` — full list of room types as JSON
- `GET /api.php?id=N` — single room type as JSON
- Simple management UI (list/add/edit/delete) for the room types,
  also served on port 81
- Consumed by the **Hotel Reservation System** (System 1, port 80) to
  populate its Room Type dropdowns

## API

### `GET http://localhost:81/api.php`

Returns all room types:

```json
{
  "status": "success",
  "count": 4,
  "data": [
    { "id": 1, "name": "Standard Room", "price_per_night": "1800.00", "description": "Queen bed, city view" },
    { "id": 2, "name": "Deluxe Room", "price_per_night": "2800.00", "description": "King bed, balcony" }
  ]
}
```

### `GET http://localhost:81/api.php?id=2`

Returns a single object:

```json
{ "id": 2, "name": "Deluxe Room", "price_per_night": "2800.00", "description": "King bed, balcony" }
```

## Files

| File | Purpose |
|---|---|
| `api.php` | JSON API endpoint (the main deliverable) |
| `index.php` | Management UI (list) |
| `create.php` | Add a room type |
| `update.php` | Edit a room type |
| `delete.php` | Delete a room type |
| `config.php` | DB connection |
| `css/style.css` | Styling |

## Data model (`roomtype_db.room_types`)

`id`, `name`, `price_per_night`, `description`, `created_at`, `updated_at`

## Running

Deployed as part of the multi-container Docker stack:

```bash
docker compose up -d --build
# then:
#   UI:      http://localhost:81
#   API:     http://localhost:81/api.php
```

## Configuration (environment variables)

| Variable | Default | Notes |
|---|---|---|
| `DB_HOST` | `mysql` | MySQL service name on the Docker network |
| `DB_USER` | `appuser` | Least-privilege DB user (see init.sql) |
| `DB_PASS` | `apppass` | |
