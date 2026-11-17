<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel perkalian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h2 {
            margin-top: 30px;
        }
        table {
            border-collapse: collapse;
            margin-top: 10px;
            text-align: center;
        }
        th, td {
            border: 1px solid black; 
            padding: 8px 12px;
        }
    </style>
</head>
<body>

    <h2>1: Bilangan Genap 1-10</h2>
    <div>
        <?php
            $hasil_genap = [];
            for ($i = 1; $i <= 10; $i++) {
                if ($i % 2 == 0) {
                    $hasil_genap[] = $i;
                }
            }
            echo implode(', ', $hasil_genap);
        ?>
    </div>

    <h2>2:Perkalian Matriks 10x10</h2>
    
    <?php
        echo "<table>";
        
        echo "<tr>";
        echo "<th>bilangan</th>"; 
        for ($i = 1; $i <= 10; $i++) {
            echo "<th>$i</th>";
        }
        echo "</tr>";

        for ($baris = 1; $baris <= 10; $baris++) {
            echo "<tr>";
            
            echo "<th>$baris</th>"; 
            
            for ($kolom = 1; $kolom <= 10; $kolom++) {
                $hasil = $baris * $kolom;
                
                echo "<td>$hasil</td>";
            }
            
            echo "</tr>";
        }
        
        echo "</table>";
    ?>

</body>
</html>