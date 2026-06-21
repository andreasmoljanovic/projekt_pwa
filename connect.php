<?php
include 'connect.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($dbc, "SELECT * FROM vijesti WHERE id=? AND arhiva=0");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$vijest = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="hr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Članak</title><link rel="stylesheet" href="style.css"></head>
<body>
<?php include 'header.php'; ?>
<main class="article-page">
<?php if ($vijest) { ?>
    <h1><?php echo htmlspecialchars($vijest['naslov']); ?></h1>
    <div class="date"><?php echo htmlspecialchars($vijest['datum']); ?></div>
    <img class="main-photo" src="img/<?php echo htmlspecialchars($vijest['slika']); ?>" alt="slika članka">
    <p class="lead"><strong><?php echo htmlspecialchars($vijest['sazetak']); ?></strong></p>
    <h3>De quoi parle-t-on ?</h3>
    <?php echo nl2br(htmlspecialchars($vijest['tekst'])); ?>
<?php } else { ?>
    <p>Traženi članak ne postoji.</p>
<?php } ?>
</main>
<?php include 'footer.php'; ?>
</body></html>
