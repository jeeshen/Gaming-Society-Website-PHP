<?php
    include('header.php');
    if (!isset($_SESSION['userid']) && $_SESSION['usertype'] != 'admin') {
        header("location:home.php");
    }
?>
    <title>Admin Add Merch</title>
    <style>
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
            margin-top: 25px;
            letter-spacing: 1.5px;
            margin-left: 32%;
        }
        input[type="submit"]:hover {
            background-color: rgb(0,178,207);
        }
        .addMerch{
            height: 590px;
            width: 360px;
            margin: auto;
            background: white;
            text-align: center;
            border-radius: 10px;
            margin-top: 205px;
            box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }
        form {
            width: 300px;
            margin: 0 auto;
            text-align: left;
        }
        label {
            display: block;
            margin-top: 10px;
            margin-bottom: 5px;
            color: #555;
        }
        input[type="text"],
        input[type="password"],
        input[type="date"],
        input[type="time"],
        input[type="select"] {
            width: calc(100% - 22px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 10px;
            font-size: 16px;
        }
        body {
            background-color: #EBEBEB;
        }
        h2 {
            letter-spacing: 2px;
            margin-bottom: 30px;
        }
        .footer {
            margin-top: 5%;
        }
        @media (max-width: 1600px) {
            .addEvent {
                margin-top: 200px;
            }
        }
    </style>
    <body>
        <div class="adminNav">
            <a href="adminAddEvent.php">ADD EVENT</a>
            <a href="adminUpdateEvent.php">UPDATE EVENT</a>
            <a href="adminBookList.php">SEAT BOOK LIST</a>
            <a href="adminParticipantList.php">PARTICIPANT LIST</a>
            <a href="adminChart.php">CHART</a>
            <a class="current" href="adminAddMerch.php">MERCH</a>
        </div>
        <div class="addMerch">
            <h2>Add New Merch</h2>
            <form action="adminAddMerch.php" method="post" enctype="multipart/form-data">
                <label>Merch Name:</label>
                <input type="text" name="merchName">
                <label>Merch Price:</label>
                <input type="text" name="merchPrice">
                <label>Merch Description:</label>
                <textarea id="mDescription" name="mDescription" style="width: 292px; height: 200px; resize:none; font-size:16px;"></textarea>
                <label>Merch Image:</label>
                <input type='file' name='merchImage' accept='.jpg, .jpeg, .png, .webp'>
                <input type="submit" name="submit" value="ADD MERCH">
            </form>
        </div>
        <?php 
            if($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_SESSION['userid']) && $_SESSION['usertype'] == "admin") {
                    require_once 'includes/dbh.inc.php';
                    $merchName = mysqli_real_escape_string($conn,trim($_POST['merchName']));
                    $merchPrice = mysqli_real_escape_string($conn,trim($_POST['merchPrice']));
                    $mDescription = mysqli_real_escape_string($conn,trim($_POST['mDescription']));
    
                    if($merchName == NULL || $merchPrice == NULL || $mDescription == NULL) {
                        echo "<script>window.location.href='adminAddMerch.php?error=emptyInput';</script>";
                    }
                    else if (!is_numeric($merchPrice)) {
                        echo "<script>window.location.href='adminAddMerch.php?error=notNumber';</script>";
                    }
                    else if (isset($_FILES['merchImage']) && $_FILES['merchImage']['error'] === UPLOAD_ERR_OK) {
                        $fileName = $_FILES['merchImage']['name'];
                        $fileSize = $_FILES['merchImage']['size'];
                        $tempName = $_FILES['merchImage']['tmp_name'];
                        $validImageType = ['jpg', 'jpeg', 'png', 'webp'];
                        $imageExtension = explode('.', $fileName);
                        $imageExtension = strtolower(end($imageExtension));
                        if ($_FILES['merchImage']['error'] !== UPLOAD_ERR_OK) {
                            echo "<script>window.location.href='adminAddMerch.php?error=fileUploadError';</script>";
                        }
                        else if(!in_array($imageExtension, $validImageType)) {
                            echo "<script>window.location.href='adminAddMerch.php?error=invalidImageType';</script>";
                        }
                        else if ($fileSize > 1000000) {
                            echo "<script>window.location.href='adminAddMerch.php?error=fileLarge';</script>";
                        }
                        else {
                            $newImageName = uniqid() . '.' . $imageExtension;
                            move_uploaded_file($tempName, 'merch/'. $newImageName);
        
                            require_once 'includes/dbh.inc.php';
                            $query = "INSERT INTO merch (name, price, description, image) VALUES('$merchName', '$merchPrice', '$mDescription', '$newImageName');";
                            mysqli_query($conn, $query);
                            echo "<script>window.location.href='adminAddMerch.php?error=none';</script>";
                        }
                    }
                    else {
                        echo "<script>window.location.href='adminAddMerch.php?error=noImage';</script>";
                    }
                }
                else if (empty($_SESSION['userid'])){
                    echo "<script>window.location.href='adminAddMerch.php?error=noLogin';</script>";
                }
                else if ($_SESSION['usertype'] == 'user'){
                    echo "<script>window.location.href='adminAddMerch.php?error=notAdmin';</script>";
                }
            }

            if(isset($_GET["error"])) {
                if ($_GET["error"] == "emptyInput") {
                    echo "<script>
                    Swal.fire({
                    title: 'FAILED',
                    html: 'Please fill up all empty spaces!',
                    icon: 'error',
                    confirmButtonText: 'Okay',
                    allowHtml: true,
                    });
                    </script>";
                }
                else if ($_GET["error"] == "none") {
                    echo "<script>
                    Swal.fire({
                    title: 'SUCCESS',
                    text: 'You have added a new merch!',
                    icon: 'success',
                    confirmButtonText: 'Okay'
                    })
                    </script>";
                }
                else if ($_GET["error"] == "noImage") {
                    echo "<script>
                    Swal.fire({
                    title: 'FAILED',
                    html: 'No image found!',
                    icon: 'error',
                    confirmButtonText: 'Okay',
                    allowHtml: true,
                    });
                    </script>";
                }
                else if ($_GET["error"] == "invalidImageType") {
                    echo "<script>
                    Swal.fire({
                    title: 'FAILED',
                    html: 'Invalid image type!',
                    icon: 'error',
                    confirmButtonText: 'Okay',
                    allowHtml: true,
                    });
                    </script>";
                }
                else if ($_GET["error"] == "fileLarge") {
                    echo "<script>
                    Swal.fire({
                    title: 'FAILED',
                    html: 'Image file is too large!',
                    icon: 'error',
                    confirmButtonText: 'Okay',
                    allowHtml: true,
                    });
                    </script>";
                }
                else if ($_GET["error"] == "fileUploadError") {
                    echo "<script>
                    Swal.fire({
                    title: 'FAILED',
                    html: 'Image upload error!',
                    icon: 'error',
                    confirmButtonText: 'Okay',
                    allowHtml: true,
                    });
                    </script>";
                }
                else if ($_GET["error"] == "noLogin") {
                    echo "<script>
                    Swal.fire({
                    title: 'FAILED',
                    html: 'Please login to add merch!',
                    icon: 'error',
                    confirmButtonText: 'Okay',
                    allowHtml: true,
                    });
                    </script>";
                }
                else if ($_GET["error"] == "notAdmin") {
                    echo "<script>
                    Swal.fire({
                    title: 'FAILED',
                    html: 'You are not admin!',
                    icon: 'error',
                    confirmButtonText: 'Okay',
                    allowHtml: true,
                    });
                    </script>";
                }
                else if ($_GET["error"] == "notNumber") {
                    echo "<script>
                    Swal.fire({
                    title: 'FAILED',
                    html: 'Please only enter number for price!',
                    icon: 'error',
                    confirmButtonText: 'Okay',
                    allowHtml: true,
                    });
                    </script>";
                }
            }
        ?>
    </body>
<?php
    include ('footer.php');
?>