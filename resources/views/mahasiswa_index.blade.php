<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Mahasiswa</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 20px;">
    <h2>Daftar Mahasiswa</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama Mahasiswa</th>
                <th>IPK</th>
                <th>Predikat Kelulusan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftar_mhs as $mhs)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mhs['nim'] }}</td>
                <td>{{ $mhs['nama'] }}</td>
                <td>{{ $mhs['ipk'] }}</td>
                <td>
                    @if ($mhs['ipk'] >= 3.50)
                        <span style="color: green; font-weight: bold;">Cumlaude</span>
                    @else
                        <span style="color: blue;">Sangat Memuaskan</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
