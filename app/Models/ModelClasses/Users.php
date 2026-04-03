<?php

namespace ModelClasses;

use Exception;
use PDO;
use PDOException;

class Users
{
    private string $username, $email, $password;
    public function __construct(string $username, string $email, string $password)
    {
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
    }

    public function SetUser(): void
    {
        $sql = 'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)';
        try {
            $stmt = ConnDb::getInstance()->conn->prepare($sql);
            $stmt->execute([
                ':username' => $this->username,
                ':email' => $this->email,
                ':password' => $this->password
            ]);
        } catch (PDOException $e) {
            throw new Exception("Error: " . $e->getMessage());
        }
    }

    public static function GetAllUsers(): array
    {
        $sql = 'SELECT * FROM users';
        try{
            $stmt = ConnDb::getInstance()->conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error: " . $e->getMessage());
        }
        return $result;
    }

    public static function GetUserByUsername(string $username): array|false
    {
        $sql = 'SELECT * FROM users WHERE username = :username';
        try{
            $stmt = ConnDb::getInstance()->conn->prepare($sql);
            $stmt->execute([':username' => $username]);
            $result = $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error: " . $e->getMessage());
        }
        return $result;
    }

    public static function RemoveUserByUsername(string $username): void
    {
        $sql = 'DELETE FROM users WHERE username = :username';
        try {
            $stmt = ConnDb::getInstance()->conn->prepare($sql);
            $stmt->execute([':username' => $username]);
        } catch (PDOException $e) {
            throw new Exception("Error: " . $e->getMessage());
        }
    }
}
