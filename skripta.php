<?php
include 'connect.php';
$poruka = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ime = $_POST['ime'] ?? '';
    $prezime = $_POST['prezime'] ?? '';
    $korisnicko_ime = $_POST['korisnicko_ime'] ?? '';
    $lozinka1 = $_POST['lozinka1'] ?? '';
    $lozinka2 = $_POST['lozinka2'] ?? '';
    if ($lozinka1 != $lozinka2) {
        $poruka = 'Lozinke nisu iste.';
    } else {
        $hash = password_hash($lozinka1, PASSWORD_DEFAULT);
        $razina = 0;
        $stmt = mysqli_prepare($dbc, "INSERT INTO korisnik (ime,prezime,korisnicko_ime,lozinka,razina) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, 'ssssi', $ime, $prezime, $korisnicko_ime, $hash, $razina);
        if (mysqli_stmt_execute($stmt)) {
            $poruka = 'Registracija je uspješna. Sada se možete prijaviti.';
        } else {
            $poruka = 'Korisničko ime već postoji ili je nastala greška.';
        }
    }
}
?>
<!DOCTYPE html><html lang="hr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Registracija</title><link rel="stylesheet" href="style.css"></head><body>
<?php include 'header.php'; ?>
<main class="form-box">
<h1>Registracija korisnika</h1>
<?php if($poruka) echo '<div class="msg">'.htmlspecialchars($poruka).'</div>'; ?>
<form method="POST" action="registracija.php">
<label>Ime</label><input type="text" name="ime" required>
<label>Prezime</label><input type="text" name="prezime" required>
<label>Korisničko ime</label><input type="text" name="korisnicko_ime" required>
<label>Lozinka</label><input type="password" name="lozinka1" required>
<label>Ponovite lozinku</label><input type="password" name="lozinka2" required>
<button class="btn" type="submit">Registriraj se</button>
</form>
</main>
<?php include 'footer.php'; ?>
</body></html>
