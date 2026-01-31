<?php
    include ('header.php');
    if (!isset($_SESSION['userid']) && $_SESSION['usertype'] != 'admin') {
        header("location:home.php");
    }

    if(isset($_GET['eventId'])) {
        $_SESSION['eventId'] = $_GET['eventId'];
    }
    else {
        header("location: adminParticipantList.php");
    }

    $eventId = $_SESSION['eventId'];
?>
    <title>Participant List</title>
    <style>
        .tableBg {
            width: 98%;
            margin-top: 8%;
            padding: 15px;
            border-radius: 0.8rem;
        }
        table, th ,td {
            border-collapse: collapse;
            padding: 1rem;
            text-align: center;
            font-weight: 700;
        }
        table {
            margin-top: 2%;
            margin-left: auto;
            margin-right: auto;
            width: 95vw;
            border-radius: 0.8rem;
            background-color: #FFFb;
            box-shadow: 0 .4rem .8rem #0005;
            padding: 15px;
        }
        table h2 {
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #0000000b;
        }
        tr:nth-child(2) {
            background-color: white;
        }
        th {
            background-color: black;
            color: white;
        }
        body {
            background-color: #EBEBEB;
        }
        .footer {
            margin-top: 20%;
        }
        @media (max-width: 1600px) {
            .viewBox {
                margin-top: 12%;
                width: 40%;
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
        <div class="tableBg">
            <table class="participantList">
                <?php
                    $eventName;
                    require_once ('includes/dbh.inc.php');
                    $sql = "SELECT * FROM events WHERE event_id = $eventId";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $eventName = $row['event_name'];
                        }
                    }
                    echo '
                    <tr>
                        <td colspan="3"><h2>' .$eventName.' - Participant List</h2></td>
                    </tr>
                    <tr>
                        <th>Number</th>
                        <th>Username</th>
                    </tr>';
                    require_once ('includes/dbh.inc.php');
                    $sql = "SELECT DISTINCT event_name, u.usersName FROM users u
                    JOIN participants p ON u.usersId = p.usersId 
                    JOIN events e ON p.event_id = e.event_id 
                    WHERE p.event_id = $eventId";
                    $result = mysqli_query($conn, $sql);
                    $resultCheck = mysqli_num_rows($result);
                    $count = 1;
                    if ($resultCheck > 0 ) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $eventName = $row['event_name'];
                            echo "<tr><td>$count</td><td>".$row['usersName']."</td></tr>";
                            $count++;
                        }
                    }
                    else {
                        echo "<tr><td colspan='3'>No participant join the event</td></tr>";
                    }
                ?>
            </table>
        </div>
    </body>
<?php
    include ('footer.php')
?>