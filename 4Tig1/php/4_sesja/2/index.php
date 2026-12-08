<?php
	session_name('ZST_SESJA');
	session_start();

	if ($_SERVER['REQUEST_METHOD'] = 'post') {
		$_SESSION['login'] = trim($_POST['login']);
		$_SESSION['imie'] = trim($_POST['imie']);
		$_SESSION['nazwisko'] = trim($_POST['nazwisko']);
		$_SESSION['miasto'] = trim($_POST['miasto']);

		$_SESSION['rola'] = 'Pracownik';

		if (!isset($_SESSION['czas_startu'])) {
			$_SESSION['czas_startu'] = date('d-m-Y H:i:s');
		}

		if (!isset($_SESSION['licznik'])) {
			$_SESSION['licznik'] = 0;
		}

		header('Location: profil.php');
		exit();
	}
	
?>
<!DOCTYPE html>
<html lang="pl">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Panel użytkownika</title>
</head>
<body>
	<h1>Logowanie</h1>

	<form action="index.php" method="post">
		<label for="login">Login:</label>
		<input type="text" name="login" id="login" required><br><br>

		<label for="imie">Imię:</label>
		<input type="text" name="imie" id="imie" required><br><br>

		<label for="nazwisko">Nazwisko:</label>
		<input type="text" name="nazwisko" id="nazwisko" required><br><br>

		<label for="miasto">Miasto:</label><br>
		<select name="miasto" id="miasto" required>
			<option value="Poznań">Poznań</option>
			<option value="Jarocin">Jarocin</option>
			<option value="Gniezno">Gniezno</option>
		</select><br><br>
		<button type="submit">Zaloguj</button>
	</form>
</body>
</html>