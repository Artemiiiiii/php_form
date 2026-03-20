<?php
    $title = "Welcome";
    include('header.php');

?>

<h1><?=$title . " " . $_SESSION['username']?></h1>

<?php
    include_once "footer.php";