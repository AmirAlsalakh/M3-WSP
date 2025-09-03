<?php
session_start();

if (!isset($_SESSION['inloggad'])) {
	header("Location: inloggning.php");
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
				include("inc/meny2.php");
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
						include("pages/blogg2.php");
						break;
					case "bilder":
						include("pages/bilder2.php");
						break;
					case "kontakt":
						include("pages/kontakt2.php");
						break;
					default:
						include('pages/hem2.php');
				}
				?>

			</section>

			<p>Hej: <?php echo ($_SESSION["user"]); ?></p>

			<p>Logga ut:</p>
			<a href="logout.php">här</a>

		</main>
		<!-- End main -->

		<footer>
			<?php
			include("inc/footer.php");
			?>
		</footer>
	</div>
</body>

</html>