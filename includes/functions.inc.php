<?php

function emptyInputSignup($name, $email, $username, $password, $passwordRep) {
    if (empty($name) || empty($email) || empty($username) || empty($password) || empty($passwordRep)) {
        $result = true;
    }
    else {
        $result = false;
    }
    return $result;
}

function invalidUid($username) {
    $pattern = "/^[a-zA-Z0-9]*$/";
    if (!preg_match($pattern, $username)) {
        $result = true;
    }
    else {
        $result = false;
    }
    return $result;
}

function invalidEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $result = true;
    }
    else {
        $result = false;
    }
    return $result;
}

function passwordMatch($password, $passwordRep) {
    if ($password !== $passwordRep) {
        $result = true;
    }
    else {
        $result = false;
    }
    return $result;
}

function uidExists($conn, $username, $email) {
    $sql = "SELECT * FROM users WHERE usersUid = ? OR usersEmail = ?;";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("location: ../signup.php?error=stmtFailed");
        exit();
    }

    mysqli_stmt_bind_param($stmt, "ss", $username, $email);
    mysqli_stmt_execute($stmt);

    $resultData = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($resultData)) {
        return $row;
    }
    else {
        $result = false;
        return $result;
    }

    mysqli_stmt_close($stmt);
}

function createUser($conn, $name, $email, $username, $password) {
    $sql = "INSERT INTO users (usersName, usersEmail, usersUid, usersPassword, usersType) VALUES (?, ?, ?, ?, ?);";
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header("location: ../signup.php?error=stmtFailed");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $userType = "user";
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $username, $hashedPassword, $userType);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    require_once('../send.php');
    $subject = 'Registration Completed!';
    $message = 'Hi ' . $name . '! Thank you for registering on our gaming society website! You can now book events with your account.';
    sendEmail($email,$subject,$message);
    header("location: ../signup.php?error=none");
    exit();
}

function emptyInputLogin($username, $password) {
    if (empty($username) || empty($password)) {
        $result = true;
    }
    else {
        $result = false;
    }
    return $result;
}

function loginUser($conn, $username, $password) {
    $uidExists = uidExists($conn, $username, $username);

    if ($uidExists === false) {
        header("location: ../login.php?error=wrongInput");
        exit();
    }

    $hashedPassword = $uidExists["usersPassword"];
    $checkPassword = password_verify($password, $hashedPassword);

    if ($checkPassword === false) {
        header("location: ../login.php?error=wrongPassword");
        exit();
    }
    else if ($checkPassword === true) {
        session_start();
        $_SESSION["userid"] = $uidExists["usersId"];
        $_SESSION["useruid"] = $uidExists["usersUid"];
        $_SESSION['usertype'] = $uidExists["usersType"];
        header("location: ../home.php");
        exit();
    }
}

function getEmail($conn, $id) {
    $sql = "SELECT * FROM users where usersid = $id;";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            return $row['usersEmail'];
        }
    }
}

function getName($conn, $id) {
    require_once('dbh.inc.php');
    $sql = "SELECT * FROM users where usersid = $id;";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            return $row['usersUid'];
        }
    }
}

function getEventName($conn, $id) {
    require_once('dbh.inc.php');
    $sql = "SELECT * FROM events where event_id = $id;";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            return $row['event_name'];
        }
    }
}