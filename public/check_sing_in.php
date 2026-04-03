<?php
//$servername_db = "db";
//$username_db = "db";
//$password_db = "db";
//$dbname_db = "db";

session_start();

unset($_SESSION['username']);
unset($_SESSION['email']);
if (isset($_SESSION['valid']))
    unset($_SESSION['valid']);

$username = htmlspecialchars(trim($_POST["username"]));
$password = htmlspecialchars(trim($_POST["password"]));

$_SESSION['username'] = $username;

if ($username == "" || $_POST["password"] == "" ) {
    $_SESSION['valid'] = 'Fill all the fields';
    header('Location: singInForm.php');
//} else {
//    $conn = new mysqli($servername_db, $username_db, $password_db, $dbname_db);
//    if ($conn->connect_error) {
//        die("Connection failed: " . $conn->connect_error);
//    }
//
//    $sql = "SELECT * FROM users WHERE username = '$username'";
//    $result = $conn->query($sql);
    if ($result->num_rows < 1) {
        $_SESSION['valid'] = "Username or password is incorrect";
        header('Location: singInForm.php');
    } else {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            header('Location: welcome.php');
        } else {
            $_SESSION['valid'] = "Username or password is incorrect";
            header('Location: singInForm.php');
        }
    }
    $conn->close();
}