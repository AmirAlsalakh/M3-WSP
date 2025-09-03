<?php
session_start();

if (!isset($_SESSION['inloggad'])) {
	header("Location: inloggning.php");
}
/**
 * Formaterar och sparar namn samt meddelande till filen
 * msg.dat
 * 
 * Programmet saknar nödvändiga kontroller
 * @author Henrik Bygren
 */

$name = "<hr><p>Från: " . $_SESSION["user"] . "</p>";
$msg = "<p>" . $_POST['message'] . "</p>";

file_put_contents("msg.dat", $name . $msg, FILE_APPEND);

header("location: klotterplank.php"); //Omdirigerar till klotterplanket
?>