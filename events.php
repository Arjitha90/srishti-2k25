<?php
@ob_start();
session_start();

if (!isset($_SESSION['email'])) {
    $var = 'Login';
    $var1 = 'signup';
} else {
    $var = 'Profile';
    $var1 = 'profile';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<script async src="https://www.googletagmanager.com/gtag/js?id=G-YBDL7HG7JM"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-YBDL7HG7JM');
</script>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/common-styles.css">
    <link rel="stylesheet" href="css/events-hold.css">
    <link rel="stylesheet" href="css/background.css">
    <link rel="stylesheet" href="css/nav.css">
    <!-- <link rel="stylesheet" href="css/loader.css"> -->
    <link rel="stylesheet" href="css/footer.css">


    <link rel="icon" href="assets/SRiSHTi-logo.png">

    <!-- <link rel="stylesheet" href="css/font-awesome.min.css"> -->
    <title>SRiSHTi 2k25 | EVENTS</title>
    <link rel="icon" sizes="32x32" href="./assets/SRiSHTi-logo.png">
    <!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
                            <script src="https://cdn.jsdelivr.net/gh/cant89/gianni-accordion-js/dist/gianniAccordion.min.js"></script>
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script> -->

    <script src="js/gianniAccordian.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>

    <!-- <script src="js/background.js"></script> -->
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script type="text/javascript">
        $(document).ready(function () { // tech events
            $("#btn_1").click(function () {
               /* alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
                 evname = "TRACE N’ TANGLE";
                 registerEvent(evname);

            });
            $("#btn_2").click(function () {
                /*alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
                 evname = "LOCKDOWN LABS";
                 registerEvent(evname);

            });
            $("#btn_3").click(function () {
                /*alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
                 evname = "TECHERSUITE";
                 registerEvent(evname);

            });
            $("#btn_4").click(function () {
               /* alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
                 evname = "TECH TRONIX";
                 registerEvent(evname);


            });
              // Non-tech events

            $("#btn_5").click(function () {
               /* alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
                 evname = "RIDDLE RELAY";
                 registerEvent(evname);


            });

            $("#btn_6").click(function () {
               /* alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
                 evname = "Think_Thrive";
                 registerEvent(evname);

            });
            $("#btn_7").click(function () {
               /* alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
                 evname = "THE CLUE CHASE";
                 registerEvent(evname);



            });
            $("#btn_8").click(function () {
               /* alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
                 evname = "BEYOND WORDS";
                 registerEvent(evname);


            });
                 // GAMING events
            $("#btn_9").click(function () {
                /*alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
                evname = "CHATURANGA";
                registerEvent(evname);


            });
            $("#btn_10").click(function () {
               /* alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
                evname = "FF SAGA";
                registerEvent(evname);


            });

            $("#btn_11").click(function () {
                /*alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
                 evname = "CRICKCONQUEST";
                 registerEvent(evname);


            });
        });


        function registerEvent(evname) {

            $.ajax({
                type: "POST",
                url: "eregistered.php",
                data: "evname=" + evname,
                success: function (html) {
                    if (html == 'true') {

                        alert(`You have successfully registered for ${evname}`);

                    } else if (html == 'rem') {

                        alert("Already Registered");

                    } else if (html == 'genfee') {
                        var val = confirm(
                            "You Need to pay General fee! \n Do not close the page before the payment confirmation."
                        );
                        if (val == true) {
                            generalfee();
                        }
                    } else if (html == 'full') {
                        alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );

                    } else {

                        alert("Login before registering to a Event");
                        window.location.href = "login.php";
                        // alert(html);
                    }
                }

            });
        }

        function generalfee() {
            ftype = "GEN";
            $.ajax({
                type: "POST",
                url: "./modules/payprocess.php",
                data: "type=" + ftype,
                success: function (html) {
                    if (html == 'false') {
                        $("#add_err1").html('<div class="alert alert-danger"> \
 < strong > Please Try Again Later.</strong>\ \ < /div>');

                        window.location.href = "profile.php";

                    } else {
                        window.location.href = html;
                    }
                },
                beforeSend: function () {
                    $("#add_err1").html("Loading...");
                }
            });
        }
    </script>
</head>

<body>
    <div class="loading">
        <span class="loader"></span>
    </div>
      <canvas id="cosmosCanvas"></canvas>
     <script src="js/cosmos.js"></script>

    <!-- <div class="box">
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
        <div class="effect"></div>
    </div> -->


    <header>
        <nav class="navbar fixed-bottom mb-4">
            <div class="container mx-auto" style="padding-bottom:0px;">
                <a class="navbar-brand d-flex justify-content-between align-items-center py-2" href="#">
                    <img src="assets/icons/srishti-logo.png" alt="" width="28px">
                    <a class="toggler text-decoration-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar"
                        aria-label="Toggle navigation">
                        <p class="menu-text my-auto">Menu</p>
                    </a>
                </a>
                <a class="toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                    aria-controls="offcanvasNavbar" aria-label="Toggle navigation">
                    <img src="assets/icons/menu-outline.svg" alt="" id="navbar-toggler-icon"
                        class="navbar-toggler-icon">
                </a>
                <div class="offcanvas offcanvas-bottom h-auto" tabindex="-1" id="offcanvasNavbar"
                    aria-labelledby="offcanvasNavbarLabel">
                    <div class="offcanvas-header justify-content-end">
                        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <div id="offcanvas-body" class="offcanvas-body m-auto py-4">
                        <ul class="navbar-nav justify-content-end flex-grow-1 px-4 pb-2">
                            <li class="nav-item d-flex align-items-center gap-1">
                                <ion-icon name="person" class="menu-icon"></ion-icon>
                                <a class="nav-link active"><?php require_once 'user.php'; ?></a>
                            </li>
                            <li class="nav-item d-flex align-items-center gap-2 ">
                                <ion-icon name="home" class="menu-icon"></ion-icon>
                                <a class="nav-link active" aria-current="page" href="./home.html">Home</a>
                            </li>
                            <li class="nav-item d-flex align-items-center gap-2 ">
                                <!-- <img src="assets/icons/calendar.svg" alt=""> -->
                                <ion-icon name="calendar" class="menu-icon"></ion-icon>
                                <a class="nav-link" href="./events.php">Events</a>
                            </li>

                            <li class="nav-item d-flex align-items-center gap-2 ">
                                <ion-icon name="tv" class="menu-icon"></ion-icon>
                                <a class="nav-link" href="./workshop.php#workshop">Workshop</a>
                            </li>
                            <li class="nav-item d-flex align-items-center gap-2 ">
                                <ion-icon name="document" class="menu-icon"></ion-icon>
                                <a class="nav-link align-left" href="./workshop.php#paperpresentation">Paper
                                    Presentation</a>
                            </li>
                            <li class="nav-item d-flex align-items-center gap-2 ">
                                <ion-icon name="code-working" class="menu-icon"></ion-icon>
                                <a class="nav-link" href="./workshop.php#flagship">Flagship</a>
                            </li>

                            <li class="nav-item d-flex align-items-center gap-2 ">
                                <ion-icon name="mail" class="menu-icon"></ion-icon>
                                <a class="nav-link" href="./home.html#contact">Contact</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <section class="header">
            <div
                class="logoheader fixed-top m-0 d-flex flex-row justify-content-center content-center align-items-center gap-5">
                <!--<div class="header-logo">
                    <img src="assets/SRISHTIFULL24_WHITE.png" alt>
                </div>-->
                <div class="header-assoc">
                    <h2 class="header-title">EVENTS</h2>
                </div>
                 <canvas id="cosmosCanvas"></canvas>
                 <script src="js/cosmos.js"></script>
            </div>
        </section>

        <section class="events">
            <!-- Technical Events -->
            <section class="tech-events">
                <h1 id="section-title" class="text-white text-center mx-auto">Technical Events</h1>
                <div id="card-container" class="container">
                    <div class="row justify-content-center ">
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title text-white text-center my-auto">TECHILLUMINATE</h4> -->
                                <div class="pic">
                                    <img class="eimg"
                                        src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Technical/t1.jpeg"
                                        alt>
                                </div>
                                <h2 class="ename card-front z-2">TRACE N’ TANGLE

                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            TRACE N’ TANGLE

                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>A reverse-engineering and puzzle-solving challenge that tests logic, communication, and teamwork.
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="div-1" class="btn">
                                            View
                                            More</button>
                                    </div>
                                </div>	

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title text-white text-center my-auto">BIZTECH
                                                                                                                                                                                                            FIESTA</h4> -->
                                <div class="pic">
                                    <img class="eimg"
                                        src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Technical/t2.jpeg"
                                        alt>
                                </div>
                                <h2 class="ename card-front z-2">LOCKDOWN LABS – The Braincode Escape
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                           LOCKDOWN LABS – The Braincode Escape
                                        </h1>
                                    </div>

                                    <div class="content">

                                        <p>Unlock codes, crack circuits, and outsmart the clock — where logic meets adrenaline. Step in if you dare, escape only if you can.
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="div-2" class="btn">
                                            View
                                            More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title text-white text-center my-auto">WIT-BLITZ</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Technical/t3.jpeg" alt class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">TECHER SUITE
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            TECHER SUITE
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>Master the art of prompting, crack the trail of clues — where creativity meets strategy in the ultimate AI showdown.
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="div-3" class="btn">
                                            View
                                            More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title text-white text-center my-auto">VOLTAGE
                                                                                                                                                                                                            VISTA</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Technical/t4.jpeg"
                                        alt class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">TechTronix
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            TechTronix
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>
                                            Spark your basics, power your logic — where circuits meet challenge and ideas light up victory.
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="div-4" class="btn">
                                            View
                                            More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Non-Technical Events -->
            <section class="nontech-events">
                <h1 id="section-title" class="text-center mx-auto">Non Technical Events</h1>
                <div id="card-container" class="container">
                    <div class="row justify-content-center ">
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title text-white text-center my-auto">SAVAGE
                                                                                                                                                                                                            SURVIVAL</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Non Technical/1.jpeg"
                                        alt class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">RIDDLE RELAY
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                           RIDDLE RELAY
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>Decode the clues, solve the riddles — it’s a race of wits and time
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="div-5" class="btn">
                                            View
                                            More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title text-white text-center my-auto">CRIME
                                                                                                                                                                                                            ENIGMA</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Non Technical/INNOVAZIA.jpg"
                                        alt class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">Think & Thrive: From Clues to Capital
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            Think & Thrive: From Clues to Capital
                                        </h1>
                                    </div>

                                    <div class="content">

                                        <p>A thrilling blend of observation, strategy, and creativity where teams race through visuals, puzzles, and business challenges. 
										From spotting heroes to pitching startups—only the sharpest thrive!
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="div-6" class="btn">
                                            View
                                            More</button>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title text-white text-center my-auto">TRIUMPH TONMEY</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Non Technical/BRAINIAC BLITZ.jpg"
                                        alt class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">THE CLUE CHASE – CRIME ON THE FLOOR
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            THE CLUE CHASE – CRIME ON THE FLOOR
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p style="font-size: 15px;">
                                            Crime on the Floor is a 3-round investigative game where teams analyze case files, identify real forensic props, and interrogate suspects. 
											The team that builds the most accurate case wins.
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="div-7" class="btn">
                                            View
                                            More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title text-white text-center my-auto">PUZZLE FIESTA</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Non Technical/CRIME CHRONICLES.jpeg"
                                        alt class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">BEYOND WORDS
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            BEYOND WORDS
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>Test your creativity, coordination, and communication! The catch? You can't speak!
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="div-8" class="btn">
                                            View
                                            More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Bot Events -->

            <!-- Gaming Events -->
            <section>
                <h1 id="section-title" class="text-center mx-auto">GAMING
                    EVENTS</h1>
                <div class="container">
                    <div class="row justify-content-center ">

                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title text-white text-center my-auto">BATTLE GROUNDS MOBILE INDIA</h4> -->
                                <div class="pic">
                                    <img class="eimg"
                                        src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Gaming/chess.jpeg"
                                        alt>
                                </div>
                                <h2 class="ename card-front z-2">CHATURANGA
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h3 class="gevent-title">
                                            CHATURANGA
                                        </h3>
                                    </div>
                                    <div class="content">
                                        <p>A battle of brains with a twist - get ready to experience your favourite games in a new way!
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="div-9" class="btn">
                                            View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title text-white text-center my-auto">BOARD
                                                                                                                                                                                                            OF WAR</h4> -->
                                <div class="pic">
                                    <img class="eimg"
                                        src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Gaming/ff.jpeg"
                                        alt>
                                </div>
                                <h2 class="ename card-front z-2">TRIVIA FIRE SAGA
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="gevent-title">
                                            FF SAGA
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>High-octane Free Fire battles with squads fighting for glory.
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="div-10" class="btn">
                                            View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title text-white text-center my-auto">VALORANT
                                                                                                                                                                                                            CONQUEST CARNIVAL</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Gaming/cric.jpeg"
                                        alt class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">CRICKCONQUEST: Identify, Strategize, Bid!
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="gevent-title">
                                            CRICKCONQUEST: Identify, Strategize, Bid!
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>Stumps and strikes, thrills and spikes – a battle of skill!
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="div-11" class="btn">
                                            View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- modal tech  -->
            <section class="modal-tech" style="text-align:justify">
                <div id="id1" class="modal-window">
                    <div>
                        <div title="Close" class="modal-close">
                            <div id="modal_close_1" class="close-container ">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">TRACE N’ TANGLE </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                        Trace N’ Tangle" is a thrilling reverse engineering event that tests creativity, logic, and problem-solving as participants deconstruct complex systems, solve puzzles, and think backward to uncover innovative solutions.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        1</h3>
                                    <h6 style="text-align:center;">Backtrace Objective 
                                    </h6>
                                    <p class="desc">
                                       In this 20-minute round, teams of two face a reverse-engineering puzzle where only the system’s final output is shown.
                                        They must creatively reconstruct a possible circuit or block diagram with at least five processing stages (excluding input/output).
                                         One member then explains the circuit backward, from output to input. Rules forbid mobiles, copying, or exceeding time limits, with penalties for extra hints. Scoring: Completion – 20 pts, Accuracy – 20 pts, Clarity – 10 pts, Time Bonus – 15/10/5 pts. The top 12 teams, based on scores, will qualify for the next round.


                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">Chainlink
                                    </h6>
                                    <p class="desc">
                                        Part A – Sync & Solve (10 mins): One member views the full system for 30 seconds and verbally conveys its logic (no gestures/sketches) to their partner, who solves a non-electrical jigsaw resembling the system. Scoring: Jigsaw Completion – 15 points; Speed Bonus – 10 points (1st), 5 points (others).
                                        Part B – Path Decoder (10 mins): After solving the puzzle, teams receive three translucent cards with partial paths. 
                                        Correct stacking reveals one true path to their circuit. Scoring: Correct Path – 20 points; Penalty – -5 per wrong attempt.
                                    </p>
                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">G403 and G404</p>
                                    <!-- <h3 style="text-align:center;">ROUND
                                        3</h3>
                                    <h6 style="text-align:center;">
                                        TECHNOSEGMENT
                                    </h6>
                                    <p class="desc">
                                        The final round brings a
                                        fusion
                                        of quick thinking and
                                        technical
                                        expertise. Engage in a
                                        battle of wits as you face
                                        off
                                        in a fast-paced quiz. The
                                        answers to the given
                                        questions
                                        are to be projected onto a
                                        dynamic 7-segment display,
                                        adding an element of
                                        excitement
                                        and urgency. The speed of
                                        your
                                        responses will be your key
                                        to
                                        victory in this thrilling
                                        quiz showdown.
                                    </p> -->
                                </div>
                            </article>
                           <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. 
										</li>
                                        <li class="rule-item">If a team has 2 or more members each member must have registered individually.
    </li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). </li>
                                        <li class="rule-item">T-Shirts not allowed for Girls.
    </li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.
    </li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.
   
                                        </li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.
    </li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11th) of SRiSHTi 2k25, so participants must attend the same without fail.
    </li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. 
										</li>
                                        <li class="rule-item">Any late response will not be taken into consideration.
    </li>
										 <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion.
										 </li>
										 <li class="rule-item">Indulging in any malpractices will lead to immediate disqualification.
   </li>
										 <li class="rule-item"> All the participants should pay the general registration fee to attend the events. 
										 </li>
										<li class="rule-item">Apart from this, events such as Paper Presentation, Workshop will have additional fee.
											 </li>
										 <li class="rule-item">Workshop participant no need to pay general fees..</li>
										 
   
   
	 <li class="rule-item"> Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
	  <li class="rule-item"> All events will conclude by 3:00 pm on October 12th and the prize winners will be announced immediately at the valedictory event (October 12th) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="erules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Each team consist of 2 members. </li>
                                        <li class="rule-item">All participants must carry valid ID cards for verification throughout the event.     </li>
                                        <li class="rule-item">Teams must stay within the college premises and remain accessible at all times.   </li>
                                        <li class="rule-item">Plagiarism in any form is strictly forbidden. Teams found engaging in plagiarism will face immediate disqualification.   
                                        <li class="rule-item">Organizers hold the authority to disqualify participants for any rule violations, unauthorized departure from the venue, misconduct, or unsporting behaviour.   </li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>2 Member
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 12<sup>th</sup> OCT 2025</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                        </li>
                                        <!-- <li class="dt-item">
                                            <span>Round
                                                3 :</span>
                                            3:00 pm to 3:45 pm
                                        </li> -->
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9025805709">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>
                                            <a class="wp" href="https://wa.me/+919025805709">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            <span>SATHYAJITH A  - 23E153  - </span>
                                            <a href="tel:9524816331">9524816331</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 6381543247">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+916381543247">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            <span> MALATHI P  - 23E625 -</span>
                                            <a href="tel:8778722364">6381543247</a>
                                        </li>
                                    </ul>

                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_1">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div>

                <div id="id2" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="modal_close_2" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">LOCKDOWN LABS – The Braincode Escape
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                        An immersive Escape Room challenge combining puzzles, code-breaking, and real-world circuit tasks. Teams must think beyond textbooks, work together, and solve multi-disciplinary challenges under pressure to escape.

                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        1</h3>
                                    <h6 style="text-align:center;">The Outer Lock
                                    </h6>
                                    <p class="desc">
                                        Puzzles
										 1.Binary to Logic Word – Decode a hidden word using binary & ASCII table
											2.Tech Rebus – Visual riddle using gadgets, symbols, and engineering references
											3.Twisted Math Grid – Fill missing numbers in a constraint-based puzzle
											4.Logic Path Puzzle – Navigate a directional map with coded logic rules
											5.Base Conversion Trap – Mix of binary, decimal, and hex with an encoded clue
											6.Rapid-Fire GK – 5 questions on science, computer tech, and engineering trivia Solving 
										5 gives a password → unlocks access to Round 2
                                    </p>
                                    
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">The Neural Engine
                                    </h6>
                                    <p class="desc">
                                     Qualified teams must complete three sequential tasks to advance: first, the Math Cross Puzzle, a sudoku-style number grid requiring logic and quick calculations; second, the Wire Identity Test, where teams deduce the functions of six unlabeled wires using a clue sheet and observed connections; and third, the Digital Mind Maze, which challenges them to analyze binary IDs, hashes, and misleading data to filter false entries and decode a final 4-digit lock code. Only by solving all tasks in order can teams unlock the code and secure qualification for the next round.

                                    
                    
                                    </p>
                                     <h3 style="text-align:center;">ROUND
                                        3</h3>
                                    <h6 style="text-align:center;">
                                        The Core</h6>
                                    <p class="desc">
                                        The final stage features three tasks: Logic Grid Deduction, where teams match elements like people, devices, colors, and times using provided clues; Logic Lock Circuit, requiring the correct switch combination to light an LED based on logic rules; and Final Encrypt Key, which involves combining results from earlier rounds and reversing a given logic pattern to obtain the ultimate lock code. The first two teams to successfully submit the correct final code will be declared the winners and runners, securing their place at the top through precision, reasoning, and problem-solving under pressure.

                                    </p>
                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">J313 and J314</p>
                                    
                                </div>
                            </article>
                           <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. 
										</li>
                                        <li class="rule-item">If a team has 2 or more members each member must have registered individually.
    </li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). </li>
                                        <li class="rule-item">T-Shirts not allowed for Girls.
    </li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.
    </li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.
   
                                        </li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.
    </li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11th) of SRiSHTi 2k25, so participants must attend the same without fail.
    </li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. 
										</li>
                                        <li class="rule-item">Any late response will not be taken into consideration.
    </li>
										 <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion.
										 </li>
										 <li class="rule-item">Indulging in any malpractices will lead to immediate disqualification.
   </li>
										 <li class="rule-item"> All the participants should pay the general registration fee to attend the events. 
										 </li>
										<li class="rule-item">Apart from this, events such as Paper Presentation, Workshop will have additional fee.
											 </li>
										 <li class="rule-item">Workshop participant no need to pay general fees..</li>
										 
   
   
	 <li class="rule-item"> Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
	  <li class="rule-item"> All events will conclude by 3:00 pm on October 12th and the prize winners will be announced immediately at the valedictory event (October 12th) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="erules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">
										All participants must carry their Srishti ID cards for verification throughout the event.   
										</li>
                                        <li class="rule-item">
                                           For Round 1, the answers should be written only on the provided A4 sheets. Question papers must be returned without any damage.
                                        </li>
                                        <li class="rule-item">Mobiles, smartwatches, calculators, and other gadgets are strictly prohibited in all rounds. </li>
                                        <li class="rule-item">Follow all instructions from coordinators and maintain discipline at all times.</li>
										<li class="rule-item">Any form of malpractice, answer sharing, or misconduct will lead to immediate disqualification.</li>
										<li class="rule-item">Handle all event materials carefully — damage will result in disqualification; organizers’ decisions are final.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>2 - 3 Members
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 11<sup>th</sup> OCT 2025</li>
                                        <li class="dt-item"><span>TIME:</span> 09:30 AM</li>
                                        <!-- <li class="dt-item">
                                            <span>Round
                                                2 :</span>
                                            12.00 pm to 1:00pm
                                        </li>
                                        <li class="dt-item">
                                            <span>Round
                                                3 :</span>&nbsp&nbsp2:00
                                            pm to 3:30 pm
                                        </li> -->
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:6379409901 ">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+91 6379409901 ">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            <span>Sona S (23E644) -</span>
                                            <a href="tel: 6379409901 "> 6379409901 </a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 7845185634 ">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+91   7845185634 ">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            <span>Shakesh S (23E639) - </span>
                                            <a href="tel:    7845185634 ">
                                                7845185634 </a>
                                        </li>
                                    </ul>

                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_2">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div>


                <div id="id3" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="modal_close_3" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">TECHER SUITE
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                       Techer Suite is a two-round competition combining AI prompt design and clue-hunting, where teams demonstrate creativity, problem-solving, and teamwork to triumph in dynamic, skill-driven challenges.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        1</h3>
                                    <h6 style="text-align:center;">Prompt Craft
                                    </h6>

                                    <p class="desc">
                                        Teams will be assigned a quirky, creative task (e.g., making ChatGPT argue with itself about whether AI should rule the world or describing a day in the life of a cloud that hates raining) and must craft five AI prompts designed to generate the best possible responses from models like ChatGPT or Gemini. 
										Prompts will be judged on creativity, clarity, output quality, and length, with an emphasis on optimal phrasing that avoids unnecessary words. 
										The challenge rewards teams that can think imaginatively while writing concise, powerful prompts that push AI to deliver engaging, high-quality outputs.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">Crypt Xplore
                                    </h6>
                                    <p class="desc">
                                        The challenge features two active zones: Clue Corner, where one member searches a box of paper balls (one clue at a time) to find topic-related hints, and Creative Corner, where the other member deciphers them to identify the theme word. 
										Since the box contains mixed clues for multiple themes, teams must filter out only those matching their assigned topic. Once five correct clues are collected and decoded, the Creative Corner member must guess the final theme word.
										Teams rotate in action one after another within fixed intervals, testing speed, focus, and teamwork under pressure.
                                    </p>
                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">G408 and G409</p>
                                    <!--<h3 style="text-align:center;">ROUND
                                        3</h3>
                                    <h6 style="text-align:center;">
                                        ELECTRO-QUEST
                                    </h6>
                                    <p class="desc">
                                        Get ready for the round where adventure meets strategy! Race against time in an
                                        electrifying treasure hunt. Solve clues, tackle challenges, and earn hints as
                                        you search for the hidden treasure. Show off your skills and claim victory!
                                    </p> -->
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. 
										</li>
                                        <li class="rule-item">If a team has 2 or more members each member must have registered individually.
    </li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). </li>
                                        <li class="rule-item">T-Shirts not allowed for Girls.
    </li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.
    </li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.
   
                                        </li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.
    </li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11th) of SRiSHTi 2k25, so participants must attend the same without fail.
    </li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. 
										</li>
                                        <li class="rule-item">Any late response will not be taken into consideration.
    </li>
										 <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion.
										 </li>
										 <li class="rule-item">Indulging in any malpractices will lead to immediate disqualification.
   </li>
										 <li class="rule-item"> All the participants should pay the general registration fee to attend the events. 
										 </li>
										<li class="rule-item">Apart from this, events such as Paper Presentation, Workshop will have additional fee.
											 </li>
										 <li class="rule-item">Workshop participant no need to pay general fees..</li>
										 
   
   
	 <li class="rule-item"> Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
	  <li class="rule-item"> All events will conclude by 3:00 pm on October 12th and the prize winners will be announced immediately at the valedictory event (October 12th) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="erules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Round 1: Judges score based on quality and innovation; top 10 teams advance.</li>
                                        <li class="rule-item">Round 2: Points for each correct clue, bonus for final theme word, and extra for speed; winners decided by correct themes solved and completion time.</li>
                                        <li class="rule-item">Rules: Teams of 2 with valid IDs must stay on campus, avoid plagiarism, and maintain proper conduct or risk disqualification..</li>
                                        
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>2 Member
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 11<sup>th</sup> OCT 2025 (Day1)</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                        <!-- <li class="dt-item">
                                            <span>Round
                                                2 :</span>
                                            11:15 am to 12:00pm
                                        </li>
                                        <li class="dt-item">
                                            <span>Round
                                                3 :</span>&nbsp&nbsp1:00
                                            pm to 2:00 pm
                                        </li> -->
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 8056567914">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+91 8056567914">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            <span>SAUMIYAA SRI V L (23Z261) -</span>
                                            <a href="tel: 8056567914"> 8056567914</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 9345834269">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+91  9345834269">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            <span>LOKESHWARAN (23L237) -</span>
                                            <a href="tel:  9345834269"> 9345834269</a>
                                        </li>
                                    </ul>

                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_3">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div>

                <div id="id4" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="modal_close_4" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">TechTronix
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                        TechTronix is a two-round competition on digital circuits and electrical fundamentals, offering first and second-year students a platform to showcase problem-solving skills and circuit expertise.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        1</h3>
                                    <h6 style="text-align:center;">Circuit Theory Quiz 
                                    </h6>
                                    <p class="desc">
                                       The first round tests participants’ fundamental understanding of electrical circuits, digital logic, and basic electronics, focusing on theoretical clarity and quick analytical thinking. 
									   Conducted in pen-and-paper MCQ format, it covers topics such as General Engineering Physics (resistors, capacitors), Ohm’s Law and Kirchhoff’s Laws, Logic Gates and Boolean Logic, and Basic Electrical Circuits.
									   Each team of two will have 20–30 minutes to complete the quiz, designed to evaluate both conceptual grip and problem-solving speed.
                                    
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">Build The Circuit 
                                    </h6>
                                    <p class="desc">
                                        In this practical, hands-on round, teams of two must build a circuit based on their Round 1 result. 
										To collect each required component, they must answer questions on its characteristics, applications, or limitations—correct answers earn components, while wrong or skipped ones add a +10 second penalty.
										Using the gathered parts, teams design, construct, and demonstrate a functional circuit combining logic gates.
										Scoring is based on circuit correctness and output accuracy, while winners are determined by accuracy of results and time efficiency. 
										The round evaluates practical knowledge and application of theory within a 45-minute time limit.

                                    </p>
                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">G405 and G406</p>
                                    <!-- <h3 style="text-align:center;">ROUND
                                        3</h3>
                                    <h6 style="text-align:center;">
                                        Output Odyssey: Journey
                                        Through Tech Circuits</h6>
                                    <p class="desc">
                                        Get ready to roll up your
                                        sleeves and design the
                                        circuit
                                        like the tech virtuoso you
                                        are!
                                        Fire up your preferred
                                        software,
                                        and simulate the circuit
                                        until
                                        it hums with perfection.
                                        Your digital masterpiece
                                        will be
                                        the key to unlocking your
                                        potential in this round.
                                    </p> -->
                                </div>
                            </article>
                           <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. 
										</li>
                                        <li class="rule-item">If a team has 2 or more members each member must have registered individually.
    </li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). </li>
                                        <li class="rule-item">T-Shirts not allowed for Girls.
    </li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.
    </li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.
   
                                        </li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.
    </li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11th) of SRiSHTi 2k25, so participants must attend the same without fail.
    </li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. 
										</li>
                                        <li class="rule-item">Any late response will not be taken into consideration.
    </li>
										 <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion.
										 </li>
										 <li class="rule-item">Indulging in any malpractices will lead to immediate disqualification.
   </li>
										 <li class="rule-item"> All the participants should pay the general registration fee to attend the events. 
										 </li>
										<li class="rule-item">Apart from this, events such as Paper Presentation, Workshop will have additional fee.
											 </li>
										 <li class="rule-item">Workshop participant no need to pay general fees..</li>
										 
   
   
	 <li class="rule-item"> Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
	  <li class="rule-item"> All events will conclude by 3:00 pm on October 12th and the prize winners will be announced immediately at the valedictory event (October 12th) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="erules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Strict adherence to the time limit is mandatory.</li>
                                        <li class="rule-item">Internet usage is strictly prohibited.</li>
                                        <!-- <li class="rule-item">Participants
                                            are advised
                                            not to indulge in
                                            any
                                            form of malpractice.</li> -->
                                        <li class="rule-item">Malpractice or copying other team responses leads to disqualification.</li>
										<li class="rule-item">The judges’ decision is final in all matters of scoring and selection.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>2 Member
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 12<sup>th</sup> OCT 2025</li>
                                        <li class="dt-item"><span>TIME:</span> 09:30 AM</li>
                                        <!-- <li class="dt-item">
                                            <span>Round
                                                2 :</span>
                                            2:00 pm to 2:45 pm
                                        </li>
                                        <li class="dt-item">
                                            <span>Round
                                                3 :</span>&nbsp&nbsp3:15
                                            pm to 4:30 pm
                                        </li> -->
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9850776488">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919850776488">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            <span>Muralitharan A (23D226) -</span>
                                            <a href="tel:9850776488">9850776488</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9788124908 ">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919788124908">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            <span>Asika (23D204) - </span>
                                            <a href="tel: 9788124908">9788124908</a>
                                        </li>
                                    </ul>

                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_4">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div>

                <!-- <div id="id5" class="modal-window">
                    <div>
                        <div title="Close" class="modal-close">
                            <div id="modal_close_5" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">CODE
                            MANIA</h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                        If you're looking for an
                                        event
                                        that challenges more than
                                        just
                                        what you learned from
                                        books , this is your perfect
                                        chance !! Experience what it
                                        takes to compete against
                                        people from all over the
                                        city in
                                        an enthralling set of rounds
                                        that test not only
                                        your knowledge of technology
                                        and
                                        electronics but also your
                                        skills
                                        to think on your
                                        feet and build your own way
                                        to
                                        victory.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        1</h3>
                                    <h6 style="text-align:center;">Search
                                        and Match!</h6>
                                    <p class="desc">
                                        Show us you’re prepared to
                                        handle what's heading your
                                        way
                                        and make your team stand out
                                        from the crowd by spotting
                                        the
                                        errors, stepping into the
                                        next
                                        code, and finally moving
                                        on to the correct answer
                                        (some
                                        tricky codes to boost up
                                        your
                                        minds). Prove your
                                        knowledge by putting your
                                        brains
                                        to the test. But remember,
                                        your
                                        time is set!!!
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">
                                        Coding blocks!
                                    </h6>
                                    <p class="desc">
                                        Good at building codes?
                                        Great.
                                        Given the piece of codes in
                                        the
                                        form of symbols, try your
                                        best to build the code. Note
                                        that you are already given
                                        with
                                        the final answer of the
                                        code, you just want to build
                                        the
                                        code with the given pieces
                                        of
                                        code and some word of
                                        clues. Let your spontaneity
                                        take
                                        the driver’s seat to secure
                                        your
                                        place in THE FINAL
                                        ROUND as you work your way
                                        by
                                        getting the proper output.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        3</h3>
                                    <h6 style="text-align:center;">
                                        Coding Hunt!</h6>
                                    <p class="desc">
                                        Be prepared to pull out all
                                        stops in the final round
                                        where
                                        you face-off directly
                                        against
                                        your rival teams in this
                                        battle
                                        of wits. Prove that you have
                                        the
                                        superior coding
                                        knowledge of the technology
                                        around you that's shaping
                                        our
                                        world to cement your
                                        position
                                        as the victors. Given with
                                        QR’s
                                        at different places in a
                                        block,
                                        run around, search and
                                        scan the QR to find the
                                        order of
                                        the code and finally bring
                                        the
                                        output.
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every
                                            participant must
                                            have registered
                                            individually before
                                            reporting to the
                                            event. If a team has
                                            2 or
                                            more members each
                                            member
                                            must have registered
                                            individually.</li>
                                        <li class="rule-item">All
                                            participants are
                                            required to follow
                                            appropriate dress
                                            code
                                            (Boys-
                                            Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">All
                                            registered
                                            participants must
                                            collect their
                                            respective
                                            SRiSHTi ID Cards and
                                            campus map from the
                                            registration desk on
                                            the
                                            day of the events.</li>
                                        <li class="rule-item">ID
                                            card verification
                                            will be carried out
                                            before the event
                                            starts
                                            and the
                                            participant is
                                            required
                                            to have their ID
                                            card
                                            throughout the
                                            event.</li>
                                        <li class="rule-item">Late
                                            entries for events
                                            and workshops will
                                            not
                                            be permitted, the
                                            participants
                                            are also advised to
                                            report to the campus
                                            30
                                            mins prior to have a
                                            hassle-free
                                            experience.</li>
                                        <li class="rule-item">Important
                                            Guidelines and
                                            Information
                                            regarding
                                            the Symposium will
                                            be
                                            conveyed at
                                            the Inauguration
                                            Event
                                            (October 5
                                            <sup>th</sup>
                                            ) of SRiSHTi
                                            2k24, so
                                            participants must
                                            attend
                                            the same without
                                            fail.
                                        </li>
                                        <li class="rule-item">Any
                                            discrepancy during
                                            the event should be
                                            immediately reported
                                            to
                                            the event
                                            convenor and
                                            necessary
                                            actions would be
                                            taken.
                                            Any late response
                                            will
                                            not be
                                            taken into
                                            consideration.</li>
                                        <li class="rule-item">The
                                            judge's decision is
                                            final for all the
                                            events
                                            and will not be
                                            subjected to
                                            further
                                            discussion.
                                            Indulging in
                                            any malpractices
                                            will
                                            lead to immediate
                                            disqualification.</li>
                                        <li class="rule-item">All
                                            the participants
                                            should pay the
                                            general
                                            registration fee to
                                            attend the
                                            events. Apart from
                                            this,
                                            events such as Paper
                                            Presentation,
                                            Flagship
                                            Events, will have
                                            additional fee.
                                            Workshop participant
                                            no need to pay
                                            general fees.</li>
                                        <li class="rule-item">Any
                                            forms of
                                            inappropriate
                                            behaviour
                                            will be highly
                                            condemned
                                            and necessary
                                            actions will be
                                            taken.</li>
                                        <li class="rule-item">All
                                            events will conclude
                                            by
                                            October
                                            6th and the prize
                                            winners will
                                            be announced
                                            immediately
                                            at the valedictory
                                            event
                                            (October 6<sup>th</sup>) of SRiSHTi 2k24.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="erules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Participants
                                            should
                                            strictly adhere to
                                            the
                                            time limit</li>
                                        <li class="rule-item">Participants
                                            are
                                            strictly prohibited
                                            from
                                            using the internet</li>
                                        <li class="rule-item">Participants
                                            are advised
                                            not to indulge in
                                            any
                                            form of malpractice.</li>
                                        <li class="rule-item">The
                                            decision of the
                                            convenors and the
                                            volunteers will
                                            stand
                                            final in the matter
                                            of the winner list.
                                        </li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item">
                                            <span>Date
                                                :</span>
                                            14<sup>th</sup>
                                            OCT 2024
                                        </li>
                                        <li class="dt-item">
                                            <span>Round
                                                1 :</span>
                                            10:00 am to 12:00 pm
                                        </li>
                                        <li class="dt-item">
                                            <span>Round
                                                2 :</span>
                                            1:00 pm to 2:15 pm
                                        </li>
                                        <li class="dt-item">
                                            <span>Round
                                                3 :</span>
                                            3:00
                                            pm to 4:15 pm
                                        </li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9384171806">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919384171806">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            <span>DHIVYABHARATHI
                                                N-</span>
                                            <a href="tel:9384171806">9384171806</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 6382037973">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+91 6382037973">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            <span>VARSHINI B -</span>
                                            <a href="tel: 6382037973">
                                                6382037973</a>
                                        </li>
                                    </ul>

                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_5">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div> -->
            </section>

            <!-- modal nontech -->
            <section class="modal-nontech">
                <!-- modal  -->
                <div id="id5" class="modal-window" style="text-align:justify">
                    <div>
                        <div title="Close" class="modal-close">
                            <div id="modal_close_5" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">RIDDLE RELAY
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                        This team event features three rounds of riddles, puzzles, decoding, and pattern recognition, testing logical thinking, teamwork, and problem-solving with increasing complexity and twists.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        1</h3>
                                    <h6 style="text-align:center;">CHAIN REACTION
                                    </h6>
                                    <p class="desc">
                                        Teams solve a series of riddles where each answer unlocks the next. One decoy riddle is
included to mislead it must be identified and skipped. Each team gets 3 attempts per
riddle. Each incorrect attempt costs 1 point. After all riddles are solved, the first letters
of each correct answer form a final hidden word or code. Teams decoding the final word
correctly get a bonus of +5 points.

                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">PUZZLE CIRCUIT
                                    </h6>
                                    <p class="desc">
                                       Teams move across 4 different puzzle stations. Each station presents a different
challenge — e.g., Word Scramble, Cipher, Visual Puzzle, or Pattern Matching. Solving
each station gives a piece of the final answer (word or number). Once all 4 are complete,
teams combine the outputs to form a meaningful final phrase or code to advance to the
next round.

                                    </p>
                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">G501 and G502</p>
                                     <h3 style="text-align:center;">ROUND
                                        3</h3>
                                    <h6 style="text-align:center;">
                                        DECRYPT & DECODE</h6>
                                    <p class="desc">
                                        Teams receive an encrypted passage using a Caesar Cipher. They are given 3 riddles —
the numerical answers (length, position in alphabet) must be used to calculate the cipher
shift (e.g., average or sum). After decrypting the passage, teams use the same riddle
answers again to eliminate specific words from the decrypted sentence (e.g., remove 8th,
9th, and 13th word). The final hidden message must be derived from the remaining
sentence. The team that deciphers the correct message fastest wins.
                                    </p> 
                                </div>
                            </article>
                           <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. 
										</li>
                                        <li class="rule-item">If a team has 2 or more members each member must have registered individually.
    </li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). </li>
                                        <li class="rule-item">T-Shirts not allowed for Girls.
    </li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.
    </li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.
   
                                        </li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.
    </li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11th) of SRiSHTi 2k25, so participants must attend the same without fail.
    </li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. 
										</li>
                                        <li class="rule-item">Any late response will not be taken into consideration.
    </li>
										 <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion.
										 </li>
										 <li class="rule-item">Indulging in any malpractices will lead to immediate disqualification.
   </li>
										 <li class="rule-item"> All the participants should pay the general registration fee to attend the events. 
										 </li>
										<li class="rule-item">Apart from this, events such as Paper Presentation, Workshop will have additional fee.
											 </li>
										 <li class="rule-item">Workshop participant no need to pay general fees..</li>
										 
   
   
	 <li class="rule-item"> Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
	  <li class="rule-item"> All events will conclude by 3:00 pm on October 12th and the prize winners will be announced immediately at the valedictory event (October 12th) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="erules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Mobile phone usage is strictly prohibited. </li>
                                        <li class="rule-item">All rounds are time-bound. Late submissions will be disqualified.</li>
                                        <li class="rule-item">Decisions by the judges are final 
                                        </li>
                                        <li class="rule-item">Malpractice or cheating will lead to immediate disqualification.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>2 - 3 Members
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 12<sup>th</sup> OCT 2025 (Day 2)</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                        <!-- <li class="dt-item">
                                            <span>Round
                                                2 :</span>
                                            1:00 pm to 2:00 pm
                                        </li>
                                        <li class="dt-item">
                                            <span>Round
                                                3 :</span>
                                            2:30 pm to 4:30 pm
                                        </li> -->
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:  9361252886 ">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+91  9361252886 ">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Harish.v (23Z280) -
                                            <a href="tel:  9361252886 "> 9361252886 </a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8682024601 ">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918682024601 ">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                           Sumithra M (23Z375) -
                                            <a href="tel:8682024601 ">8682024601 </a>
                                        </li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_5">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div>

                <div id="id6" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="modal_close_6" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">Think & Thrive: From Clues to Capital
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                       This two-round event offers visual surprises and exciting challenges: quick-thinking teamwork in Round 1 and a playful, dynamic board game in Round 2 for engaging fun and competition.

                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        1</h3>
                                    <h6 style="text-align:center;">FLASH HUNT – THE ULTIMATE VISUAL SHOWDOWN
                                    </h6>
                                    <p class="desc">
                                        This round features a set of short, visual-based activities conducted back-to-back. Each activity is different, keeping teams engaged and ready for the next surprise.
										The challenges are designed to be simple yet lively, encouraging participation and teamwork. 
										Images will be projected clearly, sometimes with small twists to keep things interesting.
										Teams that respond quickly and think on their feet will have an advantage. 
										The most consistent performers will move on to the next round.

                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">ROLL, RISK, RISE!
                                    </h6>
                                    <p class="desc">
                                        A fun-filled board-style game where teams start with virtual capital and aim to grow it to the target amount. 
										Each step on the board has a small task — it could be creative, logical, or just something to make you smile. 
										Tasks are light and interactive, ensuring everyone enjoys the experience. Every roll of the die opens the door to a new opportunity, keeping the game fresh and unpredictable. 
										The team that reaches the target first will be declared the winner.

                                    </p>
                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">G601 and G602</p>
                                   <!-- <h3 style="text-align:center;">ROUND
                                        3</h3>
                                    <h6 style="text-align:center;">HINT HUNT

                                    </h6>
                                    <p class="desc">
                                        In this round, participants will receive a set of puzzle pieces that need to be
                                        rearranged to form a complete picture. To aid in solving the puzzle, one member
                                        from each team will be allowed to observe a portrait displayed on the wall. This
                                        portrait will serve as a crucial hint, guiding the teams toward the correct
                                        arrangement of the puzzle pieces. Teams must work together, using the portrait
                                        as a reference to ensure accuracy. The team that successfully solves the puzzle
                                        first, will be declared the winner of this round. This challenge not only tests
                                        the teams' problem-solving skills but also their ability to work efficiently
                                        under pressure. Three teams will be selected as prize winners.
                                    </p>-->
                                </div>
                            </article>
                           <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. 
										</li>
                                        <li class="rule-item">If a team has 2 or more members each member must have registered individually.
    </li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). </li>
                                        <li class="rule-item">T-Shirts not allowed for Girls.
    </li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.
    </li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.
   
                                        </li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.
    </li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11th) of SRiSHTi 2k25, so participants must attend the same without fail.
    </li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. 
										</li>
                                        <li class="rule-item">Any late response will not be taken into consideration.
    </li>
										 <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion.
										 </li>
										 <li class="rule-item">Indulging in any malpractices will lead to immediate disqualification.
   </li>
										 <li class="rule-item"> All the participants should pay the general registration fee to attend the events. 
										 </li>
										<li class="rule-item">Apart from this, events such as Paper Presentation, Workshop will have additional fee.
											 </li>
										 <li class="rule-item">Workshop participant no need to pay general fees..</li>
										 
   
   
	 <li class="rule-item"> Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
	  <li class="rule-item"> All events will conclude by 3:00 pm on October 12th and the prize winners will be announced immediately at the valedictory event (October 12th) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="erules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Mobile phones strictly prohibited during the event

                                        </li>
                                        <li class="rule-item">Time limits must be followed strictly
                                        </li>
                                        <li class="rule-item">Any form of malpractice will lead to disqualification</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>2 Members
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 11<sup>th</sup> OCT 2025 (Day 1)</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                        <!-- <li class="dt-item">
                                            <span>Round
                                                2 :</span>
                                            2:00 pm to 4:00 pm
                                        </li> -->
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:6381608867">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+916381608867 ">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Aakash S (24Z461) -
                                            <a href="tel: 6381608867"> 6381608867 </a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9566195459">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919566195459">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                              Rathish R (24Z466) -
                                            <a href="tel:9566195459">
                                                9566195459</a>
                                        </li>
                                    </ul>

                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_6">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div>

                <div id="id7" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="modal_close_7" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">THE CLUE CHASE – CRIME ON THE FLOOR
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                       This team event for 3–5 players has three rounds: Analyzing case files, exploring museum escape routes, and interrogating suspects to identify the culprit.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        1</h3>
                                    <h6 style="text-align:center;">INVESTIGATION
                                    </h6>
                                    <p class="desc">
                                       In this round, participants act as Initial Investigators through two levels. 
									   Level 1 involves analyzing a case file with witness statements, suspect interviews, and event timelines to identify false statements, arrange events correctly, and reconstruct the crime timeline. 
									   In Level 2, teams explore a mock crime scene with realistic props and planted false clues (red herrings). 
									   Their task is to distinguish genuine evidence that aligns with their event sequence and discard the red herrings, combining careful observation and logical reasoning to advance the investigation.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">ESCAPE TRAIL
                                    </h6>
                                    <p class="desc">
                                        Teams explore multiple potential escape routes laid out on the floor, such as paths leading to an airport, port, mall, or hotel. 
										Each path is scattered with clues like footprints, torn fabric, and dropped items, along with witness messages—some truthful, some deceptive.
										Using insights from Round 1, teams must investigate these paths, eliminate unlikely routes, and select the most probable escape route. 
										Points are awarded for logical deductions and evidence-based choices. The top teams proceed to 
the final round.
                                    </p>
									
									 <h3 style="text-align:center;">ROUND
                                        3</h3>
                                    <h6 style="text-align:center;">FINAL LINE - UP
                                    </h6>
                                    <p class="desc">
                                        In this climactic round of The Clue Chase – Crime on the Floor, teams are presented with prime suspects who each have detailed backstories. 
										Teams get the opportunity to question the suspects, portrayed by organizers or volunteers, and cross-check their statements against all the evidence gathered in earlier rounds.
										The challenge is to analyze the information, identify inconsistencies, and connect the clues to solve the case. 
										Each team must present their final deduction by answering three critical questions: Who committed the crime? How was it done? Why? The team with the most accurate, logical, and well-argued case will be crowned the Master Detectives.
                                    </p>
                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">G503 and G504</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. 
										</li>
                                        <li class="rule-item">If a team has 2 or more members each member must have registered individually.
    </li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). </li>
                                        <li class="rule-item">T-Shirts not allowed for Girls.
    </li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.
    </li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.
   
                                        </li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.
    </li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11th) of SRiSHTi 2k25, so participants must attend the same without fail.
    </li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. 
										</li>
                                        <li class="rule-item">Any late response will not be taken into consideration.
    </li>
										 <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion.
										 </li>
										 <li class="rule-item">Indulging in any malpractices will lead to immediate disqualification.
   </li>
										 <li class="rule-item"> All the participants should pay the general registration fee to attend the events. 
										 </li>
										<li class="rule-item">Apart from this, events such as Paper Presentation, Workshop will have additional fee.
											 </li>
										 <li class="rule-item">Workshop participant no need to pay general fees..</li>
										 
   
   
	 <li class="rule-item"> Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
	  <li class="rule-item"> All events will conclude by 3:00 pm on October 12th and the prize winners will be announced immediately at the valedictory event (October 12th) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="erules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Usage of mobile phones is strictly prohibited. 


                                        </li>
                                        <li class="rule-item">Participants should strictly adhere to the time limit. 

                                        </li>
                                        <li class="rule-item">No discussion between teams is allowed
                                        </li>
                                        <li class="rule-item"></li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>3-5 Members
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 12<sup>th</sup> OCT 2025 (Day 2)</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                        <!-- <li class="dt-item">
                                            <span>Round
                                                2 :</span>
                                            1:30 pm to 3:00pm
                                        </li> -->
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9487765217">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919487765217">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Subasridar (23R245)-
                                            <a href="tel:9487765217">9487765217</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9361507904">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919361507904">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Joelin Monica I (23E621) -
                                            <a href="tel:9361507904">9361507904</a>
                                        </li>
                                    </ul>

                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_7">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div>

                <div id="id8" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="modal_close_8" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">BEYOND WORDS
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                        BEYOND WORDS is a creative, interactive team event testing communication, observation, and coordination skills across three non-verbal, logic, and social challenge rounds.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        1</h3>
                                    <h6 style="text-align:center;">
                                        CONNECTIONS
                                    </h6>
                                    <p class="desc">
                                        In this fun Connections round, teams of four split into actors and blindfolded guessers. 
										Actors see an image linked to a movie song and must act it out silently using only gestures. 
										Guessers interpret and name the movie within a minute. 
										Roles rotate each round, and the team with the most correct answers wins!
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">GRID GAME
                                    </h6>
                                    <p class="desc">
                                        Grid Game is a team challenge where a blindfolded “walker” navigates a floor maze, guided by three teammates using humming, gestures, or yes/no signals.
										The walker moves step-by-step without revisiting tiles, starting and ending at points unique to each team. Landing on Bonus Tiles triggers quick college trivia; correct answers earn extra moves or hints, while wrong ones cause delays.
										Teams have 10 minutes, and the fastest to reach the END or cover the most distance wins, promoting teamwork, communication, and quick thinking.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        3</h3>
                                    <h6 style="text-align:center;">
                                        HUMAN BINGO
                                    </h6>
                                    <p class="desc">
                                        Participants are given 15 minutes to mingle, then distribute 5x5 bingo cards with unique traits like “Left-handed” or “Traveled to 3+ countries.”
										Each must find different people matching descriptions to sign a square. 
										Only one signature per person allowed.
										The goal is to complete a horizontal, vertical, or diagonal line of five signatures and yell “Bingo!” The first three to complete a line will be announced as winners, aligning with the third round’s requirements.
                                    </p>
                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">J414 and J415</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. 
										</li>
                                        <li class="rule-item">If a team has 2 or more members each member must have registered individually.
    </li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). </li>
                                        <li class="rule-item">T-Shirts not allowed for Girls.
    </li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.
    </li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.
   
                                        </li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.
    </li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11th) of SRiSHTi 2k25, so participants must attend the same without fail.
    </li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. 
										</li>
                                        <li class="rule-item">Any late response will not be taken into consideration.
    </li>
										 <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion.
										 </li>
										 <li class="rule-item">Indulging in any malpractices will lead to immediate disqualification.
   </li>
										 <li class="rule-item"> All the participants should pay the general registration fee to attend the events. 
										 </li>
										<li class="rule-item">Apart from this, events such as Paper Presentation, Workshop will have additional fee.
											 </li>
										 <li class="rule-item">Workshop participant no need to pay general fees..</li>
										 
   
   
	 <li class="rule-item"> Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
	  <li class="rule-item"> All events will conclude by 3:00 pm on October 12th and the prize winners will be announced immediately at the valedictory event (October 12th) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="erules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">No verbal communciation in gameplay unless stated otherwise.
										</li>
                                        <li class="rule-item">No external aids or internet use allowed.
										</li>
                                        <li class="rule-item">Avoid any form of malpractice.</li>
                                        <li class="rule-item">The Conveners’ decision is final</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>2 Members
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 11<sup>th</sup> OCT 2025</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                        <!-- <li class="dt-item">
                                            <span>Round
                                                2 :</span>
                                            1:00 pm to 2:00 pm
                                        </li>
                                        <li class="dt-item">
                                            <span>Round
                                                3 :</span>&nbsp&nbsp
                                            2:30 pm to 4:30 pm
                                        </li> -->
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8883149070">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918883149070">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                           Sangeetha S (23D244) -
                                            <a href="tel:8883149070">8883149070</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 8870742030">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918870742030">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Kavimalar S (23E127) -
                                            <a href="tel: 8870742030">
                                                8870742030</a>
                                        </li>
                                    </ul>

                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_8">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div>
                <!-- 
                <div id="id10" class="modal-window">
                    <div>
                        <div title="Close" class="modal-close">
                            <div id="modal_close_10" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>
                        <h1 id="accordion-title" class="text-center justify-content-center">PUZZLE
                            FIESTA</h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">

                                        Whether you're a seasoned
                                        puzzle solver or just
                                        looking for a mental
                                        workout,
                                        Get ready to immerse
                                        yourself in a captivating
                                        journey filled with
                                        brainteasers,
                                        quizzes, and mind-boggling
                                        puzzles that will put your
                                        intellect to the ultimate
                                        test.
                                        Get ready to decipher,
                                        decode, and deduce your way
                                        to victory!
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        1</h3>
                                    <h6 style="text-align:center;">Quizfinity</h6>
                                    <p class="desc">
                                        Join us for an event of
                                        brain-teasing fun as you
                                        unravel the identity of
                                        famous
                                        personalities through a
                                        series of cleverly crafted
                                        questions and clues where
                                        you'll piece together hints
                                        and clues from the questions
                                        themselves.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">Puzzle
                                        Nexus
                                    </h6>
                                    <p class="desc">
                                        This round promises an
                                        unforgettable experience
                                        filled with twists, turns,
                                        and
                                        'Eureka!'
                                        moments. Teamwork and
                                        camaraderie come into play
                                        as you work together to
                                        conquer
                                        conundrums.
                                        You will be sent to a room
                                        where you will find a way to
                                        unite pieces of photographs
                                        of a
                                        personality.
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every
                                            participant
                                            must have registered
                                            individually before
                                            reporting to the
                                            event. If
                                            a team has 2 or more
                                            members each member
                                            must have registered
                                            individually.
                                        </li>
                                        <li class="rule-item">All
                                            participants are
                                            required to follow
                                            appropriate dress
                                            code (Boys-
                                            Shirt/Pant,Girls-Kurthi/Chudidhar).T-Shirts not allowed for girls.</li>
                                        <li class="rule-item">All
                                            registered
                                            participants must
                                            collect their
                                            respective SRiSHTi
                                            ID Cards
                                            and
                                            campus map from the
                                            registration desk on
                                            the day of the
                                            events.</li>
                                        <li class="rule-item">ID
                                            card verification
                                            will be carried out
                                            before the event
                                            starts and the
                                            participant
                                            is required to have
                                            their ID card
                                            throughout the
                                            event.</li>
                                        <li class="rule-item">Late
                                            entries for
                                            events and workshops
                                            will not be
                                            permitted, the
                                            participants
                                            are
                                            also advised to
                                            report to the campus
                                            30 mins prior to
                                            have a hassle-free
                                            experience.
                                        </li>
                                        <li class="rule-item">Important
                                            Guidelines
                                            and Information
                                            regarding the
                                            Symposium will be
                                            conveyed at
                                            the
                                            Inauguration Event
                                            (October 5
                                            <sup>th</sup>
                                            ) of SRiSHTi
                                            2k24, so
                                            participants must
                                            attend the same
                                            without fail.
                                        </li>
                                        <li class="rule-item">Any
                                            discrepancy
                                            during the event
                                            should be
                                            immediately reported
                                            to the event
                                            convenor and
                                            necessary actions
                                            would be taken. Any
                                            late response will
                                            not be
                                            taken
                                            into consideration.</li>
                                        <li class="rule-item">The
                                            judge's decision
                                            is final for all the
                                            events and will not
                                            be subjected
                                            to
                                            further
                                            discussion.
                                            Indulging
                                            in any malpractices
                                            will lead to
                                            immediate
                                            disqualification.</li>
                                        <li class="rule-item">All
                                            the participants
                                            should pay the
                                            general registration
                                            fee to attend the
                                            events.
                                            Apart from this,
                                            events such as Paper
                                            Presentation,
                                            Flagship Events,
                                            will
                                            have additional fee.
                                            Workshop participant
                                            no need to pay
                                            general fees.</li>
                                        <li class="rule-item">Any
                                            forms of
                                            inappropriate
                                            behaviour will be
                                            highly condemned and
                                            necessary
                                            actions
                                            will be taken.</li>
                                        <li class="rule-item">All
                                            events will
                                            conclude by October 6<sup>th</sup> and
                                            the prize winners
                                            will
                                            be
                                            announced
                                            immediately at the
                                            valedictory event
                                            (October 6<sup>th</sup>)
                                            of
                                            SRiSHTi 2k24.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="erules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Discussion
                                            between
                                            other teams is
                                            prohibited.</li>
                                        <li class="rule-item">The
                                            usage of mobile
                                            phones is restricted
                                            in both rounds.</li>
                                        <li class="rule-item">The
                                            decision of the
                                            convenors and the
                                            volunteers will
                                            stand final in the
                                            matter
                                            of
                                            the winner list.
                                        </li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item">
                                            <span>Date
                                                :</span>
                                            15<sup>th</sup>
                                            OCT
                                            2024
                                        </li>
                                        <li class="dt-item">
                                            <span>Round
                                                1 :</span>
                                            11:00 am to 1:00 pm
                                        </li>
                                        <li class="dt-item">
                                            <span>Round
                                                2 :</span>
                                            2:00 pm to 3:30 pm
                                        </li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8300185840">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918300185840">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            AKSHARA K R-
                                            <a href="tel:8300185840">8300185840</a>
                                        </li>
                                        <li class="contact-item">
                                            <a href="tel:6374366948">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+916374366948">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            DHANYA S -
                                            <a href="tel: 6374366948">
                                                6374366948</a>
                                        </li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_10">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div> -->
            </section>

            <!-- modal bot -->
            <section class="modal-bot">
                <!-- modal  -->
                <div id="id9" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="modal_close_9" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">CHATURANGA
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                        A thrilling chess variant combining chaos and strategy — piece swapping twists the game before returning to classic rules for the ultimate showdown.
                                    </p>
                                    <h3 style="text-align:center;">ROUND 1</h3>
                                    <h6 style="text-align:center;">PIECE SWAP CHALLENGE
                                    </h6>
                                    <p class="desc">
                                        Before the first move, players swap any two non-pawn pieces on their side. 
										The swapped pieces inherit the powers of their new positions, creating unexpected dynamics. 
										For example, a queen moved to a rook’s square gains rook-like moves, while the rook inherits the queen’s range.
										Once the swap is done, the game continues with standard chess rules but with a mind-bending twist.
										Advancement to Round 2 is based on victory, speed, and overall performance.
                                    </p>
                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">G306 and G307</p>
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">REGULAR CHESS SHOWDOWN
                                    </h6>
                                    <p class="desc">
                                        The battlefield resets to traditional chess, with all pieces in standard formation. 
										No twists, no surprises — just pure strategy and skill. Players compete in knockout rounds where each win brings them closer to the grand finale. 
										Every decision matters, as only one will rise as the true champion of Chaturanga.
                                        <!--  
                                        The Specification sheet has been added below for your reference.
                                         
                                        <a class="spec-sheet" href="./specification/Trackmonster.pdf" download>
                                            <ion-icon name="download-outline" class="px-2"></ion-icon>Specification
                                            Sheet
                                        </a> -->
                                    </p>
                                </div>
                            </article>

                           <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. 
										</li>
                                        <li class="rule-item">If a team has 2 or more members each member must have registered individually.
    </li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). </li>
                                        <li class="rule-item">T-Shirts not allowed for Girls.
    </li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.
    </li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.
   
                                        </li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.
    </li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11th) of SRiSHTi 2k25, so participants must attend the same without fail.
    </li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. 
										</li>
                                        <li class="rule-item">Any late response will not be taken into consideration.
    </li>
										 <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion.
										 </li>
										 <li class="rule-item">Indulging in any malpractices will lead to immediate disqualification.
   </li>
										 <li class="rule-item"> All the participants should pay the general registration fee to attend the events. 
										 </li>
										<li class="rule-item">Apart from this, events such as Paper Presentation, Workshop will have additional fee.
											 </li>
										 <li class="rule-item">Workshop participant no need to pay general fees..</li>
										 
   
   
	 <li class="rule-item"> Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
	  <li class="rule-item"> All events will conclude by 3:00 pm on October 12th and the prize winners will be announced immediately at the valedictory event (October 12th) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item">
                                            Round 1 includes the Piece Swap twist; Round 2 follows classic rules.</li>
                                        <li class="rule-item">
                                            Swaps must be completed before the first move.</li>
                                        <li class="rule-item">Unsportsmanlike behaviour leads to disqualification.</li>
										<li class="rule-item">Three illegal moves equal elimination.</li>
                                        <!-- <li class="rule-item">
                                            For
                                            the first round,
                                            the bot designed by the
                                            participants should be
                                            able to
                                            detect the object and
                                            move on the track
                                            specified.</li>
                                        <li class="rule-item">
                                            Time
                                            taken by the bot
                                            to reach the destination
                                            will be considered as
                                            the major
                                            criteria for judgment.</li>
                                        <li class="rule-item">
                                            The
                                            way in which the
                                            bot moves, that is
                                            without any deviation
                                            from the given
                                            line will also be taken
                                            into account.</li>
                                        <li class="rule-item">
                                            Decisions made by the
                                            judges stand final.</li>
                                        <li class="rule-item">Scoring points
                                            will be
                                            provided for each object
                                            pushed out of the line.
                                        </li>
                                        <li class="rule-item">
                                            In the event of
                                            tie, the bot with
                                            the quickest round
                                            time wins.</li>
                                        <li class="rule-item">
                                            In the event of tie
                                            of both score and
                                            time, keep a
                                            playback until there
                                            is a
                                            clear winner.</li>
                                        <li class="rule-item">
                                            The scoring
                                            criteria will be
                                            announced at the
                                            outset of the event</li> -->
                                    </ol>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>2 Member
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME
                                </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 12<sup>th</sup>OCT 2025 (Day 2)</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">

                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 6385929516">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+91 6385929516">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            ASHLEY SHARINE T (23D203) -

                                            <a href="tel: 6385929516">6385929516</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9342268507">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919342268507">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            LAVANYA G (23I232) -
                                            <a href="tel:9342268507">9342268507</a>
                                        </li>
                                        <!-- <li class="contact-item">
                                            <a class="phn" href="tel:8838545379">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+9188385 45379">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            HARIN HASHWANTH
                                            R -
                                            <a href="tel:8838545379">8838545379</a>
                                        </li> -->
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_9">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div>

                <div id="id10" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="modal_close_10" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">FF SAGA

                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                        Adrenaline-fueled Free Fire tournament with squads clashing in intense battles.
										Only one team survives the storm to claim glory.

                                    </p>
                                    <h3 style="text-align:center;">ROUND 1

                                    </h3>
                                    <h6 style="text-align:center;"> OPENING CLASH
                                    </h6>
                                    <p class="desc">
                                        4v4 squad matches across 7 rounds. 
										Teams qualify based on wins and least time. 
										Tactical synergy and skill decide advancement.
                                    </p>
                                    <h3 style="text-align:center;">ROUND
                                        2</h3>
                                    <h6 style="text-align:center;">THE FINAL SHOWDOWN
                                    </h6>
                                    <p class="desc">
                                    
                                    Battle Royale with shrinking zones followed by close combat and sniper warfare.
									Points awarded based on kills and survival.
                                    
                                    </p>
                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">G406 and G407</p>
                                </div>
                            </article>

                           <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. 
										</li>
                                        <li class="rule-item">If a team has 2 or more members each member must have registered individually.
    </li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). </li>
                                        <li class="rule-item">T-Shirts not allowed for Girls.
    </li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.
    </li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.
   
                                        </li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.
    </li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11th) of SRiSHTi 2k25, so participants must attend the same without fail.
    </li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. 
										</li>
                                        <li class="rule-item">Any late response will not be taken into consideration.
    </li>
										 <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion.
										 </li>
										 <li class="rule-item">Indulging in any malpractices will lead to immediate disqualification.
   </li>
										 <li class="rule-item"> All the participants should pay the general registration fee to attend the events. 
										 </li>
										<li class="rule-item">Apart from this, events such as Paper Presentation, Workshop will have additional fee.
											 </li>
										 <li class="rule-item">Workshop participant no need to pay general fees..</li>
										 
   
   
	 <li class="rule-item"> Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
	  <li class="rule-item"> All events will conclude by 3:00 pm on October 12th and the prize winners will be announced immediately at the valedictory event (October 12th) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item">
                                             Based on the final points the winner will be selected.</li>
                                        <li class="rule-item">
                                             Each team must have 4 Registered players. No mid-match substitutions</li>
                                        <li class="rule-item">
                                            All players must use linked accounts (no guest logins).</li>
                                        <li class="rule-item">Teaming with other squads,Bug/glitch exploitation,Use of hacks or third-party
											tools,Abusive language or misconduct will be result in penalties or even
											disqualification.</li>
                                        <li class="rule-item">
                                            No lobby exit once match starts (−3 points penalty).
											Final decisions rest with tournament organizers.</li>
											<li class="rule-item">
											Final decisions rest with tournament organizers.</li>
                                        <!-- <li class="rule-item">
                                            Time
                                            taken by the bot
                                            to reach the destination
                                            will be considered as
                                            the major
                                            criteria for judgment.</li>
                                        <li class="rule-item">
                                            The
                                            way in which the
                                            bot moves, that is
                                            without any deviation
                                            from the given
                                            line will also be taken
                                            into account.</li>
                                        <li class="rule-item">
                                            Decisions made by the
                                            judges stand final.</li>
                                        <li class="rule-item">Scoring points
                                            will be
                                            provided for each object
                                            pushed out of the line.
                                        </li>
                                        <li class="rule-item">
                                            In the event of
                                            tie, the bot with
                                            the quickest round
                                            time wins.</li>
                                        <li class="rule-item">
                                            In the event of tie
                                            of both score and
                                            time, keep a
                                            playback until there
                                            is a
                                            clear winner.</li>
                                        <li class="rule-item">
                                            The scoring
                                            criteria will be
                                            announced at the
                                            outset of the event</li> -->
                                    </ol>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>4 Members
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME
                                </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 11<sup>th</sup>
                                            OCT 2025</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">

                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9342257538">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919342257538">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                           JanaKarthick N (24E903) -
                                            <a href="tel:9342257538">9342257538</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9361589621">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>
                                            <a class="wp" href="https://wa.me/+919361589621">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Pragalathan B (23E631) -
                                            <a href="tel:9361589621">9361589621</a>
                                        </li>
                                        <!-- <li class="contact-item">
                                            <a class="phn" href="tel:8838545379">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+9188385 45379">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            HARIN HASHWANTH
                                            R -
                                            <a href="tel:8838545379">8838545379</a>
                                        </li> -->
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_10">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div>

                <div id="id11" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="modal_close_11" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center justify-content-center">CRICKCONQUEST: Identify, Strategize, Bid!

                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">
                                       An IPL-style cricket event mixing knowledge, strategy, and auctions. 
									   Identify, solve, and bid to build the ultimate winning team.
                                    </p>
                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">J411 and J413</p>
                                    <h3 style="text-align:center;">ROUND 1
                                    </h3>
                                    <h6 style="text-align:center;"> Name the Fame
                                    </h6>
                                    <p class="desc">
                                        Identify cricketers, stadiums, and iconic cricket moments using images, commentary, and hints. 
										Top 20 teams advance.
                                    </p>
                                    <h3 style="text-align:center;">ROUND 2</h3>
                                    <h6 style="text-align:center;">CricTac Toe
                                    </h6>
                                    <p class="desc">
                                       A cricket-themed tic tac toe where turns are earned through cricket skills and quizzes.
									   Winners proceed to final round.

                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. 
										</li>
                                        <li class="rule-item">If a team has 2 or more members each member must have registered individually.
    </li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). </li>
                                        <li class="rule-item">T-Shirts not allowed for Girls.
    </li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.
    </li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.
   
                                        </li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.
    </li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11th) of SRiSHTi 2k25, so participants must attend the same without fail.
    </li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. 
										</li>
                                        <li class="rule-item">Any late response will not be taken into consideration.
    </li>
										 <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion.
										 </li>
										 <li class="rule-item">Indulging in any malpractices will lead to immediate disqualification.
   </li>
										 <li class="rule-item"> All the participants should pay the general registration fee to attend the events. 
										 </li>
										<li class="rule-item">Apart from this, events such as Paper Presentation, Workshop will have additional fee.
											 </li>
										 <li class="rule-item">Workshop participant no need to pay general fees..</li>
										 
   
   
	 <li class="rule-item"> Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
	  <li class="rule-item"> All events will conclude by 3:00 pm on October 12th and the prize winners will be announced immediately at the valedictory event (October 12th) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT
                                    RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item">
                                            No mobiles or discussions in R1. 
											</li>
											 <li class="rule-item">
                                             
											Correct answers decide R2. 
											</li>
											 <li class="rule-item">
                                           
											Auction rules and balance must be followed in R3.</li>
                                        
                                        <!-- <li class="rule-item">
                                            For
                                            the first round,
                                            the bot designed by the
                                            participants should be
                                            able to
                                            detect the object and
                                            move on the track
                                            specified.</li>
                                        <li class="rule-item">
                                            Time
                                            taken by the bot
                                            to reach the destination
                                            will be considered as
                                            the major
                                            criteria for judgment.</li>
                                        <li class="rule-item">
                                            The
                                            way in which the
                                            bot moves, that is
                                            without any deviation
                                            from the given
                                            line will also be taken
                                            into account.</li>
                                        <li class="rule-item">
                                            Decisions made by the
                                            judges stand final.</li>
                                        <li class="rule-item">Scoring points
                                            will be
                                            provided for each object
                                            pushed out of the line.
                                        </li>
                                        <li class="rule-item">
                                            In the event of
                                            tie, the bot with
                                            the quickest round
                                            time wins.</li>
                                        <li class="rule-item">
                                            In the event of tie
                                            of both score and
                                            time, keep a
                                            playback until there
                                            is a
                                            clear winner.</li>
                                        <li class="rule-item">
                                            The scoring
                                            criteria will be
                                            announced at the
                                            outset of the event</li> -->
                                    </ol>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>3 - 4 Members
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE
                                    AND TIME
                                </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span>
                                            11<sup>th</sup>
                                            OCT 2025</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">

                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:7598676710">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+917598676710">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Abdul Faizudeen M (23Z372) -
                                            <a href="tel:7598676710"> 7598676710</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8220507163">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+91 8220507163">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                           Subash L (23Z372) -
                                            <a href="tel: 8220507163"> 8220507163</a>
                                        </li>
                                        <!-- <li class="contact-item">
                                            <a class="phn" href="tel:8838545379">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+9188385 45379">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            HARIN HASHWANTH
                                            R -
                                            <a href="tel:8838545379">8838545379</a>
                                        </li> -->
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn">
                            <button type="button" class="submitBtn" id="btn_11">
                                <b>Register</b>
                            </button>
                        </center>
                    </div>
                </div>



            </section>

            <!-- modal-gaming-->

            <!-- </div> -->
            <!-- </div> -->
            </div>
           

            <script src="js/p5.min.js"></script>
            <script src="js/vanta.topology.min.js"></script>
            <script>
                VANTA.TOPOLOGY({
                    el: "footer",
                    mouseControls: true,
                    touchControls: true,
                    gyroControls: false,
                    minHeight: 100.00,
                    minWidth: 100.00,
                    scale: 1.00,
                    scaleMobile: 1.00,
                    color: 0x262249,
                    backgroundColor: 0x141227
                })
            </script>
            <script>
                var myAccordion = new gianniAccordion({
                    elements: ".accordion article",
                    trigger: "[data-accordion-element-trigger]",
                    content: "[data-accordion-element-content]"
                });

                myAccordion.on("elementSelected", (data) => {
                    console.log("elementOpened", data);
                });
            </script>
            <script src="js/event1.js"></script>

            <script>
                jQuery(document).ready(function ($) {
                    "use strict"
                    $(".loading").delay(2000).fadeOut("slow");
                });
            </script>
</body>

</html>
