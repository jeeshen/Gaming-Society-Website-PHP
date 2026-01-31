<?php
    include ('header.php');
    if (!isset($_SESSION['userid']) && $_SESSION['usertype'] != 'admin') {
        header("location:home.php");
    }
    
    if(isset($_GET['eventId'])) {
        $_SESSION['eventid'] = $_GET['eventId'];
    }
    else {
        header("location: adminBookList.php");
    }

    $eventId = $_SESSION['eventid'];
?>
    <title>Seat Book List</title>
    <style>
        .tableBg {
            margin-top: 10%;
            width: 98%;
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
            margin-top: 10%;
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
        button {
            background-color: lightcoral;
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
            letter-spacing: 1.5px;
        }
        table a {
            background-color: lightcoral;
            padding: 8px 35px;
            border-radius: 35px;
            font-size: 13px;
            text-align: center;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            color: black;
        }
        .footer {
            margin-top: 23%;
        }
        @media (max-width: 1600px) {
            table {
                margin-top: 12%;
            }
            .footer {
                margin-top: 15%;
            }
        }
    </style>
    <body>
        <div class="adminNav">
            <a href="adminAddEvent.php">ADD EVENT</a>
            <a href="adminUpdateEvent.php">UPDATE EVENT</a>
            <a class="current" href="adminBookList.php">SEAT BOOK LIST</a>
            <a href="adminParticipantList.php">PARTICIPANT LIST</a>
            <a href="adminChart.php">CHART</a>
            <a href="adminMerch.php">MERCH</a>
        </div>
        <form action="adminViewSeat" method="post">
            <?php
                if(isset($eventId)) {
                    require_once ('includes/dbh.inc.php');
                    $sql= "SELECT DISTINCT event_name FROM events WHERE event_id = $eventId";
                    $result = mysqli_query($conn, $sql);
                    $eventName;
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $eventName = strtoupper($row['event_name']);
                        }
                    }
                    else {
                        $eventName = 'Not Found';
                    }
                
                    echo "<table>";
                    echo '<tr>
                    <td colspan="9"><h2>'. $eventName .' - Seat Book List</h2></td>
                    </tr>
                    <tr>
                    <th>Number</th>
                    <th>Event Name</th>
                    <th>Avenue</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Seat Number</td>
                    <th>Seat Owner Name</th>
                    <th>Action</th>
                    </tr>';
    
                    $sql= "SELECT * FROM events e JOIN seat s ON e.event_id = s.event_id
                    JOIN users u ON s.usersId = u.usersId WHERE e.event_id = $eventId";
                    $result = mysqli_query($conn, $sql);
                    $count = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $newDate = date("d-m-Y", strtotime($row['event_date']));
                            $newTime = date ("h:i A", strtotime($row['event_time']));
                            echo '<tr><td>'.$count ."</td><td> ". strtoupper($row['event_name']) ."</td><td> ".
                            strtoupper($row['event_avenue']) ."</td><td> ". $newDate . '</td><td>' . $newTime . "</td><td>". $row['seat_number'].
                            "</td><td>". $row['usersUid']. "</td><td>"."<a href='adminConfirmDeleteSeat.php?seat=".$row['seat_id']."&eventid=".$eventId."'>REMOVE</a>"."</td></tr>"; 
                            $count++;
                        }
                    }
                    else {
                        echo "<tr><td colspan='8'>No seat booking record found</td></tr>";
                    }
                    echo "</table>";
                }
                else {
                    $eventName = 'Not Found';
                    echo "<table>";
                    echo '<tr>
                    <td colspan="9"><h2>'. $eventName .' - Seat Book List</h2></td>
                    </tr>
                    <tr>
                    <th>Number</th>
                    <th>Event Name</th>
                    <th>Avenue</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Seat Number</td>
                    <th>Seat Owner Name</th>
                    <th>Action</th>
                    </tr>';
                    echo "<tr><td colspan='8'>No seat booking record found</td></tr>";
                }
            ?>
        </form>
        <?php
            if(isset($_GET["error"])) {
                if ($_GET["error"] == "successDelete") {
                    echo "<script>
                    Swal.fire({
                    title: 'SUCCESS',
                    text: 'You have deleted the seat booking record!',
                    icon: 'success',
                    confirmButtonText: 'Okay'
                    })
                    </script>";
                }
            }
        ?>
    </body>
<?php
    include ('footer.php');
?>