<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Biodata Pelajar</title>
</head>
<body>
    <h2>Borang Biodata Pelajar</h2>

    <form action="proses.php" method="POST">
        <label for="nama">Nama Penuh:</label><br>
        <input type="text" id="nama" name="nama" required><br><br>

        <label for="no_matrik">No. Pendaftaran / Matrik:</label><br>
        <input type="text" id="no_matrik" name="no_matrik" required><br><br>

        <label for="no_ic">No. Kad Pengenalan:</label><br>
        <input type="text" id="no_ic" name="no_ic" required><br><br>

        <label>Jantina:</label><br>
        <input type="radio" id="lelaki" name="jantina" value="Lelaki" required>
        <label for="lelaki">Lelaki</label>
        <input type="radio" id="perempuan" name="jantina" value="Perempuan">
        <label for="perempuan">Perempuan</label><br><br>

        <label for="kelas">Program / Kelas:</label><br>
        <input type="text" id="kelas" name="kelas" required><br><br>

        <label for="telefon">No. Telefon:</label><br>
        <input type="text" id="telefon" name="telefon" required><br><br>

        <label for="alamat">Alamat:</label><br>
        <textarea id="alamat" name="alamat" rows="3" cols="30" required></textarea><br><br>

        <button type="submit" name="hantar">Hantar</button>
        <button type="reset">Set Semula</button>
    </form>
</body>
</html>