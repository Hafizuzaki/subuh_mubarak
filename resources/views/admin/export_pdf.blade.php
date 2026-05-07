<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Data Absensi Subuh</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111; }
        .header { text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px; vertical-align: top; }
        th { background: #f5f5f5; }
        .photo { width: 120px; height: auto; border-radius: 6px; }
        .small { font-size: 11px; color: #555; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Data Absensi Subuh</h2>
        <div class="small">Diekspor: {{ now()->format('d M Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Masjid</th>
                <th>Koordinat</th>
                <th>Foto</th>
                <th>Status</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($records as $index => $record)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $record->student_name }}</td>
                    <td>{{ $record->student_class }}</td>
                    <td>{{ $record->mosque_name }}</td>
                    <td>{{ $record->latitude }}, {{ $record->longitude }}</td>
                    <td>
                        @php
                            $photoPath = public_path($record->photo_path);
                        @endphp

                        @if (file_exists($photoPath))
                            @php
                                // For most PDF libraries, using the file:// protocol or absolute path works to embed
                                $imgSrc = 'file://' . $photoPath;
                            @endphp
                            <img class="photo" src="{{ $imgSrc }}" alt="Foto {{ $record->student_name }}">
                        @else
                            <div class="small">Foto tidak ditemukan</div>
                        @endif
                    </td>
                    <td>{{ ucfirst($record->status) }}</td>
                    <td>{{ $record->created_at?->format('d M Y H:i:s') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
