<?php
$host = 'localhost';
$dbname = 'u571860992_csguinee';
$user = 'u571860992_csguinee';
$pass = '12345.MKc';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>

