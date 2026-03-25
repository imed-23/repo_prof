<?php
require_once __DIR__ . '/Database.php';

class User extends Database
{
    public function __construct()
    {
        parent::__construct();
        // Crée la table si elle n'existe pas déjà
        $this->createTable();
    }

    /**
     * Initialise la table `users` avec les colonnes attendues.
     */
    private function createTable(): void
    {
        $this->pdo->query('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    username VARCHAR(50) NOT NULL,
    photo VARCHAR(255) NULL
);');
    }

    /**
     * Retourne la liste de tous les utilisateurs.
     */
    public function getAllUsers(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM users');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Crée un utilisateur avec les données du formulaire.
     */
    public function createUser(array $data): void
    {
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, email, password, username, photo) VALUES (:first_name, :last_name, :email, :password, :username, :photo)");
        $stmt->bindValue(':first_name', htmlspecialchars($data['firstNames'] ?? $data['firstName'] ?? ''));
        $stmt->bindValue(':last_name', htmlspecialchars($data['lastName'] ?? ''));
        $stmt->bindValue(':email', htmlspecialchars($data['email'] ?? ''));
        $stmt->bindValue(':password', $this->hash($data['passphrase'] ?? $data['password'] ?? ''));
        $stmt->bindValue(':username', htmlspecialchars($data['username'] ?? ''));
        $stmt->bindValue(':photo', $data['photo'] ?? null);
        $stmt->execute();
    }

    /**
     * Vérifie les identifiants de connexion.
     */
    public function payloadVerify(array $data): bool
    {
        $stmt = $this->pdo->prepare("SELECT password FROM users WHERE email = :email");
        $stmt->bindValue(':email', $data['email']);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        return password_verify($data['passphrase'], $user['password']);
    }
}