<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warsztaty 2026 - Rejestracja</title>
    <link rel="stylesheet" href="./css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Warsztaty 2026</h1>
            <p>Warsztaty technologii i programowania</p>
        </header>

        <main class="card">
            <h2>Rejestracja uczestnika</h2>
            
            <form action="zapisz.php" method="post">
                <label for="imie">Imię:</label>
                <input type="text" name="imie" id="imie" required>

                <label for="nazwisko">Nazwisko:</label>
                <input type="text" name="nazwisko" id="nazwisko" required>

                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>

                <label for="klasa">Klasa:</label>
                <select name="klasa" id="klasa" required>
                    <option value="">Wybierz klasę</option>
                    <option value="3TI">3TI</option>
                    <option value="3TI">4TI</option>
                    <option value="3TI">5TI</option>
                    <option value="3TI">3TP</option>
                    <option value="3TI">4TP</option>
                </select>

                <h3>Wybierz warsztaty (maksymalnie 3):</h3>

                <div class="workshops">
                    <label>
                        <input type="checkbox" name="warsztaty[]" value="gry">
                        Tworzenie gier komputerowych
                    </label>

                    <label>
                        <input type="checkbox" name="warsztaty[]" value="sieci">
                        Tworzenie sieci komputerowych
                    </label>

                    <label>
                        <input type="checkbox" name="warsztaty[]" value="cyber">
                        Cyberbezpieczeństwo
                    </label>

                    <label>
                        <input type="checkbox" name="warsztaty[]" value="ai">
                        Sztuczna inteligencja
                    </label>

                    <label>
                        <input type="checkbox" name="warsztaty[]" value="www">
                        Projektowanie stron www
                    </label>
                </div>

                <label class="agreement">
                    <input type="checkbox" name="zgoda" value="tak" required>
                    Akceptuję regulamin wydarzenia
                </label>

                <button type="submit">Zarejestruj się</button>
            </form>
        </main>

        <footer>
            Warsztaty 2026 &copy; Wszystkie prawa zastrzeżone
        </footer>
    </div>
</body>
</html>