<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filtrowanie użytkowników</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>
    <?php
        $users = [
        [
            "firstName" => "Janusz",
            "lastName" => "Nowak",
            "city" => "Poznań",
            "age" => 17,
            "email" => "janusz@o2.pl"
        ],
        [
            "firstName" => "Anna",
            "lastName" => "Kowal",
            "city" => "Poznań",
            "age" => 26,
            "email" => "anna@o2.pl",
        ],
        [
            "firstName" => "Paweł",
            "lastName" => "Nowak",
            "city" => "Gniezno",
            "age" => 22,
            "email" => "pawel@o2.pl",
        ]
        ];

        $filter = $_POST['filter'] ?? "";

        $search = trim($_POST['search'] ?? "");

        $resultUsers = [];

        foreach ($users as $user) {
            if ($filter == "adult" && $user['age'] >= 18) {
                $resultUsers[] = $user;
            } elseif ($filter == "surname" && $search != "") {
                $resultUsers[] = $user;
            } elseif ($filter == "surname" && $search != "") {
                if (stripos($user['lastName'], $search !== false)) {
                    $resultUsers[] = $user;
                }
            }
        }

        $message = "";

        switch($filter) {
            case "adult":
                $message = "Lista osób pełnoletnich";
                break;

            case "minor":
                $message = "Lista osób niepełnoletnich";
                break;
                
            case "surname":
                $message = "Wyniki wyszukiwania nazwiska: " . htmlspecialchars($search);
                break;

            case "city":
                $message = "Wyniki wyszukiwania miasta: " . htmlspecialchars($search);
                break;
        }
    ?>

    <h1>Filtrowanie użytkowników</h1>

    <div class="panel">
        <h2>Wybierz sposób filtrowania</h2>

        <form method="post">
            <input type="text" name="search" placeholder="Podaj nazwisko lub miasto" value="<?php echo htmlspecialchars($search) ?>">

            <div class="buttons">
                <button type="submit" name="filter" value="adult">Osoby pełnoletnie</button>

                <button type="submit" name="filter" value="minor">Osoby niepełnoletnie</button>

                <button type="submit" name="filter" value="surname">Szukaj po nazwisku</button>

                <button type="submit" name="filter" value="city">Szukaj po mieście</button>
            </div>
        </form>
    </div>

    <?php if ($filter != ""): ?>
        <div class="result">
            <h2><?php echo $message; ?></h2>

            <p>
                Liczba znalezionych użytkowników:
                <strong><?php echo count($resultUsers); ?></strong>
            </p>
        </div>

        <table>
            <tr>
                <th>Lp.</th>
                <th>Imię</th>
                <th>Nazwisko</th>
                <th>Miasto</th>
                <th>Wiek</th>
                <th>E-mail</th>
            </tr>
            <?php
                $i = 1;

                foreach ($resultUsers as $user) {
                    echo "<tr>";
                        echo "<td>".$i."</td>";
                        echo "<td>".htmlspecialchars($user['firstName'])."</td>";
                        echo "<td>".htmlspecialchars($user['lastName'])."</td>";
                        echo "<td>".htmlspecialchars($user['city'])."</td>";
                        echo "<td>".htmlspecialchars($user['age'])."</td>";
                        echo "<td>".htmlspecialchars($user['email'])."</td>";
                    echo "</tr>";
                    $i++;
                }
            ?>
        </table>
    <?php endif; ?>
</body>
</html>