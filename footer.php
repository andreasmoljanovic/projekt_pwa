<?php
$dbc = mysqli_connect('localhost', 'root', '', 'le_parisien');
if (!$dbc) {
    die('Greška kod spajanja na bazu: ' . mysqli_connect_error());
}
mysqli_set_charset($dbc, 'utf8mb4');
?>
