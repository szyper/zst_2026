
<?php
session_name('ZST_SESJA');
session_start();

// Sprawdzenie logowania
if (!isset($_SESSION['login'])) {
    header('Location: index.php');
    exit;
}

// Licznik odwiedzin profilu
if (!isset($_SESSION['licznik'])) {
    $_SESSION['licznik'] = 0;
}

$_SESSION['licznik']++;

// Zabezpieczenie danych
function pokaz($dana) {
    return htmlspecialchars($dana, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel pracownika</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #1e293b;
            color: white;
            padding: 22px 8%;
        }

        header h1 {
            margin: 0;
        }

        main {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .powitanie {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 5px solid #2563eb;
        }

        .powitanie h2 {
            margin-top: 0;
            color: #2563eb;
        }

        .wizytowka {
            display: flex;
            align-items: center;
            gap: 20px;
            background: #2563eb;
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: white;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: bold;
        }

        .wizytowka h2 {
            margin: 0 0 8px;
        }

        .wizytowka p {
            margin: 5px 0;
        }

        .sekcja {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .sekcja h2 {
            margin-top: 0;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 12px;
        }

        .dane {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .pole {
            background: #f8fafc;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .etykieta {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
        }

        .wartosc {
            font-size: 17px;
            font-weight: bold;
        }

        .statystyki {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .statystyka {
            background: #eff6ff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .statystyka strong {
            display: block;
            font-size: 28px;
            color: #2563eb;
            margin-bottom: 8px;
        }

        .status {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
        }

        .przyciski {
            display: flex;
            gap: 12px;
            margin-bottom: 30px;
        }

        .przyciski a {
            text-decoration: none;
            padding: 13px 22px;
            border-radius: 8px;
            color: white;
            background: #2563eb;
        }

        .przyciski a.wyloguj {
            background: #dc2626;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }

        @media (max-width: 650px) {
            .dane {
                grid-template-columns: 1fr;
            }

            .statystyki {
                grid-template-columns: 1fr;
            }

            .wizytowka {
                flex-direction: column;
                align-items: flex-start;
            }

            .przyciski {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>Panel pracownika</h1>
</header>

<main>

    <!-- Powitanie -->
    <div class="powitanie">
        <h2>
            Witaj, <?= pokaz($_SESSION['imie']) ?>!
        </h2>

        <p>
            Zalogowano do systemu obsługi pracowników.
            Poniżej znajdziesz informacje o swoim koncie.
        </p>
    </div>

    <!-- Wizytówka -->
    <div class="wizytowka">

        <div class="avatar">
            <?= strtoupper(substr($_SESSION['imie'], 0, 1)) ?>
        </div>

        <div>
            <h2>
                <?= pokaz($_SESSION['imie']) ?>
                <?= pokaz($_SESSION['nazwisko']) ?>
            </h2>

            <p>
                <?= pokaz($_SESSION['rola']) ?>
            </p>

            <p>
                Miasto: <?= pokaz($_SESSION['miasto']) ?>
            </p>
        </div>

    </div>

    <!-- Dane osobowe -->
    <section class="sekcja">

        <h2>Moje dane</h2>

        <div class="dane">

            <div class="pole">
                <span class="etykieta">Login użytkownika</span>
                <span class="wartosc">
                    <?= pokaz($_SESSION['login']) ?>
                </span>
            </div>

            <div class="pole">
                <span class="etykieta">Imię</span>
                <span class="wartosc">
                    <?= pokaz($_SESSION['imie']) ?>
                </span>
            </div>

            <div class="pole">
                <span class="etykieta">Nazwisko</span>
                <span class="wartosc">
                    <?= pokaz($_SESSION['nazwisko']) ?>
                </span>
            </div>

            <div class="pole">
                <span class="etykieta">Miasto</span>
                <span class="wartosc">
                    <?= pokaz($_SESSION['miasto']) ?>
                </span>
            </div>

        </div>

    </section>

    <!-- Statystyki -->
    <section class="sekcja">

        <h2>Moja aktywność</h2>

        <div class="statystyki">

            <div class="statystyka">
                <strong>
                    <?= $_SESSION['licznik'] ?>
                </strong>
                Odwiedziny profilu
            </div>

            <div class="statystyka">
                <strong>
                    <?= date('H:i', strtotime($_SESSION['czas_startu'])) ?>
                </strong>
                Godzina logowania
            </div>

            <div class="statystyka">
                <strong>
                    <?= date('d.m.Y', strtotime($_SESSION['czas_startu'])) ?>
                </strong>
                Data logowania
            </div>

        </div>

    </section>

    <!-- Informacje o sesji -->
    <section class="sekcja">

        <h2>Informacje o sesji PHP</h2>

        <div class="dane">

            <div class="pole">
                <span class="etykieta">Identyfikator sesji</span>
                <span class="wartosc">
                    <?= session_id() ?>
                </span>
            </div>

            <div class="pole">
                <span class="etykieta">Nazwa sesji</span>
                <span class="wartosc">
                    <?= session_name() ?>
                </span>
            </div>

            <div class="pole">
                <span class="etykieta">Status sesji</span>
                <span class="status">
                    <?= session_status() == PHP_SESSION_ACTIVE
                        ? 'Aktywna'
                        : 'Nieaktywna' ?>
                </span>
            </div>

            <div class="pole">
                <span class="etykieta">Mechanizm przechowywania</span>
                <span class="wartosc">
                    <?= session_module_name() ?>
                </span>
            </div>

            <div class="pole">
                <span class="etykieta">Katalog sesji</span>
                <span class="wartosc">
                    <?= session_save_path() ?>
                </span>
            </div>

            <div class="pole">
                <span class="etykieta">Czas przechowywania</span>
                <span class="wartosc">
                    <?= ini_get('session.gc_maxlifetime') ?> sekund
                </span>
            </div>

        </div>

    </section>

    <!-- Menu -->
    <div class="przyciski">

        <a href="profil.php">
            Odśwież profil
        </a>

        <a href="wyloguj.php" class="wyloguj">
            Wyloguj się
        </a>

    </div>

</main>

<footer>
    System obsługi pracowników &copy; 2026
</footer>

</body>
</html>
