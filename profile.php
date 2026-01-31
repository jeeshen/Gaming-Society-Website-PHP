<?php
    include ('header.php');
    if (!isset($_SESSION['userid'])) {
        header("location:home.php");
    }
    $userId = $_SESSION['userid'];
?>

    <title>Account Profile</title>
    <style>
        body {
            margin-top: 10%;
        }
        .container{
            width: 355px;
            margin: auto;
            background: white;
            border-radius: 5px;
            margin-top: 100px;
            box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1);
            padding: 20px;
            text-align: center;
            height: 540px;
        }
        form {
            width: 300px;
            margin: 0 auto;
            display: block;
            flex-direction: flex;
        }
        input[type='file'] {
            margin-bottom: 3%;
            text-align: center;
            width: 33%;
        }
        ::-webkit-file-upload-button {
            display: none;
            text-align: center;
        }
        .custom-file-upload {
            background-color: rgb(11, 196, 226);
            padding: 12px 4px 12px 4px;
            width: 230px;
            border-radius: 35px;
            font-size: 13px;
            text-align: center;
            color: black;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease-in-out;
            border: 0;
            letter-spacing: 1.5px;
            display: inline-block;
        }
        .custom-file-upload:hover {
            background-color: rgb(0,178,207);
        }
        input[type='submit'] {
            background-color: rgb(11, 196, 226);
            padding: 12px 4px 12px 4px;
            width: 230px;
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
        }
        input[type='submit']:hover{
            background-color: rgb(0,178,207);
        }
        .container img{
            border-radius: 50%; 
            margin-bottom: 20px;
            margin-top: 20px;
            max-width: 75%;
            width: 213px;
            height: 213px;
            
        }
        body {
            background-color: #EBEBEB;
        }
        input[type='text']{
            width: 75%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .footer {
            margin-top: 5%;
        }
        h2 {
            font-size: 20px;
            margin-top: 4%;
            margin-bottom: 4%;
        }
    </style>
    <body>
        <div class="container">
            <?php
                require_once 'includes/dbh.inc.php';
                $sql = "SELECT profilePicture FROM users WHERE usersId = $userId";
                $result = mysqli_query($conn, $sql);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $profilePicture = $row['profilePicture'];

                        if ($profilePicture !== null || isset($profilePicture)) {
                            echo "<img src='profilePicture/$profilePicture' alt='$profilePicture'/>";
                        } else {
                            echo "<img src='picture/emptyprofile.webp'/>";
                        }   
                    }
                }
                else {
                    echo "<img src='picture/emptyprofile.webp'/>";
                }
            ?>
            <form action='profile.php' method='post' enctype='multipart/form-data'>
                <input id="file-upload" type='file' name='profilePicture' accept='.jpg, .jpeg, .png'>
                <label for="file-upload" class="custom-file-upload"><i class="fa fa-upload" aria-hidden="true" style='font-size: 15px;'></i>  UPLOAD PROFILE IMAGE</label>
                <?php if(isset($_FILES['profilePicture']['name'])): ?>
        <span><?php echo $_FILES['profilePicture']['name']; ?></span>
    <?php endif; ?>
                <input type='submit' value='SUBMIT'>
            </form>
            <?php
                if($_SERVER['REQUEST_METHOD'] == 'POST') {
                    if (isset($_FILES['profilePicture']) && $_FILES['profilePicture']['error'] === UPLOAD_ERR_OK) {
                        $fileName = $_FILES['profilePicture']['name'];
                        $fileSize = $_FILES['profilePicture']['size'];
                        $tempName = $_FILES['profilePicture']['tmp_name'];
                        $validImageType = ['jpg', 'jpeg', 'png'];
                        $imageExtension = explode('.', $fileName);
                        $imageExtension = strtolower(end($imageExtension));
                        if ($_FILES['profilePicture']['error'] !== UPLOAD_ERR_OK) {
                            echo "<script>window.location.href='adminAddEvent.php?error=fileUploadError';</script>";
                        }
                        else if(!in_array($imageExtension, $validImageType)) {
                            echo "<script>window.location.href='adminAddEvent.php?error=invalidImageType';</script>";
                        }
                        else if ($fileSize > 1000000) {
                            echo "<script>window.location.href='adminAddEvent.php?error=fileLarge';</script>";
                        }
                        else {
                            $newImageName = uniqid() . '.' . $imageExtension;
                            move_uploaded_file($tempName, 'profilePicture/'. $newImageName);
        
                            require_once 'includes/dbh.inc.php';
                            $query = "UPDATE users SET profilePicture = '$newImageName' WHERE usersId = $userId;";
                            $result = mysqli_query($conn, $query);
                            echo "<script>window.location.href='profile.php?error=changed';</script>";
                        }
                    }
                }
            ?>
            <h2>Change Username:</h2>
            <form action='profile.php' method='post' enctype='multipart/form-data'>
                    <?php
                        echo "<input type='text' name='useruid' value='";
                        require_once 'includes/dbh.inc.php';
                        $sql = "SELECT * FROM users WHERE usersId = $userId";
                        $result = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo $row['usersUid'];
                            }
                        }
                        echo "'>";
                    ?>
                <input type='submit' value='SUBMIT'>
            </form>
        </div>
        <?php
            if($_SERVER['REQUEST_METHOD'] == 'POST'){
                $newUsername = $_POST['useruid'];
                if ($newUsername === NULL) {
                    echo "ERROR";
                }
                else {
                    require_once 'includes/dbh.inc.php';
                    $sql = "UPDATE users SET usersUid = '$newUsername' WHERE usersId = $userId;";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        $_SESSION['useruid'] = $newUsername;
                        echo "<script>window.location.href='profile.php?error=success';</script>";
                    }
                }
            }
            if(isset($_GET["error"])) {
                if ($_GET["error"] == "success") {
                    echo "<script>
                    Swal.fire({
                    title: 'SUCCESS',
                    html: 'You have changed your username!',
                    icon: 'success',
                    confirmButtonText: 'Okay',
                    allowHtml: true,
                    });
                    </script>";
                }
                else if ($_GET["error"] == "changed") {
                    echo "<script>
                    Swal.fire({
                    title: 'SUCCESS',
                    html: 'You have changed your profile picture!',
                    icon: 'success',
                    confirmButtonText: 'Okay',
                    allowHtml: true,
                    });
                    </script>";
                }
            }
        ?>
    </body>
<?php
    include ('footer.php')
?>