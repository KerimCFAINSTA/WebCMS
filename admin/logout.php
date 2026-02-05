<?php

session_start();

if($_SESSION){
    session_unset(); //permet de détruire toutes les variables de session courante

    session_destroy();
    header('Location: /webcms/index.php');

}else{
    echo "Vous n'etes pas connecté";
}






?>