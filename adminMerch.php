<?php
    include ('header.php');
    if (!isset($_SESSION['userid']) && $_SESSION['usertype'] != 'admin') {
        header("location:home.php");
    }
?>
    <title>Browse Merch</title>
    <style>
        body {
            background-color: #EBEBEB;
        }
        .merchs {
            margin-top: 12%;
            width: 100%;
            display: grid;
            grid-template-columns: 600px 600px 600px;
        }
        .imageBox {
            width: 350px;
            height: 450px;
        }
        .merchs img {
            object-fit: contain;
            width: 100%;
            height: 100%;
            border-radius: 10px 10px 0 0;
            filter: drop-shadow(0 10px 10px #0009);

        }
        .merch {
            margin-bottom: 80px;
            width: 350px;
            padding-bottom: 25px;
            margin-left: auto;
            margin-right: auto;
            box-shadow: rgba(50, 50, 93, 0.25) 0px 13px 27px -5px, rgba(0, 0, 0, 0.3) 0px 8px 16px -8px;
            border-radius: 10px;
            text-align: center;
            transition: 0.2s ease-in-out;
        }
        .merch:hover {
            transform: scale(1.02);
        }
        .merch p{
            line-height: 10px;
            letter-spacing: 1px;
            margin-bottom: 8%;
        }
        .merch h3 {
            margin-top: 3%;
            margin-bottom: 3%;
        }
        .merch a:not(.add) {
            background-color: #1AD1E3;
            padding: 8px 35px;
            border-radius: 35px;
            font-size: 13px;
            text-align: center;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease-in-out;
            text-decoration: none;
            color: black;
            margin-left: 6%;
        }
        .merch a:hover:not(.add) {
            background-color: rgb(0,178,207);
        }
        a.deletebut {
            background-color: lightcoral;
        }
        a.deletebut:hover {
            background-color: lightcoral;
        }
        @media (max-width: 1600px) {
            .merchs {
                grid-template-columns: 490px 490px 490px;
            }
            .merch {
                width: 350px;
                margin-left: auto;
                margin-right: auto;
            }
            .imageBox {
                width: 350px;
                height: 300px;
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
            <div class='merchs'>
                <?php
                    require_once ('includes/dbh.inc.php');
                    $sql = "SELECT * from merch;";
                    $result = mysqli_query($conn, $sql);
                    if (mysqli_num_rows($result) > 0 ) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<div class='merch'><div class='imageBox'>";
                            echo "<img src='merch/" . $row['image'] . "'></div><div class='merchDesc'>";
                            echo "<h3> MER" . str_pad($row['merchid'], 3, "0", STR_PAD_LEFT) . " " .strtoupper($row['name']) . "</h2>";
                            echo "<p>RM " . $row['price'] . "</h3></div>";
                            echo "<a href='adminUpdateMerch.php?merchid=". $row['merchid'] . "'>EDIT</a>";
                            echo "<a class='deletebut' href='adminDeleteMerch.php?merchid=". $row['merchid'] . "'>DELETE</a>";
                            echo "</div>";
                        }
                    }

                ?>
                <div class='merch'>
                    <div class='imageBox' style='margin-bottom: 15%;'>
                        <a class='add' href='adminAddMerch.php'>
                            <img src='picture/add.png'>
                        </a>
                    </div>
                    <a href='adminAddMerch.php' style='margin: 0;' >ADD NEW PRODUCT</a>
                </div>
            </div>
    </body>
<?php
    if(isset($_GET["error"])) {
        if ($_GET["error"] == "none") {
            echo "<script>
            Swal.fire({
            title: 'SUCCESS',
            text: 'You have modified the merch!',
            icon: 'success',
            confirmButtonText: 'Okay'
            })
            </script>";
        }
        else if ($_GET["error"] == "successDelete") {
            echo "<script>
            Swal.fire({
            title: 'SUCCESS',
            text: 'You have deleted the merch!',
            icon: 'success',
            confirmButtonText: 'Okay'
            })
            </script>";
        }
    }
    include ('footer.php')
?>