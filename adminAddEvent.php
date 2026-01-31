<?php
    include('header.php');
    if (!isset($_SESSION['userid']) && $_SESSION['usertype'] != 'admin') {
        header("location:home.php");
    }
?>
    <title>Admin Add Event</title>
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
            margin-top: 20px;
            letter-spacing: 1.5px;
            margin-left: 32%;
        }
        input[type="submit"]:hover {
            background-color: rgb(0,178,207);
        }
        .addEvent{
            height: 535px;
            width: 360px;
            margin: auto;
            background: white;
            text-align: center;
            border-radius: 10px;
            margin-top: 200px;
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
        @media (max-width: 1600px) {
            .addEvent {
                margin-top: 200px;
            }
        }
        .footer {
            margin-top: 5%;
        }
    </style>
    <body>
        <div class="adminNav">
            <a class="current" href="adminAddEvent.php">ADD EVENT</a>
            <a href="adminUpdateEvent.php">UPDATE EVENT</a>
            <a href="adminBookList.php">SEAT BOOK LIST</a>
            <a href="adminParticipantList.php">PARTICIPANT LIST</a>
            <a href="adminChart.php">CHART</a>
            <a href="adminMerch.php">MERCH</a>
        </div>
        <div class="addEvent">
            <h2>Add New Event</h2>
            <form action="adminAddEvent.php" method="post" enctype="multipart/form-data">
                <label>Event Name:</label>
                <input type="text" name="eventName">
                <label>Event Avenue:</label>
                <input type="text" name="eventAvenue">
                <label>Event Date:</label>
                <input type="date" name="eventDate">
                <label>Event Time:</label>
                <input type="time" name="eventTime">
                <label>Event Image:</label>
                <input type='file' name='eventImage' accept='.jpg, .jpeg, .png'>
                <input type="submit" name="submit" value="ADD EVENT">
            </form>
        </div>
        <?php 
            if($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_SESSION['userid']) && $_SESSION['usertype'] == "admin") {
                    require_once 'includes/dbh.inc.php';
                    $eventName = mysqli_real_escape_string($conn,trim($_POST['eventName']));
                    $eventAvenue = mysqli_real_escape_string($conn,trim($_POST['eventAvenue']));
                    $eventDate = mysqli_real_escape_string($conn,trim($_POST['eventDate']));
                    $eventTime = mysqli_real_escape_string($conn,trim($_POST['eventTime']));
    
                    if($eventName == NULL || $eventAvenue == NULL || $eventDate == NULL || $eventTime == NULL) {
                        echo "<script>window.location.href='adminAddEvent.php?error=emptyInput';</script>";
                    }
                    else if (isset($_FILES['eventImage']) && $_FILES['eventImage']['error'] === UPLOAD_ERR_OK) {
                        $fileName = $_FILES['eventImage']['name'];
                        $fileSize = $_FILES['eventImage']['size'];
                        $tempName = $_FILES['eventImage']['tmp_name'];
                        $validImageType = ['jpg', 'jpeg', 'png'];
                        $imageExtension = explode('.', $fileName);
                        $imageExtension = strtolower(end($imageExtension));
                        if ($_FILES['eventImage']['error'] !== UPLOAD_ERR_OK) {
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
                            move_uploaded_file($tempName, 'eventImage/'. $newImageName);
        
                            require_once 'includes/dbh.inc.php';
                            $query = "INSERT INTO events (event_name, event_date, event_time, event_avenue, event_image) VALUES('$eventName', '$eventDate', '$eventTime', '$eventAvenue', '$newImageName');";
                            mysqli_query($conn, $query);
                            echo "<script>window.location.href='adminAddEvent.php?error=none';</script>";
                        }
                    }
                    else {
                        echo "<script>window.location.href='adminAddEvent.php?error=noImage';</script>";
                    }
                }
                else if (empty($_SESSION['userid'])){
                    echo "<script>window.location.href='adminAddEvent.php?error=noLogin';</script>";
                }
                else if ($_SESSION['usertype'] == 'user'){
                    echo "<script>window.location.href='adminAddEvent.php?error=notAdmin';</script>";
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
                    text: 'You have added a new event!',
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
                    html: 'Please login to add event!',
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
            }
        ?>
    </body>
<?php
    include ('footer.php');
?>