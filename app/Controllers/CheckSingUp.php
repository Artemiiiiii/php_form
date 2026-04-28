<?php

namespace Controllers;

use ModelClasses\Users;

class CheckSingUp
{
    private(set) string $username = '', $email = '', $password = '', $valid = '';

    public function __construct()
    {
        if (isset($_SESSION['username']))
        {
            $this->username = $_SESSION['username'];
        }
        if (isset($_SESSION['email']))
        {
            $this->email = $_SESSION['email'];
        }
        if (isset($_SESSION['valid']))
        {
            $this->valid = $_SESSION['valid'];
        }
    }

    public function submit(): void
    {
        $this->username = htmlspecialchars(trim($_POST['username']));
        $this->email = htmlspecialchars(trim($_POST['email']));
        if ($_POST['password'] != '')
        {
            $this->password = password_hash(htmlspecialchars(trim($_POST['password'])), PASSWORD_DEFAULT);
        }

        $_SESSION['username'] = $this->username;
        $_SESSION['email'] = $this->email;
        $_SESSION['valid'] = '';

        if ($this->username != '' && $this->email != '' && $this->password != '')
        {
            $User = new Users($this->username, $this->email, $this->password);

            if (Users::GetUserByPrepare('username', $this->username) == null)
            {
                $User->SetUser();
                header('Location: singInForm');
            }
            else
            {
                $_SESSION['valid'] = 'Користувач вже існує';
                header('Location: singUpForm');
            }
        }
        else
        {
            $this->valid = 'Потрібно заповнити всі поля';
            $_SESSION['valid'] = $this->valid;
            header('Location: singUpForm');
        }
    }
}