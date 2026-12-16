<?php
    session_name('WARSZTATY_SESJA');
    session_start();

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: index.php');
        exit();
    }

    $imie = trim($_POST['imie'] ?? '');
    $nazwisko = trim($_POST['nazwisko'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $klasa = trim($_POST['klasa'] ?? '');

    $warsztaty = $_POST['warsztaty'] ?? [];
    $zgoda = $_POST['zgoda'] ?? '';

    $klasy = ['3TI', '4TI', '5TI', '3TP', '4TP'];

    $dostepneWarsztaty = ['gry', 'sieci', 'cyber', 'ai', 'www'];

    if ($imie === '' || $nazwisko === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($klasa, $klasy, true) || $zgoda != 'tak' || is_array($warsztaty)) {
        die('Niepoprawne dane formularza');
    }

    $warsztaty = array_unique($warsztaty);

    foreach ($warsztaty as $warsztat) {
        if (!in_array($warsztat, $dostepneWarsztaty, true)) {
            die('Wybrano nieprawidłowy warsztat');
        }
    }

    if (count($warsztaty) > 3) {
        die('Możesz wybrać maksymalnie 3 warsztaty');
    }

    $_SESSION['uczestnik'] = [
        'imie' => $imie,
        'nazwisko' => $nazwisko,
        'email' => $email,
        'klasa' => $klasa,
        'warsztaty' => $warsztaty,
        'numer_biletu' => uniqid('T-'),
        'data_rejestracji' => date('d.m.Y H:i:s')
    ];

    $_SESSION['licznik'] = 0;

    header('Location: panel.php');
    exit();
?>