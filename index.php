<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyek Parkiran Otomatis - Nisa Widiatul Uhya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --bg: #05070a;
            --glass: rgba(255, 255, 255, 0.03);
            --accent: #00d2ff;
            --glow: rgba(0, 210, 255, 0.4);
            --border: rgba(255, 255, 255, 0.1);
            --text: #e0e6ed;
        }

        body {
            background-color: var(--bg);
            background-image: radial-gradient(circle at 50% 50%, #101520 0%, #05070a 100%);
            color: var(--text);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 20px;
        }

        .container { max-width: 1100px; margin: 0 auto; }

        header { text-align: center; margin-bottom: 40px; }
        h1 { color: var(--accent); font-size: 2.5rem; text-transform: uppercase; text-shadow: 0 0 20px var(--glow); margin: 0; }

        .main-layout {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .glass-box {
            background: var(--glass);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.5);
        }

        .panel-title {
            background: rgba(255, 255, 255, 0.07);
            padding: 12px 20px;
            font-size: 0.85rem;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }

        /* Area Video */
        .video-main-display {
            background: #000;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        video { width: 100%; height: 100%; object-fit: cover; }

        .code-display { background: #011627; height: 400px; overflow-y: auto; }
        pre { margin: 0; padding: 20px; color: #d6deeb; font-family: 'Consolas', monospace; font-size: 0.8rem; line-height: 1.5; }

        /* Section Card Universal */
        .section-card {
            background: var(--glass);
            backdrop-filter: blur(15px);
            padding: 30px;
            border-radius: 20px;
            border: 1px solid var(--border);
            margin-bottom: 30px;
        }

        h2 { color: var(--accent); border-bottom: 1px solid var(--border); padding-bottom: 10px; display: flex; align-items: center; gap: 10px; margin-top: 0; }

        /* Tabel Bahan */
        .materials-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .materials-table th { background: rgba(0, 210, 255, 0.1); color: var(--accent); text-align: left; padding: 15px; text-transform: uppercase; font-size: 0.75rem; }
        .materials-table td { padding: 15px; border-bottom: 1px solid var(--border); font-size: 0.9rem; }
        .pin-label { background: var(--accent); color: #000; padding: 2px 8px; border-radius: 4px; font-weight: bold; font-size: 0.75rem; }

        /* Galeri Dokumentasi */
        .media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .media-card {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 15px;
            border: 1px solid var(--border);
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }

        .media-card:hover {
            transform: translateY(-10px);
            border-color: var(--accent);
            box-shadow: 0 0 20px var(--glow);
        }

        .media-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            filter: brightness(0.8);
            transition: 0.3s;
        }

        .media-card:hover img { filter: brightness(1.1); }

        .media-label {
            padding: 15px;
            text-align: center;
            font-size: 0.85rem;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.05);
            color: var(--accent);
        }

        footer { text-align: center; color: #666; padding: 20px; font-size: 0.8rem; }

        @media (max-width: 850px) { .main-layout { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>Smart Parking System</h1>
        <p>Teknik Informatika UNIGHA - Proyek Nisa Widiatul Uhya</p>
    </header>

    <div class="main-layout">
        <!-- Panel Video Utama -->
        <div class="glass-box">
            <div class="panel-title" style="border-bottom: 3px solid var(--accent);">
                <span><i class="fas fa-video"></i> VIDEO DEMONSTRASI ALAT</span>
                <span style="color: #4caf50;"><i class="fas fa-play-circle"></i> AUTO-LOOP</span>
            </div>
            <div class="video-main-display">
                <video controls autoplay muted loop>
                    <source src="vidio.mp4" type="video/mp4">
                </video>
            </div>
        </div>

        <!-- Panel Kode Arduino -->
        <div class="glass-box">
            <div class="panel-title">
                <span>sketch.ino</span>
                <span style="color: #888;">C++</span>
            </div>
            <div class="code-display">
<pre>
#include &lt;Servo.h&gt;

Servo portal;
const int trigPin = 9;
const int echoPin = 10;
const int ledMerah = 7;
const int ledKuning = 8;
const int ledHijau = 4;

long duration;
int distance;

void setup() {
  pinMode(trigPin, OUTPUT);
  pinMode(echoPin, INPUT);
  pinMode(ledMerah, OUTPUT);
  pinMode(ledKuning, OUTPUT);
  pinMode(ledHijau, OUTPUT);

  portal.attach(11);
  portal.write(0); 
  Serial.begin(9600);
}

void loop() {
  digitalWrite(trigPin, LOW);
  delayMicroseconds(2);
  digitalWrite(trigPin, HIGH);
  delayMicroseconds(10);
  digitalWrite(trigPin, LOW);

  duration = pulseIn(echoPin, HIGH);
  distance = duration * 0.034 / 2;

  if (distance < 10) {
    digitalWrite(ledMerah, LOW);
    digitalWrite(ledKuning, HIGH);
    delay(1000);
    portal.write(120);
    digitalWrite(ledKuning, LOW);
    digitalWrite(ledHijau, HIGH);
    delay(3000);
  } else {
    portal.write(0);
    digitalWrite(ledMerah, HIGH);
    digitalWrite(ledKuning, LOW);
    digitalWrite(ledHijau, LOW);
  }
  delay(500);
}
</pre>
            </div>
        </div>
    </div>

    <!-- Detail Bahan -->
    <div class="section-card">
        <h2><i class="fas fa-list-ul"></i> Detail Komponen & Pinout</h2>
        <table class="materials-table">
            <thead>
                <tr>
                    <th>Komponen</th>
                    <th>Fungsi Utama</th>
                    <th>Koneksi Pin</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><b>Arduino Uno R3</b></td>
                    <td>Microcontroller sebagai pengolah data sensor & output.</td>
                    <td>Main Board</td>
                </tr>
                <tr>
                    <td><b>HC-SR04</b></td>
                    <td>Mendeteksi jarak kendaraan masuk.</td>
                    <td><span class="pin-label">9 (Trig)</span> <span class="pin-label">10 (Echo)</span></td>
                </tr>
                <tr>
                    <td><b>Servo SG90</b></td>
                    <td>Penggerak palang portal parkir.</td>
                    <td><span class="pin-label">11 (Signal)</span></td>
                </tr>
                <tr>
                    <td><b>LED 3 Warna</b></td>
                    <td>Indikator status (Berhenti / Tunggu / Jalan).</td>
                    <td><span class="pin-label">7, 8, 4</span></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Dokumentasi Galeri -->
    <div class="section-card">
        <h2><i class="fas fa-images"></i> Dokumentasi Fisik Proyek</h2>
        <div class="media-grid">
            <div class="media-card">
                <img src="foto1.jpeg" alt="Foto Proyek 1">
                <div class="media-label">Tampilan Rangkaian Atas</div>
            </div>
            <div class="media-card">
                <img src="foto2.jpeg" alt="Foto Proyek 2">
                <div class="media-label">Detail Jalur Kabel Jumper</div>
            </div>
            <div class="media-card">
                <img src="foto3.jpeg" alt="Foto Proyek 3">
                <div class="media-label">Uji Coba Sensor Ultrasonik</div>
            </div>
        </div>
    </div>

    <footer>
        &copy; 2026 Nisa Widiatul Uhya - Informatika UNIGHA
    </footer>
</div>

</body>
</html>