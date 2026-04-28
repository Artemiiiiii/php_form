<?php

namespace Routing;

class Title
{
    public string $title;

    public function __construct()
    {
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $this->title = match ($path) {
            '/singUpForm' => 'Реєстрація',
            '/singInForm' => 'Вхід',
            default => 'Головна'
        };
    }
}
