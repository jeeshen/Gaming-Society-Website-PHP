<?php
    include('header.php');
?>
    <title>Home</title>
    <style type="text/css">
        .homePageBg {
            color: white;
            position: absolute;
            overflow: hidden;
            font-weight: 700;
            margin-left: -1%;
        }
        .welcomeText {
            position: absolute;
            font-family: "Roboto", sans-serif;
            top: 25%;
            left: 16%;
        }
        .welcomeText h1 {
            font-style: italic;
            font-size: 300%;
            font-weight: 900;
            letter-spacing: -0.5%;
            line-height: 62.4px;
        }
        .welcomeText p {
            font-weight: 400;
            letter-spacing: -0.5%;
            margin-top: 3%;
        }
        .homeBg1 {
            transform: scale(1.1);
            width: 100%;
        }
        .footer {
            position: absolute;
            top: 355%;
            left: 0;
            right: 0;
        }
        .bestMoment {
            background-color: #1f1f1f;
            font-family: "Oswald", sans-serif;  
            font-weight: 900;
            position: absolute;
            top: 175%;
            color: white;
            width: 101%;
            left: -1%;
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 1%;
            padding-top: 2%;
            padding-bottom: 3%;
        }
        .bestMoment h1 {
            font-family: "Oswald", sans-serif; 
            margin-bottom: 5%;
        }
        .bestMoment iframe {
            border-radius: 20px;
            border: 3px solid white;
            margin: 2% 0 2% 0;
        }
        .sponsor {
            position: absolute;
            top: 333%;
            display: grid;
            grid-template-columns: 20% 75%;
            width: 99%;
            align-items: center;
            text-align: center;
        }
        .sponsor h1 {
            font-family: "Oswald", sans-serif; 
            font-size: 250%;
        }
        .sponsor img {
            width: 10%;
            height: 55%;
            margin: 0 5% 0 5%;
        }
        img.sponsorimg3{
            width: 15%;
        }
        .needYou {
            position: absolute;
            top: 120%;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 99%;
            margin-top: 35px;
        }
        .needYou h1 {
            font-family: "Oswald", sans-serif; 
            font-weight: 900;
            font-style: bold;
            font-size: 50px;
            margin-bottom: 8%;
        }
        .needYou p {
            color: #656462;
            font-size: 25px;
        }
        .stat1 {
            padding-top: 3%;
            display: flex;
            flex-direction: row;
            justify-content: space-around;
        }
        .stat2 {
            height: 170px;
            padding: 15px;
            width: 200px;
            text-align: center;
            background-color: #ADACAA33;
            color: black;
            margin: 20px;
            border-radius: 15px;
            transition: 0.3s ease-in-out;
        }
        .stat2 h1 {
            margin-top: 15%;
        }
        .stat2 h3 {
            margin-top: 3%;
            color: #656462;
        }
        .stat2:hover {
            transform: scale(1.2);
            background-color: #ccc;
        }
        @media (max-width: 1800px) {
            .sponsor {
                top: 382%;
            }
            .footer {
                top: 405%;
            }
            .bestMoment {
                top: 185%;
            }
            .needYou {
                top: 120%;
            }
        }
    </style>
    <body>
        <div class="homePageBg">
            <img class="homeBg1" src="picture/homepagebackground.jpg">
            <div class="welcomeText">
                <?php
                    if (isset($_SESSION["useruid"])) {
                        echo "<h1>HI ". strtoupper($_SESSION["useruid"])."! JOIN US<br/>ENTER ADVENTURE!</h1>";
                    }
                    else {
                        echo "<h1>HI THERE! JOIN US,<br/>ENTER ADVENTURE!</h1>"; 
                    }
                ?>
                <p>Within every gamer beats the heart of an adventurer,<br/> the soul of a strategist,
                        and the mind of a champion.</p>
            </div>
        </div>
        <div class="needYou">
            <div>
                <h1>WE WANT YOU !</h1>
            </div>
            <div>
                <p>Team up with us to enter adventure<br>and craft unforgettable experience</p>
            </div>
            <div class="stat1">
                <div class="stat2">
                    <h1>1384</h1>
                    <h3>Members</h3>
                </div>
                <div class="stat2">
                    <h1>334</h1>
                    <h3>Activities</h3>
                </div>
            </div>
        </div>
        <div class="bestMoment">
            <div>
                <h1>BEST MOMENT ALL THE TIME !</h1>
            </div>
            <div>
                <iframe width="1000" height="600"
                    src="https://www.youtube.com/embed/3thbqHHbjBg">
                </iframe>
            </div>
            <div>
                <iframe width="1000" height="600"
                    src="https://www.youtube.com/embed/mf72jNoMqL0">
                </iframe>
            </div>
        </div>
        <div class="sponsor">
            <div class="sponsor1">
                <h1>SPONSORED BY</h1>
            </div>
            <div class="sponsor2">
                <img src="sponsor/1.png">
                <img src="sponsor/2.png">
                <img class="sponsorimg3" src="sponsor/3.png">
                <img src="sponsor/4.png">
            </div>
        </div>
        <?php
            if (isset($_GET['logout'])) {
                if ($_GET['logout'] == 'success') {
                    echo "<script>
                    Swal.fire({
                    title: 'LOGGED OUT',
                    text: 'You have successfully logged out!',
                    icon: 'warning',
                    confirmButtonText: 'Okay'
                    })
                    </script>";
                }
            }
        ?>
    </body>
<?php
    include('footer.php');
?>