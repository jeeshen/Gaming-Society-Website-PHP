<?php
    session_start();
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="css/style.css">
        <link rel="icon" type="image/x-icon" href="picture/favicon.png">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <header>
        <div class="navBar">
            <div>
                <img class="logo" src="picture/logo.png">
            </div>
            <ul>
                <li><a id='home' href="home.php">HOME</a></li>
                <li><a id='aboutus' href="aboutus.php">ABOUT US</a></li>
                <li><a id='event' href="event.php">EVENT</a></li>
                <li><a id='merch' href="merch.php">MERCH</a></li>
                <?php
                    if (isset($_SESSION['useruid'])) {
                        if ($_SESSION['usertype'] == "admin") {
                            echo "<li><a href='adminAddEvent.php'>ADMIN</a></li>";
                        }
                    }
                ?>
            </ul>
            <ul class="loginButtons">
                <?php
                    if (isset($_SESSION["useruid"])) {
                        echo "<a class=\"profileButton\"href=\"profile.php\">HI, " . strtoupper($_SESSION["useruid"]) . "</a>";
                        echo "<a class=\"loginButton\" href=\"logout.php\">LOG OUT</a>";
                    }
                    else {
                        echo "<a class=\"loginButton\" href=\"signup.php\">SIGN UP</a>";
                        echo "<a class=\"loginButton\" href=\"login.php\">LOG IN</a>";
                    }
                ?>
            </ul>
        </div>
    </header>