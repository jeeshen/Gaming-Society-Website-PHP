<?php
    include('header.php');
?>
    <title>About Us</title>
    <style type="text/css">
        .aboutUsVideo {
            width: 70%;
            height: 90%;
            position: absolute;
            left: 16%;
            border: none;
        }
        .videoBackground {
            position: absolute;
            top: 6%;
            left: -1%;
            height: 700px;
            padding: 50px;
            width: 95.65%;
            background-color: black;
        }
        .aboutUsHeader {
            position: absolute;
            top: 91%;
            width: 99.5%;
            margin-left: -1%;
            background-color: white;
            text-align: center;
        }
        .footer {
            position: absolute;
            top: 550%;
        }
        .aboutUsHeader h1 {
            margin-top: 100px;
            font-family: "Oswald", sans-serif;
            font-size: 60px;
        }
        .aboutUsHeader p {
            font-size: 25px; 
            line-height: 45px;
        }
        .ourValue {
            margin-top: 10%;
        }
        .valueDesc h3 {
            margin-top: 5%;
            font-size: 30px;
        }
        .valueDesc p {
            color: black;
            line-height: 45px;
        }
        .member {
            position: absolute;
            top: 320%;
            background-color: #1f1f1f;
            color: white;
            font-family: "Oswald", sans-serif;
            width: 100%;
            padding-top: 2%;
            text-align: center;
        }
        .member h1 {
            font-family: "Oswald", sans-serif;
            font-size: 50px;
        }
        .members {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        .member img {
            width: 200px;
            height: 200px;
            border-radius: 100px;
        }
        .member1 {
            margin-top: 25px;
            margin-bottom: 45px;
        }
        .member1 h3 {
            margin-top: 2%;
        }
        .member1 h4 {
            margin-top: 1%;
        }
        .member1 p {
            margin-top: 1%;
        }
        .ourLocation {
            position: absolute;
            top: 415%;
            text-align: center;
            width: 99%;
        }
        .ourLocation h1 {
            font-size: 50px;
            font-family: "Oswald", sans-serif;
        }
        .ourLocation h2 {
            color: #656462;
            font-size: 20px;
            font-weight: 500;
        }
        .location {
            display: flex;
            flex-direction: row;
            margin-top: 50px;
            text-align: center;
            border-top: 2px solid black;
            width: 80%;
            margin-left: 10%;
            padding-top: 35px;
            padding-bottom: 35px;
        }
        .location img {
            width: 400px;
            margin-left: 10%;
        }
        .location p {
            margin-top: auto;
            margin-bottom: auto;
            margin-left: 25%;
            font-size: 40px;
            font-family: "Oswald", sans-serif;
        }
        @media (max-width: 1800px) {
            .ourLocation {
                top: 465%;
            }
            .footer {
                top: 625%;
            }
            .videoBackground {
                width: 95%;
                height: 600px;
            }
            .aboutUsVideo {
                width: 60%;
                height: 80%;
                left: 20%;
            }
        }
        @media (max-width: 1600px) {
            .videoBackground {
                width: 1434px;
                height: 500px;
                overflow-x: hidden;
            }
            .aboutUsHeader {
                overflow-x: hidden;
            }
            .aboutUsHeader p {
                font-size: 20px;
            }
            .member {
                top: 360%;
            }
            .ourLocation {
                top: 470%;
            }
            .footer {
                top: 640%;
            }
            .ourLocation h2 {
                font-size: 17px;
            }
        }
        </style>
    <body>
        <div class="videoBackground">
            <iframe class="aboutUsVideo"
                src="https://www.youtube.com/embed/r6zIGXun57U?autoplay=1&mute=1&controls=0&loop=1">
            </iframe>
        </div>
        <div class="aboutUsHeader">
            <div>
                <h1>We aspire to be the most active<br/>gaming society in the world!</h1>
            </div>
            <div>
                <p>
                    <b>Tarumt Gaming Society </b>began with a blood, sweat and tears of a group<br />
                    in Malaysia. We believe that gaming is more than just a hobby? It's a vibrant and inclusive<br />
                    community that brings people together from all walks of life. <b>Established 2024</b>, we set out<br />
                    on a mission to create a space where gamers could unite, share their passion, and forge<br />
                    lasting connections.<br />
                    Join us at <b>Tarumt Gaming Society</b> and be part of a community that goes beyond the game.<br />
                    Whether you're looking for companionship in your gaming adventures, a platform to showcase<br />
                    your skills, or a place to make lifelong friends who share your passion, you'll find it here.<br />
                    Together, let's continue to write the next chapters of our gaming journey and build lasting<br />
                    memories within the <b>TARUMT GAMING SOCIETY</b> family.
                </p>
            </div>
            <div class="ourValue">
                <h1>OUR VALUES</h1>
            </div>
            <div class="valueDesc">
                <div>
                    <h3>Inclusivity</h3>
                    <p>
                        A gaming society values diversity and strives to create an<br/>
                        inclusive environment where individuals of all backgrounds,<br/>
                        genders, ages, and skill levels feel welcome and respected.<br/>
                        Inclusivity ensures that everyone has the opportunity to<br/>
                        participate and contribute to the community.<br/>
                    </p>
                    <h3>Sportsmanship</h3>
                    <p>
                        Sportsmanship is essential in a gaming society, promoting<br/>
                        fair play, respect for opponents, and graciousness in both<br/>
                        victory and defeat. Emphasizing sportsmanship helps foster<br/>
                        a positive and supportive atmosphere where gamers can compete<br/>
                        passionately while maintaining respect for each other.<br/>
                    </p>
                    <h3>Community</h3>
                    <p>
                        Building a strong sense of community is a fundamental value of a<br/>
                        gaming society. Members come together to share their love for<br/>
                        gaming, form friendships, support each other's growth, and<br/>
                        collaborate on various gaming-related activities. Cultivating<br/>
                        a sense of belonging and camaraderie strengthens the bonds within<br/>
                        the society and enhances the overall gaming experience for its members.<br/>
                    </p>
                </div>
            </div>
        </div>
        <div class="member">
            <h1>MEET OUR TEAM MEMBERS</h1>
            <div class="members">
                <div class="member1">
                    <img src="picture/member1.png">
                    <h3>Chan Jee Shen</h3>
                    <h4>PRESIDENT</h4>
                    <p>My job is to bring fun to gamers.</p>
                </div>
                <div class="member1">
                    <img src="picture/member2.png">
                    <h3>Tew Jun Xiang</h3>
                    <h4>VICE PRESIDENT</h4>
                    <p>My job is to assist in society.</p>
                </div>
                <div class="member1">
                    <img src="picture/member3.png">
                    <h3>Ng Chee Wei</h3>
                    <h4>ACCOUNTANT</h4>
                    <p>My job is to record financial records.</p>
                </div>
                <div class="member1">
                    <img src="picture/member4.png">
                    <h3>Lim Lit Teng</h3>
                    <h4>CLEANER</h4>
                    <p>My job is to clean the room.</p>
                </div>
            </div>
        </div>
        <div class="ourLocation">
            <h1>WE ARE GLOBAL</h1>
            <h2>We went to many country to host our events.</h2>
            <div class="location">
                <img src="location/1.jpg">
                <p>Shinjuku, Tokyo<br/>Japan</p>
            </div>
            <div class="location">
                <img src="location/2.webp">
                <p>Oia, Santorini<br/>Greece</p>
            </div>
            <div class="location">
                <img src="location/3.jpg">
                <p>Kuala Lumpur<br/>Malaysia</p>
            </div>
        </div>
    </body>
<?php
    include('footer.php');
?>
