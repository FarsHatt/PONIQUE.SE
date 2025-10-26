<?php
$server="localhost";
$usernameuntold="root";
$password="";
$db="ponique";

$conn = mysqli_connect($server, $usernameuntold, $password, $db);

if ($conn) {
echo "Ansluten";
}