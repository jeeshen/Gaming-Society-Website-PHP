<?php
    include('header.php');
    if (!isset($_SESSION['userid']) && $_SESSION['usertype'] != 'admin') {
        header("location:home.php");
    }

    if(isset($_GET['eventId'])) {
        $_SESSION['eventid'] = $_GET['eventId'];
    }
    
    if (!isset($_SESSION['eventid'])){
        header("location: adminUpdateEvent.php");
    }
    
    $eventId = $_SESSION['eventid'];
?>
    <title>Delete Event</title>
    <style>
        input[type="submit"] {
            background-color: lightcoral;
            padding: 12px 4px 12px 4px;
            width: 160px;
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
            margin-left: 23%;
        }
        .addEvent{
            height: 410px;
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
            <h2>Delete Event</h2>
            <?php
                $eventName;
                $eventAvenue;
                $eventDate;
                $eventTime;

                require_once 'includes/dbh.inc.php';
                $sql = "SELECT * FROM events WHERE event_id = $eventId";
                $result = mysqli_query($conn, $sql);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $eventName = strtoupper($row['event_name']);
                        $eventAvenue = strtoupper($row['event_avenue']);
                        $eventDate = date("d-m-Y", strtotime($row['event_date']));
                        $eventTime = date ("H:i A", strtotime($row['event_time']));
                    }
                }
            ?>
            <form action="adminDeleteEvent.php" method="post" enctype="multipart/form-data">
                <label>Event ID:</label>
                <?php
                    echo $eventId;
                ?>
                <label>Event Name:</label>
                <?php
                    echo $eventName;
                ?>
                <label>Event Avenue:</label>
                <?php
                    echo $eventAvenue;
                ?>
                <label>Event Date:</label>
                <?php
                    echo $eventDate;
                ?>
                <label>Event Time:</label>
                <?php
                    echo $eventTime;
                ?><br/>
                <input type="submit" name="submit" value="CONFIRM DELETE">
            </form>
        </div>
        <?php 
            if($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_SESSION['userid']) && $_SESSION['usertype'] == "admin") {
                    require_once 'includes/dbh.inc.php';
                    $sql = "DELETE FROM events WHERE event_id = $eventId";
                    $result = mysqli_query($conn, $sql);
                    unset($_SESSION['eventid']);
                    echo "<script>window.location.href='adminUpdateEvent.php?error=successDelete';</script>";
                }
                else if (empty($_SESSION['userid'])){
                    echo "<script>window.location.href='adminDeleteEvent.php?error=noLogin';</script>";
                }
                else if ($_SESSION['usertype'] == 'user'){
                    echo "<script>window.location.href='adminDeleteEvent.php?error=notAdmin';</script>";
                }
            }

            if (isset($_GET['error'])) {
                if ($_GET["error"] == "noLogin") {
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