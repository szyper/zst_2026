<?php
    session_name('ZST_SESJA');
    session_start();

    if (!isset($_SESSION['login'])) {
        header('Location: index.php');
        exit();
    }

    $_SESSION['licznik']++;
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil użytkownika</title>
</head>
<body>
    <h1>Panel użytkownika</h1>

    <h2>Witaj, <?= htmlspecialchars($_SESSION['login']) ?></h2>
    <h2>Imię: <?= htmlspecialchars($_SESSION['imie']) ?></h2>
    <h2>Nazwisko: <?= htmlspecialchars($_SESSION['nazwisko']) ?></h2>
    <h2>Miasto: <?= htmlspecialchars($_SESSION['miasto']) ?></h2>
    <h2>Rola: <?= htmlspecialchars($_SESSION['rola']) ?></h2>

    <a href="profil.php">Odśwież profil</a><br><br>

    <a href="wyloguj.php">Wyloguj</a>
</body>
</html>