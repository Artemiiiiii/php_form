<?php
    $title = "Реєстрація";
    include_once 'header.php';

    if (isset($_SESSION['username']))
        $username = $_SESSION['username'];
    else
        $username = "";
    if (isset($_SESSION['email']))
        $email = $_SESSION['email'];
    else
        $email = "";
    if (isset($_SESSION['valid']))
        $valid = $_SESSION['valid'];
    else
        $valid = "";

?>

        <h1><?=$title?></h1>
        <form method="POST" action="check_sing_up.php">
            <div class="name_field">
                <label for="username">Name</label>
                <input type="text" value="<?=$username?>"  id="username" name="username" placeholder="Your name..">
            </div>
            <div class="email_field">
                <label for="email">Email</label>
                <input type="email" value="<?=$email?>"  id="email" name="email" placeholder="Your Email..">
            </div>
            <div class="password_field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Your password..">
            </div>
            <div class="error_message"><?=$valid?></div>
            <div class="submit_field">
                <input type="submit" value="Submit">
            </div>
        </form>

<?php
include_once "footer.php";