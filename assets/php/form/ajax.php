<?php
header('Content-Type: application/json');
// Si on récupère des données depuis AJAX, même si c'est en POST
// on ne peut pas utiliser $_POST
// Utiliser à la place
$data = json_decode(file_get_contents('php://input'));

// Ici data est un tableau associatif avec les données du formulaire


