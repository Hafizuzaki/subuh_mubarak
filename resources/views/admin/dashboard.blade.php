<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Absensi</title>
    <style>
        :root {
            --bg: #06101b;
            --panel: rgba(10, 18, 31, 0.9);
            --panel-soft: rgba(255,255,255,0.05);
            --line: rgba(255,255,255,0.12);
            --text: #edf3ff;
            --muted: #9fb0cf;
            --accent: #4ad6a6;
            --accent-2: #7cc8ff;
            --warn: #ffd36a;
            --danger: #ff7070;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(74,214,166,0.14), transparent 26%),
                radial-gradient(circle at top right, rgba(124,200,255,0.14), transparent 24%),
                linear-gradient(180deg, #09111f 0%, #06101b 100%);
        }

        .wrap { max-width: 1400px; margin: 0 auto; padding: 24px 18px 40px; }
        .topbar {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            margin-bottom: 22px;
            padding: 18px 20px;
            border: 1px solid var(--line);
            background: var(--panel);
            border-radius: 24px;
            box-shadow: 0 24px 80px rgba(0, 0, 0, 0.28);
            backdrop-filter: blur(20px);
        }

        .topbar h1 { margin: 0; font-size: 1.8rem; }
        .topbar p { margin: 6px 0 0; color: var(--muted); }

        .logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 999px;
            padding: 12px 18px;
            background: rgba(255,255,255,0.08);
            color: var(--text);
            text-decoration: none;
            font-weight: 700;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .stat {
            padding: 18px;
            border-radius: 22px;
            border: 1px solid var(--line);
            background: var(--panel);
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.18);
        }

        .stat .label { color: var(--muted); font-size: 0.88rem; }
        .stat .value { margin-top: 10px; font-size: 1.8rem; font-weight: 800; }

        .section {
            border: 1px solid var(--line);
            background: var(--panel);
            border-radius: 24px;
            padding: 18px;
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.18);
            overflow: hidden;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            align-items: center;
            margin-bottom: 16px;
        }

        .section-header h2 { margin: 0; font-size: 1.3rem; }
        .section-header .sub { margin: 6px 0 0; color: var(--muted); }

        .toolbar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

        .export {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 999px;
            background: rgba(74,214,166,0.15);
            border: 1px solid rgba(74,214,166,0.25);
            color: #d8ffef;
            text-decoration: none;
            font-weight: 700;
        }

        .class-group {
            margin-top: 18px;
            border-radius: 20px;
            border: 2px solid rgba(74,214,166,0.2);
            background: linear-gradient(135deg, rgba(74,214,166,0.06), rgba(124,200,255,0.04));
            overflow: hidden;
        }

        .class-group:first-of-type {
            margin-top: 0;
        }

        .class-title {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            padding: 16px 18px;
            cursor: pointer;
            background: linear-gradient(90deg, rgba(74,214,166,0.12), rgba(124,200,255,0.08));
            border-bottom: 1px solid rgba(255,255,255,0.06);
            user-select: none;
            transition: background 0.2s ease;
        }

        .class-title:hover {
            background: linear-gradient(90deg, rgba(74,214,166,0.16), rgba(124,200,255,0.12));
        }

        .class-title h3 {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 800;
            color: #d8ffef;
            letter-spacing: -0.02em;
        }

        .class-meta {
            color: var(--muted);
            font-size: 0.85rem;
            background: rgba(255,255,255,0.08);
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 600;
        }

        .class-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: rgba(74,214,166,0.2);
            color: var(--accent);
            font-weight: 700;
            font-size: 1.1rem;
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .class-group.collapsed .class-toggle {
            transform: rotate(-90deg);
        }

        .class-group:hover .class-toggle {
            background: rgba(74,214,166,0.3);
        }

        .class-items {
            padding: 12px;
            max-height: 2000px;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }

        .class-group.collapsed .class-items {
            max-height: 0;
            padding: 0 12px;
        }

        .attendance-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .attendance-item {
            margin-bottom: 10px;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
            overflow: hidden;
            background: rgba(255,255,255,0.02);
            transition: background 0.2s ease;
        }

        .attendance-item:hover {
            background: rgba(255,255,255,0.04);
        }

        .item-header {
            padding: 14px 18px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .item-header:hover {
            background: rgba(255,255,255,0.03);
        }

        .item-name {
            flex: 1;
            font-weight: 700;
            font-size: 1.05rem;
        }

        .item-status {
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .item-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 6px;
            background: rgba(74,214,166,0.15);
            color: var(--accent);
            font-weight: 700;
            user-select: none;
            transition: transform 0.2s ease;
        }

        .attendance-item.expanded .item-toggle {
            transform: rotate(180deg);
        }

        .item-detail {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease, padding 0.3s ease;
        }

        .attendance-item.expanded .item-detail {
            max-height: 800px;
            padding: 16px 18px 14px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 16px;
        }

        .detail-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .detail-label {
            font-size: 0.82rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .detail-value {
            font-weight: 600;
        }

        .detail-photo {
            margin-bottom: 16px;
            text-align: center;
        }

        .detail-photo img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.12);
        }

        .detail-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .alert {
            border-radius: 16px;
            padding: 12px 14px;
            margin-bottom: 14px;
            border: 1px solid rgba(74,214,166,0.3);
            background: rgba(74,214,166,0.1);
            color: #d8ffef;
        }

        table { width: 100%; border-collapse: collapse; }
        thead th {
            text-align: left;
            font-size: 0.84rem;
            color: var(--muted);
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 14px 12px;
            border-bottom: 1px solid var(--line);
        }

        tbody td {
            padding: 16px 12px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            vertical-align: top;
        }

        tbody tr:hover { background: rgba(255,255,255,0.02); }

        .student { font-weight: 700; }
        .muted { color: var(--muted); font-size: 0.92rem; line-height: 1.5; }
        .badge {
            display: inline-flex;
            padding: 7px 12px;
            border-radius: 999px;
            font-weight: 700;
            font-size: 0.82rem;
        }
        .badge.pending { background: rgba(255, 211, 106, 0.14); color: #ffe7a5; }
        .badge.verified { background: rgba(74, 214, 166, 0.14); color: #b7ffe1; }
        .badge.rejected { background: rgba(255, 112, 112, 0.14); color: #ffcbcb; }

        .photo {
            width: 84px;
            height: 84px;
            border-radius: 18px;
            object-fit: cover;
            display: block;
            border: 1px solid rgba(255,255,255,0.12);
        }

        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            min-width: 180px;
            align-items: center;
        }

        .actions form {
            display: inline-flex;
            gap: 8px;
            flex-wrap: wrap;
            margin: 0;
        }

        select, button, .link {
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.06);
            color: var(--text);
            padding: 10px 12px;
            font: inherit;
        }

        button { cursor: pointer; font-weight: 700; }
        .link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-weight: 700;
        }

        .danger {
            background: rgba(255,112,112,0.15);
            color: #ffd1d1;
        }

        .edit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 76px;
            padding: 12px 16px;
            background: rgba(124,200,255,0.15);
            color: #dff1ff;
            text-decoration: none;
            border: 1px solid rgba(124,200,255,0.22);
            border-radius: 14px;
            font-weight: 700;
        }

        .danger,
        .edit {
            line-height: 1;
        }

        .table-wrap {
            overflow-x: auto;
            border-radius: 18px;
        }

        .pagination {
            margin-top: 16px;
            color: var(--muted);
        }

        .empty {
            padding: 28px;
            color: var(--muted);
            text-align: center;
            border: 1px dashed rgba(255,255,255,0.12);
            border-radius: 18px;
        }

        @media (max-width: 1100px) {
            .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .detail-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 760px) {
            .topbar, .section-header { flex-direction: column; align-items: flex-start; }
            .grid { grid-template-columns: 1fr; }
            .item-header { flex-direction: column; align-items: flex-start; }
            .item-status { width: 100%; }
        }
    </style>
</head>
<body>
    <main class="wrap">
        <header class="topbar">
            <div>
                <h1>Dashboard Admin Absensi Subuh</h1>
                <p>Kelola data masuk dari siswa yang melakukan absensi langsung di masjid.</p>
            </div>

            <div class="toolbar">
                <a href="{{ route('admin.export') }}" class="export">Export Excel</a>
                <a href="{{ route('admin.export.pdf') }}" class="export" style="background: rgba(124,200,255,0.12); border-color: rgba(124,200,255,0.2); color: #dff1ff;">Export PDF</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="logout">Keluar</button>
                </form>
            </div>
        </header>

        @if (session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <section class="grid">
            <div class="stat">
                <div class="label">Total data</div>
                <div class="value">{{ $summary['total'] }}</div>
            </div>
            <div class="stat">
                <div class="label">Menunggu verifikasi</div>
                <div class="value">{{ $summary['pending'] }}</div>
            </div>
            <div class="stat">
                <div class="label">Terverifikasi</div>
                <div class="value">{{ $summary['verified'] }}</div>
            </div>
            <div class="stat">
                <div class="label">Ditolak</div>
                <div class="value">{{ $summary['rejected'] }}</div>
            </div>
        </section>

        <section class="section">
            <div class="section-header">
                <div>
                    <h2>Data Absensi Masuk</h2>
                    <p class="sub">Klik nama siswa untuk melihat detail absensi lengkap.</p>
                </div>
            </div>

            @forelse ($records as $className => $classRecords)
                <div class="class-group" data-class="{{ $className }}">
                    <div class="class-title" onclick="toggleClassGroup(this)">
                        <div style="flex: 1;">
                            <h3>{{ $className }}</h3>
                        </div>
                        <div class="class-meta">{{ $classRecords->count() }} siswa</div>
                        <div class="class-toggle">▼</div>
                    </div>

                    <div class="class-items">
                        <ul class="attendance-list">
                            @foreach ($classRecords as $record)
                                <li class="attendance-item" data-record-id="{{ $record->id }}">
                                    <div class="item-header" onclick="toggleDetail(this)">
                                        <div class="item-name">{{ $record->student_name }}</div>
                                        <div class="item-status">
                                            <span class="badge {{ $record->status }}">{{ ucfirst($record->status) }}</span>
                                        </div>
                                        <div class="item-toggle">▼</div>
                                    </div>

                                    <div class="item-detail">
                                        <div class="detail-photo">
                                            <a href="{{ asset($record->photo_path) }}" target="_blank" rel="noreferrer">
                                                <img src="{{ asset($record->photo_path) }}" alt="Foto absensi {{ $record->student_name }}">
                                            </a>
                                        </div>

                                        <div class="detail-grid">
                                            <div class="detail-field">
                                                <div class="detail-label">Nama Siswa</div>
                                                <div class="detail-value">{{ $record->student_name }}</div>
                                            </div>
                                            <div class="detail-field">
                                                <div class="detail-label">Kelas</div>
                                                <div class="detail-value">{{ $record->student_class }}</div>
                                            </div>
                                            <div class="detail-field">
                                                <div class="detail-label">Masjid</div>
                                                <div class="detail-value">{{ $record->mosque_name }}</div>
                                            </div>
                                            <div class="detail-field">
                                                <div class="detail-label">Koordinat</div>
                                                <div class="detail-value">
                                                    <a class="link" href="https://www.google.com/maps?q={{ $record->latitude }},{{ $record->longitude }}" target="_blank" rel="noreferrer">
                                                        {{ $record->latitude }}, {{ $record->longitude }}
                                                    </a>
                                                </div>
                                            </div>
                                            @if ($record->notes)
                                                <div class="detail-field" style="grid-column: 1 / -1;">
                                                    <div class="detail-label">Catatan</div>
                                                    <div class="detail-value">{{ $record->notes }}</div>
                                                </div>
                                            @endif
                                            <div class="detail-field">
                                                <div class="detail-label">Waktu Absensi</div>
                                                <div class="detail-value">{{ $record->created_at->format('d M Y H:i:s') }}</div>
                                            </div>
                                            <div class="detail-field">
                                                <div class="detail-label">Status</div>
                                                <div class="detail-value">
                                                    <span class="badge {{ $record->status }}">{{ ucfirst($record->status) }}</span>
                                                </div>
                                            </div>
                                            @if ($record->verified_at)
                                                <div class="detail-field">
                                                    <div class="detail-label">Diverifikasi Pada</div>
                                                    <div class="detail-value">{{ $record->verified_at->format('d M Y H:i:s') }}</div>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="detail-actions">
                                            <a href="{{ route('admin.attendance.edit', $record) }}" class="edit">Edit</a>
                                            <form method="POST" action="{{ route('admin.attendance.destroy', $record) }}" onsubmit="return confirm('Hapus data absensi ini?');" style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @empty
                <div class="empty">Belum ada data absensi yang masuk.</div>
            @endforelse
        </section>

        <script>
            function toggleClassGroup(titleElement) {
                const group = titleElement.closest('.class-group');
                group.classList.toggle('collapsed');
            }

            function toggleDetail(headerElement) {
                const item = headerElement.closest('.attendance-item');
                item.classList.toggle('expanded');
            }
        </script>
    </main>
</body>
</html>
