/*
 * Smart Walking Stick - ESP32 firmware
 *
 * Sends the same JSON as simulator.html to device_api.php, so the server
 * cannot tell a real stick from the simulator.
 *
 * Needs the ArduinoJson library (Library Manager -> "ArduinoJson").
 */

#include <WiFi.h>
#include <HTTPClient.h>
#include <WiFiClientSecure.h>
#include <ArduinoJson.h>

// ========== CHANGE THESE ==========
const char* WIFI_SSID     = "YOUR_WIFI_NAME";
const char* WIFI_PASSWORD = "YOUR_WIFI_PASSWORD";

// Local XAMPP: "http://192.168.1.10/smart%20walking%20stick%202/device_api.php"
// Render:      "https://YOUR-APP.onrender.com/device_api.php"
const char* SERVER_URL = "https://YOUR-APP.onrender.com/device_api.php";

// From the "Manage Devices" page of the dashboard
const char* DEVICE_CODE = "SW001";
const char* DEVICE_KEY  = "PASTE_DEVICE_KEY_HERE";
// ==================================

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

// SOS button
#define SOS_BUTTON  27

// Battery (voltage divider on GPIO 34)
#define BATTERY_PIN 34

const unsigned long SEND_EVERY_MS = 1000;
unsigned long lastSend = 0;
bool sosPending = false;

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
  pinMode(SOS_BUTTON, INPUT_PULLUP);

  analogReadResolution(12);

  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  Serial.print("Connecting to WiFi");
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("\nConnected! IP: " + WiFi.localIP().toString());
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
  float voltage = (raw / 4095.0) * 3.3 * 2;   // assumes a 1:1 voltage divider
  int percent = map(constrain(voltage * 100, 330, 420), 330, 420, 0, 100);
  return constrain(percent, 0, 100);
}

void sendReading(int front, int left, int right, int battery, bool sos) {
  if (WiFi.status() != WL_CONNECTED) return;

  JsonDocument doc;
  doc["device_code"] = DEVICE_CODE;
  doc["device_key"]  = DEVICE_KEY;
  doc["front"]   = front;
  doc["left"]    = left;
  doc["right"]   = right;
  doc["battery"] = battery;
  doc["sos"]     = sos ? 1 : 0;
  doc["fall"]    = 0;   // add an accelerometer (e.g. MPU6050) later
  String body;
  serializeJson(doc, body);

  HTTPClient http;
  WiFiClientSecure secureClient;
  WiFiClient plainClient;

  if (String(SERVER_URL).startsWith("https")) {
    secureClient.setInsecure();   // skip certificate check (fine for a prototype)
    http.begin(secureClient, SERVER_URL);
  } else {
    http.begin(plainClient, SERVER_URL);
  }

  http.addHeader("Content-Type", "application/json");
  int code = http.POST(body);
  Serial.printf("Sent F:%d L:%d R:%d Bat:%d%% SOS:%d -> HTTP %d\n",
                front, left, right, battery, sos, code);
  if (code == 200) {
    sosPending = false;
  }
  http.end();
}

void loop() {
  int front = getDistance(FRONT_TRIG, FRONT_ECHO);
  int left  = getDistance(LEFT_TRIG, LEFT_ECHO);
  int right = getDistance(RIGHT_TRIG, RIGHT_ECHO);

  // Remember an SOS press until the server has received it.
  if (digitalRead(SOS_BUTTON) == LOW) {
    sosPending = true;
  }

  // Vibration feedback runs locally, even without WiFi.
  if (front < 50) {
    analogWrite(LEFT_MOTOR, 200);
    analogWrite(RIGHT_MOTOR, 200);
  } else {
    analogWrite(LEFT_MOTOR,  left < 60 ? 180 : 0);
    analogWrite(RIGHT_MOTOR, right < 60 ? 180 : 0);
  }

  if (millis() - lastSend >= SEND_EVERY_MS || sosPending) {
    lastSend = millis();
    sendReading(front, left, right, getBatteryPercent(), sosPending);
  }

  delay(100);
}
