# Smart Walking Stick

A smart walking stick for people with visual impairment and older adults, with a browser-based simulator of the stick. There is no monitoring dashboard, no database and no login.

## What the stick does

- **Obstacle detection:** front, left and right ultrasonic sensors.
- **Vibration feedback:** an obstacle closer than 50 cm in front drives both motors strongly; closer than 60 cm on the left or right drives that side's motor.
- **Sound feedback:** fast high beeps (front), a steady middle tone (left), slow low beeps (right).
- **SOS / fall alarm:** the SOS button (or a detected fall) sounds a loud siren on the buzzer to attract people nearby. Pressing SOS again stops it.
- **Battery:** a warning beep below 20%, re-armed after charging to 30% or more.

## Files

- `index.html`: the stick simulator (works offline in any browser; no server code)
- `firmware/smart_stick/smart_stick.ino`: ESP32 firmware for the real stick, using the same rules
- `Dockerfile`, `startup.sh`, `apache.conf`, `render.yaml`: hosting on Render

## Run locally

Open `index.html` in a browser, or with XAMPP open `http://localhost/smart%20walking%20stick%202/`.

## Online

<https://www.smartstick.online> (Render, deployed from the `master` branch).

## ESP32 wiring

| Component | ESP32 pin(s) |
|---|---|
| Front ultrasonic sensor | TRIG 5, ECHO 18 |
| Left ultrasonic sensor | TRIG 19, ECHO 21 |
| Right ultrasonic sensor | TRIG 22, ECHO 23 |
| Left vibration motor | 25 (PWM) |
| Right vibration motor | 26 (PWM) |
| SOS push button | 27 (to GND, internal pull-up) |
| Buzzer | 32 |
| Battery voltage divider (two equal resistors) | 34 (analogue) |
