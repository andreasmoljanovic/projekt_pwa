<?php
session_start();
include 'connect.php';
$poruka = '';
if (isset($_POST['login'])) {
    $user = $_POST['korisnicko_ime'] ?? '';
    $pass = $_POST['lozinka'] ?? '';
    $stmt = mysqli_prepare($dbc, "SELECT id, ime, korisnicko_ime, lozinka, razina FROM korisnik WHERE korisnicko_ime=?");
    mysqli_stmt_bind_param($stmt, 's', $user);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($row = mysqli_fetch_assoc($result)) {
        if (password_verify($pass, $row['lozinka'])) {
            $_SESSION['ime'] = $row['ime'];
            $_SESSION['razina'] = $row['razina'];
            $_SESSION['korisnik'] = $row['korisnicko_ime'];
        } else {
            $poruka = 'Morate se prvo registrirati. <a href="registracija.php">Registracija</a>';
        }
    } else {
        $poruka = 'Morate se prvo registrirati. <a href="registracija.php">Registracija</a>';
    }
}
if (isset($_POST['delete']) && isset($_SESSION['razina']) && $_SESSION['razina'] == 1) {
    $id = (int)$_POST['id'];
    $stmt = mysqli_prepare($dbc, "DELETE FROM vijesti WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $poruka = 'Vijest je obrisana.';
}
if (isset($_POST['update']) && isset($_SESSION['razina']) && $_SESSION['razina'] == 1) {
    $id = (int)$_POST['id'];
    $naslov = $_POST['naslov'];
    $sazetak = $_POST['sazetak'];
    $tekst = $_POST['tekst'];
    $kategorija = $_POST['kategorija'];
    $arhiva = isset($_POST['arhiva']) ? 1 : 0;
    $stmt = mysqli_prepare($dbc, "UPDATE vijesti SET naslov=?, sazetak=?, tekst=?, kategorija=?, arhiva=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'ssssii', $naslov, $sazetak, $tekst, $kategorija, $arhiva, $id);
    mysqli_stmt_execute($stmt);
    $poruka = 'Promjene su spremljene.';
}
?>
<!DOCTYPE html><html lang="hr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Administracija</title><link rel="stylesheet" href="style.css"></head><body>
<?php include 'header.php'; ?>
<main class="form-box">
<h1>Administracija</h1>
<?php if($poruka) echo '<div class="msg">'.$poruka.'</div>'; ?>
<?php if(!isset($_SESSION['korisnik'])) { ?>
<form method="POST" action="administrator.php">
<label>Korisničko ime</label><input type="text" name="korisnicko_ime" required>
<label>Lozinka</label><input type="password" name="lozinka" required>
<button class="btn" type="submit" name="login">Prijava</button>
</form>
<p>Nemaš račun? <a href="registracija.php">Registriraj se</a></p>
<?php } elseif($_SESSION['razina'] != 1) { ?>
<div class="msg"><?php echo htmlspecialchars($_SESSION['ime']); ?>, nemate dovoljna prava za pristup ovoj stranici.</div>
<p><a href="logout.php">Odjava</a></p>
<?php } else { ?>
<p>Prijavljeni ste kao <?php echo htmlspecialchars($_SESSION['korisnik']); ?>. <a href="logout.php">Odjava</a></p>
<?php
$result = mysqli_query($dbc, "SELECT * FROM vijesti ORDER BY id DESC");
while($row = mysqli_fetch_assoc($result)) { ?>
<div class="admin-item">
<form method="POST" action="administrator.php">
<img src="img/<?php echo htmlspecialchars($row['slika']); ?>" alt="">
<input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
<label>Naslov</label><input type="text" name="naslov" value="<?php echo htmlspecialchars($row['naslov']); ?>">
<label>Sažetak</label><textarea name="sazetak"><?php echo htmlspecialchars($row['sazetak']); ?></textarea>
<label>Tekst</label><textarea name="tekst"><?php echo htmlspecialchars($row['tekst']); ?></textarea>
<label>Kategorija</label><select name="kategorija"><option value="parisien" <?php if($row['kategorija']=='parisien') echo 'selected'; ?>>Parisien</option><option value="vivre" <?php if($row['kategorija']=='vivre') echo 'selected'; ?>>Vivre</option></select>
<label><input type="checkbox" name="arhiva" value="1" style="width:auto" <?php if($row['arhiva']) echo 'checked'; ?>> Arhiva</label>
<button class="btn" name="update" type="submit">Spremi</button>
<button class="btn" name="delete" type="submit" onclick="return confirm('Obrisati vijest?')">Obriši</button>
</form>
</div>
<?php } } ?>
</main>
<?php include 'footer.php'; ?>
</body></html>
