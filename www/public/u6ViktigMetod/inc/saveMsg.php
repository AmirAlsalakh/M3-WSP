<?php
session_start();
/**
 * Formaterar och sparar namn samt meddelande till filen
 * msg.dat
 * 
 * Programmet saknar nödvändiga kontroller
 * @author Henrik Bygren
 */

$name = "<hr><p>Från: " . $_SESSION['user'] . "</p>";
$msg = "<p>" . $_POST['message'] . "</p>";

file_put_contents("msg.txt", $name . $msg, FILE_APPEND);

header("location: ../index.php?page=klotterplank"); 
?>