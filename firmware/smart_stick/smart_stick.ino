/*
 * Smart Walking Stick - ESP32 firmware
 *
 * A stand-alone stick: no WiFi, no server and no login.
 *  - Three ultrasonic sensors (front, left, right) measure obstacle distance.
 *  - Two vibration motors and a buzzer warn the user about obstacles.
 *  - The SOS button starts a loud alarm on the buzzer; pressing it again stops it.
 *  - The battery level is checked and a warning beep is given when it is low.
 *
 * Uses the same rules as index.html (the stick simulator).
 * Needs the Arduino-ESP32 core 2.0.x or newer (for tone() and analogWrite()).
 */

// Ultrasonic pins
#define FRONT_TRIG 5
#define FRONT_ECHO 18
#define LEFT_TRIG  19
#define LEFT_ECHO  21
#define RIGHT_TRIG 22
#define RIGHT_ECHO 23

// Vibration motors
#define LEFT_MOTOR  25
#define RIGHT_MOTOR 26

// SOS button (to GND, uses the internal pull-up)
#define SOS_BUTTON  27

// Buzzer
#define BUZZER_PIN  32

// Battery (two equal resistors halve the battery voltage into GPIO 34)
#define BATTERY_PIN 34

// Rules shared with the simulator
const int FRONT_LIMIT_CM    = 50;
const int SIDE_LIMIT_CM     = 60;
const int LOW_BATTERY       = 20;   // warn below 20%
const int LOW_BATTERY_RESET = 30;   // warn again only after charging to 30% or more

bool alarmOn = false;
bool lowWarned = false;
bool lastButton = HIGH;
unsigned long lastButtonChange = 0;
unsigned long lastBeep = 0;
unsigned long lastBatteryCheck = 0;
int lastSide = 0;   // 0 none, 1 front, 2 left, 3 right

void setup() {
  Serial.begin(115200);

  pinMode(FRONT_TRIG, OUTPUT);
  pinMode(FRONT_ECHO, INPUT);
  pinMode(LEFT_TRIG, OUTPUT);
  pinMode(LEFT_ECHO, INPUT);
  pinMode(RIGHT_TRIG, OUTPUT);
  pinMode(RIGHT_ECHO, INPUT);

  pinMode(LEFT_MOTOR, OUTPUT);
  pinMode(RIGHT_MOTOR, OUTPUT);
  pinMode(BUZZER_PIN, OUTPUT);
  pinMode(SOS_BUTTON, INPUT_PULLUP);

  analogReadResolution(12);

  // Power-on chirp
  tone(BUZZER_PIN, 880, 150);
  delay(180);
  tone(BUZZER_PIN, 1320, 200);
  Serial.println("Smart walking stick ready");
}

long getDistance(int trig, int echo) {
  digitalWrite(trig, LOW);
  delayMicroseconds(2);
  digitalWrite(trig, HIGH);
  delayMicroseconds(10);
  digitalWrite(trig, LOW);
  long duration = pulseIn(echo, HIGH, 30000); // 30 ms timeout
  if (duration == 0) return 400;              // nothing in range
  return duration * 0.034 / 2;
}

int getBatteryPercent() {
  int raw = analogRead(BATTERY_PIN);
  float voltage = (raw / 4095.0) * 3.3 * 2;   // undo the halving divider
  int percent = map(constrain(voltage * 100, 330, 420), 330, 420, 0, 100);
  return constrain(percent, 0, 100);
}

// Each press of the SOS button switches the alarm on or off.
void checkSosButton() {
  bool reading = digitalRead(SOS_BUTTON);
  if (reading != lastButton && millis() - lastButtonChange > 50) {   // debounce
    lastButtonChange = millis();
    lastButton = reading;
    if (reading == LOW) {
      alarmOn = !alarmOn;
      noTone(BUZZER_PIN);
      Serial.println(alarmOn ? "SOS: alarm ON" : "SOS: alarm OFF");
    }
  }
}

// Siren: alternate 1800 Hz and 1400 Hz every 350 ms.
void soundAlarm() {
  static bool high = false;
  if (millis() - lastBeep >= 350) {
    lastBeep = millis();
    high = !high;
    tone(BUZZER_PIN, high ? 1800 : 1400, 300);
  }
}

// One short sound when a new obstacle direction appears (same as the simulator).
void obstacleSound(int side) {
  if (side == 1) tone(BUZZER_PIN, 2000, 120);       // front: high beep
  else if (side == 2) tone(BUZZER_PIN, 1200, 400);  // left: steady middle tone
  else if (side == 3) tone(BUZZER_PIN, 600, 150);   // right: low beep
}

void checkBattery() {
  if (millis() - lastBatteryCheck < 5000) return;
  lastBatteryCheck = millis();
  int battery = getBatteryPercent();
  if (battery >= LOW_BATTERY_RESET) lowWarned = false;
  if (battery < LOW_BATTERY && !lowWarned && !alarmOn) {
    lowWarned = true;
    tone(BUZZER_PIN, 900, 150);
    delay(250);
    tone(BUZZER_PIN, 900, 150);
    Serial.printf("Low battery: %d%%\n", battery);
  }
}

void loop() {
  checkSosButton();

  int front = getDistance(FRONT_TRIG, FRONT_ECHO);
  int left  = getDistance(LEFT_TRIG, LEFT_ECHO);
  int right = getDistance(RIGHT_TRIG, RIGHT_ECHO);

  // Vibration feedback
  if (front < FRONT_LIMIT_CM) {
    analogWrite(LEFT_MOTOR, 200);
    analogWrite(RIGHT_MOTOR, 200);
  } else {
    analogWrite(LEFT_MOTOR,  left < SIDE_LIMIT_CM ? 180 : 0);
    analogWrite(RIGHT_MOTOR, right < SIDE_LIMIT_CM ? 180 : 0);
  }

  int side = 0;
  if (front < FRONT_LIMIT_CM) side = 1;
  else if (left < SIDE_LIMIT_CM) side = 2;
  else if (right < SIDE_LIMIT_CM) side = 3;

  if (alarmOn) {
    soundAlarm();
  } else if (side != 0 && side != lastSide) {
    obstacleSound(side);
  }
  lastSide = side;

  // Fall detection: add an accelerometer (e.g. MPU6050) later and set alarmOn = true on a fall.

  checkBattery();
  delay(50);
}
