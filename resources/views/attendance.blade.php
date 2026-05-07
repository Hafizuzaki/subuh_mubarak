<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Subuh Jamaah</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #07111f;
            --panel: rgba(10, 19, 34, 0.84);
            --panel-soft: rgba(255, 255, 255, 0.06);
            --line: rgba(255, 255, 255, 0.12);
            --text: #edf3ff;
            --muted: #aab8d4;
            --accent: #4ad6a6;
            --accent-2: #7cc8ff;
            --danger: #ff7070;
            --shadow: 0 24px 80px rgba(0, 0, 0, 0.35);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(74, 214, 166, 0.18), transparent 30%),
                radial-gradient(circle at top right, rgba(124, 200, 255, 0.18), transparent 26%),
                linear-gradient(180deg, #09111f 0%, #07111f 45%, #050b14 100%);
            color: var(--text);
            min-height: 100vh;
        }

        .wrap {
            max-width: 980px;
            margin: 0 auto;
            padding: 20px;
        }

        .panel {
            border: 1px solid var(--line);
            background: var(--panel);
            border-radius: 24px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .panel .brand {
            border: none;
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            background: linear-gradient(180deg, rgba(255,255,255,0.01), transparent);
            border-radius: 0;
            min-height: auto;
        }

        .panel .card {
            border: none;
            background: transparent;
            padding: 20px;
            border-radius: 0;
        }

        .brand, .card, .stats, .feature {
            border: 1px solid var(--line);
            background: var(--panel);
            box-shadow: var(--shadow);
            backdrop-filter: blur(20px);
        }

        .brand {
            border-radius: 28px;
            padding: 30px;
            position: relative;
            overflow: hidden;
            min-height: 100%;
        }

        .brand::after {
            content: "";
            position: absolute;
            inset: auto -120px -120px auto;
            width: 280px;
            height: 280px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(74,214,166,0.22), transparent 70%);
            pointer-events: none;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255,255,255,0.06);
            border: 1px solid var(--line);
            color: var(--muted);
            font-size: 13px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .brand-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .admin-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 16px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.14);
            background: rgba(255,255,255,0.06);
            color: var(--text);
            text-decoration: none;
            font-weight: 700;
            white-space: nowrap;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .admin-link:hover {
            transform: translateY(-1px);
            background: rgba(255,255,255,0.1);
        }

        h1 {
            margin: 18px 0 14px;
            font-size: clamp(2.5rem, 5vw, 4.7rem);
            line-height: 0.95;
            letter-spacing: -0.05em;
        }

        .card {
            border-radius: 28px;
            padding: 26px;
        }

        .card h2 {
            margin: 0 0 8px;
            font-size: 1.6rem;
        }

        .card p.sub {
            margin: 0 0 20px;
            color: var(--muted);
            line-height: 1.6;
        }

        .alert {
            border-radius: 18px;
            padding: 14px 16px;
            margin-bottom: 18px;
            border: 1px solid rgba(74,214,166,0.3);
            background: rgba(74,214,166,0.1);
            color: #d8ffef;
        }

        .alert.error {
            border-color: rgba(255,112,112,0.3);
            background: rgba(255,112,112,0.1);
            color: #ffd1d1;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .field { display: flex; flex-direction: column; gap: 8px; }
        .field.full { grid-column: 1 / -1; }
        label { font-size: 0.92rem; color: #dce6fb; }
        input, textarea {
            width: 100%;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(8, 15, 28, 0.85);
            color: var(--text);
            padding: 14px 16px;
            outline: none;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        textarea { min-height: 104px; resize: vertical; }
        input:focus, textarea:focus { border-color: rgba(74,214,166,0.75); transform: translateY(-1px); }

        .hint {
            color: var(--muted);
            font-size: 0.88rem;
            line-height: 1.45;
        }

        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        button, .ghost {
            border: none;
            border-radius: 999px;
            padding: 12px 16px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.18s ease, opacity 0.18s ease;
        }

        button:hover, .ghost:hover { transform: translateY(-1px); }

        .primary {
            background: linear-gradient(135deg, #4ad6a6, #7cc8ff);
            color: #04111b;
        }

        .ghost {
            background: rgba(255,255,255,0.08);
            color: var(--text);
            border: 1px solid rgba(255,255,255,0.12);
        }

        .photo-preview {
            margin-top: 12px;
            border-radius: 18px;
            overflow: hidden;
            border: 1px dashed rgba(255,255,255,0.18);
            min-height: 140px;
            display: grid;
            place-items: center;
            color: var(--muted);
            background: rgba(255,255,255,0.03);
        }

        .photo-preview img {
            width: 100%;
            height: auto;
            max-height: 360px;
            object-fit: cover;
            display: none;
        }

        .photo-preview span { padding: 20px; text-align: center; }

        .footer-note {
            margin-top: 18px;
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.55;
        }

        .error-list {
            margin: 0;
            padding-left: 18px;
        }

        @media (max-width: 980px) {
            .form-grid { grid-template-columns: 1fr; }
            .card { padding: 18px; }
            .brand { padding: 18px; }
        }

        @media (max-width: 640px) {
            .wrap { padding: 14px; }
            h1 { font-size: 1.8rem; }
            .panel { border-radius: 18px; }
            .photo-preview { min-height: 180px; }
            .photo-preview img { max-height: 280px; }
            .actions { flex-direction: column-reverse; }
            .actions button, .actions .ghost { width: 100%; }
            input, textarea { padding: 14px; font-size: 15px; }
        }
    </style>
</head>
<body>
    <main class="wrap">
        <section class="panel">
            <div class="brand">
                <div class="brand-header">
                    <div class="eyebrow">Absensi Subuh Berjamaah</div>
                    <a href="{{ route('admin.login') }}" class="admin-link">Login Admin</a>
                </div>
                <h1>Data hadir siswa langsung dari masjid.</h1>
            </div>

            <div class="card">
                <h2>Form Absensi</h2>
                <p class="sub">Isi data saat siswa sudah ada di masjid. Koordinat akan dipakai untuk memvalidasi lokasi absensi.</p>

                @if (session('success'))
                    <div class="alert">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert error">
                        <strong>Periksa kembali data berikut:</strong>
                        <ul class="error-list">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('attendance.store') }}" enctype="multipart/form-data" id="attendance-form">
                    @csrf
                    <div class="form-grid">
                        <div class="field">
                            <label for="student_name">Nama siswa</label>
                            <input id="student_name" name="student_name" type="text" value="{{ old('student_name') }}" placeholder="Contoh: Muhammad Faiz" required>
                        </div>
                        <div class="field">
                            <label for="student_class">Kelas / Rombel</label>
                            <input id="student_class" name="student_class" type="text" value="{{ old('student_class') }}" placeholder="Contoh: X IPA 1" required>
                        </div>
                        <div class="field full">
                            <label for="mosque_name">Nama masjid</label>
                            <input id="mosque_name" name="mosque_name" type="text" value="{{ old('mosque_name') }}" placeholder="Contoh: Masjid Al-Hikmah" required>
                        </div>
                        <div class="field">
                            <label for="latitude">Latitude</label>
                            <input id="latitude" name="latitude" type="text" value="{{ old('latitude') }}" placeholder="Klik tombol lokasi untuk mengisi" required>
                        </div>
                        <div class="field">
                            <label for="longitude">Longitude</label>
                            <input id="longitude" name="longitude" type="text" value="{{ old('longitude') }}" placeholder="Klik tombol lokasi untuk mengisi" required>
                        </div>
                        <div class="field full">
                            <label for="photo">Upload foto</label>
                            <input id="photo" name="photo" type="file" accept="image/*" required>
                            <div class="hint">Foto dipakai untuk melihat bukti absensi dan masjid tempat siswa berjamaah.</div>
                            <div class="photo-preview" id="photo-preview">
                                <span>Preview foto akan muncul di sini.</span>
                                <img id="photo-image" alt="Preview foto absensi">
                            </div>
                        </div>
                        <div class="field full">
                            <label for="notes">Catatan tambahan</label>
                            <textarea id="notes" name="notes" placeholder="Opsional, misalnya nama imam, jamaah, atau keterangan lain">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <div class="actions">
                        <button type="button" class="ghost" id="get-location">Ambil titik koordinat dari perangkat</button>
                        <button type="submit" class="primary">Kirim absensi</button>
                    </div>

                    <p class="footer-note" id="location-status">
                        Lokasi belum diambil. Tekan tombol koordinat saat sudah berada di masjid.
                    </p>
                </form>
            </div>
        </section>
    </main>

    <script>
        const locationStatus = document.getElementById('location-status');
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');
        const getLocationButton = document.getElementById('get-location');
        const photoInput = document.getElementById('photo');
        const photoPreview = document.getElementById('photo-preview');
        const photoImage = document.getElementById('photo-image');
        const photoPlaceholder = photoPreview.querySelector('span');

        getLocationButton.addEventListener('click', () => {
            if (!navigator.geolocation) {
                locationStatus.textContent = 'Browser tidak mendukung pengambilan lokasi.';
                return;
            }

            locationStatus.textContent = 'Sedang mengambil koordinat...';
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    latitudeInput.value = position.coords.latitude.toFixed(7);
                    longitudeInput.value = position.coords.longitude.toFixed(7);
                    locationStatus.textContent = `Koordinat berhasil diambil: ${latitudeInput.value}, ${longitudeInput.value}`;
                },
                (error) => {
                    locationStatus.textContent = `Gagal mengambil lokasi: ${error.message}`;
                },
                {
                    enableHighAccuracy: true,
                    timeout: 12000,
                    maximumAge: 0,
                }
            );
        });

        photoInput.addEventListener('change', () => {
            const file = photoInput.files && photoInput.files[0];

            if (!file) {
                photoImage.style.display = 'none';
                photoPlaceholder.style.display = 'block';
                return;
            }

            const reader = new FileReader();
            reader.onload = (event) => {
                photoImage.src = event.target.result;
                photoImage.style.display = 'block';
                photoPlaceholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        });
    </script>
</body>
</html>
