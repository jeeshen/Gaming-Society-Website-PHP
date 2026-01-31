<?php

if (isset($_POST["submit"])) {
    require_once 'dbh.inc.php';
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn,$_POST["email"] );
    $username = mysqli_real_escape_string($conn, $_POST["uid"]);
    $password = mysqli_real_escape_string($conn, $_POST["password"]);
    $passwordRep = mysqli_real_escape_string($conn,$_POST["passwordRep"] );

    require_once 'functions.inc.php';

    if (emptyInputSignup($name, $email, $username, $password, $passwordRep) !== false) {
        header("location: ../signup.php?error=emptyInput");
        exit();
    }
    if (invalidUid($username) !== false) {
        header("location: ../signup.php?error=invalidUid");
        exit();
    }
    if (invalidEmail($email) !== false) {
        header("location: ../signup.php?error=invalidEmail");
        exit();
    }
    if (passwordMatch($password, $passwordRep) !== false) {
        header("location: ../signup.php?error=passwordsNotMatch");
        exit();
    }
    if (uidExists($conn, $username, $email) !== false) {
        header("location: ../signup.php?error=usernameOrEmailTaken");
        exit();
    }

    createUser($conn, $name, $email, $username, $password);
}
else {
    header("location: ../signup.php");
    exit();
}