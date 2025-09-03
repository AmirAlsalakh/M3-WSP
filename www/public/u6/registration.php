<?php
include("metoder/saveMetod.php");

if (!empty($_POST)) {
    $fname = $_POST["fname"] ?? "";
    $lname = $_POST["lname"] ?? "";
    $uname = $_POST["uname"] ?? "";
    $password = $_POST["password"] ?? "";

    $user = new User($fname, $lname, $uname, $password);
    $user->save();

    echo "<p>Användaren har sparats!</p>";
}
?>
<!doctype html>
<html lang="sv">

<head>
    <meta charset="utf-8">
    <title>Registrera med PHP</title>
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
                include("inc/meny3.php");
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

            <body>
                <?php
                include("metoder/regForm.php");
                ?>
            </body>
        </main>

        <footer>
            <?php
            include("inc/footer.php");
            ?>
        </footer>
    </div>
</body>

</html>