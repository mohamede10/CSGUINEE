<?php
$password = 'admin12345';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Mot de passe : " . $password . "\n";
echo "Hash : " . $hash . "\n";
?>

UPDATE admin SET mot_de_passe = '$2y$10$vY.sDxKeApBEYMEFjYAoauObFxuBdSUFTvkxYIBMNR0.lETjQFX82' WHERE id = 1;