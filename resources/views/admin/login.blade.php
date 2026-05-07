<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <style>
        :root {
            --bg: #08111d;
            --panel: rgba(10, 18, 31, 0.9);
            --line: rgba(255, 255, 255, 0.12);
            --text: #edf3ff;
            --muted: #9fb0cf;
            --accent: #7cc8ff;
            --success: #4ad6a6;
            --danger: #ff7070;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top, rgba(124, 200, 255, 0.18), transparent 28%),
                linear-gradient(180deg, #09111f 0%, #07111f 100%);
            padding: 20px;
        }

        .card {
            width: min(100%, 460px);
            border-radius: 28px;
            border: 1px solid var(--line);
            background: var(--panel);
            box-shadow: 0 24px 80px rgba(0, 0, 0, 0.35);
            padding: 28px;
            backdrop-filter: blur(20px);
        }

        h1 { margin: 0 0 10px; font-size: 2rem; }
        p { margin: 0 0 20px; color: var(--muted); line-height: 1.6; }

        .alert {
            margin-bottom: 16px;
            border-radius: 16px;
            padding: 12px 14px;
            border: 1px solid rgba(74,214,166,0.3);
            background: rgba(74,214,166,0.1);
            color: #d8ffef;
        }

        .alert.error {
            border-color: rgba(255,112,112,0.3);
            background: rgba(255,112,112,0.1);
            color: #ffd1d1;
        }

        label { display: block; margin-bottom: 8px; color: #dce6fb; }
        input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(8, 15, 28, 0.85);
            color: var(--text);
            outline: none;
            margin-bottom: 16px;
        }

        input:focus { border-color: rgba(124,200,255,0.75); }

        button {
            width: 100%;
            border: none;
            border-radius: 999px;
            padding: 14px 18px;
            font-weight: 700;
            color: #04111b;
            background: linear-gradient(135deg, #7cc8ff, #4ad6a6);
            cursor: pointer;
        }

        .note {
            margin-top: 16px;
            font-size: 0.9rem;
            color: var(--muted);
            line-height: 1.55;
        }
    </style>
</head>
<body>
    <section class="card">
        <h1>Login Admin</h1>
        <p>Masuk untuk mengatur data absensi siswa yang terkirim dari masjid.</p>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <label for="username">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required>

            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" required>

            <button type="submit">Masuk ke dashboard</button>
        </form>

        <div class="note">
            Gunakan kredensial dari file konfigurasi admin. Halaman publik tetap hanya untuk absensi.
        </div>
    </section>
</body>
</html>
