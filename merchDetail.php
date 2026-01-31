<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        if (isset($_COOKIE['shoppingCart'])) {
            $cookieData = stripcslashes($_COOKIE["shoppingCart"]);

            $cartData = json_decode($cookieData, true);
        }
        else {
            $cartData = array();
        }

        $merchIdList = array_column($cartData, 'merchId');

        if (in_array($_POST['hiddenId'], $merchIdList)) {
            foreach($cartData as $keys => $values) {
                if ($cartData[$keys]["merchId"] == $_POST['hiddenId']) {
                    $cartData[$keys]['merchQuantity'] = $cartData[$keys]['merchQuantity'] + $_POST['hiddenQuantity'];
                }
            }
        }
        else {
            $merchArray = array (
                'merchId' => $_POST['hiddenId'],
                'merchName' => $_POST['hiddenName'],
                'merchPrice' => $_POST['hiddenPrice'],
                'merchImg' => $_POST['hiddenImage'],
                'merchQuantity' => $_POST['hiddenQuantity']
            );
            $cartData[] = $merchArray;
        }

        $merchArray = json_encode($cartData);
        setcookie('shoppingCart', $merchArray, time() + (86400 * 30));
        header('location: merchDetail.php');
    }
    if (isset($_GET['action'])) {
        if ($_GET['action'] == 'delete') {
            $cookieData = stripslashes($_COOKIE['shoppingCart']);
            $cartData = json_decode($cookieData, true);
            foreach ($cartData as $keys => $values) {
                if ($cartData[$keys]['merchId'] === $_GET['id']) {
                    unset($cartData[$keys]);
                    $merchData = json_encode($cartData);
                    setcookie('shoppingCart', $merchData, time() + (86400 * 30));
                    header('location: merchDetail.php');
                }
            }
        }
    }
    include('header.php');
    if (isset($_GET['id'])) {
        $merchidfromget = $_GET['id'];
        $_SESSION['tempmerchid'] = $_GET['id'];
    }

    if (!isset($_SESSION['tempmerchid'])) {
        header('location: merch.php');
    }

    $merchidfromget = $_SESSION['tempmerchid'];
?>
    <title>Merch Details</title>
    <style type="text/css">
        svg {
            width: 30px;
        }
        .footer {
            margin-top: 11%;
        }
        .merchTitle {
            display: flex;
            flex-direction: row;
            margin-top: 5%;
            margin-left: 45%;
        }
        .icon-cart {
            margin-left: 10%;
        }
        .icon-cart span{
            position: absolute;
            background-color: red;
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            color: #fff;
            top: 11.5%;
            left: 65.2%;
        }
        .cartTab{
            width: 500px;
            background-color: #353432;
            color: #eee;
            position: fixed;
            top: 0;
            right: -500px;
            bottom: 0;
            display: grid;
            grid-template-rows: 70px 1fr 70px;
            transition: .5s;
            z-index: 1;
            box-shadow: 0px 0px 8px 0px #aaaaaa;
        }
        body.showCart .cartTab{
            right: 0;
        }
        body.showCart .container{
            transform: translateX(-250px);
        }
        .cartTab h1{
            text-align: center;
            padding: 20px;
            margin: 0;
            font-weight: 600;
            margin-top: 17%;
        }
        .cartTab .btn{
            display: grid;
            grid-template-columns: repeat(2, 1fr);
        }
        .cartTab button{
            background-color: #E8BC0E;
            border: none;
            font-weight: 600;
            cursor: pointer;
        }
        .cartTab .close{
            background-color: #eee;
        }
        .btn a:visited {
            color: black;
        }
        .btn a {
            text-decoration: none;
            color: black;
            padding: 12%;
            padding-left: 32%;
            padding-right: 32%;
        }
        body {
            background-color: #EBEBEB;
        }
        a.deletebut {
            background-color: lightcoral;
        }
        a.deletebut:hover {
            background-color: lightcoral;
        }
        .listCart {
            margin-top: 20%;
        }
        .listCart .item img{
            margin-left: 10%;
            width: 90px;
            height: 90px;
            object-fit: contain;
        }
        .listCart .item{
            display: grid;
            grid-template-columns: 100px 100px 100px 20px 100px;
            gap: 20px;
            height: 90px;
            text-align: center;
            align-items: center;
        }
        .listCart .quantity span{
            display: inline-block;
            width: 25px;
            height: 25px;
            background-color: #eee;
            border-radius: 50%;
            color: #555;
            cursor: pointer;
        }
        .listCart .quantity span:nth-child(2){
            background-color: transparent;
            color: #eee;
            cursor: auto;
        }
        .listCart .item:nth-child(even){
            background-color: #eee1;
        }
        .listCart{
            overflow: auto;
        }
        .listCart::-webkit-scrollbar{
            width: 0;
        }
        a.deletebut {
            background-color: lightcoral;
            border-radius: 35px;
            padding: 5px;
            width: 75px;
            font-size: 13px;
            text-align: center;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease-in-out;
            text-decoration: none;
            color: black;
        }
        input[type="submit"] {
            background-color: rgb(11, 196, 226);
            padding: 12px 4px 12px 4px;
            width: 150px;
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
        input[type="submit"]:hover {
            background-color: rgb(0,178,207);
        }
        img.emptyCart {
            width: 400px;
            margin-left: 10%;
            margin-top: 15%;
        }
        .merchImage {
            width: 400px;
            height: 400px;
        }
        .merchImage img {
            width: 400px;
            height: 400px;
            object-fit: contain;
            margin-left: 40%;
            filter: drop-shadow(0 30px 30px #0009);
            transition: 0.2s ease-in-out;
        }
        .merchImage img:hover {
            transform: scale(1.1);
        }
        .merch {
            margin-top: 2%;
            display: grid;
            grid-template-columns: 700px 1fr;
        }
        .merchName {
            width: 50%;
        }
        .pricenbutton {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            text-align: center;
            margin-top: 3%;
        }
        .pricenbutton h2 {
            margin-top: 2%;
        }
        .merch p {
            margin-top: 4%;
            font-size: 20px;
        }
        .return {
            background-color: lightcoral;
            border-radius: 35px;
            padding: 12px 4px 12px 4px;
            width: 140px;
            font-size: 13px;
            text-align: center;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease-in-out;
            text-decoration: none;
            color: black;
            margin-top: auto;
        }
        @media (max-width: 1600px) {
            .merchs {
                grid-template-columns: 490px 490px 490px;
            }
            .merch {
                margin-top: 3%;
                margin-left: auto;
                margin-right: auto;
            }
            .merchName {
                width: 65%;
            }
            .imageBox {
                width: 350px;
                height: 300px;
            }
            .merchTitle {
                margin-top: 6%;
                margin-left: 40%;
            }
            .icon-cart span {
                top: 14.1%;
                left: 64.2%;
            }
            .pricenbutton {
                grid-template-columns: 1fr 1fr 1fr;
                text-align:start;
            }
        }
    </style>
    <body>
        <div class='merchTitle'>
            <div>
                <h1>MERCH DETAILS</h1>
            </div>
            <div class="icon-cart">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 20">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 15a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm0 0h8m-8 0-1-4m9 4a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-9-4h10l2-7H3m2 7L3 4m0 0-.792-3H1"/>
                </svg>
                <span><?php 
                    $count = 0;
                    if(isset($_COOKIE['shoppingCart'])) {
                        $cookieData = stripslashes($_COOKIE['shoppingCart']);
                        $cartData = json_decode($cookieData, true);
                        foreach ($cartData as $keys => $values) {
                            $count += $values['merchQuantity'];
                        }
                    }
                    echo $count;
                ?></span>
            </div>
        </div>
        <div class='merch'>
            <div class='merchImage'>
                <img src='merch/<?php
                    require_once('includes/dbh.inc.php');
                    $sql = "SELECT * FROM merch where merchid = $merchidfromget";
                    $result = mysqli_query($conn, $sql);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo $row['image'];
                        }
                    }
                ?>'>
            </div>
            <div class='merchName'>
                <?php
                    require_once('includes/dbh.inc.php');
                    $sql = "SELECT * FROM merch where merchid = $merchidfromget";
                    $result = mysqli_query($conn, $sql);
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo "<h1>MER" . str_pad($row['merchid'], 3, "0", STR_PAD_LEFT) . " " .strtoupper($row['name']) . "</h1>";
                            echo "<div class='pricenbutton'>";
                            echo "<h2>RM " . $row['price'] . "</h2>";
                            echo "<form method='post' action='merchDetail.php'>";
                            echo "<input type='hidden' name='hiddenId' value='" . $row['merchid'] . "'>";
                            echo "<input type='hidden' name='hiddenName' value='" . $row['name'] . "'>";
                            echo "<input type='hidden' name='hiddenPrice' value='" . $row['price'] . "'>";
                            echo "<input type='hidden' name='hiddenImage' value='" . $row['image'] . "'>";
                            echo "<input type='hidden' name='hiddenQuantity' value='1'>";
                            echo "<input type='submit' value='ADD TO CART'>";
                            echo "</form>";
                            echo "<a class='return' href='merch.php'>BACK TO MERCH</a>";
                            echo "</div>";
                            echo "<p>" . $row['description'] . "</p>";
                        }
                    }
                ?>
                <audio id='audio' src='sound/cart.mp3'></audio>
            </div>
        </div>
        <div class="cartTab">
            <h1>Shopping Cart</h1>
            <div class="listCart">
                <?php
                    if (isset($_COOKIE['shoppingCart'])) {
                        $total = 0;
                        $cookieData = stripslashes($_COOKIE['shoppingCart']);
                        $cartData = json_decode($cookieData, true);
                        foreach ($cartData as $keys => $values) {
                            echo "<div class='item'>";
                            echo "<div class='image'><img src=merch/" . $values['merchImg'] . "></div>";
                            echo "<div class='name'>" . $values['merchName'] . "</div>";
                            echo "<div class='totalPrice'>RM " . number_format($values['merchQuantity'] * $values['merchPrice'],2) . "</div>";
                            echo "<div class='quantity'>" . $values['merchQuantity'] . "</div>";
                            echo "<a class='deletebut' href='merchDetail.php?action=delete&id=". $values['merchId'] ."'> REMOVE</a>";
                            echo "</div>";
                            $total++;
                        }

                        if ($total == 0) {
                            echo "<img class='emptyCart' src='picture/emptycart.png'>";
                        }
                    }
                ?>
            </div>
            <div class="btn">
                <button class="close" >CLOSE</button>
                <button class="checkOut"><a href='checkout.php'>CHECK OUT</a></button>
            </div>
        </div>
        <script>
            let iconCart = document.querySelector('.icon-cart');
            let body = document.querySelector('body');
            let closeCart = document.querySelector('.close');

            iconCart.addEventListener('click', () => {
                body.classList.toggle('showCart');
            })
            closeCart.addEventListener('click', () => {
                body.classList.toggle('showCart');
            })
        </script>
    </body>
<?php
    include('footer.php');
?>