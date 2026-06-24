<?php

$buah = ['Apel', 'Mangga', 'Jeruk', 'Pisang', 'Durian'];
$harga = [5000, 8000, 4000, 3000, 15000];

echo "<ul>";

foreach ($buah as $i => $nama) {

    if ($harga[$i] > 6000) {

        echo "<li>" .
            $nama .
            " - Rp" .
            number_format($harga[$i]) .
            " (MAHAL)</li>";
    } else {

        echo "<li>" .
            $nama .
            " - Rp" .
            number_format($harga[$i]) .
            "</li>";
    }
}

echo "</ul>";
