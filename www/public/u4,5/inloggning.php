<?php
session_start();

if (isset($_POST['password'], $_POST['username'])) {

	if ($_POST['password'] == '12345' && $_POST['username'] == 'admin') {
		$_SESSION['inloggad'] = true;    // Användaren har anget rätt uppgifter.
		$_SESSION['user'] = $_POST['username'];
	}
	if ($_POST['password'] == '123' && $_POST['username'] == 'Amir') {
		$_SESSION['inloggad'] = true;    // Användaren har anget rätt uppgifter.
		$_SESSION['user'] = $_POST['username'];
	}
}

// Om lyckad inloggning gå till index.php. Annars gå vidare och visa formuläret.
if (isset($_SESSION['inloggad'])) {
	header("Location: index.php");
}
?>
<!doctype html>
<html lang="sv">

<head>
	<meta charset="utf-8">
	<title>Länka in sidor med PHP</title>
	<link href="css/styleSheet.css" rel="stylesheet" type="text/css">
</head>

<body>
	<div id="wrapper">
		<header>
			<?php
			include("inc/header.php");
			?>
		</header>
		<!-- header -->

		<section id="leftColumn">
			<nav>
				<?php
				include("inc/meny.php");
				?>
			</nav>
			<aside>
				<?php
				include("inc/aside.php");
				?>
			</aside>
		</section>
		<!-- End leftColumn -->

		<main>
			<section>
				<?php
				include("inc/start.php");

				$page = "hem";
				if (isset($_GET["page"])) {
					$page = $_GET["page"];
				}

				switch ($page) {
					case "blogg":
						include("pages/blogg.php");
						break;
					case "bilder":
						include("pages/bilder.php");
						break;
					case "kontakt":
						include("pages/kontakt.php");
						break;
					default:
						include('pages/hem.php');
				}
				?>

			</section>

			<form method="post">
				Username: <input type="text" name="username" size="20" /><br />
				Password: <input type="password" name="password" size="20" /><br />
				<input type="submit" value="Logga in" name="login" />
			</form>
		</main>

		<footer>
			<?php
			include("inc/footer.php");
			?>
		</footer>
	</div>
</body>

</html>