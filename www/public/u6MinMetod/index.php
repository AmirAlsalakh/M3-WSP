<?php
session_start();

if (isset($_SESSION['inloggad'])) {
	include("strukturer/inloggad.php");
} else {
	include("strukturer/inloggningEllerRegistration.php");
}
?>