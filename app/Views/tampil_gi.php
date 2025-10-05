<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Aset Gardu Induk</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        h1 { color: #333; }
    </style>
</head>
<body>

    <h1>Daftar Aset Gardu Induk (GI)</h1>

    <table>
        <thead>
            <tr>
                <th>ID Lokasi</th>
                <th>Nama Gardu Induk</th>
                <th>UP3</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($semua_gi as $gi): ?>
            <tr>
                <td><?= esc($gi['id_location_gi']) ?></td>
                <td><?= esc($gi['nama_gi']) ?></td>
                <td><?= esc($gi['nama_up3']) ?></td>
                <td><?= esc($gi['description']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>
</html>