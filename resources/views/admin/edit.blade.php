<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Absensi</title>
    <style>
        :root {
            --panel: rgba(10, 18, 31, 0.9);
            --line: rgba(255,255,255,0.12);
            --text: #edf3ff;
            --muted: #9fb0cf;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            padding: 24px;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            background: linear-gradient(180deg, #09111f 0%, #06101b 100%);
        }

        .wrap {
            max-width: 860px;
            margin: 0 auto;
            border-radius: 28px;
            border: 1px solid var(--line);
            background: var(--panel);
            box-shadow: 0 24px 80px rgba(0,0,0,0.28);
            padding: 24px;
            backdrop-filter: blur(20px);
        }

        h1 { margin: 0 0 8px; }
        p { margin: 0 0 20px; color: var(--muted); }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .field { display: flex; flex-direction: column; gap: 8px; }
        .full { grid-column: 1 / -1; }
        label { font-size: 0.92rem; }
        input, textarea, select {
            width: 100%;
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.06);
            color: var(--text);
            padding: 12px 14px;
        }
        textarea { min-height: 110px; }
        .actions { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 18px; }
        button, a {
            border: none;
            border-radius: 999px;
            padding: 12px 16px;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }
        button { background: linear-gradient(135deg, #4ad6a6, #7cc8ff); color: #04111b; }
        a { background: rgba(255,255,255,0.08); color: var(--text); }
        .alert {
            border-radius: 16px;
            padding: 12px 14px;
            margin-bottom: 14px;
            background: rgba(255,112,112,0.1);
            border: 1px solid rgba(255,112,112,0.2);
            color: #ffd1d1;
        }
        .photo {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,0.12);
            margin-top: 6px;
        }
        @media (max-width: 720px) {
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <main class="wrap">
        <h1>Edit Data Absensi</h1>
        <p>Perbarui data siswa, kelas, masjid, koordinat, status, dan catatan.</p>

        @if ($errors->any())
            <div class="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.attendance.update', $record) }}">
            @csrf
            @method('PUT')
            <div class="grid">
                <div class="field">
                    <label for="student_name">Nama siswa</label>
                    <input id="student_name" name="student_name" type="text" value="{{ old('student_name', $record->student_name) }}" required>
                </div>
                <div class="field">
                    <label for="student_class">Kelas</label>
                    <input id="student_class" name="student_class" type="text" value="{{ old('student_class', $record->student_class) }}" required>
                </div>
                <div class="field full">
                    <label for="mosque_name">Masjid</label>
                    <input id="mosque_name" name="mosque_name" type="text" value="{{ old('mosque_name', $record->mosque_name) }}" required>
                </div>
                <div class="field">
                    <label for="latitude">Latitude</label>
                    <input id="latitude" name="latitude" type="text" value="{{ old('latitude', $record->latitude) }}" required>
                </div>
                <div class="field">
                    <label for="longitude">Longitude</label>
                    <input id="longitude" name="longitude" type="text" value="{{ old('longitude', $record->longitude) }}" required>
                </div>
                <div class="field full">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="pending" @selected(old('status', $record->status) === 'pending')>Pending</option>
                        <option value="verified" @selected(old('status', $record->status) === 'verified')>Verified</option>
                        <option value="rejected" @selected(old('status', $record->status) === 'rejected')>Rejected</option>
                    </select>
                </div>
                <div class="field full">
                    <label for="notes">Catatan</label>
                    <textarea id="notes" name="notes">{{ old('notes', $record->notes) }}</textarea>
                </div>
                <div class="field full">
                    <label>Foto tersimpan</label>
                    <a href="{{ asset($record->photo_path) }}" target="_blank" rel="noreferrer">
                        <img class="photo" src="{{ asset($record->photo_path) }}" alt="Foto absensi {{ $record->student_name }}">
                    </a>
                </div>
            </div>

            <div class="actions">
                <button type="submit">Simpan Perubahan</button>
                <a href="{{ route('admin.dashboard') }}">Kembali</a>
            </div>
        </form>
    </main>
</body>
</html>
