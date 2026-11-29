# Render Deployment Checklist

## 1. Push to GitHub

In this folder:

```bash
git push origin master
```

## 2. Open Render

Go to:

```text
https://dashboard.render.com/
```

Sign in with GitHub.

## 3. Create Blueprint

Click:

```text
New → Blueprint
```

## 4. Choose repo

Select:

```text
martha24490/smart-walking-stick-system
```

Branch:

```text
master
```

## 5. Enter FreeDB credentials

Fill these 3 prompts:

```text
DB_NAME = your FreeDB database name
DB_USER = your FreeDB username
DB_PASS = your FreeDB password
```

`DB_HOST` and `DB_PORT` are already set in `render.yaml`.

## 6. Apply

Click:

```text
Apply
```

## 7. Wait

Wait until the service status says:

```text
Live
```

## 8. Open the URL

Open the Render URL, for example:

```text
https://smart-walking-stick.onrender.com
```

It should redirect to the login page.

## 9. Login

```text
Username: admin
Password: admin123
```

## 10. Test the device API

```bash
curl -X POST https://YOUR-APP.onrender.com/recieve.php \
  -H "Content-Type: application/json" \
  -d '{"device_code":"SW001","alert_type":"SOS","message":"Help needed"}'
```

Expected response:

```json
{"success":true,"message":"Alert received successfully"}
```

## Problems?

- `Database connection failed` → check `DB_NAME`, `DB_USER`, `DB_PASS` in Render → Environment.
- Slow first load → free Render services sleep after ~15 minutes.
- FreeDB expired → create a new database and update the 3 environment variables.
