<?php
    include('header.php');
?>
    <title>Log In</title>
    <style>
        .loginForm {
            position: absolute;
            top: 20%;
        }
        .login{
            height: 240px;
            width: 360px;
            margin: auto;
            background: white;
            border-radius: 3px;
            text-align: center;
            margin-top: 385px;
            box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        h2 {
            margin-bottom: 2%;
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
            margin-top: 25%;
        }
        .errorMessage {
            text-align: center;
        }
        body {
            background-image: url(picture/login2.jpg);
            background-position: center;
            background-size: 3000px 1800px;
        }
    </style>
    <body>
        <div class="login">
            <h2>Log in</h2>
            <form action="includes/login.inc.php" method="post">
                <label>Email / Username</label>
                <input type="text" name="uid">
                <label>Password</label>
                <input type="password" name="password">
                <input type="submit" name="submit" value="LOG IN">
                <?php
                    if(isset($_GET["error"])) {
                        if ($_GET["error"] == "wrongPassword") {
                            echo "<p class=\"errorMessage\">Wrong password!</p>";
                        }
                        else if ($_GET["error"] == "wrongInput") {
                            echo "<p class=\"errorMessage\">Email/Username doesnt exists!</p>";
                        }
                        else if ($_GET["error"] == "emptyInput") {
                            echo "<p class=\"errorMessage\">Please fill up!</p>";
                        }
                    }
                ?>
            </form>
        </div>
    </body>
<?php
    include('footer.php');
?>