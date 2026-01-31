<?php
    include('header.php');
    if (!isset($_SESSION['userid']) && $_SESSION['usertype'] != 'admin') {
        header("location:home.php");
    }

    if(isset($_GET['eventId'])) {
        $_SESSION['eventid'] = $_GET['eventId'];
    }
    
    if (!isset($_SESSION['eventid'])) {
        header("location: adminUpdateEvent.php");
        exit();
    }
    
    $eventId = $_SESSION['eventid'];
?>
    <title>Edit Event</title>
    <style>
        input[type="submit"] {
            background-color: rgb(11, 196, 226);
            padding: 12px 4px 12px 4px;
            width: 130px;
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
            height: 605px;
            width: 360px;
            margin: auto;
            background: white;
            text-align: center;
            border-radius: 10px;
            margin-top: 220px;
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
        textarea {
            width: calc(100% - 22px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 10px;
            font-size: 16px;
            height: 22px;
            resize: none;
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
            <a class="current" href="adminUpdateEvent.php">UPDATE EVENT</a>
            <a href="adminBookList.php">SEAT BOOK LIST</a>
            <a href="adminParticipantList.php">PARTICIPANT LIST</a>
            <a href="adminChart.php">CHART</a>
            <a href="adminMerch.php">MERCH</a>
        </div>
        <div class="addEvent">
            <h2>Edit Event</h2>
            <form action="adminUpdateEventPanel.php" method="post" enctype="multipart/form-data">
                <label>Event ID:</label>
                <?php
                    echo $eventId;
                    require_once('includes/dbh.inc.php');
                    $sql = "SELECT * FROM events WHERE event_id = $eventId;";
                    $result = mysqli_query($conn, $sql);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "
                            <label>Event Name:</label>
                            <textarea name='eventName'>". $row['event_name']."</textarea>
                            <label>Event Avenue:</label>
                            <textarea name='eventAvenue'>". $row['event_avenue']."</textarea>
                            <label>Event Date:</label>
                            <input type='date' name='eventDate' value='".$row['event_date']."'>
                            <label>Event Time:</label>
                            <input type='time' name='eventTime' value='".$row['event_time']."'>
                            ";
                        }
                    }
                ?>
                <label>Event Image:</label>
                <input type='file' name='eventImage' accept='.jpg, .jpeg, .png'>
                <input type="submit" name="submit" value="CONFIRM EDIT">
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
                        echo "<script>window.location.href='adminUpdateEventPanel.php?error=emptyInput';</script>";
                    }
                    else if (isset($_FILES['eventImage']) && $_FILES['eventImage']['error'] === UPLOAD_ERR_OK) {
                        $fileName = trim($_FILES['eventImage']['name']);
                        $fileSize = $_FILES['eventImage']['size'];
                        $tempName = $_FILES['eventImage']['tmp_name'];
                        $validImageType = ['jpg', 'jpeg', 'png'];
                        $imageExtension = explode('.', $fileName);
                        $imageExtension = strtolower(end($imageExtension));
                        if ($_FILES['eventImage']['error'] !== UPLOAD_ERR_OK) {
                            echo "<script>window.location.href='adminUpdateEventPanel.php?error=fileUploadError';</script>";
                        }
                        else if(!in_array($imageExtension, $validImageType)) {
                            echo "<script>window.location.href='adminUpdateEventPanel.php?error=invalidImageType';</script>";
                        }
                        else if ($fileSize > 1000000) {
                            echo "<script>window.location.href='adminUpdateEventPanel.php?error=fileLarge';</script>";
                        }
                        else {
                            $newImageName = uniqid() . '.' . $imageExtension;
                            move_uploaded_file($tempName, 'eventImage/'. $newImageName);
        
                            require_once 'includes/dbh.inc.php';
                            $query = "UPDATE events SET event_name = '$eventName', event_date = '$eventDate', event_time = '$eventTime', event_avenue = '$eventAvenue', event_image = '$newImageName' WHERE event_id = ".$eventId.";";
                            mysqli_query($conn, $query);
                            unset($_SESSION['eventid']);
                            echo "<script>window.location.href='adminUpdateEvent.php?error=none';</script>";
                        }
                    }
                    else {
                        echo "<script>window.location.href='adminUpdateEventPanel.php?error=noImage';</script>";
                    }
                }
                else if (empty($_SESSION['userid'])){
                    echo "<script>window.location.href='adminUpdateEventPanel.php?error=noLogin';</script>";
                }
                else if ($_SESSION['usertype'] == 'user'){
                    echo "<script>window.location.href='adminUpdateEventPanel.php?error=notAdmin';</script>";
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