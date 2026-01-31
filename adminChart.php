<?php
    include('header.php');
    if (!isset($_SESSION['userid']) && $_SESSION['usertype'] != 'admin') {
        header("location:home.php");
    }
?>
    <title>Admin Chart</title>
    <style>
        .chart {
            width: 800px;
            margin-left: auto;
            margin-right: auto;
            padding: 30px;
        }
        h1 {
            padding: 30px;
            text-align: center;
        }
        .chartBox {
            margin-top: 11%;
            margin-right: auto;
            margin-left: auto;
            width: 50%;
            box-shadow: rgba(50, 50, 93, 0.25) 0px 13px 27px -5px, rgba(0, 0, 0, 0.3) 0px 8px 16px -8px;
        }
        .footer {
            margin-top: 11%;
        }
        @media (max-width: 1600px) {
            .chart {
                width: 700px;
            }
            .chartBox {
                margin-top: 13%;
            }
        }
    </style>
    <body>
        <div class="adminNav">
            <a href="adminAddEvent.php">ADD EVENT</a>
            <a href="adminUpdateEvent.php">UPDATE EVENT</a>
            <a href="adminBookList.php">SEAT BOOK LIST</a>
            <a href="adminParticipantList.php">PARTICIPANT LIST</a>
            <a class="current" href="adminChart.php">CHART</a>
            <a href="adminMerch.php">MERCH</a>
        </div>
        <div class='chartBox'>
            <h1>Event Line Chart</h1>
            <?php
                require_once ('includes/dbh.inc.php');
                $sql = "SELECT * FROM events;";
                $result = mysqli_query($conn, $sql);
                if (mysqli_num_rows($result) > 0) {
                    echo "<div class='chart'>
                    <canvas id=\"myChart\"></canvas>
                    </div>";
                }
                else {
                    echo "<h1>No Event Data Found</h1>";
                }
            ?>
        </div>
        <?php
            $events = array();
            $participant = array();
            $seat = array();
            require_once ('includes/dbh.inc.php');
            $sql = "SELECT DISTINCT event_name, event_id FROM events;";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $events[] = $row['event_name'];
                    $sql = "SELECT DISTINCT usersId FROM participants WHERE event_id = " . $row['event_id'] . ";";
                    $result2 = mysqli_query($conn, $sql);
                    if ($result2) {
                        $participant[$row['event_id']] = mysqli_num_rows($result2);
                    }
                    $sql = "SELECT * FROM seat WHERE event_id=". $row['event_id'] . ";";
                    $result3 = mysqli_query($conn, $sql);
                    if ($result3) {
                        $seat[$row['event_id']] = mysqli_num_rows($result3);
                    }
                }
            }
        ?>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('myChart');

            new Chart(ctx, {
                type: 'line',
                data: {
                labels: 
                    <?php
                        echo json_encode($events);
                    ?>,
                datasets: [{
                    label: 'No of participants',
                    data: <?php
                        echo '[' . implode(', ', $participant) . ']';
                    ?>,
                    borderWidth: 1
                }, {
                    label: 'No of seats booked',
                    data: <?php
                        echo '[' . implode(', ', $seat) . ']';
                    ?>,
                    borderWidth: 1
                }]
                },
                options: {
                scales: {
                    y: {
                    beginAtZero: true
                    }
                }
                }
            });
        </script>        
    </body>
<?php
    include ('footer.php');
?>