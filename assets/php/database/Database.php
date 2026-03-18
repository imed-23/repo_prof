<?php

class Database
{
    protected PDO $pdo;

    public function __construct()
    {
        $this->pdo = new PDO('sqlite:' . __DIR__ . '/database.sqlite');
    }

    protected function hash(string $passphrase): string
    {
        return password_hash($passphrase, PASSWORD_DEFAULT);
    }
}