<?php
    include ('header.php');
    if (!isset($_SESSION['userid'])) {
        header("location:home.php");
    }
?>
    <title>Booking History</title>
    <style>
        .tableBg {
            margin-top: 10%;
            width: 98%;
            padding: 15px;
        }
        table, th ,td {
            border-collapse: collapse;
            padding: 1rem;
            text-align: center;
            font-weight: 700;
        }
        table {
            margin-left: 0.7%;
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
        button {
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
            letter-spacing: 1.5px;
        }
        button:hover {
            background-color: rgb(0,178,207);
        }
        body {
            background-color: #EBEBEB;
        }
        .footer {
            margin-top: 18%;
        }
    </style>
    <body>
        <div class="eventNav">
            <a href="event.php">BROWSE</a>
            <?php
                if (isset($_SESSION["useruid"])) {
                    echo "<a class='current' href='userBookList.php'>HISTORY</a>";
                }
            ?>
        </div>
        <div class="tableBg">
            <form action="userViewTicket.php" method="post">
                <table class="eventList">
                    <tr>
                        <td colspan="7"><h2>Booking History</h2></td>
                    </tr>
                    <tr>
                        <th>Number</th>
                        <th>Event Name</th>
                        <th>Avenue</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Seat Number</th>
                        <th>Action</th>
                    </tr>
                    <?php
                        if (isset($_SESSION["userid"])) {
                            $userId = $_SESSION['userid'];
                            require_once ('includes/dbh.inc.php');
                            $sql= "SELECT DISTINCT event_name FROM events";
                            $result = mysqli_query($conn, $sql);
                            $resultCheck = mysqli_num_rows($result);
                            $count = 1;
                            $counter = 0;
                            if ($resultCheck > 0) {
                                while ($row2 = mysqli_fetch_assoc($result)) {
                                    $eventName = $row2['event_name'];
                                    $sql2 = "SELECT e.event_name, s.seat_number, e.event_date, e.event_time, e.event_avenue, u.usersUid, e.event_id
                                    FROM events e
                                    JOIN seat s ON e.event_id = s.event_id
                                    JOIN users u ON s.usersID = u.usersID
                                    WHERE s.usersId = $userId AND e.event_name = '$eventName' ;";
                                    $result2 = mysqli_query($conn, $sql2);
                                    $result2Check = mysqli_num_rows($result2);
                                    if ($result2Check > 0 ) {
                                        $counter++;
                                        while ($row = mysqli_fetch_assoc($result2)) {
                                            $newDate = date("d - m - Y", strtotime($row['event_date']));  
                                            $newTime = date ("h:i A", strtotime($row['event_time']));
                                            echo '<tr><td>'.$count ."</td><td> ". $row['event_name'] ."</td><td> ".
                                            $row['event_avenue']  ."</td><td> ". $newDate . '</td><td>' .  $newTime. "</td><td>". $row['seat_number']. "</td><td><button name='submit' type='submit' value='".$row['seat_number']." ".$row['event_id']."'>VIEW TICKET</button></td></tr>";
                                            $count++;
                                        }
                                    }
                                }
                                if ($counter == 0) {
                                    echo "<tr><td colspan='7'>There is no booking records</td></tr>"; 
                                }
                            }
                            else {
                                echo "<tr><td colspan='7'>There is no booking records</td></tr>";
                            }
                        }
                    ?>
                </table>
            </form>
        </div>
    </body>
<?php
    include ('footer.php');
?>