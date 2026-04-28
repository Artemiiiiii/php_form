<?php

namespace Controllers;

use ModelClasses\Users;

class CheckSingIn
{
    private(set) string $username = '', $password = '', $valid = '';

    public function __construct()
    {
        if (isset($_SESSION['username']))
        {
            $this->username = $_SESSION['username'];
        }
        if (isset($_SESSION['valid']))
        {
            $this->valid = $_SESSION['valid'];
        }
    }

    public function submit(): void
    {
        $this->username = htmlspecialchars(trim($_POST['username']));
        $this->password = htmlspecialchars(trim($_POST['password']));
        $_SESSION['username'] = $this->username;
        $_SESSION['valid'] = '';

        if ($this->username != '' && $this->password != '')
        {
            $User = Users::GetUserByPrepare('username', $this->username);

            if ($User != null && password_verify($this->password, $User['password']))
            {
                $_SESSION['access'] = true;
                header('Location: /');

            }
            else
            {
                $_SESSION['valid'] = 'Невірний логін або пароль';
                header('Location: singInForm');
            }
        }
        else
        {
            $this->valid = 'Потрібно заповнити всі поля';
            $_SESSION['valid'] = $this->valid;
            header('Location: singInForm');
        }
    }
}
