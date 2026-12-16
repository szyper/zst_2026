<?php
    session_name('WARSZTATY_SESJA');
    session_start();

    if (!isset($_SESSION['uczestnik'])) {
        header('Location: index.php');
        exit();
    }

    $uczesnik = $_SESSION['uczestnik'];

    $_SESSION['licznik']++;

    // ['gry', 'sieci', 'cyber', 'ai', 'www']
    $warsztaty = [
        'gry' => [
            'nazwa' => 'Tworzenie gier komputerowych',
            'sala' => '20',
            'czas' => '9:00'
        ],
        'sieci' => [
            'nazwa' => 'Tworzenie sieci komputerowych',
            'sala' => '21',
            'czas' => '10:00'
        ],
        'cyber' => [
            'nazwa' => 'Cyberbezpieczeństwo',
            'sala' => '22',
            'czas' => '11:00'
        ],
        'ai' => [
            'nazwa' => 'Sztuczna inteligencja',
            'sala' => '23',
            'czas' => '12:00'
        ],
        'www' => [
            'nazwa' => 'Projektowanie stron www',
            'sala' => '24',
            'czas' => '13:00'
        ]
    ];

    // funkcja zabezpieczająca wyświetlane dane
    function h($tekst) {
        return htmlspecialchars((string)$tekst, ENT_QUOTES, 'UTF-8');
    }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warsztaty 2026 - panel uczestnika</title>
</head>
<body>
    <header>
        <h1>Warsztaty 2026</h1>
        <p>Panel uczestnika</p>
    </header>

    <main>
        <section class="card welcome">
            <h2>Witak, <?= h($uczestnik['imie']) ?>!</h2>
        </section>
    </main>
</body>
</html>