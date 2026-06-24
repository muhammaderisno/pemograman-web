<?php

function statistikNilai(array $nilai)
{

    return [

        "Rata-rata" =>
        array_sum($nilai) / count($nilai),

        "Nilai Tertinggi" =>
        max($nilai),

        "Nilai Terendah" =>
        min($nilai),

        "Jumlah Data" =>
        count($nilai)
    ];
}

$data = [75, 90, 60, 85, 70, 95, 65];

$hasil = statistikNilai($data);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Statistik Nilai</title>
</head>

<body>

    <h2>Statistik Nilai</h2>

    <table border="1" cellpadding="8">

        <tr>
            <th>Statistik</th>
            <th>Nilai</th>
        </tr>

        <?php foreach ($hasil as $key => $value) { ?>

            <tr>
                <td><?= $key ?></td>
                <td><?= round($value, 2) ?></td>
            </tr>

        <?php } ?>

    </table>

</body>

</html>