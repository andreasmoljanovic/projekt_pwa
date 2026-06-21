<?php include 'connect.php'; ?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Le Parisien</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<main class="container">
<?php
$kategorije = array('parisien' => 'PARISIEN', 'vivre' => 'VIVRE MIEUX');
foreach ($kategorije as $kat => $naslovSekcije) {
    echo '<section><h1 class="section-title">'.$naslovSekcije.'</h1><div class="grid">';
    $stmt = mysqli_prepare($dbc, "SELECT id, naslov, sazetak, slika FROM vijesti WHERE arhiva=0 AND kategorija=? ORDER BY id DESC LIMIT 3");
    mysqli_stmt_bind_param($stmt, 's', $kat);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<article class="card">';
        echo '<a href="clanak.php?id='.(int)$row['id'].'"><img src="img/'.htmlspecialchars($row['slika']).'" alt="slika vijesti"></a>';
        echo '<h2><a href="clanak.php?id='.(int)$row['id'].'">'.htmlspecialchars($row['naslov']).'</a></h2>';
        echo '<p>'.htmlspecialchars($row['sazetak']).'</p>';
        echo '</article>';
    }
    echo '</div></section>';
}
?>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
