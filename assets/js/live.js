/*
 * Live updates for admin pages: polls live.php, refreshes device readings and
 * counters, and beeps + shows a banner when a new alert arrives.
 */
(function () {
    const POLL_MS = 2000;
    let lastAlertId = null;
    let audioCtx = null;

    // Browsers only allow sound after the user has clicked the page once.
    document.addEventListener("click", function () {
        try {
            audioCtx = audioCtx || new (window.AudioContext || window.webkitAudioContext)();
            audioCtx.resume();
        } catch (e) {}
    });

    function tone(freq, start, length) {
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = "square";
        osc.frequency.value = freq;
        gain.gain.value = 0.12;
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        const t = audioCtx.currentTime + start;
        osc.start(t);
        gain.gain.exponentialRampToValueAtTime(0.01, t + length);
        osc.stop(t + length);
    }

    function beep(urgent) {
        if (!audioCtx || audioCtx.state !== "running") return;
        if (urgent) {
            tone(1800, 0, 0.25);
            tone(1400, 0.3, 0.25);
            tone(1800, 0.6, 0.4);
        } else {
            tone(900, 0, 0.3);
        }
    }

    function showBanner(alert) {
        let banner = document.getElementById("live-banner");
        if (!banner) {
            banner = document.createElement("a");
            banner.id = "live-banner";
            banner.href = "alerts.php";
            document.body.appendChild(banner);
        }
        banner.className = "live-banner " + (alert.severity === "Urgent" ? "urgent" : "warning");
        banner.textContent = "New alert: " + alert.alert_type + " from " +
            (alert.device_code || "unknown device") + " - click to view";
        banner.style.display = "block";
    }

    function setText(selector, value) {
        document.querySelectorAll(selector).forEach(function (el) {
            el.textContent = value;
        });
    }

    function cm(value) {
        return value === null ? "-" : value + " cm";
    }

    function updateDevices(devices) {
        devices.forEach(function (d) {
            const row = document.querySelector('tr[data-device-id="' + d.id + '"]');
            if (!row) return;
            const field = function (name) { return row.querySelector('[data-field="' + name + '"]'); };
            const status = field("online");
            if (status) {
                status.textContent = d.online ? "Online" : "Offline";
                status.className = "badge " + (d.online ? "online" : "offline");
            }
            if (field("front")) field("front").textContent = cm(d.front_cm);
            if (field("left")) field("left").textContent = cm(d.left_cm);
            if (field("right")) field("right").textContent = cm(d.right_cm);
            if (field("battery")) field("battery").textContent = d.battery_percent + "%";
            if (field("last_seen")) field("last_seen").textContent = d.last_seen || "Not connected";
        });
    }

    async function poll() {
        let data;
        try {
            const res = await fetch("live.php", { cache: "no-store" });
            if (res.status === 401) {
                clearInterval(timer);
                return;
            }
            data = await res.json();
        } catch (e) {
            return;
        }
        if (!data.success) return;

        setText('[data-live="pending"]', data.pending_alerts);
        setText('[data-live="online"]', data.online_devices);
        updateDevices(data.devices);

        const latest = data.latest_alert;
        const latestId = latest ? Number(latest.id) : 0;
        if (lastAlertId !== null && latestId > lastAlertId) {
            beep(latest.severity === "Urgent");
            showBanner(latest);
            if (document.body.dataset.page === "alerts") {
                setTimeout(function () { location.reload(); }, 1500);
            }
        }
        lastAlertId = latestId;
    }

    const timer = setInterval(poll, POLL_MS);
    poll();
})();
