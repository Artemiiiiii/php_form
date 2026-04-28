<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Routing\Title;
use Controllers\CheckSingUp;
use Controllers\CheckSingIn;

$routTitle = new Title();
$title = $routTitle->title;

session_start();

require_once __DIR__ . '/../app/Views/head.php';
require_once __DIR__ . '/../app/Views/header.php';
require_once __DIR__ . '/../app/Views/title.php';

if ($title === 'Реєстрація')
{
    $singUp = new CheckSingUp();

    require_once __DIR__ . '/../app/Views/singUpForm.php';

    if (isset($_GET['action']) && $_GET['action'] === 'singUp')
    {
        $singUp->submit();
    }
}
else if ($title === 'Вхід')
{
    $singIn = new CheckSingIn();

    require_once __DIR__ . '/../app/Views/singInForm.php';

    if (isset($_GET['action']) && $_GET['action'] === 'singIn')
    {
        $singIn->submit();
    }
}

if (isset($_SESSION['access']) && $_SESSION['access'] === true && $title === 'Головна')
{
    require_once __DIR__ . '/../app/Views/welcome.php';
}

require_once __DIR__ . '/../app/Views/footer.php';

?>

</body>
</html>