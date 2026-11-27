<?php
require_once 'Ucing.php';
require_once 'Guguk.php';

$kucing = new Kucing();
$kucing->setNama("Tom");
$kucing->setUmur(3);

// 2. Membuat objek Anjing
$anjing = new Anjing();
$anjing->setNama("Spike");
$anjing->setUmur(5);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Hewan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 50%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h2>Data Hewan</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Umur</th>
            <th>Jenis</th>
            <th>Suara</th>
        </tr>
        <tr>
            <td>1</td>
            <td><?= $kucing->getNama() ?></td>
            <td><?= $kucing->getUmur() ?> Tahun</td>
            <td><?= $kucing->getJenis() ?></td>
            <td><?= $kucing->getSuara() ?></td>
        </tr>
        <tr>
            <td>2</td>
            <td><?= $anjing->getNama() ?></td>
            <td><?= $anjing->getUmur() ?> Tahun</td>
            <td><?= $anjing->getJenis() ?></td>
            <td><?= $anjing->getSuara() ?></td>
        </tr>
    </table>

</body>
</html>