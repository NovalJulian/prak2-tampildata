<?php
// Fungsi untuk ambil data dari URL dengan cURL
function curl($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $output = curl_exec($ch);
    curl_close($ch);
    return $output;
}

// Ambil data JSON dari getWisata.php
$data = curl("http://localhost/praktikum-rekayasa-web/prak2/getWisata.php");
$wisata = json_decode($data, true);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Wisata</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            border-collapse: collapse;
            width: 50%;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .highlight {
            background-color: yellow;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <table>
        <tr>
            <th>KOTA</th>
            <th>LANDMARK</th>
            <th>TARIF</th>
        </tr>

        <?php
        if (!empty($wisata) && is_array($wisata))
            foreach ($wisata as $d) {
                echo "<tr>";
                echo "<td>" . strtoupper($d['kota']) . "</td>";
                echo "<td>" . strtoupper($d['landmark']) . "</td>";
                echo "<td>" . strtoupper($d['tarif']) . "</td>";
                echo "</tr>";
            }

        ?>
    </table>

</body>
</html>

