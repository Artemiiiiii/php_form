<?php

namespace ModelClasses;

use mysqli_sql_exception;

class CreateTable extends GetDb
{
    private string $sql = "CREATE TABLE IF NOT EXISTS users (
                    id INT(6) UNSIGNED AUTO_INCREMENT NOT NULL,
                    username VARCHAR(300) NOT NULL,
                    email VARCHAR(300) NOT NULL,
                    password VARCHAR(300) NOT NULL,
                    PRIMARY KEY(id)
                    )";

    public function execute(): void
    {
        try{
            $this->getConnection()->query($this->sql);
        } catch (mysqli_sql_exception $e) {
            echo "Error creating table: " . $e->getMessage();
        } finally {
            $this->getConnection()->close();
        }
    }
}