<?php
    include('header.php');
?>
    <style>
        .signup {
            width: 360px;
            margin: auto;
            background: white;
            border-radius: 3px;
            text-align: center;
            margin-top: 100px;
            box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            margin-top: 10%;
            height: 530px;
        }
        h2 {
            margin-top: 15px;
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
        }
        form {
            width: 300px;
            margin: 0 auto;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        input[type="text"],
        input[type="password"] {
            width: calc(100% - 22px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 10px;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: rgb(11, 196, 226);
            padding: 12px 4px 12px 4px;
            width: 110px;
            border-radius: 35px;
            font-size: 13px;
            text-align: center;
            color: black;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease-in-out;
            border: 0;
            margin-top: 10px;
            letter-spacing: 1.5px;
            margin-left: 32%;
        }
        input[type="submit"]:hover {
            background-color: rgb(0,178,207);
        }
        .footer{
            margin-top: 10%;
        }
        body {
            background-image: url(picture/login2.jpg);
            background-size: cover;
            background-position-x: 46%;
            background-position-y: 52521%;
        }
        .errorMessage {
            margin: 20px;
        }
    </style>
    <body>
        <div class="signup">
            <h2>Sign up</h2>
            <form action="includes/signup.inc.php" method="post">
                <label>Name</label>
                <input type="text" name="name">
                <label>Email</label>
                <input type="text" name="email">
                <label>Username</label>
                <input type="text" name="uid">
                <label>Password</label>
                <input type="password" name="password">
                <label>Repeat Password</label>
                <input type="password" name="passwordRep">
                <input type="submit" name="submit" value="SIGN UP">
            </form>
            <?php
                if(isset($_GET["error"])) {
                    if ($_GET["error"] == "emptyInput") {
                        echo "<p class=\"errorMessage\">Please fill up all empty space!</p>";
                    }
                    else if ($_GET["error"] == "invalidUid") {
                        echo "<p class=\"errorMessage\">Please choose proper username!</p>";
                    }
                    else if ($_GET["error"] == "invalidEmail") {
                        echo "<p class=\"errorMessage\">Please write a proper email!</p>";
                    }
                    else if ($_GET["error"] == "passwordsNotMatch") {
                        echo "<p class=\"errorMessage\">Passwords not matched!</p>";
                    }
                    else if ($_GET["error"] == "usernameOrEmailTaken") {
                        echo "<p class=\"errorMessage\">Username or email taken!</p>";
                    }
                    else if ($_GET["error"] == "none") {
                        echo "<p class=\"errorMessage\">Successfully registered!</p>";
                    }
                    else if ($_GET["error"] == "stmtFailed") {
                        echo "<p class=\"errorMessage\">Something went wrong!</p>";
                    }
                }
            ?>
        </div>
    </body>
<?php
    include('footer.php');
?>