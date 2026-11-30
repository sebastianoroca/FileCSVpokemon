
<?php
$file = fopen('pokemon.csv', 'r');
fgetcsv($file);
$data = [];
while (($row = fgetcsv($file, 0, ';')) !== false) {
    $data[] = [
        '#'     => (int) $row[0],                              
    ];
}
fclose($file);
var_dump($data);