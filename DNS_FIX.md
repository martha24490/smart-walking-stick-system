# DNS Fix for Render URL

Your Render site is live. The error:

```text
DNS_PROBE_POSSIBLE
smart-walking-stick-3pdw.onrender.com's DNS address could not be found
```

means your computer/browser cannot resolve the Render domain. The site itself is working.

Your URL:

```text
https://smart-walking-stick-3pdw.onrender.com/login.php
```

Confirmed working DNS result from Google DNS:

```text
smart-walking-stick-3pdw.onrender.com
→ 216.24.57.16
→ 216.24.57.18
```

---

## Option 1 — Chrome Secure DNS (easiest)

1. Open Chrome.
2. Go to:

```text
chrome://settings/security
```

3. Find **Use secure DNS**.
4. Turn it **on**.
5. Choose one of:
   - **With Cloudflare (1.1.1.1)**
   - **With Google (8.8.8.8)**
6. Restart Chrome.
7. Open:

```text
https://smart-walking-stick-3pdw.onrender.com/login.php
```

---

## Option 2 — Change Windows DNS

1. Press `Win + R`.
2. Type:

```text
ncpa.cpl
```

3. Press Enter.
4. Right-click your active connection:
   - Wi-Fi, or
   - Ethernet
5. Click **Properties**.
6. Double-click:

```text
Internet Protocol Version 4 (TCP/IPv4)
```

7. Select:

```text
Use the following DNS server addresses
```

8. Enter:

```text
Preferred DNS server: 1.1.1.1
Alternate DNS server: 8.8.8.8
```

9. Click **OK**.
10. Close the remaining windows.

---

## Flush DNS cache

Open Command Prompt and run:

```cmd
ipconfig /flushdns
```

You should see:

```text
Successfully flushed the DNS Resolver Cache.
```

---

## Test it

In Command Prompt, run:

```cmd
nslookup smart-walking-stick-3pdw.onrender.com
```

If you see either of these addresses, DNS is fixed:

```text
216.24.57.16
216.24.57.18
```

Then open:

```text
https://smart-walking-stick-3pdw.onrender.com/login.php
```

---

## Still not working?

- Try a different browser.
- Try incognito/private mode.
- Try your phone hotspot.
- If you are on school Wi-Fi, the network may be blocking Render. Ask your teacher/IT to allow `onrender.com`.

The Render service status in your logs was **Live**, and the login page was confirmed loading from outside your network.
