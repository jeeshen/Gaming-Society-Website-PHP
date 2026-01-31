<?php
    include ('header.php');

    if (isset($_GET['eventId'])) {
        $_SESSION['eventId'] = $_GET['eventId'];
    }

    if (!isset($_SESSION['eventId'])) {
        header('location: event.php');
        exit();
    }

    $eventId = $_SESSION['eventId'];
?>
    <title>Event Booking</title>
	<script src="sweetalert2.all.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" integrity="sha512-AA1Bzp5Q0K1KanKKmvN/4d3IRKVlv9PYgwFPvm32nPO6QS8yH1HO7LbgB1pgiOxPtfeg5zEn2ba64MUcqJx6CA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <style>
        body {
            --ButtonBorder: color-mix(in oklab, Canvas 80%, CanvasText 20%);
            --ColorError: color-mix(in oklab, hsl(360, 60%, 46%), Canvas 10%);
                --ColorSuccess: color-mix(in oklab, hsl(136, 41%, 41%), Canvas 10%);
                --GrayCanvas: color-mix(in oklab, Canvas 95%, CanvasText 10%);

            background-color: Canvas;
            color: CanvasText;
            /*color-scheme: light dark;*/
            font-family: Avenir, Montserrat, Corbel, 'URW Gothic', source-sans-pro, sans-serif;
            font-weight: normal;
        }
        legend {
            font-weight: 500;
        }
        :where([type=checkbox]) {
        --_icon: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16"><path fill="white" d="M14 2.5l-8.5 8.5-3.5-3.5-1.5 1.5 5 5 10-10z"/></svg>');
            appearance: none;
            height: 2em;
            margin: 0;
            width: 2em;
            &:checked { background: var(--AccentColor) var(--_icon) no-repeat 50% / 55%; }
        }
        :where(.ui-cinema) {
        all: unset;
        direction: ltr;
        & input {
            --_bdc: color-mix(in srgb, var(--ui-cinema-seat-bg, var(--GrayCanvas)), #000 30%);
            aspect-ratio: 1 / .9;
            background-color: var(--ui-cinema-seat-bg, var(--GrayCanvas));
            border-color: var(--_bdc);
            border-radius: .5em .5em .15em .15em;
            border-style: solid;
            border-width: 0 0 .25em 0;

            &:checked { 
            --ui-cinema-seat-bg: var(--ColorSuccess);
            --AccentColor: var(--ui-cinema-seat-bg);
            border-color: var(--_bdc);
            }
            &:disabled { --ui-cinema-seat-bg: var(--ColorError); }
            &:is([value=""], :not([value])) {
            opacity: 0;
            pointer-events: none;
            }
            &:focus-visible:not(:checked),
            &:hover:not(:checked):not(:disabled) {
            background: color-mix(in srgb, var(--ColorSuccess), Canvas 80%);
            }
            &:focus-visible:checked {
            outline: 2px solid color-mix(in srgb, var(--ColorSuccess), Canvas 40%);
            }
            &[inert] { --ui-cinema-seat-bg: var(--ButtonBorder); }
        }
        & label { display: contents; }
        & li {
            align-items: center;
            counter-increment: row;
            display: grid;
            gap: 1ch;
            grid-auto-flow: column;
            grid-template-columns: 30px 30px 30px 30px 30px 30px 30px 30px 30px 30px;
            &::before,
            &::after {
            content: counter(row);
            font-size: small;
            padding-inline: 1ch;
            }
        }
        & ol {
            counter-reset: row;
            display: grid;
            gap: 1ch;
            padding: 0;
        }
        }
        :where(.ui-color-key) {
            all: unset;
            background-color: var(--GrayCanvas);
            border-radius: var(--ui-color-key-bdrs, 5ch);
            color: CanvasText;
            display: grid;
            gap: 2ch;
            grid-auto-flow: column;
            padding: 1ch 2ch;
            width: fit-content;
            & li {
                display: grid;
                font-size: smaller;
                gap: 1ch;
                grid-auto-flow: column;
                align-items: center;
                &::before {
                    aspect-ratio: 1 / 1;
                    background-color: var(--ui-color-key, var(--ButtonBorder));
                    border: 1px solid color-mix(in srgb, var(--ui-color-key), #000 15%);
                    border-radius: 50%;
                    content: "";
                    display: block;
                    width: 1em;
                }
            }
        }
        input[type="submit"] {
            background-color: rgb(11, 196, 226);
            padding: 12px 4px 12px 4px;
            width: 170px;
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
            margin-bottom: 30px;
        }
        input[type="submit"]:hover {
            background-color: rgb(0,178,207);
        }
        form {
            margin-top: 4%;
        }
        .seat {
            margin-top: 11%;
            width: 35%;
            margin-right: auto;
            margin-left: auto;
            text-align: center;
            border-radius: 12px;
            box-shadow: rgba(50, 50, 93, 0.25) 0px 13px 27px -5px, rgba(0, 0, 0, 0.3) 0px 8px 16px -8px;
        }
        fieldset {
            margin-right: auto;
            margin-left: auto;
        }
        .seat ul {
            margin-right: auto;
            margin-left: auto;
        }
        h1 {
            padding-top: 30px;
        }
        .seat p {
            font-size: 20px;
            font-weight: 700;
        }
        .eventImage {
            object-fit: cover;
            width: 100%;
            height: 300px;
            border-radius: 10px 10px 0 0;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 0;
            mask-image: linear-gradient(to top, rgba(0, 0, 0, 0), rgba(0, 0, 0, 1));
        }
        .eventHead {
            z-index: 1;
            position: relative;
        }
        .eventHead h1 {
            padding-top: 240px;
        }
        .ui-color-key {
            margin-top: 3%;
        }
        .footer {
            margin-top: 5%;
        }
    </style>
    <body>
        <div class="eventNav">
            <a class='current' href="event.php">BROWSE</a>
            <?php
                if (isset($_SESSION["useruid"])) {
                    echo "<a href='userBookList.php'>HISTORY</a>";
                }
            ?>
        </div>
        <div class='seat'>
            <div class='eventHead'>
                <?php
                    $eventName;
                    $eventImage;
                    require_once ('includes/dbh.inc.php');
                    $sql = "SELECT * FROM events WHERE event_id = $eventId;";
                    $result = mysqli_query($conn, $sql);
                    if ($result) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $eventName = $row['event_name'];
                            $eventImage = $row['event_image'];
                        }
                    }
                    echo "<img class='eventImage' src='eventImage/". $eventImage."' alt='".$eventImage."'>";
                    echo "<h1>Seat Booking</h1>";
                    echo "<p>Currently Booking:</br>".$eventName."</p>";
                ?>
            </div>
            <form action='bookEvent.php' method='post'>
                <fieldset class="ui-cinema">
                    <ol>
                        <?php
                            require_once ('includes/dbh.inc.php');
                            $sql = "SELECT * FROM seat s JOIN events e ON s.event_id = e.event_id WHERE s.event_id = $eventId;";
                            $result = mysqli_query($conn, $sql);
                            if ($result) {
                                echo "<li>";
                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        $bookSeat[] = $row['seat_number'];
                                    }
                                    for ($i = 1; $i <= 100; $i++) {
                                        if (in_array($i, $bookSeat)) {
                                            echo "<label aria-label='1-1'><input type='checkbox' value='$i' disabled></label>";
                                        }
                                        else {
                                            echo "<label aria-label='1-1'><input type='checkbox' name='seat[]' value='$i'></label>";
                                        }
                                        if($i % 10 == 0 && $i < 100) {
                                            echo "</li><li>";
                                        }
                                    }
                                }
                                else {
                                    for ($i = 1; $i <= 100; $i++) {
                                        echo "<label aria-label='1-1'><input type='checkbox' name='seat[]' value='$i'></label>";
    
                                        if($i % 10 == 0 && $i < 100) {
                                            echo "</li><li>";
                                        }
                                    }
                                }
                            }
                        ?>
                    </ol>
                </fieldset></br>
                <ul class="ui-color-key">
                    <li style="--ui-color-key:var(--ColorSuccess)">Selected</li>
                    <li style="--ui-color-key:var(--ColorError)">Booked</li>
                    <li style="--ui-color-key:var(--GrayCanvas)">Available</li>
                    <li style="--ui-color-key:var(--ButtonBorder)">Unavailable</li>
                </ul>
                <input type='submit' value='SUBMIT BOOKING'>
            </form>
        </div>
        <?php
            $eventSeat= NULL;
            if($_SERVER['REQUEST_METHOD'] == "POST") {
                $seat = $_POST['seat'] ?? '';

                if(empty($_SESSION['userid'])) {
                    echo "<script>window.location.href='bookEvent.php?error=noLogin';</script>";
                }
                else if (empty($seat)) {
                    echo "<script>window.location.href='bookEvent.php?error=noChooseSeat';</script>";
                }
                else {
                    foreach($seat as $x) {
                        require_once ('includes/dbh.inc.php');
                        $usersId = $_SESSION["userid"];
                        $escaped_usersId = mysqli_real_escape_string($conn, $usersId);
                        $query = "INSERT INTO seat (event_id, usersId, seat_number) VALUES ($eventId, $usersId, $x)";
                        $result = mysqli_query($conn, $query);

                        if (!$result) {
                            echo "<script>window.location.href='bookEvent.php?error=seatBooked';</script>";
                            exit();
                        }
                        
                        $seat_id = mysqli_insert_id($conn);
                        $query = "INSERT INTO participants (event_id, usersId, seat_id) VALUES ($eventId, $usersId, $seat_id)";
                        $result = mysqli_query($conn, $query);
                    }
                    require_once('send.php');
                    require_once('includes/functions.inc.php');
                    $email = getEmail($conn, $_SESSION['userid']);
                    $name = getName($conn, $_SESSION['userid']);
                    $eventname = getEventName($conn, $eventId);
                    $orderid = rand(10000,99999);
                    date_default_timezone_set("Asia/Kuala_Lumpur");
                    $orderdate = date("M d, Y");
                    $seatNumber = implode(',', $seat);
                    $subject = 'Booking Completed!';
                    $message = "<h1>Thanks for your booking!</h1>
                    <h2>Booking ID: $orderid</h2>
                    <h2>Booking Date: $orderdate</h2>
                    <h3>Hi $name! You have booked the following:</h3>
                    $eventname event: seat number ($seatNumber) <br/><br/>Hope to see you there!";
                    sendEmail($email,$subject,$message);
                    echo "<script>window.location.href='bookEvent.php?error=none';</script>";
                }
            }

            if(isset($_GET["error"])) {
                if ($_GET["error"] == "none") {
                    echo "<script>
                    Swal.fire({
                    title: 'SUCCESS',
                    text: 'You booked the seat. You are all set to join!',
                    icon: 'success',
                    confirmButtonText: 'Okay'
                    })
                    </script>";
                }
                else if ($_GET["error"] == "noChooseSeat") {
                    echo "<script>
                    Swal.fire({
                    title: 'FAILED',
                    html: 'Please select your seat.',
                    icon: 'error',
                    confirmButtonText: 'Okay',
                    allowHtml: true,
                    });
                    </script>";
                }
                else if ($_GET["error"] == "seatBooked") {
                    echo "<script>
                    Swal.fire({
                    title: 'FAILED',
                    html: 'Someone booked the seat.',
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
                    html: 'Please log in to book seat.',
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
    include ('footer.php')
?>