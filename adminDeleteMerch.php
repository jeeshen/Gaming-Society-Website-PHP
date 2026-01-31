<?php
    include('header.php');
    if (!isset($_SESSION['userid']) && $_SESSION['usertype'] != 'admin') {
        header("location:home.php");
    }

    if(isset($_GET['merchid'])) {
        $_SESSION['merchid'] = $_GET['merchid'];
    }
    
    if (!isset($_SESSION['merchid'])) {
        header("location: adminMerch.php");
    }
    
    $merchid = $_SESSION['merchid'];
?>
    <title>Delete Merch</title>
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
            margin-top: 10%;
            letter-spacing: 1.5px;
            margin-left: 23%;
        }
        .addEvent{
            width: 360px;
            margin: auto;
            background: white;
            text-align: center;
            border-radius: 10px;
            margin-top: 220px;
            box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1);
            padding: 20px;
            padding-bottom: 2%;
        }
        p {
            width: 330px;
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
            margin-top: 7%;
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
            <a href="adminUpdateEvent.php">UPDATE EVENT</a>
            <a href="adminBookList.php">SEAT BOOK LIST</a>
            <a href="adminParticipantList.php">PARTICIPANT LIST</a>
            <a href="adminChart.php">CHART</a>
            <a class="current" href="adminMerch.php">MERCH</a>
        </div>
        <div class="addEvent">
            <h2>Delete Merch</h2>
            <?php
                $merchName;
                $merchPrice;
                $merchDesc;

                require_once 'includes/dbh.inc.php';
                $sql = "SELECT * FROM merch WHERE merchid = $merchid";
                $result = mysqli_query($conn, $sql);
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        $merchName = strtoupper($row['name']);
                        $merchPrice = $row['price'];
                        $merchDesc = $row['description'];
                    }
                }
            ?>
            <form action="adminDeleteMerch.php" method="post" enctype="multipart/form-data">
                <label>Merch ID:</label>
                <?php
                    echo $merchid;
                ?>
                <label>Merch Name:</label>
                <?php
                    echo $merchName;
                ?>
                <label>Merch Price:</label>
                <?php
                    echo "RM " . $merchPrice;
                ?>
                <label>Merch Description:</label>
                <?php 
                    echo "<p>" . $merchDesc . "</p>";
                ?>
                <input type="submit" name="submit" value="CONFIRM DELETE">
            </form>
        </div>
        <?php 
            if($_SERVER['REQUEST_METHOD'] == 'POST') {
                if (isset($_SESSION['userid']) && $_SESSION['usertype'] == "admin") {
                    require_once 'includes/dbh.inc.php';
                    $sql = "DELETE FROM merch WHERE merchid = $merchid";
                    $result = mysqli_query($conn, $sql);
                    unset($_SESSION['merchid']);
                    echo "<script>window.location.href='adminMerch.php?error=successDelete';</script>";
                }
                else if (empty($_SESSION['userid'])){
                    echo "<script>window.location.href='adminMerch.php?error=noLogin';</script>";
                }
                else if ($_SESSION['usertype'] == 'user'){
                    echo "<script>window.location.href='adminMerch.php?error=notAdmin';</script>";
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