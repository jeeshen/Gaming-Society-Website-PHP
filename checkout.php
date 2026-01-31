<?php
    if (isset($_GET['action'])) {
        if ($_GET['action'] == 'delete') {
            $cookieData = stripslashes($_COOKIE['shoppingCart']);
            $cartData = json_decode($cookieData, true);
            foreach ($cartData as $keys => $values) {
                if ($cartData[$keys]['merchId'] === $_GET['id']) {
                    unset($cartData[$keys]);
                    $merchData = json_encode($cartData);
                    setcookie('shoppingCart', $merchData, time() + (86400 * 30));
                    header('location: checkout.php');
                }
            }
        }
    }
    include('header.php');
    if (!isset($_SESSION['userid'])) {
        header('location: merch.php?error=noLogin');
        exit();
    }
?>
    <title>Check Out</title>
    <style type="text/css">
        .footer {
            margin-top: 5%;
        }
        .merchTitle {
            display: flex;
            flex-direction: row;
            margin-top: 7%;
            text-align: center;
            margin-left: 42%;
        }
        .merchTitle h1 {
            margin-top: 7%;
        }
        a.deletebut {
            background-color: lightcoral;
            border-radius: 35px;
            padding: 10px;
            width: 100px;
            font-size: 15px;
            text-align: center;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s ease-in-out;
            text-decoration: none;
            color: black;
        }
        .full {
            margin-top: 3%;
            display: grid;
            grid-template-rows: 1fr 1fr;
            text-align: center;
        }
        .item img{
            margin-left: 10%;
            width: 200px;
            height: 200px;
            object-fit: contain;
        }
        .item {
            margin-left: 23%;
            display: grid;
            grid-template-columns: 300px 300px 100px 50px 50px;
            gap: 20px;
            text-align: center;
            align-items: center;
            font-size: 20px;
        }
        .quantity span:nth-child(2){
            background-color: transparent;
            color: #eee;
            cursor: auto;
        }
        .item:nth-child(even){
            background-color: #eee1;
        }
        .checkOut {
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
            letter-spacing: 1.5px;
        }
        .checkOut:hover {
            background-color: rgb(0,178,207);
        }
        .checkOut a:visited {
            text-decoration: none;
            color: black;
        }
        .checkOut a {
            text-decoration: none;
            color: black;
        }
        .totalPayment {
            margin-bottom: 1%;
            font-size: 20px;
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
            .item {
                margin-left: 16%;
                grid-template-columns: 300px 300px 150px 50px 50px;
            }
            .footer {
                margin-top: -13%;
                margin-bottom: -10px;
            }
        }
    </style>
    <body>
        <div class='merchTitle'>
            <div>
                <h1>MERCH CHECKOUT</h1>
            </div>
        </div>
        <div class='full'>
            <div class='merchlist'>
                <?php
                    global $total;
                    if (isset($_COOKIE['shoppingCart'])) {
                        $total = 0;
                        $totalPayment = 0;
                        $cookieData = stripslashes($_COOKIE['shoppingCart']);
                        $cartData = json_decode($cookieData, true);
                        foreach ($cartData as $keys => $values) {
                            echo "<div class='item'>";
                            echo "<div class='image'><img src=merch/" . $values['merchImg'] . "></div>";
                            echo "<div class='name'>" . $values['merchName'] . "</div>";
                            echo "<div class='totalPrice'>RM " . number_format($values['merchQuantity'] * $values['merchPrice'],2) . "</div>";
                            echo "<div class='quantity'>" . $values['merchQuantity'] . "</div>";
                            echo "<a class='deletebut' href='checkout.php?action=delete&id=". $values['merchId'] ."'> Remove</a>";
                            echo "</div>";
                            $total++;
                            $totalPayment += $values['merchQuantity'] * $values['merchPrice'];
                        }

                        if ($total == 0) {
                            echo "<img class='emptyCart' src='picture/emptycart.png'>";
                        }
                        echo "<p class='totalPayment'>Total Payment: RM " . $totalPayment . "</p>";
                    }

                ?>
            </div>
            <div class="btn">
                <?php
                    if ($total == 0) {
                        echo "<button class='checkOut'><a href='merch.php'>ADD ITEMS</a></button>";
                    }
                    else {
                        echo "<button class='checkOut'><a href='merch.php?action=confirm'>Confirm Payment</a></button>";
                    }
                ?>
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