<?php
    include ('header.php');
    if (!isset($_SESSION['userid']) && $_SESSION['usertype'] != 'admin') {
        header("location:home.php");
    }
?>
    <title>Participant List</title>
    <style>
        body {
            background-color: #EBEBEB;
        }
        .events {
            margin-top: 12%;
            width: 100%;
            display: grid;
            grid-template-columns: 620px 620px 620px;
        }
        .imageBox {
            width: 500px;
            height: 300px;
        }
        .events img {
            object-fit: cover;
            width: 100%;
            height: 100%;
            border-radius: 10px 10px 0 0;
        }
        .event {
            margin-bottom: 80px;
            width: 500px;
            padding-bottom: 20px;
            margin-left: auto;
            margin-right: auto;
            box-shadow: rgba(50, 50, 93, 0.25) 0px 13px 27px -5px, rgba(0, 0, 0, 0.3) 0px 8px 16px -8px;
            border-radius: 10px;
            transition: 0.2s ease-in-out;
        }
        .event:hover {
            transform: scale(1.05);
        }
        .eventDesc {
            margin-left: 7%;
        }
        .event p{
            margin-top: 3%;
            line-height: 10px;
            letter-spacing: 1px;
        }
        .event h2 {
            margin-top: 3%;
        }
        .event a {
            background-color: #1AD1E3;
            padding: 8px 35px;
            border-radius: 35px;
            font-size: 13px;
            text-align: center;
            font-weight: 700;
            cursor: pointer;
            margin-left: 34%;
            transition: 0.2s ease-in-out;
            text-decoration: none;
            color: black;
        }
        .event a:hover {
            background-color: rgb(0,178,207);
        }
        p.eventAvenue {
            color: rgb(0,178,207);
            line-height: 0;
            margin-top: 3%;
        }
        .footer {
            top: 500%;
        }
        @media (max-width: 1600px) {
            .events {
                grid-template-columns: 510px 510px 510px;
            }
            .event {
                width: 440px;
                margin-left: auto;
                margin-right: auto;
            }
            .imageBox {
                width: 440px;
                height: 300px;
            }
        }
    </style>
    <body>
        <div class="adminNav">
            <a href="adminAddEvent.php">ADD EVENT</a>
            <a href="adminUpdateEvent.php">UPDATE EVENT</a>
            <a href="adminBookList.php">SEAT BOOK LIST</a>
            <a class="current" href="adminParticipantList.php">PARTICIPANT LIST</a>
            <a href="adminChart.php">CHART</a>
            <a href="adminMerch.php">MERCH</a>
        </div>
            <div class='events'>
                <?php
                    require_once ('includes/dbh.inc.php');
                    $sql = "SELECT * from events;";
                    $result = mysqli_query($conn, $sql);
                    $resultCheck = mysqli_num_rows($result);
                    if ($resultCheck > 0 ) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            require_once ('includes/dbh.inc.php');
                            $sql = "SELECT DISTINCT usersId from seat WHERE event_id = ". $row['event_id'].";";
                            $result2 = mysqli_query($conn, $sql);
                            $numParticipant;
                            if ($result2) {
                                $numParticipant= mysqli_num_rows($result2);
                            }
                            $newDate = date("d M Y", strtotime($row['event_date']));  
                            $newTime = date ("h:i A", strtotime($row['event_time']));
                            echo "<div class='event'><div class='imageBox'><img src='eventImage/". $row['event_image']."' alt='".$row['event_image']."'></div>";
                            echo "<div class='eventDesc'>";
                            echo '<h2>' . strtoupper($row['event_name']) . "</h2>";
                            echo '<p class="eventAvenue"><i class="fa fa-map-marker" aria-hidden="true"></i> ' . strtoupper($row['event_avenue']) . "</p>";
                            echo '<p>ID: ' . $row['event_id'] . "</p>";
                            echo '<p><i class="fa fa-calendar-o" aria-hidden="true"></i></i> ' . $newDate . "</p>";
                            echo '<p><i class="fa fa-clock-o" aria-hidden="true"></i> ' . $newTime . "</p>";
                            echo '<p><i class="fa fa-users" aria-hidden="true"></i> '.$numParticipant.' joined</p>';
                            echo "<a href='adminViewParticipant.php?eventId=". $row['event_id'] . "'>VIEW</a>";
                            echo "</div></div>";
                        }
                    }
                    else {
                        echo "<div class='event'><div class='imageBox'><img src='picture/unavailable.jpg'></div><h2 style='text-align: center;'>No event found!</h2></div>";
                    }
                ?>
            </div>
    </body>
<?php
    include ('footer.php')
?>