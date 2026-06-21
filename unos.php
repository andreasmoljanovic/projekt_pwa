<?php
include 'connect.php';
$title = $_POST['title'] ?? '';
$about = $_POST['about'] ?? '';
$content = $_POST['content'] ?? '';
$category = $_POST['category'] ?? 'parisien';
$date = date('d.m.Y.');
$archive = isset($_POST['archive']) ? 1 : 0;
$picture = 'fiscal.jpg';
if (!empty($_FILES['pphoto']['name'])) {
    $picture = time() . '_' . basename($_FILES['pphoto']['name']);
    move_uploaded_file($_FILES['pphoto']['tmp_name'], 'img/' . $picture);
}
$stmt = mysqli_prepare($dbc, "INSERT INTO vijesti (datum,naslov,sazetak,tekst,slika,kategorija,arhiva) VALUES (?,?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, 'ssssssi', $date, $title, $about, $content, $picture, $category, $archive);
mysqli_stmt_execute($stmt);
$newId = mysqli_insert_id($dbc);
?>
<!DOCTYPE html><html lang="hr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Unesena vijest</title><link rel="stylesheet" href="style.css"></head><body>
<?php include 'header.php'; ?>
<main class="article-page">
<div class="msg">Vijest je spremljena u bazu podataka.</div>
<h1><?php echo htmlspecialchars($title); ?></h1>
<div class="date"><?php echo htmlspecialchars($date); ?></div>
<img class="main-photo" src="img/<?php echo htmlspecialchars($picture); ?>" alt="">
<p class="lead"><strong><?php echo htmlspecialchars($about); ?></strong></p>
<p><?php echo nl2br(htmlspecialchars($content)); ?></p>
<p><a href="clanak.php?id=<?php echo $newId; ?>">Otvori članak</a></p>
</main>
<?php include 'footer.php'; ?>
</body></html>
