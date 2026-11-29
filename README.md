# Smart Walking Stick System

A PHP + MySQL admin dashboard for a smart walking stick IoT school project. It manages users and devices, receives alerts from the stick, and shows dashboards, analytics and reports.

## Pages

- `login.php` — admin login (demo: `admin` / `admin123`)
- `dashboard.php` — counts and system overview
- `users.php` — register/list users
- `devices.php` — register/list walking sticks
- `alerts.php` — view and acknowledge alerts
- `analytics.php` — totals and alert breakdown
- `reports.php` — printable report
- `recieve.php` — JSON API used by the device to submit alerts
- `index2.php` / `application.php` — JSON device/user lists

## Run locally with XAMPP

1. Put this folder in `C:\xampp\htdocs\`.
2. Import `CREATE DATABASE smart_walking_stick;.sql` in phpMyAdmin (or run it in MySQL).
3. Open `http://localhost/smart%20walking%20stick%202/login.php`.

`database.php` uses `localhost`, `root`, no password by default. Override with `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` if needed.

## Deploy to Render with GitHub + free external MySQL

Render deploys straight from GitHub. This repo already has a GitHub remote.

### 1. Create the free MySQL database

1. Go to <https://freedb.tech/> and register.
2. Create a **free MySQL database**.
3. You will get credentials like:

```text
Host:     sql.freedb.tech
Port:     3306
Database: freedb_yourdbname
User:     freedb_youruser
Password: your_password
```

Free databases are deleted after **30 days**. If you need the demo to stay online longer, upgrade FreeDB to the $5/month persistent plan (host becomes `pro.freedb.tech`).

### 2. Push this project to GitHub

```bash
git push origin master
```

### 3. Deploy on Render

1. In Render Dashboard: **New → Blueprint**.
2. Select this GitHub repository and branch `master`.
3. When prompted, fill in:
   - `DB_NAME` — your FreeDB database name
   - `DB_USER` — your FreeDB username
   - `DB_PASS` — your FreeDB password

   `DB_HOST` and `DB_PORT` are already set to `sql.freedb.tech` and `3306`.
4. Click **Apply**.
5. Render builds the Docker image. On startup, `startup.sh` waits for MySQL and runs `init.sql`, which creates the tables and demo data.
6. Open the web service URL and log in with:

```text
admin / admin123
```

### Manual Render setup (instead of Blueprint)

**New → Web Service** from this GitHub repo:

- Runtime: **Docker**
- Plan: **Free** (sleeps after ~15 minutes of inactivity)
- Environment variables:
  - `DB_HOST` = `sql.freedb.tech`
  - `DB_PORT` = `3306`
  - `DB_NAME` = your FreeDB database name
  - `DB_USER` = your FreeDB username
  - `DB_PASS` = your FreeDB password

## Device API

Send JSON to `recieve.php`:

```bash
curl -X POST https://YOUR-APP.onrender.com/recieve.php \
  -H "Content-Type: application/json" \
  -d '{"device_code":"SW001","alert_type":"SOS","message":"Help needed"}'
```

If you set a `DEVICE_API_TOKEN` environment variable on the web service, the device must also send header `X-Device-Token: <token>`.

## Before sharing the demo publicly

- Change the demo admin password.
- Do not use `admin123` for anything real.
- The JSON user/device endpoints are public; only use demo data.
- The login still supports plain-text passwords for compatibility with the original SQL. Prefer replacing the seeded password with a `password_hash()` value.
