<?php
include 'connect.php';
$kat = isset($_GET['kategorija']) ? $_GET['kategorija'] : 'parisien';
$naziv = ($kat == 'vivre') ? 'VIVRE MIEUX' : 'PARISIEN';
?>
<!DOCTYPE html><html lang="hr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title><?php echo $naziv; ?></title><link rel="stylesheet" href="style.css"></head><body>
<?php include 'header.php'; ?>
<main class="container">
<h1 class="section-title"><?php echo $naziv; ?></h1>
<div class="grid">
<?php
$stmt = mysqli_prepare($dbc, "SELECT id,naslov,sazetak,slika FROM vijesti WHERE arhiva=0 AND kategorija=? ORDER BY id DESC");
mysqli_stmt_bind_param($stmt, 's', $kat);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
while($row = mysqli_fetch_assoc($result)){
    echo '<article class="card"><a href="clanak.php?id='.(int)$row['id'].'"><img src="img/'.htmlspecialchars($row['slika']).'" alt=""></a><h2><a href="clanak.php?id='.(int)$row['id'].'">'.htmlspecialchars($row['naslov']).'</a></h2><p>'.htmlspecialchars($row['sazetak']).'</p></article>';
}
?>
</div>
</main>
<?php include 'footer.php'; ?>
</body></html>
