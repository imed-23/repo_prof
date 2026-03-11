<?php

require_once 'Database.php';

class User extends Database
{
    public function __construct()
    {
        parent::__construct();
        $this->createTable();
    }

    private function createTable(): void
    {
        $this->pdo->query('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
)');
    }

    public function createUser(array $data): void
    {
        //'{$data['firstName']}', '{$data['lastName']}', '{$data['email']}', '{$data['passphrase']}'
        $stmt = $this->pdo->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (:first_name, :last_name, :email, :password)");
        $stmt->bindValue(':first_name', htmlspecialchars($data['firstName']));
        $stmt->bindValue(':last_name', htmlspecialchars($data['lastName']));
        $stmt->bindValue(':email', htmlspecialchars($data['email']));
        $stmt->bindValue(':password', $this->hash($data['passphrase']));
        $stmt->execute();
    }

    public function getAllUsers(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM users');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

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