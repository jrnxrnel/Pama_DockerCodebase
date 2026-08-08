# IT302 Final Performance Task
## Multi-Container Web System with Microservices Architecture (Docker)

Two separate systems connected via API:

| System | Folder | Port | Purpose |
|---|---|---|---|
| **System 1 - Main** | `project/main-system/` | **80** | Hotel Reservation System (full CRUD) |
| **System 2 - Microservice** | `project/microservice-system/` | **81** | Room Type Service + `/api.php` (JSON) |

The Main System's **Create** and **Update** forms call the Microservice's
`api.php` (via cURL, server-side, from inside the `php` container) to
populate the **Room Type** dropdown. This is the "systems communicate via
API" requirement — the options are fetched live on every page load, never
hardcoded.

```
 Browser
   │
   ├──> http://localhost:80  ─┐
   │                          │
   └──> http://localhost:81  ─┤
                               ▼
                        ┌─────────────┐
                        │   nginx      │  listens on 80, 81, 443
                        └──────┬───────┘
                               │ fastcgi (port 9000)
                               ▼
                        ┌─────────────┐
                        │    php      │  one PHP-FPM engine, two docroots
                        └──────┬───────┘
                               │
                 ┌─────────────┴─────────────┐
                 ▼                            ▼
         main-system/ (hotel_db)     microservice-system/ (roomtype_db)
                 │                            │
                 └──────────> mysql <─────────┘

   Main System's create.php/update.php --curl--> http://nginx:81/api.php
```

## Services in `docker-compose.yml` (6 total)

1. **nginx** (`nginx:alpine`) - web server, serves both systems; ports **80:80**, **81:81**, **443:443** with a self-signed SSL cert in `nginx/ssl/`
2. **php** - custom image built from `devilbox/php-fpm:8.2-work` in `php/Dockerfile`; not exposed externally
3. **mysql** (`mysql:8.0`) - port **3306:3306**, native password auth; `mysql/init.sql` creates & seeds `hotel_db` + `roomtype_db` on first boot; has a healthcheck so dependent containers wait until it is ready
4. **phpmyadmin** (`phpmyadmin/phpmyadmin`) - port **8080:80**
5. **workspace** (`devilbox/php-fpm:8.2-work`) - dev shell (`docker compose exec workspace sh`), not exposed
6. **redis** (`redis:alpine`) - port **6379:6379**, data persisted to `redis/data/`

The app connects to MySQL as least-privilege user **`appuser`** / `apppass`
(created by `init.sql`, scoped to `hotel_db` + `roomtype_db` only).

## How to run

```bash
docker compose up -d --build
```

Then visit:

- Main System (Hotel): **http://localhost:80**
- Microservice (Room Types + API): **http://localhost:81**
- Raw API output: **http://localhost:81/api.php**
- phpMyAdmin: **http://localhost:8080** (user: `root`, pass: `root`)
- SSL variant: **https://localhost** (self-signed cert warning is expected)

MySQL auto-creates and seeds both databases the first time the container
starts (via `mysql/init.sql`). To re-run it, drop the volume:

```bash
docker compose down -v
docker compose up -d --build
```

> If you get `502 Bad Gateway` right after a `docker compose up` that
> recreated the `php` container, restart nginx once so it re-resolves the
> `php` hostname: `docker compose restart nginx`.

## Testing the integration

1. Go to `http://localhost:81` and add/edit a room type in the Microservice.
2. Go to `http://localhost:80/create.php` — the new/edited room type
   appears in the **Room Type** dropdown immediately, because it's fetched
   live from `http://nginx:81/api.php` on every page load.
3. Submit a reservation — it's saved in `hotel_db.reservations`, storing
   both the `room_type_id` and a snapshot `room_type_name`.

## Where everything is (rubric mapping)

| Rubric expects | Actual location |
|---|---|
| `workspace/main_system/` (Main System) | `project/main-system/` |
| `workspace/microservice/` (Microservice) | `project/microservice-system/` |
| `db_config.php` | `config.php` (one per system) |
| `fetch_api.php` | `fetch_room_types()` inside `config.php` of the main system |
| `read.php` / `index.html` | `index.php` |
| `mysql/init/init.sql` | `mysql/init.sql` |
| `mysql/data/` | MySQL data is kept in a Docker named volume `mysql_data` (safer on Windows than a bind mount) |
| `redis/data/` | `redis/data/` |

## Notes on the internal vs external API URL

- **Browser → Microservice API:** `http://localhost:81/api.php`
- **PHP (inside `php` container) → Microservice API:** `http://nginx:81/api.php`

These are different because the browser is outside the Docker network (it
uses the host-mapped port), while the `php` container talks to `nginx`
directly over the internal `it302_net` bridge network using the service
name `nginx` and the *container's* port 81 — not `localhost`.

## Troubleshooting

| Symptom | Likely cause / fix |
|---|---|
| Dropdown shows "Could not reach the Microservice API" | The `nginx` or `php` container isn't up yet, or `MICROSERVICE_API_URL` can't resolve `nginx` — check `docker compose ps` and `docker compose logs nginx php` |
| `502 Bad Gateway` | `php` container crashed on build, or nginx has a stale IP for the recreated `php` container — check `docker compose logs php`, then `docker compose restart nginx` |
| MySQL connection refused | Give MySQL a few seconds to initialize on first boot; the healthcheck now waits for it automatically |
| Port already in use (80/81/3306/8080) | Another local service is bound to that port — stop it or change the host-side port mapping in `docker-compose.yml` |
| Changes to `mysql/init.sql` not applied | It only runs on a fresh volume — run `docker compose down -v` first |
| SSL warning on `https://localhost` | Expected — `nginx/ssl/selfsigned.crt` is a self-signed cert for local dev only |
