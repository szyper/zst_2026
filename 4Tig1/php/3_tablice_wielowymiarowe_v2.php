<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tablice wielowymiarowe</title>
    <style>
        /* tabela */

        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f8;
            margin: 0;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        table {
            width: 70%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background-color: #263b55;
            color: white;
            padding: 15px;
            text-align: left;
        }

        td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }

        tr:nth-child(even) {
            background-color: #f2f6fa;
        }

        tr:hover {
            background-color: #dcecff;
        }

        tr:last-child td{
            border-bottom: none;
        }

        /* formularz */

        form {
            width: 70%;
            margin: 30px auto;
            padding: 25px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);

            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
        }

        /* lista wyboru miasta */

        select {
            width: 250px;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            background-color: #f8fafc;
            cursor: pointer;
            outline: none;
        }

        /* efekt po kliknięciu */

        select:focus {
            border-color: #263b55;
        }

        button {
            padding: 12px 25px;
            font-size: 16px;
            background-color: #263b55;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        /* efekt najechania na przycisk */
        button:hover {
            background-color: #405d80;
        }

    </style>
</head>
<body>
    <h1>Lista użytkowników</h1>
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
                "lastName" => "Nowak",
                "city" => "Gniezno",
                "age" => 27,
                "email" => "anna@gmail.com"
            ],
            [
                "firstName" => "Paweł",
                "lastName" => "Kowal",
                "city" => "Gniezno",
                "age" => 18,
                "email" => "pawel@o2.pl"
            ]
        ];

        echo "<table border='1'>";
            echo "<tr>
                    <th>Lp.</th>
                    <th>Imię</th>
                    <th>Nazwisko</th>
                    <th>Miasto</th>
                    <th>Wiek</th>
                    <th colspan=\"2\">E-mail</th>
                </tr>";

                $i = 1;
                
                foreach ($users as $user) {
                    echo "<tr>";
                        echo "<td>".$i."</td>";
                        echo "<td>".$user["firstName"]."</td>";
                        echo "<td>".$user["lastName"]."</td>";
                        echo "<td>".$user["city"]."</td>";
                        echo "<td>".$user["age"]."</td>";
                        echo "<td>".$user["email"]."</td>";
                        
                        if ($user['age'] >= 18) {
                            echo "<td>Pełnoletni</td>";
                        } else {
                            echo "<td>Niepełnoletni</td>";
                        }

                    echo "</tr>";

                    $i++;
                }
        echo "</table>";
    ?>

    <!-- formularz filtrowania -->
    <form method="post">
        <select name="city">
            <option value="all">Wszystkie miasta</option>
            <option value="Poznań">Poznań</option>
            <option value="Gniezno">Gniezno</option>
        </select>

        <button type="submit">Filtruj</button>
    </form>

    <?php
        // pobranie wybranego miasta
        $selectedCity = $_POST['city'] ?? "all";

        echo "<table>";
            echo "<tr>";
                echo "<th>Imię</th>";
                echo "<th>Nazwisko</th>";
                echo "<th>Miasto</th>";
            echo "</tr>";

            // wyświetlanie użytkowników
            foreach ($users as $user) {
                if ($selectedCity == "all" || $user["city"] == $selectedCity) {
                    echo "<tr>";
                        echo "<td>".$user["firstName"]."</td>";
                        echo "<td>".$user["lastName"]."</td>";
                        echo "<td>".$user["city"]."</td>";
                    echo "</tr>";
                }
            }

        echo "</table>";
    ?>

</body>
</html>