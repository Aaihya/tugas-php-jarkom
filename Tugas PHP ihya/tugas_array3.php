<?php
    $nilai = [
        ["Nama" => "Jaka", "Tugas" => 80, "UTS" => 75, "UAS" => 85],
        ["Nama" => "Sinta", "Tugas" => 90, "UTS" => 88, "UAS" => 92],
        ["Nama" => "Budi", "Tugas" => 70, "UTS" => 65, "UAS" => 78]
    ];

     foreach($nilai as $ns) :
        echo "Nama : " . $ns["Nama"] . "<br>";
        echo "Nilai Tugas : " . $ns["Tugas"] . "<br>";
        echo "Nilai UTS : " . $ns["UTS"] . "<br>";
        echo "Nilai UAS : " . $ns["UAS"] . "<br>";
        echo " ------------------ <br> ";
    endforeach;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Array 3</title>
</head>
<body>
    
</body>
</html>