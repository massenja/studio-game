<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Data Game</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }

        h2,
        .subtitle {
            text-align: center;
        }

        h2 {
            margin-bottom: 8px;
        }

        .subtitle {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f2f2f2;
        }

        img {
            max-width: 90px;
            max-height: 65px;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    <h2>LAPORAN DATA GAME</h2>
    <div class="subtitle">Tanggal Cetak: {{ now()->format('d-m-Y') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Game</th>
                <th>Deskripsi</th>
                <th>Teknologi</th>
                <th>Tahun Rilis</th>
                <th>Platform</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($projects as $index => $project)
                @php
                    $imagePath = str_starts_with($project->image ?? '', 'project-images/')
                        ? storage_path('app/public/'.$project->image)
                        : public_path('images/'.basename($project->image ?? ''));
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if ($project->image && is_file($imagePath))
                            <img src="{{ $imagePath }}" alt="Foto {{ $project->title }}">
                        @else
                            Tidak ada foto
                        @endif
                    </td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->description }}</td>
                    <td>{{ $project->teknologi ?: '—' }}</td>
                    <td>{{ $project->release_year ?: '—' }}</td>
                    <td>{{ $project->platform ?: '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data game.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
