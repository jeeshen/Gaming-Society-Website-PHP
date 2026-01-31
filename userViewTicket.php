<?php
    include ('header.php');
    if (!isset($_SESSION['userid'])) {
        header("location:home.php");
    }
?>
    <title>View Ticket</title>
    <style>
        *:not(navBar), *:not(loginButton) {
            font-family: 'Pathway Extreme', sans-serif;
            user-select: none;
            transition: all .1s;
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #ccc;
            box-sizing: border-box;
            font-family: 'Pathway Extreme', sans-serif;
            user-select: none;
            transition: all .1s;
            margin: 0;
            padding: 0;
        }
        .msg{
            position:absolute;
            top:10px;
            left:10px;
            color:#555;
            text-transform:uppercase;
            z-index:4;
        }
        .m-ticket {
            width: 350px;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 0 25px #bbb;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            cursor: move;
            margin: 0 auto;
        }
        .m-ticket:before{
            content:"";
            position:absolute;
            left:-10px;
            top:41%;
            background:#eee;
            box-shadow:inset 0 0 25px #bbb;
            width:17px;
            height:17px;
            border-radius:50%;
        }
        .m-ticket:after{
            content:"";
            position:absolute;
            right:-10px;
            top:41%;
            background:#eee;
            box-shadow:inset 0 0 25px #bbb;
            width:17px;
            height:17px;
            border-radius:50%;
        }
        .m{
            position:absolute;
            right:-30px;
            top:10%;
            transform:rotate(270.5deg);
            font-size:.80em;
            color:#888;
        }
        .m-ticket > .movie-details{
            display:flex;
            gap:20px;
            padding:20px 20px 0 20px;
        }
        .m-ticket > .movie-details > .poster{
            width: 120px;
            height:130px;
            object-fit: cover;
            border-radius:8px;
            margin-left: 2%;
            box-shadow:0 0 10px #888;
        }
        .m-ticket > .movie-details > .movie > h4{
            text-transform:capitalize;
            font-size:1.2em;
            margin-bottom:20px;
            width:200px;
        }
        .m-ticket > .movie-details > .movie > p{
            font-size:.80em;
            line-height:19px;
            color:#777;
        }
        .m-ticket > .info{
            width:93%;
            border-radius:20px;
            background:#eee;
            padding:10px 0px;
            text-align:center;
            font-size:.72em;
            margin-top: 20px;
        }
        .m-ticket > .ticket-details{
            display:flex;
            gap:20px;
            padding:20px 20px;
        }
        .m-ticket > .ticket-details > .scan{
            width:100px;
            height:100px;
        }
        .m-ticket > .ticket-details > .ticket{
            width:200px;
        }
        .m-ticket > .ticket-details > .ticket > p{
            font-size:.80em;
            line-height:19px;
            color:#777;
        }
        .m-ticket > .ticket-details > .ticket > b{
            margin-top:10px;
            display:inline-block;
            font-size:1.2em;
            font-weight:400;
            text-align: left;
        }
        .m-ticket > .ticket-details > .ticket > h6{
            font-weight:100;
            font-size:.95em;
            margin-top:10px;
            margin-bottom: 0;
            text-align: left;
        }
        .m-ticket > .info-cancel{
            width:100%;
            background:#eee;
            color:#888;
            padding:10px 0px;
            text-align:center;
            font-size:.80em;
        }
        .m-ticket > .total-amount{
            font-weight:700;
            font-size:.90em;
            padding-top: 3%;
            padding-bottom: 3%;
            width:100%;
            text-align: center;
        }
        a.back {
            background-color: rgb(11, 196, 226);
            padding: 12px 20px 12px 20px;
            border-radius: 35px;
            font-size: 13px;
            text-align: center;
            color: black;
            font-weight: 700;
            width: 120px;
            height: 15px;
            cursor: pointer;
            transition: 0.2s ease-in-out;
            text-decoration: none;
            color: black;
            position: absolute;
            top: 80%;
        }
        a.back:hover {
            background-color: rgb(0,178,207);
        }
        .footer {
            position: absolute;
            top: 90%;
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
        <?php
            $randNum = rand(1,9);

            switch ($randNum) {
                case 1: $code = '1.png'; break;
                case 2: $code = '2.png'; break;
                case 3: $code = '3.png'; break;
                case 4: $code = '4.png'; break;
                case 5: $code = '5.png'; break;
                case 6: $code = '6.png'; break;
                case 7: $code = '7.png'; break;
                case 8: $code = '8.png'; break;
                case 9: $code = '9.png'; break;
            }

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                $userId = $_SESSION['userid'];
                $seatNumber = explode(" ", $_POST['submit']);
                $sql = "SELECT *
                FROM events e
                JOIN seat s ON e.event_id = s.event_id
                JOIN users u ON s.usersID = u.usersID
                WHERE s.usersId = $userId AND e.event_id = $seatNumber[1] AND s.seat_number = $seatNumber[0];";

                require_once ('includes/dbh.inc.php');
                $result = mysqli_query($conn, $sql);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) { 
                        $newDate = date("D, d M Y", strtotime($row['event_date']));  
                        $newTime = date ("H:i A", strtotime($row['event_time']));
                        $eventName = strtoupper($row['event_name']);
                        $username = strtoupper($row['usersUid']);
                        $eventAvenue = $row['event_avenue'];
                        $eventImage = 'eventImage/'.$row['event_image'];
                        $gate = rand(1,9);
                        $section = rand(1,9);
                        $bookingId = $gate . $section . rand(0000,9999);
                        echo "
                        <div class='m-ticket'>
                            <p class='m'>Original Ticket</p>
                            <div class='movie-details'>
                                <img src='$eventImage' class='poster'>
                                <div class='movie'>
                                    <h4>$eventName</h4>     
                                    <p>$newDate | $newTime</p>
                                    <p>$eventAvenue @ TARUMT</p>
                                    <p>Gate $gate, Section $section</p>
                                </div>
                            </div>
                            <div class='info'>
                                SHOW THIS TO STAFF UPON ENTRY
                            </div>
                            <div class='ticket-details'>
                                <img src='qrCode/$code' class='scan'>     
                                <div class='ticket'>
                                <b>TICKET DETAILS</b>
                                <h6>Ticket Holder: $username</h6>
                                <h6>Booking ID: $bookingId</h6>
                                <h6>Seat Number: $seatNumber[0]</h6>
                                </div>
                            </div>
                            <div class='info-cancel'>
                                PLEASE STANDBY 15 MINUTES EARLIER
                            </div>
                            <div class='total-amount'>
                                <p>HOPE TO SEE YOU THERE!</p>
                            </div>
                        </div>";
                    }
                }
            }
        ?>
        <a class='back' href='userBookList.php'>BACK TO HISTORY</a>
    </body>
    <?php
    include ('footer.php');
?>