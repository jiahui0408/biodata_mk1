<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['pelajar'][] = [
        'nama'    => $_POST["nama"],
        'umur'    => $_POST["umur"],
        'jantina' => $_POST["jantina"],
        'alamat'  => $_POST["alamat"]
    ];

    header("Location: papar.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
?>