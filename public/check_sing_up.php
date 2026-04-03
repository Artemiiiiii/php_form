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

$email = htmlspecialchars(trim($_POST["email"]));
$username = htmlspecialchars(trim($_POST["username"]));
$password = password_hash(htmlspecialchars(trim($_POST["password"])), PASSWORD_DEFAULT);

$_SESSION['username'] = $username;
$_SESSION['email'] = $email;

if ($username == "" || $email == "" || $_POST["password"] == "") {
    $_SESSION['valid'] = 'Fill all the fields';
    header('Location: singUpForm.php');
//} else {
//    $conn = new mysqli($servername_db, $username_db, $password_db, $dbname_db);
//    if ($conn->connect_error) {
//        die("Connection failed: " . $conn->connect_error);
//    }
//
//    $sql = "CREATE TABLE IF NOT EXISTS users (
//    id INT(6) UNSIGNED AUTO_INCREMENT NOT NULL,
//    username VARCHAR(300) NOT NULL,
//    email VARCHAR(300) NOT NULL,
//    password VARCHAR(300) NOT NULL,
//    PRIMARY KEY(id)
//    );";
//
//    if ($conn->query($sql) !== true) {
//        die("Error creating table: " . $conn->error);
//    }
//
//    $sql = "SELECT * FROM users WHERE username = '$username'";
//    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $_SESSION['valid'] = "Username already exists";
        header('Location: singUpForm.php');
//    } else {
//        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
//        if ($stmt = $conn->prepare($sql)) {
//            $stmt->bind_param("sss", $username, $email, $password);
//            $stmt->execute();
//        } else {
//            die("Error: " . $sql . "<br>" . $conn->error);
//        }
//        $stmt->close();
        header('Location: singInForm.php');
//    }
//    $conn->close();
//}
