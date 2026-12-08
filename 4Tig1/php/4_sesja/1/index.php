<?php
    // zmiana nazwy sesji
    session_name('ZST_SESJA');

    // uruchomienie sesji
    session_start();

    

    $_SESSION['login'] = 'janusz';
    $_SESSION['imie'] = 'Janusz';
    $_SESSION['rola'] = 'Administrator';
    $_SESSION['miasto'] = 'Poznań';

    // zapisanie czasu rozpoczęcia sesji
    if (!isset($_SESSION['czas_startu'])) {
        $_SESSION['czas_startu'] = date('H:i:s');
    }

    // Licznik odwiedzin strony
    if (!isset($_SESSION['licznik'])) {
        $_SESSION['licznik'] = 1;
    } else {
        $_SESSION['licznik']++;
    }

    

?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesja</title>
</head>
<body>
    <h1>Strona główna</h1>

    <h2>Dane zapisane w sesji</h2>

    <p>Login: <?= htmlspecialchars($_SESSION['login']) ?></p>
    <p>Imię: <?= htmlspecialchars($_SESSION['imie']) ?></p>
    <p>Rola: <?= htmlspecialchars($_SESSION['rola']) ?></p>
    <p>Miasto: <?= htmlspecialchars($_SESSION['miasto']) ?></p>

    <h2>Informacje o sesji</h2>

    <p>Identyfikator sesji: <?= session_id() ?></p>    
    <p>Nazwa sesji: <?= session_name() ?></p>    
    <p>Czas rozpoczęcia sesji: <?= $_SESSION['czas_startu'] ?></p>    
    <p>Liczba odwiedzin: <?= $_SESSION['licznik'] ?></p>    

    <?php
        // w jakim stanie znajduje się sesja: aktywna (PHP_SESSION_ACTIVE), wyłączona (PHP_SESSION_DISABLED), nie zostałą jeszcze uruchomiona (PHP_SESSION_NONE)
        if (session_status() == PHP_SESSION_ACTIVE) {
            echo "Sesja jest aktywna";
        } else {
            echo "Sesja nieaktywna";
        }

        // mechanizm przechowywania sesji
        echo "<br>".session_module_name();

        // katalog przechowywania sesji
        echo "<br>".session_save_path();

        // czas przechowywania danych 
        //session.gc_maxlifetime=1440
        
        echo "Czas przechowywania sesji: ";
        echo "<br>".ini_get('session.gc_maxlifetime'); //1440 sekundy => 24 minuty
        echo " sekund";
    ?>

    
    
    
    <hr><a href="./profil.php">Profil użytkownika</a>
</body>
</html>