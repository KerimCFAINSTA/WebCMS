<?php

$dsn = 'mysql:host=localhost;dbname=webcms;charset=utf8';
$user = 'root';
$password = '';

try {
    $bdd = new PDO($dsn, $user, $password);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Vous êtes connecté à la base de données";
    



} catch(PDOException $e){
    echo "Échec de la connexion : " . $e->getMessage();
}

?>
