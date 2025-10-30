<?php
    $mahasiswa = [
        ["Jaka", 2201, "Informatika"],
        ["Sinta", 2202, "Sistem Informasi"],
        ["Budi", 2203, "Teknik Komputer"]
    ];
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 2 Array</title>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <table border = '1' cellspacing = '0' cellpadding = '5'>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Jurusan</th>
    </tr>

    <?php
    $no = 1;
    foreach ($mahasiswa as $mhs) :
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $mhs[0]; ?></td>
            <td><?= $mhs[1]; ?></td>
            <td><?= $mhs[2]; ?></td>
        </tr>
        <?php endforeach; ?>
</table>
</body>
</html>