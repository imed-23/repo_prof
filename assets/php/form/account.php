<?php
// Traitement du formulaire de création de compte
// Inclure la classe User depuis la racine du projet
// Inclure la classe User depuis la racine du projet, en utilisant un chemin absolu basé sur __DIR__
// Inclusion de la classe User depuis la racine du projet
// Inclusion correcte de la classe User depuis le répertoire database
require_once __DIR__ . '/../database/User.php';

$user = new User();

try {
// Gestion du téléchargement de la photo de profil
    $photoPath = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../../img/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $uniqueName = uniqid('profile_') . '_' . basename($_FILES['photo']['name']);
        $dest = $uploadDir . $uniqueName;
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $dest)) {
            // Stocker le chemin relatif pour la base de données
            $photoPath = 'assets/img/' . $uniqueName;
        }
    }

    $data = $_POST;
    if ($photoPath !== null) {
        $data['photo'] = $photoPath;
    }

    $user->createUser($data);

// Redirection vers la page de connexion après création du compte
    header('Location: /signin.php');
} catch (PDOException $e) {
    var_dump($e->getCode(), $e->getMessage());
}