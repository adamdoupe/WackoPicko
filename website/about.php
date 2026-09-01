<?php
require_once("include/html_functions.php");

// VULNERABILIDAD 1: credencial hardcodeada (php:S2068)
$dbPassword = "SuperSecret123!";
$conn = mysqli_connect("localhost", "admin", $dbPassword, "app");

// VULNERABILIDAD 2: XSS reflejado — input del usuario directo al HTML (php:S5131)
echo "<div>Bienvenido, " . $_GET['name'] . "</div>";

// CODE SMELL: variable declarada y nunca usada (php:S1481)
$unusedVariable = 42;
?>
<?php our_header("home"); ?>
<?php our_footer(); ?>
