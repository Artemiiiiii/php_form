<?php

namespace ModelClasses;

use Exception;
use PDOException;

class Users
{
    protected string $username, $email, $password;

    public function __construct(string $username, string $email, string $password)
    {
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
    }

    public static function conn($sql): false|\PDOStatement
    {
        return ConnDb::getInstance()->conn->prepare($sql);
    }

    public function SetUser(): void
    {
        $sql = 'INSERT INTO users (username, email, password) VALUES (:username, :email, :password)';
        try {
            $stmt = self::conn($sql);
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
            $stmt = self::conn($sql);
            $stmt->execute();
            $result = $stmt->fetchAll();
        } catch (PDOException $e) {
            throw new Exception("Error: " . $e->getMessage());
        }
        return $result;
    }

    public static function GetUserByPrepare(string $column, $value): array|false
    {
        $sql = "SELECT * FROM users WHERE $column = :value";
        try{
            $stmt = self::conn($sql);
            $stmt->execute([':value' => $value]);
            $result = $stmt->fetch();
        } catch (PDOException $e) {
            throw new Exception("Error: " . $e->getMessage());
        }
        return $result;
    }

    public static function RemoveUserByPrepare($column, $value): void
    {
        $sql = "DELETE FROM users WHERE $column = :value";
        try {
            $stmt = self::conn($sql);
            $stmt->execute([':value' => $value]);
        } catch (PDOException $e) {
            throw new Exception("Error: " . $e->getMessage());
        }
    }
}
