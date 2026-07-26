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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="assets/SRiSHTi-logo.png">

    <title>SRiSHTi 2k25 | WORKSHOPS,PAPER PRESENTATION & FLAGSHIP</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/common-styles.css">
    <link rel="stylesheet" href="css/events-hold.css">
    <link rel="stylesheet" href="css/footer.css">
    <!-- <link rel="stylesheet" href="css/background.css"> -->
    <link rel="stylesheet" href="css/nav.css">


    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery.min.js"></script>
    <script src="js/gianniAccordian.min.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

</head>

<script type="text/javascript">
    $(document).ready(function () {
        $("#btn_1").click(function () {
            wsname = "AI ON THE EDGE";
            registerWorkshop(wsname);
        });
        $("#btn_2").click(function () {
            wsname = "INTERNET OF THINGS";
            registerWorkshop(wsname);
        });
        $("#btn_3").click(function () {
            wsname = "HANDS ON PLC AND SCADA";
            registerWorkshop(wsname);
        });
        $("#btn_4").click(function () {
            wsname = "PROMPT ENGINEERING";
            registerWorkshop(wsname);
        });
        $("#btn_5").click(function () {
            wsname = "NANOVERSE";
            registerWorkshop(wsname);
        });
        $("#btn_6").click(function () {
            wsname = "MATLAB XPLORE";
            registerWorkshop(wsname);
        });
        $("#btn_7").click(function () {
           /* alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
            wsname = "EDIT SMARTER WITH ADOBE";
            registerWorkshop(wsname);

        });
        /*
        $("#btn_8").click(function () {
            wsname = "VRAR And THE FUTURE OF INTERACTION";
            registerWorkshop(wsname);
        });*/
        $("#btn_9").click(function () {
            wsname = "DATA MASTERY WITH EXCEL & POWER BI";
            registerWorkshop(wsname);
        });
        
        $("#btn_10").click(function () {
            wsname = "CODE THE WEB";
            registerWorkshop(wsname);

        });
        $("#btn_11").click(function () {
            /*alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
             ppname = "ORBITRONIX";
             registerPaperpres(ppname);


        });
        $("#btn_12").click(function () {
           /* alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
             ppname = "SUSTAINOVATE";
             registerPaperpres(ppname);


        });
        $("#btn_13").click(function () {
            /*alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
             ppname = "INTELLISENSEX";
             registerPaperpres(ppname);


        });
        $("#btn_14").click(function () {
           /* alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
             ppname = "NEURONICHE";
             registerPaperpres(ppname);


        });
        $("#btn_15").click(function () {
            /*alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
             ppname = "RIPPLE ROOM";
             registerPaperpres(ppname);


        });
        $("#btn_16").click(function () {
            /*alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
             fsname = "CHROMA RUSH";
             registerflag(fsname);
        });
        $("#btn_17").click(function () {
           /* alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
             fsname = "BOT BATTLE ARENA";
             registerflag(fsname);
        });
        $("#btn_18").click(function () {
            /*alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
             fsname = "FZERO PROTOCOL";
             registerflag(fsname);
        });
        $("#btn_19").click(function () {
            /*alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
             fsname = "INNOVXPO";
             registerflag(fsname);
        });
        $("#btn_20").click(function () {
            /*alert(
                            "Oops! We're sorry. All the slots are full for this Event. Thank you for checking out."
                        );*/
             fsname = "TECH TRAILS";
             registerflag(fsname);
        });
    });


    function register_alert(ppname) {
        alert(`You have Registered for ${ppname}`);
    }

    function register_full() {
        alert(`Registrations Full! Thank You!`);
    }

    function wsfees(wsname) {
        ftype = wsname;
        $.ajax({
            type: "POST",
            url: "modules/payprocess.php",
            data: "type="+ftype,
            success: function (html) {
                if (html == 'false') {
                    alert('Please Try Again Later.');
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

    function registerPaperpres(ppname) {
        $.ajax({
            type: "POST",
            url: "ppregistered.php",
            data: "ppname=" + ppname,
            success: function (html) {
                if (html == 'true') {

                    register_alert(ppname);

                } else if (html == 'rem') {

                    alert("Already Registered");

                } else if (html == 'genfee') {
                    var val = confirm(
                        "You Need to pay General fee! \n Do not close the page before the payment confirmation."
                    );
                    if (val == true) {
                        wsfees("GEN");
                    }
                } else {
                    alert("Login before registering to a Event")
                    window.location.href = "login.php";
                }
            }

        });
    }

    function registerWorkshop(wsname) {
        $.ajax({
            type: "POST",
            url: "wregistered.php",
            data: "wsname=" + wsname,
            success: function (html) {
                if (html == 'true') {
                    var val1 = confirm(
                        "Confirm to pay workshop fee. \n Do not close the page before the payment confirmation."
                    );
                    if (val1 == true) {
                        let wstype = wsname.substring(0, 3).toUpperCase();
                        wsfees(wstype);
                    }
                } else if (html == 'rem') {
                    alert("Already Registered");

                } else if (html == 'full') {
                    // register_full();
                    alert(
                        "Oops! We're sorry. All the slots are full for this Workshop. Thank you for checking out."
                    );

                } else if (html == 'false') {
                    alert("Please Log in before registering for workshop")
                    window.location.href = "login.php";
                } else {
                    alert("Login before registering to a Event");
                    // alert(html);
                    window.location.href = "login.php";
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

    function registerflag(fsname) {
        $.ajax({
            type: "POST",
            url: "flagregistered.php",
            data: "fsname=" + fsname,
            success: function (html) {

                if (html == 'true') {

                    alert(`You have Registered for ${fsname}`);


                } else if (html == 'rem') {

                    alert("Already Registered");

                } else if (html == 'genfee') {
                    var val = confirm(
                        "You Need to pay General fee! \n Do not close the page before the payment confirmation."
                    );
                    if (val == true) {
                        generalfee();
                    }
                } else {
                    alert("Login before registering to a Event")
                    window.location.href = "login.php";
                }
            }

        });
    }
</script>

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
            <div class="container " style="padding-bottom:0px;">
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



    <main class="my-5">

        <section class="header">
            <div
                class="logoheader fixed-top m-0 d-flex flex-row justify-content-center content-center align-items-center gap-5">
                <div class="header-assoc">
                    <h2 class="wheader-title">WORKSHOPS / PAPER PRESENTATION / FLAGSHIP</h2>
                </div>
            </div>
        </section>

        <section class="events">
            <!-- Workshop -->
            <section id="workshop" class="workshop">
                <h1 id="section-title" class="text-center mx-auto">WORKSHOPS</h1>
                <div id="card-container" class="container">
                    <div class="row justify-content-center ">
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">DRONE TECHNOLOGY</h4> -->
                                <div class="pic">
                                    <img class="eimg"
                                        src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Workshop/AI_on_the_edge.jpg" alt="">
                                </div>
                                <h2 class="ename card-front z-2">AI ON THE EDGE</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            AI ON THE EDGE                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>"Kickstart your journey into Edge Artificial Intelligence with our immersive workshop. Explore Al,
                                            ML, and Edge Computing essentials that power the future of intelligent devices"
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-1" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">AUGMENTED REALITY AND
                                VIRTUAL REALITY
                            </h4> -->
                                <div class="pic">
                                    <img class="eimg"
                                        src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Workshop/IOT.jpg" alt="">
                                </div>
                                <h2 class="ename card-front z-2">INTERNET OF THINGS (IoT) – Hands-on Workshop on IoT for Beginners</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="gevent-title">
                                            INTERNET OF THINGS (IoT) – Hands-on Workshop on IoT for Beginners
                                        </h1>
                                    </div>
                                    <div class="content">
                                        "Build smart. Think connected.
Learn to create and control real-time devices using IoT
hardware, sensors, and cloud Platforms"
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-2" class="btn">View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">GENERATIVE AI</h4> -->
                                <div class="pic">
                                    <img class="eimg"
                                        src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Workshop/PLC&SCADA.jpeg"
                                        alt="">
                                </div>
                                <h2 class="ename card-front z-2">Hands-On PLC and SCADA for Smart Control Systems</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            Hands-On PLC and SCADA for Smart Control Systems                                            </h5>
                                    </div>
                                    <div class="content">
                                        <p>"Dive into industrial automation with our workshop—explore technologies driving smart manufacturing and control."
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-3" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="row justify-content-center ">
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">DRONE TECHNOLOGY</h4> -->
                                <div class="pic">
                                    <img class="eimg" src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Workshop/Prompt_Engineering.jpeg" alt="">
                                </div>
                                <h2 class="ename card-front z-2"> “MASTERING GENAI WITH PROMPT ENGINEERING”
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            “MASTERING GENAI WITH PROMPT ENGINEERING”

                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>Think smarter, not harder.
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-4" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">AUGMENTED REALITY AND
                                VIRTUAL REALITY
                            </h4> -->
                                <div class="pic">
                                    <img class="eimg"
                                        src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Workshop/NanoVerse.jpeg"
                                        alt="">
                                </div>
                                <h2 class="ename card-front z-2">NanoVerse: Engineering The Future
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="gevent-title">
                                            NanoVerse: Engineering The Future
                                        </h1>
                                    </div>
                                    <div class="content">
                                        Exploring Nanoscale Materials and Devices Driving the Next Era of Engineering and Technology.

                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-5" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">GENERATIVE AI</h4> -->
                                <div class="pic">
                                    <img class="eimg" src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Workshop/MATLAB_Xplore.jpeg" alt="">
                                </div>
                                <h2 class="ename card-front z-2">MATLAB Xplore: Learn, Apply, Achieve</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            MATLAB Xplore: Learn, Apply, Achieve
                                        </h5>
                                    </div>
                                    <div class="content">
                                        <p>"Unlock the potential of MATLAB for modeling, simulation, and data
                                            analysis. Learn by doing and create intelligent solutions for real-world
                                            problems."  </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-6" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>


                    <div class="row justify-content-center ">
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">PREMIERE PRO MASTERY</h4> -->
                                <div class="pic">
                                    <img class="eimg"
                                        src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Workshop/Edit_Smarter_with_Adobe.jpeg" alt="">
                                </div>
                                <h2 class="ename card-front z-2">Edit Smarter with Adobe: Digital Media Basics
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            Edit Smarter with Adobe: Digital Media Basics</h1>
                                    </div>
                                    <div class="content">
                                        <p>From design to motion, master it all! Build visuals with Photoshop.</p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-7" class="btn"> View More</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">PREMIERE PRO MASTERY</h4> -->
                                <div class="pic">
                                    <img class="eimg"
                                        src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Workshop/Edit_Smarter_with_Adobe.jpeg" alt="">
                                </div>
                                <h2 class="ename card-front z-2">DATA MASTERY WITH EXCEL & POWER BI
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            DATA MASTERY WITH EXCEL & POWER BI</h1>
                                    </div>
                                    <div class="content">
                                        <p>Unlock data power with our Excel & Power BI workshop—transform data into smart insights.
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-9" class="btn"> View More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">PREMIERE PRO MASTERY</h4> -->
                                <div class="pic">
                                    <img class="eimg"
                                        src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Workshop/Edit_Smarter_with_Adobe.jpeg" alt="">
                                </div>
                                <h2 class="ename card-front z-2">CODE THE WEB: JAVASCRIPT AND REACT IN ACTION 
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            Code the web : JavaScript and React in action </h1>
                                    </div>
                                    <div class="content">
                                        <p>This workshop offers a hands-on journey through modern web development 
                                            JavaScript and React. Learn to build dynamic, scalable web apps and understand 
                                            industry workflows, tools, and career paths.
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-10" class="btn"> View More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
            </section>

            <!-- Paper Presentation -->

            <section id="paperpresentation" class="paperpresentation">
                <h1 id="section-title" class="text-white text-center mx-auto my-5">PAPER PRESENTATION</h1>
                <div id="card-container" class="container mt-5">
                    <div class="row justify-content-center ">
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div id="event1" class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">COGENTIX</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Paper Presentation/ORBITRONIX.jpeg" alt=""
                                        class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">ORBITRONIX </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            ORBITRONIX
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>Reimagining Space, Redefining Possibilities

                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-11" class="btn">View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">METAMATRIX</h4> -->

                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Paper Presentation/SUSTAINOVATE.jpeg" alt="" class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">SUSTAINOVATE</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            SUSTAINOVATE
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>Tech-Driven Paths to a Sustainable Future
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-12" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">TECHKRITI</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Paper Presentation/INTELLISENSEX.jpeg" alt="" class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">IntelliSenseX</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            IntelliSenseX
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>From data to decision in real time, pioneering continuous health monitoring for everyone.</p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-13" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="row justify-content-center ">
                        <div class="col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">ARIVARANGAM</h4> -->
                                <div class="pic">
                                    <img class="eimg" src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Paper Presentation/NEURONICHE.jpg" alt="">
                                </div>
                                <h2 class="ename card-front z-2">NEURONICHE</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            NEURONICHE
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>Redefining Chatbots with Creativity
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-14" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card- card-front text-white text-center my-auto">ZYNTHEORI</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Paper Presentation/RIPPLE_ROOM.jpg" alt="" class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">Ripple Room</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">Ripple Room                                            </h4>
                                    </div>
                                    <div class="content">
                                        <p>Illuminating the Future, One Bit at a Time
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-15" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Flagship -->
            <section id="flagship" class="flagship">
                <h1 id="section-title" class="text-white text-center mx-auto my-5">FLAGSHIP EVENTS</h1>
                <div id="card-container" class="container mt-5">
                    <div class="row justify-content-center ">
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">ODE TO CODE</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Flagship/Chroma_Rush.jpeg" alt="" class="eimg">
                                </div>
                                <h2 class="ename d-flex flex-wrap gap-2 card-front z-2">CHROMA RUSH
                                </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            CHROMA RUSH
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>
                                            "Pick your color. Build your bot.
Follow the line, dodge the traps, and race to glory!"
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-16" class="btn">View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">CAD-athon</h4> -->
                                <div class="pic">
                                    <img class="eimg" src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Flagship/Bot_Battle_Arena.jpeg" alt="">
                                </div>
                                <h2 class="ename card-front z-2">BOT BATTLE ARENA</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="gevent-title">
                                            BOT BATTLE ARENA
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>
                                            Unleash your engineering prowess as car-like bots race, maneuver,
                                            and conquer challenges, turning raw creativity into unstoppable motion!
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-17" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">QUADCOPTER RUSH</h4> -->
                                <div class="pic">
                                    <img src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Flagship/F_Zero_protocol.jpeg" alt="" class="eimg">
                                </div>
                                <h2 class="ename card-front z-2">F-ZERO PROTOCOL</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="gevent-title">
                                            F-ZERO PROTOCOL
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>
                                            “Full throttle. Zero margin. One winner.”
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-18" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="row justify-content-center ">


                        <div class="col-lg-4 col-md-6 col-sm-12 d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">TECHXPO</h4> -->
                                <div class="pic">
                                    <img class="eimg" src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Flagship/InnovXpo.jpeg" alt="">
                                </div>
                                <h2 class="ename card-front z-2"> InnovXpo</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                             InnovXpo
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>
                                            "Where creativity meets technology – step in, present, and inspire at Project Expo!"
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-19" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">TECHXPO</h4> -->
                                <div class="pic">
                                    <img class="eimg" src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Flagship/Tech_trials_race_to_realize.jpeg" alt="">
                                </div>
                                <h2 class="ename card-front z-2"> TECH TRIALS – “RACE TO REALIZE”</h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                             TECH TRIALS – “RACE TO REALIZE”
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>
                                            "Think fast, build smart, and launch big — the ultimate tech showdown awaits you."
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-20" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12  d-flex justify-content-center">
                            <div class="card my-5" style="border: 0;">
                                <!-- <h4 class="card-title card-front text-white text-center my-auto">TECHXPO</h4> -->
                                <div class="pic">
                                    <img class="eimg" src="assets/Icons_Srishti24_img/ICONS FOR WEBSITE SRiSHTi/Flagship/Tech_trials_race_to_realize.jpeg" alt="">
                                </div>
                                <h2 class="ename card-front z-2"> Coming Soon ... </h2>
                                <div class="square_1"></div>
                                <div class="square_2"></div>
                                <div class="text">
                                    <div class="title">
                                        <h1 class="event-title">
                                            Coming Soon ...
                                        </h1>
                                    </div>
                                    <div class="content">
                                        <p>
                                            ...
                                        </p>
                                    </div>
                                    <div class="interior">
                                        <button id="wdiv-20" class="btn"> View More</button>
                                    </div>
                                </div>

                            </div>
                        </div>
            </section>


            <!--Modal Workshop -->
            <section class="modal-workshop">
                <!-- modal  -->
                <div id="wid1" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_1" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center"> AI ON THE EDGE
                        </h1>
                        
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">This workshop offers a comprehensive dive into Edge Artificial Intelligence (AI), led by industry professionals and experts. It covers essential concepts and hands-on practices for understanding, deploying, and applying AI at the edge using devices like Raspberry Pi, Jetson Nano, and Coral TPU.
                                    </p>
                                    <p style="color: white;">This Workshop is conducted by:Mr.Udhaya kumar Thirupparangiri - Manager Engineering,Cisco </p>

                                    <h3 style="text-align:center; margin-top:20px;"><B>SESSION BREAKDOWN</B></h3>
                                    
                                    <h3 style="margin-top:15px;"><B>Morning Session – Foundations of AI & Edge AI</B></h3>
                                    <ul style="margin-top:10px; margin-left:20px;">
                                        <li>Overview of key terminologies: Big Data, Data Science, Data Analytics, Data Engineering, ML, and AI</li>
                                        <li>Introduction to Machine Learning and Artificial Intelligence</li>
                                        <li>Types of AI and their applications</li>
                                        <li>Edge AI Overview – What it is and why it matters</li>
                                        <li>Cloud AI vs. Edge AI – key differences</li>
                                        <li>Fundamentals of Edge Computing and deployment on edge devices</li>
                                    </ul>

                                    <h4 style="margin-top:15px;"><B>Afternoon Session – Practical Edge AI Development</B></h4>
                                    <ul style="margin-top:10px; margin-left:20px;">
                                        <li>Latency, bandwidth, and privacy considerations in Edge AI</li>
                                        <li>Overview of edge devices: Raspberry Pi, Jetson Nano, Coral TPU</li>
                                        <li>Sensors, microcontrollers, and embedded systems in Edge AI solutions</li>
                                        <li>Power vs. performance trade-offs in edge computing</li>
                                        <li>Lightweight AI frameworks: TensorFlow Lite, PyTorch Mobile, ONNX</li>
                                        <li>Edge operating systems and runtime environments</li>
                                        <li>Model optimization techniques – quantization, pruning</li>
                                        <li>Advantages, constraints, and industry adoption of Edge AI</li>
                                        <li>Hands-on Applications using Raspberry Pi and Edge AI</li>
                                        <li>Project work: Build and deploy an AI model on an edge device</li>
                                    </ul>

                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">Y201</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 or more members each member must have registered individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion. Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October 12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>WORKSHOP FEE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="pricetag">
                                        Rs.700
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>Date:</span> 11<sup>th</sup> OCT 2025</li>
                                        <li class="dt-item"><span>Time:</span> 9:00 AM to 5:00 PM</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>PRE-REQUISITE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ul style="margin-left:20px;">
                                        <li>Laptop with charger</li>
                                        <li>Paper and pens</li>
                                    </ul>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>LEARNING OUTCOMES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>By the end of the session, participants will have gained valuable knowledge and practical exposure to Edge AI development. They will be equipped with the skills to conceptualize, design, and deploy intelligent, real-time AI solutions on resource-constrained edge devices for real-world applications.</p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:7904724065">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+917904724065">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SINDHU PIRIYA S -
                                            <a href="tel:7904724065">7904724065</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9626389122">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919626389122">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            NARMADHA A C -
                                            <a href="tel:9626389122">9626389122</a>
                                        </li>
                                    </ul>

                                    </p>


                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_1"><b>Register</b></button></center>
                    </div>
                </div>

                <div id="wid2" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_2" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">INTERNET OF THINGS (IoT) – Hands-on Workshop on IoT for Beginners
                        </h1>
                        
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">The workshop session will be led by a highly skilled and knowledgeable speaker. This comprehensive IoT workshop covers fundamental concepts and practical implementation of Internet of Things solutions.
                                    </p>
                                    <p style="color: white;">This Workshop is conducted by: "Mr. Murali Kannan (AI CONSULTANT) ,
                                        CISPRO TRAINING INSTITUTE"</p>


                                    <h3 style="text-align:center; margin-top:20px;"><B>TOPICS COVERED</B></h3>
                                    <ol class="ruleslist" style="margin-top:10px;">
                                        <li class="rule-item">Introduction to the Internet of Things (IoT)</li>
                                        <li class="rule-item">IoT Architecture and Core Components</li>
                                        <li class="rule-item">Working with Sensors and Microcontrollers</li>
                                        <li class="rule-item">Programming and Interfacing using Arduino IDE</li>
                                        <li class="rule-item">Cloud Integration</li>
                                        <li class="rule-item">Building and Testing an IoT Prototype</li>
                                        <li class="rule-item">Hands-on IoT Projects and Presentations</li>
                                    </ol>

                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">Y201</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 or more members each member must have registered individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion. Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October 12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>WORKSHOP FEE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="pricetag">
                                        Rs.650
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>Date:</span> 12<sup>th</sup> OCT 2025</li>
                                        <li class="dt-item"><span>Time:</span> 9:00 AM</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>PRE-REQUISITE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ul style="margin-left:20px;">
                                        <li>Basic familiarity with simple electronics (breadboard, sensors)</li>
                                        <li>Participants are required to bring their own laptops with Arduino IDE pre-installed</li>
                                    </ul>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>LEARNING OUTCOMES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>By the end of the session, participants will be provided certificates and will acquire a comprehensive understanding of IoT concepts. They will be equipped with practical skills to connect sensors, program microcontrollers, and integrate devices with cloud platforms, enabling them to design, build, and demonstrate basic IoT solutions effectively.</p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:6369829650">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+916369829650">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            S. THARUN BHALAAJI -
                                            <a href="tel:6369829650">6369829650</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8610734045">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918610734045">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            V VIMAL -
                                            <a href="tel:8610734045">8610734045</a>
                                        </li>
                                    </ul>

                                    </p>


                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_2"><b>Register</b></button></center>
                    </div>
                </div>

                <div id="wid3" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_3" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">Hands-On PLC and SCADA for Smart Control Systems
                        </h1>
                        
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">This workshop offers a comprehensive dive into industrial automation, led by industry professionals and experts.
                                    </p>
                                    <p style="color: white;">This Workshop is conducted by: Mr. K. Dinesh Kumar , 
                                        Managing Director,
                                        M/S. RD AUTOMATION</p>


                                    <h3 style="text-align:center; margin-top:20px;"><B>TOPICS COVERED</B></h3>
                                    <ol class="ruleslist" style="margin-top:10px;">
                                        <li class="rule-item">Introduction to Industrial Automation – Role of PLCs and SCADA</li>
                                        <li class="rule-item">Architecture of PLCs – I/O modules, CPU, power supply</li>
                                        <li class="rule-item">Ladder Logic Basics – Logic gates, timers, counters</li>
                                        <li class="rule-item">Hands-on Programming – Using Delta PLC</li>
                                        <li class="rule-item">Lab Activities – Traffic light control, motor start/stop, elevator logic</li>
                                        <li class="rule-item">SCADA Overview – What it is, where it is used</li>
                                        <li class="rule-item">SCADA Components – RTUs, HMIs, communication protocols</li>
                                        <li class="rule-item">SCADA System – Using DIA VIEW SCADA SOFTWARE</li>
                                        <li class="rule-item">PLC-SCADA Communication – Linking and monitoring data</li>
                                        <li class="rule-item">Mini Project – Create a SCADA interface for PLC-controlled system</li>
                                    </ol>

                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">Y302</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 or more members each member must have registered individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion. Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October 12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>WORKSHOP FEE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="pricetag">
                                        Rs.800
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>Date:</span> 11<sup>th</sup> OCT 2025 (Day 1)</li>
                                        <li class="dt-item"><span>Time:</span> 9:00 AM to 4:30 PM</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>PRE-REQUISITE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>Participants are requested to bring laptops with PLC programming software and SCADA software installed.</p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:6381850438">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+916381850438">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            AKILESHWARAN P -
                                            <a href="tel:6381850438">6381850438</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9994856903">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919994856903">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            RECHIVARTHINI S.K -
                                            <a href="tel:9994856903">99948 56903</a>
                                        </li>
                                    </ul>

                                    </p>


                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_3"><b>Register</b></button></center>
                    </div>
                </div>
                <div id="wid4" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_4" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">MASTERING GENAI WITH PROMPT ENGINEERING
                        </h1>
                        
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">

                                    <h3 style="text-align:center; margin-top:20px;"><B>SESSION BREAKDOWN</B></h3>
                                    
                                    <h4 style="margin-top:15px;"><B>Introduction to Prompt Engineering</B></h4>
                                    <ul style="margin-top:10px; margin-left:20px;">
                                        <li>A beginner-friendly introduction to prompt engineering concepts</li>
                                        <li>A simple explanation of how large language models operate</li>
                                        <li>Everyday use applications</li>
                                        <li>A quick live demo comparing weak vs. effective prompts</li>
                                    </ul>
                                    <p style="color: white;">This Workshop is conducted by: "Mr.SABARINATHAN MUTHU- CEO of Gateway
                                        Software Solutions, coimbatore" </p>

                                    <h4 style="margin-top:15px;"><B>Session 1 – Foundations</B></h4>
                                    <ul style="margin-top:10px; margin-left:20px;">
                                        <li>Understanding prompt structure</li>
                                        <li>Types of prompts (zero-shot, few-shot, role-based)</li>
                                        <li>Setting tone & style</li>
                                        <li>Common mistakes</li>
                                        <li>Hands-on activity to improve a vague prompt</li>
                                    </ul>

                                    <h4 style="margin-top:15px;"><B>Session 2 – Prompt Patterns & Techniques</B></h4>
                                    <ul style="margin-top:10px; margin-left:20px;">
                                        <li>Exploring role-playing prompts</li>
                                        <li>Chain-of-thought prompting</li>
                                        <li>Instruction chaining</li>
                                        <li>Persona-based prompts</li>
                                        <li>Multimodal prompts</li>
                                        <li>Live demos in different scenarios</li>
                                    </ul>

                                    <h4 style="margin-top:15px;"><B>Session 3 – Real-World Applications Across Domains</B></h4>
                                    <ul style="margin-top:10px; margin-left:20px;">
                                        <li>Explore how prompt engineering transforms education, engineering, research, design, and business</li>
                                        <li>Group challenge to design prompts tailored to specific domains</li>
                                    </ul>

                                    <h4 style="margin-top:15px;"><B>Session 4 – Prompt Challenge</B></h4>
                                    <ul style="margin-top:10px; margin-left:20px;">
                                        <li>Compete in teams to create the most innovative prompt to solve a real-world problem</li>
                                        <li>Presentations followed by audience voting & panel feedback</li>
                                    </ul>

                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">Y302</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 or more members each member must have registered individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion. Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October 12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>WORKSHOP FEE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="pricetag">
                                        Rs.700
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>Date:</span> 12<sup>th</sup> OCT 2025 (Day 2)</li>
                                        <li class="dt-item"><span>Time:</span> 9:00 AM to 5:00 PM</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>PRE-REQUISITE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ul style="margin-left:20px;">
                                        <li>Laptop with charger</li>
                                        <li>Stable internet connection</li>
                                        <li>Extension cords and junction boxes</li>
                                        <li>Projector</li>
                                        <li>Microphone and speaker</li>
                                        <li>Laser pointer</li>
                                        <li>AI Tools: ChatGPT, GitHub Copilot</li>
                                        <li>Software Tools: Python IDLE, Google Colab</li>
                                    </ul>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8190945910">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918190945910">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            BADRINATH O -
                                            <a href="tel:8190945910">8190945910</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9443668105">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919443668105">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            VARSHA S.R -
                                            <a href="tel:9443668105">9443668105</a>
                                        </li>
                                    </ul>

                                    </p>


                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_4"><b>Register</b></button></center>
                    </div>
                </div>

                <div id="wid5" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_5" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">NanoVerse: Engineering The Future
                        </h1>
                        
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">The workshop session will be delivered by expert speakers with practical experience in nanotechnology and its multidisciplinary applications.
                                    </p>
                                    <p style="color: white;">This Workshop is conducted by: Mirdula K, Engineer @Bosch Global Software Solutions
                              </p>


                                    <h3 style="text-align:center; margin-top:20px;"><B>TOPICS COVERED</B></h3>
                                    <ol class="ruleslist" style="margin-top:10px;">
                                        <li class="rule-item">Introduction to Nanotechnology – fundamentals of nanoscale science and engineering</li>
                                        <li class="rule-item">Nanomaterials & Fabrication Techniques – carbon nanotubes, graphene, quantum dots, and thin-film deposition</li>
                                        <li class="rule-item">Nanoelectronics & Computing – nanoscale transistors, VLSI, quantum computing, and flexible devices</li>
                                        <li class="rule-item">NanoHUB Demonstration (Hands-On) – live simulation of nanoscale devices and materials using NanoHUB online tools</li>
                                        <li class="rule-item">Nanotechnology Across Engineering Fields – applications in mechanical, civil, chemical, biomedical, and computer science</li>
                                        <li class="rule-item">Emerging Trends & Industry Prospects – nanorobotics, energy storage, sustainable materials, and future research opportunities</li>
                                    </ol>

                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">Y401</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 or more members each member must have registered individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion. Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October 12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>WORKSHOP FEE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="pricetag">
                                        Rs.700
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>Date:</span> 11<sup>th</sup> OCT 2025 (Day 1)</li>
                                        <li class="dt-item"><span>Time:</span> 9:00 AM to 4:30 PM</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>PRE-REQUISITE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ul style="margin-left:20px;">
                                        <li>Basic knowledge of physics/electronics; no prior nanotech experience required</li>
                                        <li>Laptop with internet and a modern browser; register on NanoHUB</li>
                                        <li>Watch 1–2 NanoHUB simulation videos</li>
                                    </ul>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:6369767681">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+916369767681">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            VENKATAVAAN S -
                                            <a href="tel:6369767681">6369767681</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8778940416">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918778940416">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            RETHANYASREE K -
                                            <a href="tel:8778940416">8778940416</a>
                                        </li>
                                    </ul>

                                    </p>


                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_5"><b>Register</b></button></center>
                    </div>
                </div>

                <div id="wid6" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_6" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">MATLAB Xplore: Learn, Apply, Achieve
                        </h1>
                        
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">The "MATLAB" workshop is designed to provide students with a comprehensive introduction to MATLAB, a powerful computational tool widely used in engineering, science, and research. This hands-on program covers fundamentals of MATLAB programming, numerical computations, and data visualization, along with practical demonstrations of real-world applications.
                                    </p>
                                    <p style="color: white;">This Workshop is conducted by: "Mr. Siva Subramanian R
                                        Application Engineer at CoreEL Technologies"
                                    </p>

                                    <p class="desc">Participants will explore how MATLAB simplifies problem-solving, simulation, and analysis, and will engage in mini projects that connect theory with practice.</p>

                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">Y401</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 or more members each member must have registered individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion. Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October 12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>WORKSHOP FEE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="pricetag">
                                        Rs.600
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>Date:</span> 12<sup>th</sup> OCT 2025 (Day 2)</li>
                                        <li class="dt-item"><span>Time:</span> 9:00 AM to 4:30 PM</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>PRE-REQUISITE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ul style="margin-left:20px;">
                                        <li>MATLAB (latest student version) installed</li>
                                        <li>Simulink toolbox enabled</li>
                                        <li>Internet connection</li>
                                        <li>Laptop</li>
                                    </ul>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>LEARNING OUTCOMES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>By the end of the workshop, students will have gained:</p>
                                    <ul style="margin-left:20px; margin-top:10px;">
                                        <li>Strong foundational skills in MATLAB</li>
                                        <li>The ability to solve mathematical and technical problems</li>
                                        <li>Practical experience through hands-on exercises and case studies</li>
                                    </ul>
                                </div>
                            </article>

                        

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9025484441">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919025484441">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SUGANESHWARAN A -
                                            <a href="tel:9025484441">9025484441</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:6369743308">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+916369743308">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            ARUNKUMAR N -
                                            <a href="tel:6369743308">6369743308</a>
                                        </li>
                                    </ul>

                                    </p>


                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_6"><b>Register</b></button></center>
                    </div>
                </div>

                <div id="wid7" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_7" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">Edit Smarter with Adobe: Digital Media Basics
                        </h1>
                        
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">From design to motion, master it all! Build visuals with Photoshop.
                                    </p>
                                    <p style="color: white;">The workshop session will be conducted by Mr. Pragadeesh, from ThinkMusic - Chennai, 
                                        an experienced and skilled professional well-equipped to introduce students to the world of creative media tools.
                                    </p>

                                    <h3 style="text-align:center; margin-top:20px;"><B>TOPICS COVERED</B></h3>
                                    <ol class="ruleslist" style="margin-top:10px;">
                                        <li class="rule-item">Introduction to Adobe Photoshop – Basics of Image Editing & Design</li>
                                        <li class="rule-item">Getting Started with Adobe Premiere Pro – Video Editing Fundamentals</li>
                                        <li class="rule-item">Exploring Adobe After Effects – Motion Graphics & Visual Effects Basics</li>
                                    </ol>

                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">Y402</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 or more members each member must have registered individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion. Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October 12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>WORKSHOP FEE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="pricetag">
                                        Rs.600
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="datetime">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>Date:</span> 11<sup>th</sup> OCT 2025 (Day 1)</li>
                                        <li class="dt-item"><span>Time:</span> 9:00 AM to 4:30 PM</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>PRE-REQUISITE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>Participants are requested to bring their laptop with chargers.</p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9342628687">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919342628687">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            MURALI MOHAN K -
                                            <a href="tel:9342628687">9342628687</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:6379533345">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+916379533345">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SARANYA K -
                                            <a href="tel:6379533345">6379533345</a>
                                        </li>
                                    </ul>

                                    </p>


                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_7"><b>Register</b></button></center>
                    </div>
                </div>
                
                
                <div id="wid9" class="modal-window" style="text-align:justify"><div>

                    <div title="Close" class="modal-close">
                        <div id="wmodal_close_9" class="close-container">
                            <div class="leftright"></div>
                            <div class="rightleft"></div>
                            <label class="close">close</label>
                        </div>
                    </div>


                <h1 id="accordion-title" class="text-center">DATA MASTERY WITH EXCEL & POWER BI
                </h1>
                
                <section class="accordion">
                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p class="desc">Unlock data power with our Excel & Power BI workshop—transform data into smart insights using advanced analytics and visualization techniques.
                            </p>
                            <p style="color: white;">This Workshop is conducted by:
                            "Ms. Shalini Ravi (Technical trainer and E-learning Specialist at Indra Institute Of Education)" </p>                    
                            <h3 style="text-align:center; margin-top:20px;"><B>TOPICS COVERED</B></h3>
                            <ol class="ruleslist" style="margin-top:10px;">
                                <li class="rule-item">Basics of Data Analytics – Introduction to data analytics concepts, importance in various domains, and how Excel & Power BI fit into the workflow</li>
                                <li class="rule-item">Data Cleaning & Transformation in Excel – Learn to clean, format, and structure raw datasets using Excel tools such as Text-to-Columns, Remove Duplicates, Data Validation, and more</li>
                                <li class="rule-item">Introduction to Power BI – Exploring the Power BI interface, importing data, and understanding relationships between datasets</li>
                                <li class="rule-item">Publishing & Sharing Reports – Learn how to publish Power BI reports, collaborate, and share insights securely within teams or with the public</li>
                                <li class="rule-item">Case Study & Best Practices – Work through a real-world dataset and discuss best practices for data presentation and storytelling</li>
                            </ol>

                            <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                            <p class="desc" style="text-align:center;">Y202</p>
                        </div>
                    </article>
                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p class="grules">
                            <ol class="ruleslist">
                                <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 or more members each member must have registered individually.</li>
                                <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                <li class="rule-item">Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion. Indulging in any malpractices will lead to immediate disqualification.</li>
                                <li class="rule-item">All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                <li class="rule-item">Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October 12<sup>th</sup>) of SRiSHTi 2k25.</li>
                            </ol>
                            </p>
                        </div>
                    </article>
                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>WORKSHOP FEE</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p class="pricetag">
                                Rs.600
                            </p>
                        </div>
                    </article>

                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p class="datetime">
                            <ol class="datetimelist">
                                <li class="dt-item"><span>Date:</span> 12<sup>th</sup> OCT 2025 (Day 2)</li>
                                <li class="dt-item"><span>Time:</span> 9:00 AM to 5:00 PM</li>
                            </ol>
                            </p>
                        </div>
                    </article>

                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>PRE-REQUISITE</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p>Participants are requested to bring their laptop with chargers. Microsoft Excel (2016 or later) installed. Power BI Desktop installed.</p>
                        </div>
                    </article>

                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p class="contact-details">
                            <ul class="contactlist">
                                <li class="contact-item">
                                    <a class="phn" href="tel:9952736516">
                                        <ion-icon name="call-outline"></ion-icon>
                                    </a>

                                    <a class="wp" href="https://wa.me/+919952736516">
                                        <ion-icon name="logo-whatsapp"></ion-icon>
                                    </a>
                                    FELSHIYA K WINS -
                                    <a href="tel:9952736516">9952736516</a>
                                </li>
                                <li class="contact-item">
                                    <a class="phn" href="tel:9361507904">
                                        <ion-icon name="call-outline"></ion-icon>
                                    </a>

                                    <a class="wp" href="https://wa.me/+919361507904">
                                        <ion-icon name="logo-whatsapp"></ion-icon>
                                    </a>
                                    JOELIN MONICA I -
                                    <a href="tel:9361507904">9361507904</a>
                                </li>
                            </ul>

                            </p>


                 </div>
             </article>
       </section>
    <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_9"><b>Register</b></button></center>
    </div>
</div>
        
            <div id="wid10" class="modal-window" style="text-align:justify"><div>

                <div title="Close" class="modal-close">
                    <div id="wmodal_close_10" class="close-container">
                        <div class="leftright"></div>
                        <div class="rightleft"></div>
                        <label class="close">close</label>
                    </div>
                </div>
        
        
                <h1 id="accordion-title" class="text-center">CODE THE WEB: JAVASCRIPT AND REACT IN ACTION
                </h1>
                
                <section class="accordion">
                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p class="desc">This workshop offers a hands-on journey through modern web development JavaScript and React. Learn to build dynamic, scalable web apps and understand industry workflows, tools, and career paths.
                            </p>
                            <p style="color: white;">This Workshop is conducted by:
                            "Mr. Gokul Shanmugam (Frontend Developer at HCL)" </p>                    
                            <h3 style="text-align:center; margin-top:20px;"><B>TOPICS COVERED</B></h3>
                            <ol class="ruleslist" style="margin-top:10px;">
                                <li class="rule-item">Introduction to Web Development & JavaScript – Role of web technologies in everyday digital experiences (websites, web apps, dashboards, e-commerce). Understanding the modern web ecosystem: HTML, CSS, JavaScript, and browsers</li>
                                <li class="rule-item">Deep Dive into JavaScript – Variables, functions, objects, arrays, asynchronous programming (Promises, async/await), DOM Manipulation, Event Handling. Real-world examples of interactive web features</li>
                                <li class="rule-item">Introduction to React – Why React? Component-based architecture and Virtual DOM. Core concepts: Components, Props, State, Event Handling, Lifecycle Methods</li>
                                <li class="rule-item">Building React Applications – Setting up a React development environment (Node.js, npm, Create React App). Hands-on coding: Building reusable components, State Management, Handling forms and events, Simple API calls with fetch</li>
                                <li class="rule-item">React Development Workflow & Tools – Local development with live reloading. Debugging techniques</li>
                                <li class="rule-item">Hands-On Team Activity – Mini project: Build a small React web application (e.g., To-Do App, Weather App). Collaborative coding and problem solving</li>
                            </ol>
        
                            <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                            <p class="desc" style="text-align:center;">Y202</p>
                        </div>
                    </article>
                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p class="grules">
                            <ol class="ruleslist">
                                <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 or more members each member must have registered individually.</li>
                                <li class="rule-item">All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                <li class="rule-item">All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                <li class="rule-item">ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                <li class="rule-item">Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                <li class="rule-item">Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                <li class="rule-item">The judge's decision is final for all the events and will not be subjected to further discussion. Indulging in any malpractices will lead to immediate disqualification.</li>
                                <li class="rule-item">All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                <li class="rule-item">Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October 12<sup>th</sup>) of SRiSHTi 2k25.</li>
                            </ol>
                            </p>
                        </div>
                    </article>
                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>WORKSHOP FEE</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p class="pricetag">
                                Rs.600
                            </p>
                        </div>
                    </article>
        
                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p class="datetime">
                            <ol class="datetimelist">
                                <li class="dt-item"><span>Date:</span> 11<sup>th</sup> OCT 2025 (Day 1)</li>
                                <li class="dt-item"><span>Time:</span> 9:30 AM to 4:30 PM</li>
                            </ol>
                            </p>
                        </div>
                    </article>
        
                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>PRE-REQUISITE</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p>Basic knowledge of HTML & CSS. Familiarity with Programming Concepts. Node.js & npm Installed Laptop. Code Editor (VS Code Recommended). Note: No prior React experience required – we'll guide you from setup to building interactive components.</p>
                        </div>
                    </article>
        
                    <article>
                        <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                        <div data-accordion-element-content class="accordion-content">
                            <p class="contact-details">
                            <ul class="contactlist">
                                <li class="contact-item">
                                    <a class="phn" href="tel:8248229715">
                                        <ion-icon name="call-outline"></ion-icon>
                                    </a>
        
                                    <a class="wp" href="https://wa.me/+918248229715">
                                        <ion-icon name="logo-whatsapp"></ion-icon>
                                    </a>
                                    DHIVYADHARSHINI K -
                                    <a href="tel:8248229715">8248229715</a>
                                </li>
                                <li class="contact-item">
                                    <a class="phn" href="tel:9159958676">
                                        <ion-icon name="call-outline"></ion-icon>
                                    </a>
        
                                    <a class="wp" href="https://wa.me/+919159958676">
                                        <ion-icon name="logo-whatsapp"></ion-icon>
                                    </a>
                                    SANTHIYA S -
                                    <a href="tel:9159958676">9159958676</a>
                                </li>
                            </ul>
        
                            </p>
        
                        </div>
                    </article>
                </section>
        
            
                
                <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_10"><b>Register</b></button></center>           
            
    </div>
</div>
                
            </section>


            <!-- Modal Paper Presentation -->
            <section class="modal-paperpresentation">
                <!-- modal  -->
                <div id="wid11" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_11" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>

                        <h1 id="accordion-title" class="text-center">ORBITRONIX
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">"A Hardware paper presentation event is going to be a perfect
                                        platform for people who are interested in Presenting their skills in the
                                        revolutionizing space related domain. We anticipate your innovative ideas to
                                        contribute to these technologies. “Think beyond, build beyond, launch beyond”."
                                    </p>

                                    <!--
                                    <ol class="ruleslist">
                                        The following key highlights will be the focus:-
                                        <li class="rule-item">Applications of Robotics in Manufacturing.
                                        </li>
                                        <li class="rule-item">Collaborative Robots (Cobots) in the Workforce.
                                        </li>
                                        <li class="rule-item">AI and Machine Learning in Robotics. </li>
                                        <li class="rule-item">The Role of Robotics in Healthcare.
                                        </li>
                                        <li class="rule-item">Automation in Agriculture.
                                        </li>
                                        <li class="rule-item">Autonomous Robots in Warehouse Automation.
                                        </li>
                                        <li class="rule-item">Robotics in Space Exploration.
                                        </li>
                                        <li class="rule-item">Ethics and Challenges in Robotics and Automation.</li>
                                        <li class="rule-item">Swarm Robotics and Distributed Systems.
                                        </li> 
                                        <li class="rule-item">Industrial Automation and Industry 4.0.
                                        </li>
                                    </ol>
                                    -->
                            
                                <h3 style="text-align:center;">ROUND 1 - Abstract Review and Shortlist
</h3>
                          
                                    <p class="desc">
                                        "Participants must submit a technical abstract that clearly outlines the problem statement, proposed hardware solution, innovative approach, and its relevance to space or extreme environment applications. All submissions will be evaluated based on their relevance to the theme, originality, technical depth, clarity of presentation, and potential for real-world space applications. Abstracts should be prepared in the IEEE template, limited to 250–300 words, and sent to orbitronixsrishti2k25@gmail.com by 1st October 2025."


                                        <!--  
                                        Sample domains are
                                    <ul class="ruleslist">
                                        <li class="rule-item">Wireless Sensor Networks</li>
                                        <li class="rule-item">Automation</li>
                                        <li class="rule-item">Nanotechnology</li>
                                        <li class="rule-item">Smart Materials</li>
                                        <li class="rule-item">Image Processing</li>
                                        <li class="rule-item">Biomedical Instrumentation and Rehabilitation</li>
                                    </ul> -->
                                    </p>
                                    <h3 style="text-align:center;">ROUND 2 - Paper Presentation and Q&A</h3>
                                    
                                        <p class="desc">
                                            Shortlisted teams will present their full paper
                                            Each team: 8–10 minutes presentation ,3–5 minutes Q&A
Use of PPTs, simulations, hardware models and videos encouraged
                                            <!--  
                                        Sample domains are
                                    <ul class="ruleslist">
                                        <li class="rule-item">Wireless Sensor Networks</li>
                                        <li class="rule-item">Automation</li>
                                        <li class="rule-item">Nanotechnology</li>
                                        <li class="rule-item">Smart Materials</li>
                                        <li class="rule-item">Image Processing</li>
                                        <li class="rule-item">Biomedical Instrumentation and Rehabilitation</li>
                                    </ul> -->
                                        </p>
                                    </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 members each member must have registered individually.</li>
                                        <li class="rule-item"> All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">  All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item"> ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of
                                            SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">  Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">   The judge's decision is final for all the events and will not be subjected to further discussion.Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item"> All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">   Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October
                                            12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                         <li class="rule-item">Each team can have a maximum of 2 to 4 members.</li>
                                            <li class="rule-item">All the participants must bring their valid College ID. Spot entries will not be allowed.</li>
                                            <li class="rule-item">The venue of the event will be informed in the official WhatsApp group.</li>
                                            <li class="rule-item">Participants must strictly adhere to the event timings.</li>
                                            <li class="rule-item">Each team will be given 10 minutes to present their ideas, followed by a 5-minute question-and-answer session.</li>
                                            <li class="rule-item">Submission of projects (implementation of ideas) will be considered as an added credit. A prototype is not mandatory, but if available, teams are welcome to demonstrate it.</li>
                                            <li class="rule-item">The paper should strictly follow the IEEE format.</li>
                                            <li class="rule-item">The judges’ decision will be final, and no correspondence will be entertained.</li>
                                            <li class="rule-item">In case of any queries, participants may contact the event conveners.</li>
                                        <!-- <li class="rule-item"> A google form will be shared to the participants through
                                            the
                                            Whatsapp
                                            group. Participants are supposed to fill in the details asked and upload
                                            the
                                            paper and the slides by 12.10.2023 (Thursday Evening).</li>
                                        <li class="rule-item">The paper should be strictly in IEEE format.</li>
                                        <li class="rule-item">The IEEE format has been added for your  <a class="ref"
                                                href="specification/IEEE Paper Format.doc" download>reference</a></li>
                                        <li class="rule-item">The judges’ decision is final and no correspondence will
                                            be entertained.</li>
                                        <li class="rule-item">Incase of any queries, do contact the event convenors.
                                        </li> -->
                                    </ol>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>2 - 4 Members
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 12<sup>th</sup> OCT 2025</li>
                                        <li class="dt-item"><span>TIME:</span> 10:00 AM</li><li>Day 2</li> 
										
                                    </ul>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8190818825 ">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>
                                            <a class="wp" href="https://wa.me/+918190818825 ">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Dharani V (23E612) - 
                                            <a href="tel:8190818825 ">8190818825 </a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 9677831904">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>
                                            <a class="wp" href="https://wa.me/+919677831904">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Sakthisree J (22I350)  -
                                            <a href="tel: 9677831904">9677831904</a>
                                        </li>
                                    </ul>   
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_11"><b>Register</b></button></center>
                    </div>
                </div>

                <div id="wid12" class="modal-window" style="text-align:justify">
                    <div>
                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_12" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>
                        <h1 id="accordion-title" class="text-center">SUSTAINOVATE</h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p> The Software Paper Presentation in the Sustainable Goals domain invites participants to share innovative ideas and solutions that address global challenges through technology. From AI-powered environmental tools to data-driven approaches for responsible living, this platform encourages impactful projects that contribute to a more sustainable and equitable future.
                                    </p>
                                    <ol class="ruleslist">
                                     <h2>Problem Statement</h2>
                                        <ol class="ruleslist">
                                            <li class="rule-item">
                                            <strong>Women Safety Prevention Analytics.</strong>
                                            A mobile app that uses real-time analytics to detect and prevent threats to women's. Features include SOS, live location tracking, sending the user’s recent location to trusted contacts, and showing nearby police stations and safe points.
                                            </li>
                                            <li class="rule-item">
                                            <strong>Personalized AI Agent for Sustainable Living.</strong>
                                            A personal AI agent that monitors lifestyle and consumption to reduce carbon footprint and provides tailored recommendations. Users can upload photos of their daily steps or actions (e.g., meals, transport, waste practices) to get visual, actionable guidance for lowering emissions.
                                            </li>
                                            <li class="rule-item">
                                            <strong>Context-Aware Conversational Image Recognition Chatbot.</strong>
                                            A conversational chatbot that clones and extends an existing LLM, adding improved image-analysis capabilities so it can understand and respond to all types of files uploaded (including images) in context—useful for education, accessibility, and richer customer interactions.
                                            </li>
                                        </ol>
                                    </ol>
                               
                                <h3 style="text-align:center;">ROUND 1 - Abstract Review and Shortlist</h3>
                            
                                    <p class='desc'>
                                        Participants are required to submit their original papers. Papers should be submitted via email to sustainovatesrishti2k25@gmail.com not later than 1st October 2025. A panel of experts will review all submitted papers, and the top 10 papers will be selected based on originality, relevance to the theme, clarity of presentation, and academic merit. Authors of the selected papers will be notified via email and invited to present their work in the next round of the event. 

                                        <!-- <ul class="ruleslist">
                                        <li class="rule-item">IoT and its applications</li>
                                        <li class="rule-item">Embedded Systems</li>
                                        <li class="rule-item">VLSI</li>
                                        <li class="rule-item">Robotics</li>
                                        <li class="rule-item">Human-Computer Interaction</li>

                                    </ul> -->
                                    </p>
                                <h3 style="text-align:center;">ROUND 2 - Paper Presentation and Q&A</h3>
                                
                                    <p class='desc'>
                                        "Each qualified participant will have a total presentation time of 15 minutes, which includes time
                                            for presenting their paper and addressing any questions from the judges. Following all
                                            presentations, the judging panel will deliberate and select the top-performing presenter as the
                                            winner of the Paper Presentation Event. The winner will be announced at the conclusion of the
                                            event."
                                        <!-- <ul class="ruleslist">
                                        <li class="rule-item">IoT and its applications</li>
                                        <li class="rule-item">Embedded Systems</li>
                                        <li class="rule-item">VLSI</li>
                                        <li class="rule-item">Robotics</li>
                                        <li class="rule-item">Human-Computer Interaction</li>
                                    </ul> -->
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 members each member must have registered individually.</li>
                                        <li class="rule-item"> All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">  All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item"> ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of
                                            SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">  Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">   The judge's decision is final for all the events and will not be subjected to further discussion.Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item"> All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">   Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October
                                            12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                         <li class="rule-item">Each team can have a maximum of 2 to 3 members.</li>
                                        <li class="rule-item">All the participants must bring their valid College ID. Spot entries will not be allowed.</li>
                                        <li class="rule-item">The venue of the event will be informed in the official WhatsApp group. Participants must strictly adhere to the timings.</li>
                                        <li class="rule-item">Each team will be given 10 minutes to present their ideas, followed by a 5-minute question-and-answer session.</li>
                                        <li class="rule-item">Submission of projects (implementation of ideas) will be considered as an added credit. A prototype is not mandatory, but if available, teams are welcome to demonstrate it.</li>
                                        <li class="rule-item">The paper should strictly follow the IEEE format.</li>
                                        <li class="rule-item">The judges’ decision will be final, and no correspondence will be entertained.</li>
                                        <li class="rule-item">In case of any queries, participants may contact the event conveners.</li>
                                        <!-- <li class="rule-item">Abstracts can be sent to the email id <a
                                                href="mailto:metamatrixsrishti2k24@gmail.com">metamatrixsrishti2k24@gmail.com</a>
                                            on or before 06.10.2023 (Friday).</li> -->
                                        <!-- <li class="rule-item">Submission of projects (implementation of ideas) will be an added credit (Prototype of the project is not mandatory, if you have, you are welcome to demonstrate the same)</li>
                                        <li class="rule-item">The participants will be given 8 minutes to present their
                                            ideas
                                            followed by
                                            a 5 minutes of question and answer session.</li>
                                        <li class="rule-item"> Showing prototypes of projects on the day of paper
                                            presentation is
                                            welcomed
                                            but not mandatory.</li>
                                        <li class="rule-item"> A google form will be shared to the participants through
                                            the
                                            Whatsapp
                                            group. Participants are supposed to fill in the details asked and upload
                                            the
                                            paper and the slides by 12.10.2023 (Thursday Evening).</li> 
                                        <li class="rule-item">The paper should be strictly in IEEE format.</li>
                                        <li class="rule-item">The IEEE format has been added for your <a class="ref"
                                                href="specification/IEEE Paper Format.doc" download>reference</a></li>
                                        <li class="rule-item">The judges’ decision is final and no correspondence will
                                            be
                                            entertained.</li>
                                        <li class="rule-item">Incase of any queries, do contact the event convenors.
                                        </li>-->
                                    </ol>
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
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 11<sup>th</sup> OCT 2025</li>
                                        <li class="dt-item"><span>TIME:</span> 10:00 AM</li><li>Day 1</li>
                                    </ul>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">

                                        <li class="contact-item">
                                            <a class="phn" href="tel:78712 43787 ">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>
                                            <a class="wp" href="https://wa.me/+9178712 43787">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                           Anbuchandiran K (23Z209) - 
                                            <a href="tel:78712 43787 ">78712 43787 </a>
                                        </li>

                                    
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 8056670625">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>
                                            <a class="wp" href="https://wa.me/+918056670625">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Gokula krishnan (23Z225) -
                                            <a href="tel: 8056670625"> 8056670625</a>
                                        </li>
                                        
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_12"><b>Register</b></button></center>
                    </div>
                </div>

                <div id="wid13" class="modal-window" style="text-align:justify">
                    <div>
                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_13" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>
                        <h1 id="accordion-title" class="text-center">IntelliSenseX
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">This topic focuses on wearable systems capable of continuously measuring physiological parameters and processing the data locally within the device. Submissions should explore design concepts, hardware architectures, sensing technologies, and embedded data-processing approaches that enable real-time health monitoring without constant cloud dependence.

                                    </p>
                                    
                                    <section >
                                    <h2>Problem Statements</h2>
                                    <ol class="">
                                        <li >
                                        <strong>Development and integration of multiple biosensors for continuous physiological tracking.</strong>
                                        </li>
                                        <li >
                                        <strong>Low-power embedded or on-device processing for real-time data analysis.</strong>
                                        </li>
                                        <li >
                                        <strong>Efficient data transmission and storage strategies for wearable devices.</strong>
                                        </li>
                                        <li >
                                        <strong>System architectures that ensure uninterrupted operation and reliability.</strong>
                                        </li>
                                        <li >
                                        <strong>Methods for delivering real-time alerts and health insights to the user.</strong>
                                        </li>
                                        <li >
                                        <strong>Innovations in ergonomics, comfort, and long-term usability of wearables.</strong>
                                        </li>
                                        <li >
                                        <strong>Privacy and security considerations in on-device health data processing.</strong>
                                        </li>
                                    </ol>
                                    </section>

                                
                                <h3 style="text-align:center;">ROUND 1 - ABSTRACT REVIEW & TECHNICAL SHORTLIST</h3>
                               
                                    <p class="desc">In the first round, participants are required to submit a technical abstract on a topic related to diagnostic hardware systems, with a focus on microfluidic-electronic hybrid platforms. The abstract must clearly outline the problem statement, technical approach, innovation, and its relevance to point-of-care testing. All entries will be evaluated by the review committee based on originality, clarity, feasibility, and alignment with the event theme, and plagiarism is strictly prohibited. Top papers will be shortlisted for the final presentation round. Abstracts should be sent to intellisensexsrishti2k25@gmail.com.

                                        <!-- TECHKRITI is a software based paper presentation.  
                                        Sample domains are
                                     <ul class="ruleslist">
                                        <li class="rule-item">Artificial Intelligence (AI)</li>
                                        <li class="rule-item">Machine Learning (ML)</li>
                                        <li class="rule-item">Edge Computing</li>
                                        <li class="rule-item">Neural Computing</li>
                                        <li class="rule-item">Blockchain</li>
                                        <li class="rule-item">Deep Learning</li>
                                        <li class="rule-item">Cloud Computing</li>
                                        <li class="rule-item">Computer Vision</li>
                                    </ul> -->
                                    </p>
                             
                                <h3 style="text-align:center;">ROUND 2 - PAPER PRESENTATION Q&A</h3>
                               
                                    <p class="desc">"Shortlisted teams will present their full papers in front of the judges and audience.
                                        Each team gets (8-10) minutes for presentation and (3-5) minutes for Q&A.  Visual aids like PPT, models, or simulations are allowed and encouraged.
                                        Experienced subject experts will evaluate based on presentation clarity, technical accuracy, problem-solving approach, and real-world applicability."

                                        <!-- TECHKRITI is a software based paper presentation.  
                                        Sample domains are
                                    <ul class="ruleslist">
                                        <li class="rule-item">Artificial Intelligence (AI)</li>
                                        <li class="rule-item">Machine Learning (ML)</li>
                                        <li class="rule-item">Edge Computing</li>
                                        <li class="rule-item">Neural Computing</li>
                                        <li class="rule-item">Blockchain</li>
                                        <li class="rule-item">Deep Learning</li>
                                        <li class="rule-item">Cloud Computing</li>
                                        <li class="rule-item">Computer Vision</li>
                                    </ul> -->
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 members each member must have registered individually.</li>
                                        <li class="rule-item"> All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">  All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item"> ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of
                                            SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">  Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">   The judge's decision is final for all the events and will not be subjected to further discussion.Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item"> All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">   Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October
                                            12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Be present at the venue at least 15 minutes before your scheduled slot.</li>
                                        <li class="rule-item">Avoid plagiarism; all work must be original or properly credited.</li>
                                        <li class="rule-item">Listen carefully to questions from the judges.</li>
                                        <li class="rule-item">Answer concisely and politely.</li>
                                    </ol>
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
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 11<sup>th</sup> OCT 2025</li>
                                        <li class="dt-item"><span>TIME:</span> 10:00 AM</li><li>Day 1</li>
                                    </ul>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9360584939 ">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919360584939 ">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>ABINANDHAN B (23E603) -
                                            <a href="tel:9360584939 ">9360584939</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 6379544766">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+916379544766">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SHREENITHI R D (23D235) -
                                            <a href="tel:6379544766">6379544766</a>
                                        </li>
                                    </ul>

                                    </p>


                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_13"><b>Register</b></button></center>
                    </div>
                </div>

                <div id="wid14" class="modal-window" style="text-align:justify">
                    <div>
                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_14" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>
                        <h1 id="accordion-title" class="text-center">NEURONICHE</h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">NeuroNiche explores advances in conversational AI, focusing on RAG, contextual grounding, and fine-tuning to build intelligent, domain-specific digital assistants.
                                    </p>

                                    <section >
                                    <h2>AI Chatbot — Innovative Problem Statements</h2>
                                    <ol class="ruleslist">
                                        <li class="rule-item">
                                        <strong>PosePerfect – AI-Powered Pose Analysis Chatbot.</strong>
                                        A domain-specific assistant integrated with 3D pose estimation that analyzes activity images/videos, offering real-time feedback for sports, fitness, or dance. RAG retrieves movement guidelines from trusted datasets to provide personalized recommendations.
                                        </li>
                                        <li class="rule-item">
                                        <strong>LawBot – Your Legal Companion.</strong>
                                        A RAG-based chatbot trained on country-specific legal documents, helping users understand rights, laws, and case summaries.
                                        </li>
                                        <li class="rule-item">
                                        <strong>EduMate – Adaptive Learning Chatbot.</strong>
                                        An AI tutor that adapts to individual learning styles, retrieves syllabus-specific resources, and tracks progress.
                                        </li>
                                        <li class="rule-item">
                                        <strong>MindCare – AI Mental Health Companion.</strong>
                                        An empathetic chatbot fine-tuned with psychological support data for guided journaling, mood tracking, and early alerts.
                                        </li>
                                        <li class="rule-item">
                                        <strong>FakeBuster – AI Misinformation Detection Bot.</strong>
                                        A conversational tool that verifies online news or content in real time by cross-checking reliable sources.
                                        </li>
                                    </ol>
                                    </section>

                               
                                <h3 style="text-align:center;">ROUND 1 - Abstract Review and Shortlist</h3>
                              
                                    <p class="desc">"Participants must submit an abstract (250–300 words) in IEEE format (PDF) highlighting their chosen topic, chatbot framework, or innovation, and its relevance to domain-specific intelligent systems to  euronichesrishti2k25@gmail.com. Submissions will be reviewed by a panel of experts based on originality, relevance, clarity, technical depth, and feasibility. Top 10 abstracts will be shortlisted for the next round, and selected participants will be notified via email.
Deadline to receive abstracts for round 1 is 1st October 2025."
                                    </p>
                              
                                <h3 style="text-align:center;">ROUND 2 - Paper Presentation and Q&A</h3>
                               
                                    <p class="desc">Each shortlisted participant/team will have 8 minutes to present their paper followed by 3 minutes of Q&A from the judging panel. Visual aids such as PPTs, chatbot demos, architecture diagrams, or short videos are allowed. Judges will evaluate based on problem clarity, innovation, practicality, technical depth, and engagement. Winners will be announced at the end of the session.

                                    </p>
                                </div>

                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 members each member must have registered individually.</li>
                                        <li class="rule-item"> All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">  All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item"> ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of
                                            SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">  Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">   The judge's decision is final for all the events and will not be subjected to further discussion.Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item"> All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">   Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October
                                            12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                          <li class="rule-item">Each team can have a maximum of 2 to 3 members.</li>
                                            <li class="rule-item">All the participants must bring their valid College ID. Spot entries will not be allowed.</li>
                                            <li class="rule-item">The venue of the event will be informed in the official WhatsApp group. Participants must strictly adhere to the timings.</li>
                                            <li class="rule-item">Submission of projects (implementation of ideas) will be considered as an added credit. A prototype is not mandatory, but if available, teams are welcome to demonstrate it.</li>
                                            <li class="rule-item">The paper should strictly follow the IEEE format.</li>
                                            <li class="rule-item">The judges’ decision will be final, and no correspondence will be entertained. In case of any queries, participants may contact the event convenors.</li>
                                    </ol>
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
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 12<sup>th</sup> OCT 2025</li>
                                        <li class="dt-item"><span>TIME:</span> 10:00 AM</li><li>Day 2</li>
                                    </ul>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9606678651 ">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919606678651 ">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SHALINI V (23I368) -
                                            <a href="tel:9606678651">9606678651</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:918807060620">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918807060620">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            GK SAGAR (23E613) -
                                            <a href="tel:8807060620">8807060620</a>
                                        </li>
                                    </ul>

                                    </p>


                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_14"><b>Register</b></button>
                        </center>
                    </div>
                </div>
                <div id="wid15" class="modal-window" style="text-align:justify">
                    <div>
                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_15" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>
                        <h1 id="accordion-title" class="text-center">Ripple Room</h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">Explore Li-Fi as a sustainable wireless solution—leveraging visible light for ultra-fast, secure, and eco-friendly connectivity that aligns with degrowth and inclusive digital design.
                                    </p>
                                    <section >
                                    <h2>Li-Fi — Focus Areas</h2>
                                    <ol class="ruleslist">
                                        <li class="rule-item">Li-Fi in Smart Homes & IoT Integration.</li>
                                        <li class="rule-item">Li-Fi in Healthcare Environment.</li>
                                        <li class="rule-item">Li-Fi in Submarine and Diving Communication.</li>
                                        <li class="rule-item">Li-Fi in Aviation and Defense.</li>
                                        <li class="rule-item">Challenges in Mass Adoption and Possible Engineering Solutions.</li>
                                    </ol>
                                    </section>
                               
                                <h3 style="text-align:center">ROUND 1 - ABSTRACT SUBMISSION & SHORTLISTING</h3>
                               
                                    <p class="desc">
                                        Participants must submit a 250–300 word abstract highlighting their chosen topic, the core technical innovation, relevance to the theme, and real-world applicability. Evaluation will be on the basis of relevance to event theme, technical originality and depth, environmental or societal impact, and clarity and coherence of abstract. The abstract must be submitted in IEEE format, and mailed to rippleroomsrishti2k25@gmail.com. Deadline for submission is 1st October 2025. 
                                    </p>
                             
                                <h3 style="text-align:center;">ROUND 2 - PAPER PRESENTATION & Q&A</h3>
                              
                                    <p class="desc">Shortlisted teams will present their papers before a technical panel. Each presentation will last 10 minutes, followed by a 5-minute Q&A session. The mode of delivery is oral, with the option to use PPTs, demos, or charts. Participants are required to bring both a soft copy of their presentation on a pen drive and a hard copy of their paper. The judges’ decisions will be final and binding.
                                      
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before reporting to the event. If a team has 2 members each member must have registered individually.</li>
                                        <li class="rule-item"> All participants are required to follow appropriate dress code (Boys- Shirt/Pant,Girls-Kurthi/Chudidhar). T-Shirts not allowed for Girls.</li>
                                        <li class="rule-item">  All registered participants must collect their respective SRiSHTi ID Cards and campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item"> ID card verification will be carried out before the event starts and the participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item"> Late entries for events and workshops will not be permitted, the participants are also advised to report to the campus 30 mins prior to have a hassle-free experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the Symposium will be conveyed at the Inauguration Event (October 11<sup>th</sup>) of
                                            SRiSHTi 2k25, so participants must attend the same without fail.</li>
                                        <li class="rule-item">  Any discrepancy during the event should be immediately reported to the event convenor and necessary actions would be taken. Any late response will not be taken into consideration.</li>
                                        <li class="rule-item">   The judge's decision is final for all the events and will not be subjected to further discussion.Indulging in any malpractices will lead to immediate disqualification.</li>
                                        <li class="rule-item"> All the participants should pay the general registration fee to attend the events. Apart from this, events such as Paper Presentation, Workshop will have additional fee. Workshop participant no need to pay general fees.</li>
                                        <li class="rule-item">   Any forms of inappropriate behaviour will be highly condemned and necessary actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by 3:00 pm on October 12<sup>th</sup> and the prize winners will be announced immediately at the valedictory event (October
                                            12<sup>th</sup>) of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <ul class="rules-list">
                                        <li class="rule-item">Each team can have 1 or 2 members.</li>
                                        <li class="rule-item">All the participants must bring their valid College ID. Spot entries will not be allowed.</li>
                                        <li class="rule-item">The venue of the event will be informed in the official WhatsApp group. Participants must strictly adhere to the timings.</li>
                                        <li class="rule-item">The paper should strictly follow the IEEE format.</li>
                                        <li class="rule-item">The judges’ decision will be final, and no correspondence will be entertained.</li>
                                        <li class="rule-item">In case of any queries, participants may contact the event convenors.</li>
                                    </ol>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM
                                    SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p>1- 2 Members
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ul class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 11<sup>th</sup>October 2025</li>
                                        <li class="dt-item"><span>TIME:</span> 10:00 AM</li><li>Day 1</li>
                                    </ul>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9360590770 ">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>
                                            <a class="wp" href="https://wa.me/+919360590770 ">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Sanjay (24E909) -
                                            <a href="tel:9360590770 ">9360590770 </a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9042084333">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919042084333">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            Charumathi R (23E608) -
                                            <a href="tel:9042084333">9042084333</a>
                                        </li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_15"><b>Register</b></button>
                        </center>
                    </div>
                </div>
            </section>

            <!-- modal Flagship -->
            <section class="modal-flagship">
                <!-- modal  -->
                <div id="wid16" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_16" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">CHROMA RUSH
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">Get ready to unleash your inner innovator in CHROMA RUSH, 
                                        where precision meets performance! Teams will design and deploy autonomous 
                                        bots that track a color of their choice and navigate complex paths with sharp turns, 
                                        dead ends, and surprise obstacles. Only the fastest and smartest bots will 
                                        conquer the course — follow the line, outsmart the twists, and beat the clock!
                                    </p>
                                    <h3 style="text-align:center;">ROUND 1 - <B>Tricky Trail – Obstacle Navigation
                                        </B></h3>
                                    <p class="desc">
                                        Prove your bot's intelligence by accurately detecting the chosen colour (through lot) and showcasing clean design and logic. Your bot must then tackle a tricky track filled with turns, dead ends,
                                         and surprise obstacles — no lane changes, just pure focus, maneuvering, and speed.
                                    </p>

                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">Makerspace</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before
                                            reporting to the
                                            event.If a team has 2 or more members each member must have registered
                                            individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress
                                            code
                                            (Boys-Shirt/Pant,Girls-Kurthi/Chudidhar). T- Shirts not allowed for girls.
                                        </li>
                                        <li class="rule-item">All registered participants must collect their respective
                                            SRiSHTi ID Cards and
                                            campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event
                                            starts and the
                                            participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be
                                            permitted,
                                            the participants
                                            are also advised to report to the campus 30 mins prior to have a hassle-free
                                            experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the
                                            Symposium
                                            will be conveyed at
                                            the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25,
                                            so
                                            participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately
                                            reported to the event
                                            convenor and necessary actions would be taken. Any late response will not be
                                            taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will
                                            not
                                            be subjected to
                                            further discussion. Indulging in any malpractices will lead to immediate
                                            disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration
                                            fee
                                            to attend the
                                            events. Apart from this, events such as Paper Presentation, Flagship Events,
                                            will have additional fee. Workshop participant no need to pay general fees.
                                        </li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly
                                            condemned
                                            and necessary
                                            actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by on October 12<sup>th</sup> and
                                            the
                                            prize winners will
                                            be announced immediately at the valedictory event (October 12<sup>th</sup>)
                                            of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Autonomous Line Follower bot only.</li>
                                        <li class="rule-item">Line color chosen by lot (Red/Green/Blue/Yellow).</li>
                                        <li class="rule-item">The bot must detect line patches & display status on Serial Monitor.</li>
                                        <li class="rule-item">Teams must present sensor arrangement, design neatness, and algorithm logic.</li>
                                        <li class="rule-item">Human intervention allowed (10 sec penalty each time).</li>
                                        <li class="rule-item">Run time max: 3 min (180 sec).</li>
                                        <li class="rule-item">Code must be original (plagiarism = disqualification).</li>
                                        
                                        <li class="rule-item"><strong>Bot Specifications:</strong>
                                            <ul style="margin-top:10px;">
                                                <li>Max 20cm × 20cm</li>
                                                <li>Max 5 sensors (IR/Color)</li>
                                                <li>Onboard power only</li>
                                            </ul>
                                        </li>
                                        
                                        <li class="rule-item"><strong>Track Specifications:</strong>
                                            <ul style="margin-top:10px;">
                                                <li>5m length × 3m breadth</li>
                                                <li>Line width = 25mm</li>
                                            </ul>
                                        </li>
                                        
                                        <li class="rule-item"><strong>Scoring:</strong>
                                            <ul style="margin-top:10px;">
                                                <li>Time taken = 60%</li>
                                                <li>Smooth continuous tracking = 20%</li>
                                                <li>Obstacle avoidance & stability = 20%</li>
                                            </ul>
                                        </li>
                                        
                                        <li class="rule-item"><strong>Penalties:</strong>
                                            <ul style="margin-top:10px;">
                                                <li>Leaving line = +5 sec</li>
                                                <li>Hitting obstacles = +10 sec</li>
                                            </ul>
                                        </li>
                                        
                                        <li class="rule-item"><strong>Winning:</strong> Least time (after penalties) wins; ties → rematch.</li>
                                        
                                        <li class="rule-item">The Specification sheet has been added below for your reference.

<a class="spec-sheet" href="specification/CHROMA RUSH flagship 5 specifications.pdf"
    download>
    <ion-icon name="download-outline" class="px-2"></ion-icon>Specification
    Sheet
</a></li>
                                    </ol>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="teammembers">1 - 3 Members</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 12<sup>th</sup> OCT 2025 (Day 2)</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                    </ol>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9524584711">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919524584711">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            RAVI KUMAR S (23E634)-
                                            <a href="tel:9524584711">95245 84711</a> | 
                                            <a href="mailto:23e634@psgtech.ac.in">23e634@psgtech.ac.in</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:6374450796">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+916374450796">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            JANANI K (23E123) -
                                            <a href="tel:6374450796">63744 50796</a> | 
                                            <a href="mailto:23e123@psgtech.ac.in">23e123@psgtech.ac.in</a>
                                        </li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_16"><b>Register</b></button></center>

                    </div>
                </div>

                <div id="wid17" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_17" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">BOT BATTLE ARENA
                        </h1> 
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">Get ready for an adrenaline-pumping robotics challenge! In this exciting competition, teams will design and operate car-like bots to tackle precision and control-based tasks. With two thrilling rounds on a smooth, marked arena, every move counts as you race against time, showcase strategy, and test your engineering skills.
                                    </p>
                                    
                                    <h3 style="text-align:center;">ROUND 1 - <B>Speed Showdown
                                        </B></h3>
                                    <p class="desc">
                                        Participants must create a bot that moves objects while strictly following a black line to its destination. The arena will have up to five objects of varying properties placed along the path. Bots must not deviate from the black line. Ramp dimensions and object specifications will be provided in the event sheet. Timing is precise – bots start only from the designated point. The fastest, most accurate team wins.
                                    </p>

                                    <h3 style="text-align:center; margin-top:20px;">ROUND 2 - <B>Battle for the Top</B></h3>
                                    <p style="text-align:center; font-style:italic; font-weight:bold; margin-bottom:10px;">"Rising Challenges, Sharper Skills!"</p>
                                    <p class="desc">
                                        The arena complexity increases – tougher layouts, trickier zones, and higher object variations. Teams now face off directly against each other, racing head-to-head. Precision and strategy decide who secures the top spot. Only the best-performing teams from Round 1 qualify for this thrilling final battle.
                                    </p>

                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">Makerspace</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before
                                            reporting to the
                                            event.If a team has 2 or more members each member must have registered
                                            individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress
                                            code
                                            (Boys-Shirt/Pant,Girls-Kurthi/Chudidhar). T- Shirts not allowed for girls.
                                        </li>
                                        <li class="rule-item">All registered participants must collect their respective
                                            SRiSHTi ID Cards and
                                            campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event
                                            starts and the
                                            participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be
                                            permitted,
                                            the participants
                                            are also advised to report to the campus 30 mins prior to have a hassle-free
                                            experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the
                                            Symposium
                                            will be conveyed at
                                            the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25,
                                            so
                                            participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately
                                            reported to the event
                                            convenor and necessary actions would be taken. Any late response will not be
                                            taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will
                                            not
                                            be subjected to
                                            further discussion. Indulging in any malpractices will lead to immediate
                                            disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration
                                            fee
                                            to attend the
                                            events. Apart from this, events such as Paper Presentation, Flagship Events,
                                            will have additional fee. Workshop participant no need to pay general fees.
                                        </li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly
                                            condemned
                                            and necessary
                                            actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by on October 12<sup>th</sup> and
                                            the
                                            prize winners will
                                            be announced immediately at the valedictory event (October 12<sup>th</sup>)
                                            of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item">No team changes after registration.</li>
                                        <li class="rule-item">Teams must register officially and report on time at the venue.</li>
                                        <li class="rule-item">Participants should bring their own laptops, smartphones, Wi-Fi hotspot, etc.</li>
                                        <li class="rule-item">No intentional bot damage – violators face elimination.</li>
                                        <li class="rule-item">No lifting, grabbing, or ramming opponent bots.</li>
                                        <li class="rule-item">Convenors' decision is final and binding.</li>
                                        <li class="rule-item">Bots must strictly follow the black line and not deviate from it.</li>
                                        <li class="rule-item">Arena will have up to five objects of varying properties placed along the path.</li>
                                        <li class="rule-item">Ramp dimensions and object specifications will be provided in the event sheet.</li>
                                        <li class="rule-item">Timing is precise – bots start only from the designated point.</li>
                                        <li class="rule-item">Only the best-performing teams from Round 1 qualify for Round 2.</li>
                                        
                                        <li class="rule-item">The Specification sheet has been added below for your reference.

<a class="spec-sheet" href="specification/BOT BATTLE ARENA flagship 6 Specifications.pdf"
    download>
    <ion-icon name="download-outline" class="px-2"></ion-icon>Specification
    Sheet
</a></li>
                                    </ol>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="teammembers">1 - 4 Members</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 11<sup>th</sup> OCT 2025 (Day 2)</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                    </ol>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8122605966">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918122605966">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            MANORANJAN R (23R217)-
                                            <a href="tel:8122605966">81226 05966</a> | 
                                            <a href="mailto:23r217@psgtech.ac.in">23r217@psgtech.ac.in</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8122677306">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918122677306">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            VARSHINI P (23I272) -
                                            <a href="tel:8122677306">81226 77306</a> | 
                                            <a href="mailto:23i272@psgtech.ac.in">23i272@psgtech.ac.in</a>
                                        </li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_17"><b>Register</b></button></center>

                    </div>
                </div>

                <div id="wid18" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_18" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">F-ZERO PROTOCOL
                        </h1>

                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">F-Zero Protocol is an adrenaline-fueled robotics event where engineering skills, driving precision, and tactical planning collide. Teams will compete in two unique rounds — the chase-and-evade thrill of Pac Racers followed by the high-speed, obstacle-conquering Enduro Rush Challenge. Only the most adaptive, skilled, and precise teams will rise to the top.
                                    </p>
                                    
                                    <h3 style="text-align:center;">ROUND 1 - <B>Pac Racers
                                        </B></h3>
                                    <p class="desc">
                                        A chase-and-evade arena battle inspired by Pac-Man! One bot (Runner) evades while the other (Chaser) hunts in a maze filled with obstacles and safe zones. Points for survival time, tags, and precision decide who advances. Top 8 teams qualify for Round 2.
                                    </p>

                                    <h3 style="text-align:center; margin-top:20px;">ROUND 2 - <B>EnduroRush Challenge</B></h3>
                                    <p style="text-align:center; font-style:italic; font-weight:bold; margin-bottom:10px;">"Endurance meets speed."</p>
                                    <p class="desc">
                                        A solo time-trial race on a multi-terrain arena with ramps, gravel, and loose surfaces. Bots must complete the track with speed, control, and clean execution. Penalties apply for mistakes; consistency and precision decide the champions.
                                    </p>

                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">Makerspace</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before
                                            reporting to the
                                            event.If a team has 2 or more members each member must have registered
                                            individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress
                                            code
                                            (Boys-Shirt/Pant,Girls-Kurthi/Chudidhar). T- Shirts not allowed for girls.
                                        </li>
                                        <li class="rule-item">All registered participants must collect their respective
                                            SRiSHTi ID Cards and
                                            campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event
                                            starts and the
                                            participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be
                                            permitted,
                                            the participants
                                            are also advised to report to the campus 30 mins prior to have a hassle-free
                                            experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the
                                            Symposium
                                            will be conveyed at
                                            the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25,
                                            so
                                            participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately
                                            reported to the event
                                            convenor and necessary actions would be taken. Any late response will not be
                                            taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will
                                            not
                                            be subjected to
                                            further discussion. Indulging in any malpractices will lead to immediate
                                            disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration
                                            fee
                                            to attend the
                                            events. Apart from this, events such as Paper Presentation, Flagship Events,
                                            will have additional fee. Workshop participant no need to pay general fees.
                                        </li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly
                                            condemned
                                            and necessary
                                            actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by on October 12<sup>th</sup> and
                                            the
                                            prize winners will
                                            be announced immediately at the valedictory event (October 12<sup>th</sup>)
                                            of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES & TECHNICAL SPECIFICATIONS</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item"><strong>Robot Specifications:</strong>
                                            <ul style="margin-top:10px;">
                                                <li>Dimensions: Length 25–30 cm, Breadth 25–30 cm</li>
                                                <li>Ground Clearance: 2 cm</li>
                                                <li>Weight: < 5 kg</li>
                                                <li><strong>IMPORTANT:</strong> Robots outside these dimensions will be disqualified</li>
                                            </ul>
                                        </li>
                                        
                                        <li class="rule-item"><strong>Control Mechanism:</strong>
                                            <ul style="margin-top:10px;">
                                                <li>Allowed: Joystick, RC remote, Wired, Bluetooth control</li>
                                                <li>Not Allowed: Fully autonomous bots or pre-programmed path following</li>
                                            </ul>
                                        </li>
                                        
                                        <li class="rule-item"><strong>Build Requirements:</strong>
                                            <ul style="margin-top:10px;">
                                                <li>Must be hand-built by participants. Commercial pre- assembled kits are prohibited.</li>
                                                <li>Commercial pre-assembled kits prohibited</li>
                                                <li>Off-the-shelf parts (motors, wheels, sensors) allowed</li>
                                            </ul>
                                        </li>
                                        
                                        <li class="rule-item"><strong>Power Source:</strong>
                                            <ul style="margin-top:10px;">
                                                <li>Battery-powered only</li>
                                                <li>Battery swapping allowed between rounds, not during a live run</li>
                                            </ul>
                                        </li>
                                        
                                        <li class="rule-item"><strong>Safety Requirements:</strong>
                                            <ul style="margin-top:10px;">
                                                <li>All robots must pass a pre-event safety check by officials</li>
                                            </ul>
                                        </li>
                                        
                                        <li class="rule-item"><strong>Progression Rules:</strong>
                                            <ul style="margin-top:10px;">
                                                <li>Round 1 → Round 2: Only Top 8 teams qualify</li>
                                                <li>Ranking Basis: Total score (out of 100) in Round 1</li>
                                                <li>Tie-Breaker:The team with fewer obstacle penalties ranks higher</li>
                                                <li>Disqualification: Teams failing Round 1 cannot proceed further</li>
                                            </ul>
                                        </li>
                                        
                                        <li class="rule-item">The Specification sheet has been added below for your reference.

<a class="spec-sheet" href="specification/F-zero protocol specifications.pdf"
    download>
    <ion-icon name="download-outline" class="px-2"></ion-icon>Specification
    Sheet
</a></li>
                                    </ol>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="teammembers">2 - 3 Members</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 12<sup>th</sup> OCT 2025 (Day 2)</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                    </ol>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8838458384">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918838458384">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            YASHWANTH A (23R258)-
                                            <a href="tel:8838458384">88384 58384</a> | 
                                            <a href="mailto:23r258@psgtech.ac.in">23r258@psgtech.ac.in</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9842068013">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919842068013">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SAUGANTIKA M (23L262) -
                                            <a href="tel:9842068013">98420 68013</a> | 
                                            <a href="mailto:23l262@psgtech.ac.in">23l262@psgtech.ac.in</a>
                                        </li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_18"><b>Register</b></button></center>

                    </div>
                </div>

                <div id="wid19" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_19" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center"> InnovXpo
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">Enter the hub of intellectual exploration at  InnovXpo, where creativity converges with opportunity. This flagship event honors innovative spirit, showcases ground breaking achievements, and transforms visionary ideas into tangible realities.
                                    </p>
                                    
                                    <h3 style="text-align:center;">ROUND 1 - <B>Concept Catalyst – Fueling Innovation
                                        </B></h3>
                                    <p class="desc">
                                        Participants choose a domain and submit a problem statement during registration. A committee will assign each team a final problem statement by shuffling the submitted ones. Teams receive their problem statement via email and must submit an abstract (max 500 words) and optionally, a 2-minute project video. Submit via email before the given deadline. The best abstracts will be shortlisted for the next round.
                                    </p>

                                    <h3 style="text-align:center; margin-top:20px;">ROUND 2 - <B>INNOVISION ARENA</B></h3>
                                    <p style="text-align:center; font-style:italic; font-weight:bold; margin-bottom:10px;">"Build Fast, Adapt Faster — Embrace the Chaos."</p>
                                    <p class="desc">
                                        In this high-stakes round, selected teams will present their innovative ideas to venture capitalists, competing for the funding and resources needed to bring their concepts to life as marketable products or solutions. Each teams must showcase and explain a fully functional working model (hardware or software). Each team should give a mandatory presentation(PPT), limited to 10 minutes. After each presentation, judges may ask questions to explore different facets of your idea. The judges will evaluate each team based on certain parameters and the judges' decisions are final and will not be open to further discussion.
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before
                                            reporting to the
                                            event.If a team has 2 or more members each member must have registered
                                            individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress
                                            code
                                            (Boys-Shirt/Pant,Girls-Kurthi/Chudidhar). T- Shirts not allowed for girls.
                                        </li>
                                        <li class="rule-item">All registered participants must collect their respective
                                            SRiSHTi ID Cards and
                                            campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event
                                            starts and the
                                            participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be
                                            permitted,
                                            the participants
                                            are also advised to report to the campus 30 mins prior to have a hassle-free
                                            experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the
                                            Symposium
                                            will be conveyed at
                                            the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25,
                                            so
                                            participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately
                                            reported to the event
                                            convenor and necessary actions would be taken. Any late response will not be
                                            taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will
                                            not
                                            be subjected to
                                            further discussion. Indulging in any malpractices will lead to immediate
                                            disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration
                                            fee
                                            to attend the
                                            events. Apart from this, events such as Paper Presentation, Flagship Events,
                                            will have additional fee. Workshop participant no need to pay general fees.
                                        </li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly
                                            condemned
                                            and necessary
                                            actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by on October 12<sup>th</sup> and
                                            the
                                            prize winners will
                                            be announced immediately at the valedictory event (October 12<sup>th</sup>)
                                            of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Participants are expected to stick with the word limits.</li>
                                        <li class="rule-item">Project done should not be an imitation of someone else's work.</li>
                                        <li class="rule-item">Plagiarism of work or documentation is not encouraged.</li>
                                        <li class="rule-item">All teams are expected to submit a working model.</li>
                                        <li class="rule-item">Participants should submit a hard copy of their project proposal/paper in IEEE format on the day of the event.</li>
                                        <li class="rule-item">A working model is mandatory (No prototype) – it can be either hardware/software based.</li>
                                        <li class="rule-item">A PowerPoint presentation is mandatory.</li>
                                        <li class="rule-item">The entire presentation is limited to a span of 10 minutes.</li>
                                        <li class="rule-item">Abstract submission limited to max 500 words.</li>
                                        <li class="rule-item">Optional 2-minute project video can be submitted along with abstract.</li>
                                        <li class="rule-item">Teams will be assigned problem statements by shuffling submitted ones.</li>
                                        
                                        <li class="rule-item">The Specification sheet has been added below for your reference.

<a class="spec-sheet" href="specification\ InnovXpo.pdf"
    download>
    <ion-icon name="download-outline" class="px-2"></ion-icon>Specification
    Sheet
</a></li>
                                    </ol>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="teammembers">1 - 3 Members</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 12<sup>th</sup> OCT 2025 (Day 2)</li>
                                        <li class="dt-item"><span>TIME:</span> 9.30AM</li>
                                    </ol>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9345688113">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919345688113">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            HARIVARSHA R G (24E403) -
                                            <a href="tel:9345688113">9345688113</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9361039102">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919361039102">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            HARI B (23E615) -
                                            <a href="tel:9361039102">9361039102</a>
                                        </li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_19"><b>Register</b></button></center>

                    </div>
                </div>

                <div id="wid20" class="modal-window" style="text-align:justify">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_20" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">TECH TRIALS – "RACE TO REALIZE"
                        </h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">TECH TRIALS is a fast-paced, three-round innovation challenge where teams rapidly ideate, build, and pitch solutions under randomized constraints, twists, and competitive pressure.
                                    </p>
                                    
                                    <h3 style="text-align:center;">ROUND 1 - <B>IDEA ROULETTE
                                        </B></h3>
                                    <p class="desc">
                                        Participants test their creativity through the Idea Roulette challenge. Each team draws lots from three categories—Technology, Domain, and Constraint. Within 3 hours, teams must brainstorm multiple possibilities, refine them into one impactful and feasible idea. Present a one-page problem statement highlighting the title, problem, beneficiaries, and current relevance. Teams can choose to retain all original lots for maximum base points or switch one category for fewer points. Final submissions will be reviewed by mentors, laying the groundwork for prototype development.
                                    </p>

                                    <h3 style="text-align:center; margin-top:20px;">ROUND 2 - <B>BUILD MODE + HINDRANCE CHALLENGE</B></h3>
                                    <p style="text-align:center; font-style:italic; font-weight:bold; margin-bottom:10px;">"From Concept to Control — Build Solutions That Power Industry."</p>
                                    <p class="desc">
                                        24-hour marathon of innovation where ideas turn into working prototypes. Equipped with mentor guidance, APIs, and prototyping tools. Participants must build an MVP that proves both creativity and feasibility. Every hour brings a new hindrance challenge. Daring teams can accept challenges for bonus points that boost their leaderboard score. Each team delivers a prototype and pitch deck, with only the best advancing to Round 3.
                                    </p>

                                    <h3 style="text-align:center; margin-top:20px;">ROUND 3 - <B>LAUNCH PAD PITCH + LEADERBOARD FINALE</B></h3>
                                    <p style="text-align:center; font-style:italic; font-weight:bold; margin-bottom:10px;">"Pitch perfect, Win the Launch!"</p>
                                    <p class="desc">
                                        Grand finale brings the best teams to the spotlight as they pitch their complete projects. Final scores combine leaderboard bonus points from Round 2 with judges' evaluations. Evaluation criteria: problem–solution fit, technical execution, market feasibility, presentation quality, and Q&A handling. Distinguished panel of industry experts, investors, and faculty members. Ultimate stage where innovation meets impact.
                                    </p>

                                    <h3 style="text-align:center; margin-top:20px;"><B>VENUE</B></h3>
                                    <p class="desc" style="text-align:center;">G-501</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before
                                            reporting to the
                                            event.If a team has 2 or more members each member must have registered
                                            individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress
                                            code
                                            (Boys-Shirt/Pant,Girls-Kurthi/Chudidhar). T- Shirts not allowed for girls.
                                        </li>
                                        <li class="rule-item">All registered participants must collect their respective
                                            SRiSHTi ID Cards and
                                            campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event
                                            starts and the
                                            participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be
                                            permitted,
                                            the participants
                                            are also advised to report to the campus 30 mins prior to have a hassle-free
                                            experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the
                                            Symposium
                                            will be conveyed at
                                            the Inauguration Event (October 11<sup>th</sup>) of SRiSHTi 2k25,
                                            so
                                            participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately
                                            reported to the event
                                            convenor and necessary actions would be taken. Any late response will not be
                                            taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will
                                            not
                                            be subjected to
                                            further discussion. Indulging in any malpractices will lead to immediate
                                            disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration
                                            fee
                                            to attend the
                                            events. Apart from this, events such as Paper Presentation, Flagship Events,
                                            will have additional fee. Workshop participant no need to pay general fees.
                                        </li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly
                                            condemned
                                            and necessary
                                            actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by on October 12<sup>th</sup> and
                                            the
                                            prize winners will
                                            be announced immediately at the valedictory event (October 12<sup>th</sup>)
                                            of SRiSHTi 2k25.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Registration is mandatory through the official process provided by the organizing committee.</li>
                                        <li class="rule-item">Each Team can have maximum of 4 members and minimum of 1 member.</li>
                                        <li class="rule-item">No changes in team composition are allowed after registration.</li>
                                        <li class="rule-item">Participants must register on time and be present at the designated starting point before the competition begins.</li>
                                        <li class="rule-item">Participants should strictly adhere to the time limit for each round.</li>
                                        <li class="rule-item">All necessary resources required for the event, like Laptops. Smartphones, Wi-Fi Hotspot, etc., must be brought by the participants themselves.</li>
                                        <li class="rule-item">Any form of cheating, plagiarism, or unauthorized assistance will result in immediate disqualification.</li>
                                        <li class="rule-item">The organizing committee reserves the right to modify the event rules and format as deemed necessary.</li>
                                        <li class="rule-item">The decision of the conveners and volunteers will stand final in all matters.</li>
                                        <li class="rule-item">Participants must comply with all safety guidelines and regulations during the competition.</li>
                                        <li class="rule-item">Participants are responsible for their own equipment and property; the organizers will not be held liable for any damage or loss.</li>
                                        
                                    </ol>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="teammembers">2 - 4 Members</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 11<sup>th</sup> OCT 2025 (Day 1)</li>
                                        <li class="dt-item"><span>TIME:</span> 9:30 AM</li>
                                    </ol>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9363049396">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919363049396">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            YOGESH (23Z279) -
                                            <a href="tel:9363049396">9363049396</a> | 
                                            <a href="mailto:23z279@psgtech.ac.in">23z279@psgtech.ac.in</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9025756545">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919025756545">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            VIVEGA A R (23Z379) -
                                            <a href="tel:9025756545">9025756545</a> | 
                                            <a href="mailto:23z379@psgtech.ac.in">23z379@psgtech.ac.in</a>
                                        </li>
                                    </ul>
                                    </p>
                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_20"><b>Register</b></button></center>

                    </div>
                </div>


                <!-- 
                <div id="wid18" class="modal-window">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_18" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">TECH XPO</h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">Step into a realm of intellectual exchange. Prepare to showcase your
                                        intellectual
                                        finesse at TechXpo. This remarkable event is a celebration of ingenuity, a
                                        showcase
                                        of brilliance, and a platform that brings to life the visions of aspiring
                                        engineers
                                        and inventors. It comprises of three rounds. In first round, the participants
                                        are
                                        required to submit an abstract and an advertising video about their product/
                                        prototype. The criteria for the above video are listed below in round
                                        description.
                                        For the second round, the selected candidates have to exhibit their working
                                        hardware/software model, focusing on its usage and importance to real life
                                        implementation. Lastly, the third round requires each team to pitch their ideas
                                        to
                                        venture capitalist. Presenting your idea, opening the door to potential funding
                                        that
                                        can propel your innovation from concept to reality. Secure the resources needed
                                        to
                                        develop, scale, and drive your vision forward
                                    <p>
                                    <h3 style="text-align:center;">ROUND 1</h3>
                                    <ol class="ruleslist">
                                        <li class="rule-item"> Participants can compete as a team of 3 or below </li>
                                        <li class="rule-item">Project can be done on any domain based on the students
                                            interest and innovation
                                        </li>
                                        <li class="rule-item">The domain for the project must fall under hardware
                                            category
                                        </li>
                                        <li class="rule-item">Students can use various software and software
                                            technologies in
                                            their work but it
                                            should be a hardware model</li>
                                        <li class="rule-item">Each team should have an abstract providing a quick
                                            overview
                                            of what the project
                                            is about, what problem it addresses, the approach taken, and the key

                                            findings or conclusions. It must be sent as a single pdf (not exceeding 300
                                            words). They also must send a video footage (not more than 2 min),
                                            advertising
                                            their project model/prototype, highlighting the unique features, benefits,
                                            or
                                            solutions it offers that address specific problems or fulfill particular
                                            needs.
                                        </li>
                                        <li class="rule-item">The abstract should be in IEEE format. Please enclose
                                            details
                                            of the team
                                            members (Full Name, with Srishti ID, Department, Year of Study, Email ID,
                                            Contact Number - preferably WhatsApp Number, and Institution Name).</li>



                                        <li class="rule-item"> The abstract and the video should be submitted on or
                                            before
                                            October 10, 2023
                                            via email to <a
                                                href="mailto:srishti2k24projectexpo@gmail.com">srishti2k24projectexpo@gmail.com</a>.
                                        </li>
                                        <li class="rule-item"> Make sure the name of the files submitted and the subject
                                            of
                                            the email
                                            correspond to the title of the project chosen.</li>
                                        <li class="rule-item"> A committee will scrutinize all abstracts, and the teams
                                            will
                                            get shortlisted
                                            for
                                            the next round and intimated via email. Selected participants will have to
                                            confirm their participation before the event.</li>
                                    </ol>

                                    <h3 style="text-align:center;">ROUND 2</h3>
                                    <ol class="ruleslist">
                                        <li class="rule-item"> The selected teams has to pay an extra fees of Rs.350 on
                                            the
                                            day of the events
                                            and have to exhibit and explain their working model.</li>
                                        <li class="rule-item">Participants should also submit a hard copy of their
                                            project
                                            proposal/paper in
                                            IEEE format on the day of the event. </li>
                                        <li class="rule-item">A working model is mandatory (No prototype) - it can be
                                            either
                                            fully hardware /
                                            software + hardware .</li>
                                        <li class="rule-item">The project must be focusing on its usage and importance
                                            to
                                            real life
                                            implementation.</li>
                                        <li class="rule-item">Examination of the project will be based on the
                                            complexity,
                                            creativity, novelty
                                            and methodology used.
                                        </li>
                                        <li class="rule-item">Based on the decision of judges, few teams will be
                                            qualified
                                            for the final
                                            round.</li>
                                    </ol>
                                    <h3 style="text-align:center;">ROUND THREE</h3>
                                     
                                    <ol class="ruleslist">
                                        <li class="rule-item"> The third round of the competition is a high-stakes event
                                            where teams present
                                            their innovative ideas to venture capitalists, aiming to secure the
                                            necessary
                                            funding and resources to transform their concepts into practical, marketable
                                            products or solutions.</li>
                                        <li class="rule-item">The teams' must present a presentation designed to
                                            effectively
                                            convey the
                                            essence of their innovation.</li>
                                        <li class="rule-item">After each presentation, the judges might engage the teams
                                            in
                                            a question-and-
                                            answer session, probing deeper into various aspects of the idea.</li>
                                        <li class="rule-item">The presentation is limited to a span of 10 minutes.</li>
                                        <li class="rule-item">Minimum and maximum number of slides prepared must be 4
                                            and 8
                                            respectively.
                                        </li>
                                        <li class="rule-item">The judges’ decision is final and will not be subject to
                                            further discussion.
                                        </li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before
                                            reporting to the
                                            event.If a team has 2 or more members each member must have registered
                                            individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress
                                            code
                                            (Boys-
                                            Shirt/Pant,Girls-Kurthi/Chudidhar). T- Shirts not allowed for girls.</li>
                                        <li class="rule-item">All registered participants must collect their respective
                                            SRiSHTi ID Cards and
                                            campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event
                                            starts and the
                                            participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be
                                            permitted,
                                            the participants
                                            are also advised to report to the campus 30 mins prior to have a hassle-free
                                            experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the
                                            Symposium
                                            will be conveyed at
                                            the Inauguration Event (October 5<sup>th</sup>) of SRiSHTi 2k24,
                                            so
                                            participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately
                                            reported to the event
                                            convenor and necessary actions would be taken. Any late response will not be
                                            taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will
                                            not
                                            be subjected to
                                            further discussion. Indulging in any malpractices will lead to immediate
                                            disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration
                                            fee
                                            to attend the
                                            events. Apart from this, events such as Paper Presentation, Flagship Events,
                                            will have additional fee. Workshop participant no need to pay general fees.
                                        </li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly
                                            condemned
                                            and necessary
                                            actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by on October 6<sup>th</sup> and
                                            the
                                            prize winners will
                                            be announced immediately at the valedictory event (October 6<sup>th</sup>)
                                            of SRiSHTi 2k24.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item"> Each team can have a maximum of 3 members and a minimum
                                            of 1
                                            member.
                                        </li>
                                        <li class="rule-item">The participants are expected to stick with the word
                                            limits.
                                        </li>
                                        <li class="rule-item"> Project done should not be an imitation of someone else’s
                                            work. Plagiarism
                                            of work or documentation is not encouraged
                                        </li>
                                        <li class="rule-item"> There are no restrictions in forming the teams (say
                                            participants of different
                                            departments are allowed to participate as a team). Once registered cannot be
                                            altered. A team member can only partake in one project presentation.
                                        </li>
                                        <li class="rule-item">All teams are expected to submit a working model.
                                        </li>
                                    </ol>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="teammembers">2 - 3 MEMBERS</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 14<sup>th</sup>and 15<sup>th</sup>OCT
                                            2023
                                        </li>
                                         
                                        <li class="dt-item"><span>TIME:</span> 10:00 AM TO 4:00 PM</li>
                                    </ol>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9361326169">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919361326169">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SHIRIN SHIFFRA J -
                                            <a href="tel:9361326169">9361326169</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8667644541">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918667644541">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            RAGHUL T -
                                            <a href="tel:8667644541">8667644541</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8778271185">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918778271185">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            HARI PRATHOSH M -
                                            <a href="tel:8778271185">8778271185</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8056595086">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>
                                            <a class="wp" href="https://wa.me/+918056595086">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SANTHYA S -
                                            <a href="tel:8056595086">8056595086</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 8838945588">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+91 8838945588">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SWASTIKA R -
                                            <a href="tel: 8838945588"> 8838945588</a>
                                        </li>

                                    </ul>

                                    </p>

                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_16"><b>Register</b></button></center>
                    </div>
                </div>



                <div id="wid19" class="modal-window">
                    <div>

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_19" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">TECH XPO</h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">Step into a realm of intellectual exchange. Prepare to showcase your
                                        intellectual
                                        finesse at TechXpo. This remarkable event is a celebration of ingenuity, a
                                        showcase
                                        of brilliance, and a platform that brings to life the visions of aspiring
                                        engineers
                                        and inventors. It comprises of three rounds. In first round, the participants
                                        are
                                        required to submit an abstract and an advertising video about their product/
                                        prototype. The criteria for the above video are listed below in round
                                        description.
                                        For the second round, the selected candidates have to exhibit their working
                                        hardware/software model, focusing on its usage and importance to real life
                                        implementation. Lastly, the third round requires each team to pitch their ideas
                                        to
                                        venture capitalist. Presenting your idea, opening the door to potential funding
                                        that
                                        can propel your innovation from concept to reality. Secure the resources needed
                                        to
                                        develop, scale, and drive your vision forward
                                    <p>
                                    <h3 style="text-align:center;">ROUND 1</h3>
                                    <ol class="ruleslist">
                                        <li class="rule-item"> Participants can compete as a team of 3 or below </li>
                                        <li class="rule-item">Project can be done on any domain based on the students
                                            interest and innovation
                                        </li>
                                        <li class="rule-item">The domain for the project must fall under hardware
                                            category
                                        </li>
                                        <li class="rule-item">Students can use various software and software
                                            technologies in
                                            their work but it
                                            should be a hardware model</li>
                                        <li class="rule-item">Each team should have an abstract providing a quick
                                            overview
                                            of what the project
                                            is about, what problem it addresses, the approach taken, and the key

                                            findings or conclusions. It must be sent as a single pdf (not exceeding 300
                                            words). They also must send a video footage (not more than 2 min),
                                            advertising
                                            their project model/prototype, highlighting the unique features, benefits,
                                            or
                                            solutions it offers that address specific problems or fulfill particular
                                            needs.
                                        </li>
                                        <li class="rule-item">The abstract should be in IEEE format. Please enclose
                                            details
                                            of the team
                                            members (Full Name, with Srishti ID, Department, Year of Study, Email ID,
                                            Contact Number - preferably WhatsApp Number, and Institution Name).</li>



                                        <li class="rule-item"> The abstract and the video should be submitted on or
                                            before
                                            October 10, 2023
                                            via email to <a
                                                href="mailto:srishti2k24projectexpo@gmail.com">srishti2k24projectexpo@gmail.com</a>.
                                        </li>
                                        <li class="rule-item"> Make sure the name of the files submitted and the subject
                                            of
                                            the email
                                            correspond to the title of the project chosen.</li>
                                        <li class="rule-item"> A committee will scrutinize all abstracts, and the teams
                                            will
                                            get shortlisted
                                            for
                                            the next round and intimated via email. Selected participants will have to
                                            confirm their participation before the event.</li>
                                    </ol>

                                    <h3 style="text-align:center;">ROUND 2</h3>
                                    <ol class="ruleslist">
                                        <li class="rule-item"> The selected teams has to pay an extra fees of Rs.350 on
                                            the
                                            day of the events
                                            and have to exhibit and explain their working model.</li>
                                        <li class="rule-item">Participants should also submit a hard copy of their
                                            project
                                            proposal/paper in
                                            IEEE format on the day of the event. </li>
                                        <li class="rule-item">A working model is mandatory (No prototype) - it can be
                                            either
                                            fully hardware /
                                            software + hardware .</li>
                                        <li class="rule-item">The project must be focusing on its usage and importance
                                            to
                                            real life
                                            implementation.</li>
                                        <li class="rule-item">Examination of the project will be based on the
                                            complexity,
                                            creativity, novelty
                                            and methodology used.
                                        </li>
                                        <li class="rule-item">Based on the decision of judges, few teams will be
                                            qualified
                                            for the final
                                            round.</li>
                                    </ol>
                                    <h3 style="text-align:center;">ROUND THREE</h3>
                                     
                                    <ol class="ruleslist">
                                        <li class="rule-item"> The third round of the competition is a high-stakes event
                                            where teams present
                                            their innovative ideas to venture capitalists, aiming to secure the
                                            necessary
                                            funding and resources to transform their concepts into practical, marketable
                                            products or solutions.</li>
                                        <li class="rule-item">The teams' must present a presentation designed to
                                            effectively
                                            convey the
                                            essence of their innovation.</li>
                                        <li class="rule-item">After each presentation, the judges might engage the teams
                                            in
                                            a question-and-
                                            answer session, probing deeper into various aspects of the idea.</li>
                                        <li class="rule-item">The presentation is limited to a span of 10 minutes.</li>
                                        <li class="rule-item">Minimum and maximum number of slides prepared must be 4
                                            and 8
                                            respectively.
                                        </li>
                                        <li class="rule-item">The judges’ decision is final and will not be subject to
                                            further discussion.
                                        </li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before
                                            reporting to the
                                            event.If a team has 2 or more members each member must have registered
                                            individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress
                                            code
                                            (Boys-
                                            Shirt/Pant,Girls-Kurthi/Chudidhar). T- Shirts not allowed for girls.</li>
                                        <li class="rule-item">All registered participants must collect their respective
                                            SRiSHTi ID Cards and
                                            campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event
                                            starts and the
                                            participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be
                                            permitted,
                                            the participants
                                            are also advised to report to the campus 30 mins prior to have a hassle-free
                                            experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the
                                            Symposium
                                            will be conveyed at
                                            the Inauguration Event (October 5<sup>th</sup>) of SRiSHTi 2k24,
                                            so
                                            participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately
                                            reported to the event
                                            convenor and necessary actions would be taken. Any late response will not be
                                            taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will
                                            not
                                            be subjected to
                                            further discussion. Indulging in any malpractices will lead to immediate
                                            disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration
                                            fee
                                            to attend the
                                            events. Apart from this, events such as Paper Presentation, Flagship Events,
                                            will have additional fee. Workshop participant no need to pay general fees.
                                        </li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly
                                            condemned
                                            and necessary
                                            actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by on October 6<sup>th</sup> and
                                            the
                                            prize winners will
                                            be announced immediately at the valedictory event (October 6<sup>th</sup>)
                                            of SRiSHTi 2k24.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item"> Each team can have a maximum of 3 members and a minimum
                                            of 1
                                            member.
                                        </li>
                                        <li class="rule-item">The participants are expected to stick with the word
                                            limits.
                                        </li>
                                        <li class="rule-item"> Project done should not be an imitation of someone else’s
                                            work. Plagiarism
                                            of work or documentation is not encouraged
                                        </li>
                                        <li class="rule-item"> There are no restrictions in forming the teams (say
                                            participants of different
                                            departments are allowed to participate as a team). Once registered cannot be
                                            altered. A team member can only partake in one project presentation.
                                        </li>
                                        <li class="rule-item">All teams are expected to submit a working model.
                                        </li>
                                    </ol>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="teammembers">2 - 3 MEMBERS</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 14<sup>th</sup>and 15<sup>th</sup>OCT
                                            2023
                                        </li>
                                         
                                        <li class="dt-item"><span>TIME:</span> 10:00 AM TO 4:00 PM</li>
                                    </ol>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9361326169">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919361326169">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SHIRIN SHIFFRA J -
                                            <a href="tel:9361326169">9361326169</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8667644541">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918667644541">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            RAGHUL T -
                                            <a href="tel:8667644541">8667644541</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8778271185">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918778271185">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            HARI PRATHOSH M -
                                            <a href="tel:8778271185">8778271185</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8056595086">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>
                                            <a class="wp" href="https://wa.me/+918056595086">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SANTHYA S -
                                            <a href="tel:8056595086">8056595086</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 8838945588">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+91 8838945588">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SWASTIKA R -
                                            <a href="tel: 8838945588"> 8838945588</a>
                                        </li>

                                    </ul>

                                    </p>

                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_16"><b>Register</b></button></center>
                    </div>
                </div>


                <div id="wid20" class="modal-window">
                    <div> 

                        <div title="Close" class="modal-close">
                            <div id="wmodal_close_20" class="close-container">
                                <div class="leftright"></div>
                                <div class="rightleft"></div>
                                <label class="close">close</label>
                            </div>
                        </div>


                        <h1 id="accordion-title" class="text-center">TECH XPO</h1>
                        <section class="accordion">
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DESCRIPTION</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="desc">Step into a realm of intellectual exchange. Prepare to showcase your
                                        intellectual
                                        finesse at TechXpo. This remarkable event is a celebration of ingenuity, a
                                        showcase
                                        of brilliance, and a platform that brings to life the visions of aspiring
                                        engineers
                                        and inventors. It comprises of three rounds. In first round, the participants
                                        are
                                        required to submit an abstract and an advertising video about their product/
                                        prototype. The criteria for the above video are listed below in round
                                        description.
                                        For the second round, the selected candidates have to exhibit their working
                                        hardware/software model, focusing on its usage and importance to real life
                                        implementation. Lastly, the third round requires each team to pitch their ideas
                                        to
                                        venture capitalist. Presenting your idea, opening the door to potential funding
                                        that
                                        can propel your innovation from concept to reality. Secure the resources needed
                                        to
                                        develop, scale, and drive your vision forward
                                    <p>
                                    <h3 style="text-align:center;">ROUND 1</h3>
                                    <ol class="ruleslist">
                                        <li class="rule-item"> Participants can compete as a team of 3 or below </li>
                                        <li class="rule-item">Project can be done on any domain based on the students
                                            interest and innovation
                                        </li>
                                        <li class="rule-item">The domain for the project must fall under hardware
                                            category
                                        </li>
                                        <li class="rule-item">Students can use various software and software
                                            technologies in
                                            their work but it
                                            should be a hardware model</li>
                                        <li class="rule-item">Each team should have an abstract providing a quick
                                            overview
                                            of what the project
                                            is about, what problem it addresses, the approach taken, and the key

                                            findings or conclusions. It must be sent as a single pdf (not exceeding 300
                                            words). They also must send a video footage (not more than 2 min),
                                            advertising
                                            their project model/prototype, highlighting the unique features, benefits,
                                            or
                                            solutions it offers that address specific problems or fulfill particular
                                            needs.
                                        </li>
                                        <li class="rule-item">The abstract should be in IEEE format. Please enclose
                                            details
                                            of the team
                                            members (Full Name, with Srishti ID, Department, Year of Study, Email ID,
                                            Contact Number - preferably WhatsApp Number, and Institution Name).</li>



                                        <li class="rule-item"> The abstract and the video should be submitted on or
                                            before
                                            October 10, 2023
                                            via email to <a
                                                href="mailto:srishti2k24projectexpo@gmail.com">srishti2k24projectexpo@gmail.com</a>.
                                        </li>
                                        <li class="rule-item"> Make sure the name of the files submitted and the subject
                                            of
                                            the email
                                            correspond to the title of the project chosen.</li>
                                        <li class="rule-item"> A committee will scrutinize all abstracts, and the teams
                                            will
                                            get shortlisted
                                            for
                                            the next round and intimated via email. Selected participants will have to
                                            confirm their participation before the event.</li>
                                    </ol>

                                    <h3 style="text-align:center;">ROUND 2</h3>
                                    <ol class="ruleslist">
                                        <li class="rule-item"> The selected teams has to pay an extra fees of Rs.350 on
                                            the
                                            day of the events
                                            and have to exhibit and explain their working model.</li>
                                        <li class="rule-item">Participants should also submit a hard copy of their
                                            project
                                            proposal/paper in
                                            IEEE format on the day of the event. </li>
                                        <li class="rule-item">A working model is mandatory (No prototype) - it can be
                                            either
                                            fully hardware /
                                            software + hardware .</li>
                                        <li class="rule-item">The project must be focusing on its usage and importance
                                            to
                                            real life
                                            implementation.</li>
                                        <li class="rule-item">Examination of the project will be based on the
                                            complexity,
                                            creativity, novelty
                                            and methodology used.
                                        </li>
                                        <li class="rule-item">Based on the decision of judges, few teams will be
                                            qualified
                                            for the final
                                            round.</li>
                                    </ol>
                                    <h3 style="text-align:center;">ROUND THREE</h3>
                                     
                                    <ol class="ruleslist">
                                        <li class="rule-item"> The third round of the competition is a high-stakes event
                                            where teams present
                                            their innovative ideas to venture capitalists, aiming to secure the
                                            necessary
                                            funding and resources to transform their concepts into practical, marketable
                                            products or solutions.</li>
                                        <li class="rule-item">The teams' must present a presentation designed to
                                            effectively
                                            convey the
                                            essence of their innovation.</li>
                                        <li class="rule-item">After each presentation, the judges might engage the teams
                                            in
                                            a question-and-
                                            answer session, probing deeper into various aspects of the idea.</li>
                                        <li class="rule-item">The presentation is limited to a span of 10 minutes.</li>
                                        <li class="rule-item">Minimum and maximum number of slides prepared must be 4
                                            and 8
                                            respectively.
                                        </li>
                                        <li class="rule-item">The judges’ decision is final and will not be subject to
                                            further discussion.
                                        </li>
                                    </ol>
                                    </p>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>GENERAL RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="grules">
                                    <ol class="ruleslist">
                                        <li class="rule-item">Every participant must have registered individually before
                                            reporting to the
                                            event.If a team has 2 or more members each member must have registered
                                            individually.</li>
                                        <li class="rule-item">All participants are required to follow appropriate dress
                                            code
                                            (Boys-
                                            Shirt/Pant,Girls-Kurthi/Chudidhar). T- Shirts not allowed for girls.</li>
                                        <li class="rule-item">All registered participants must collect their respective
                                            SRiSHTi ID Cards and
                                            campus map from the registration desk on the day of the events.</li>
                                        <li class="rule-item">ID card verification will be carried out before the event
                                            starts and the
                                            participant is required to have their ID card throughout the event.</li>
                                        <li class="rule-item">Late entries for events and workshops will not be
                                            permitted,
                                            the participants
                                            are also advised to report to the campus 30 mins prior to have a hassle-free
                                            experience.</li>
                                        <li class="rule-item">Important Guidelines and Information regarding the
                                            Symposium
                                            will be conveyed at
                                            the Inauguration Event (October 5<sup>th</sup>) of SRiSHTi 2k24,
                                            so
                                            participants must attend the same without fail.</li>
                                        <li class="rule-item">Any discrepancy during the event should be immediately
                                            reported to the event
                                            convenor and necessary actions would be taken. Any late response will not be
                                            taken into consideration.</li>
                                        <li class="rule-item">The judge's decision is final for all the events and will
                                            not
                                            be subjected to
                                            further discussion. Indulging in any malpractices will lead to immediate
                                            disqualification.</li>
                                        <li class="rule-item">All the participants should pay the general registration
                                            fee
                                            to attend the
                                            events. Apart from this, events such as Paper Presentation, Flagship Events,
                                            will have additional fee. Workshop participant no need to pay general fees.
                                        </li>
                                        <li class="rule-item">Any forms of inappropriate behaviour will be highly
                                            condemned
                                            and necessary
                                            actions will be taken.</li>
                                        <li class="rule-item">All events will conclude by on October 6<sup>th</sup> and
                                            the
                                            prize winners will
                                            be announced immediately at the valedictory event (October 6<sup>th</sup>)
                                            of SRiSHTi 2k24.</li>
                                    </ol>
                                    </p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>EVENT RULES</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="ruleslist">
                                        <li class="rule-item"> Each team can have a maximum of 3 members and a minimum
                                            of 1
                                            member.
                                        </li>
                                        <li class="rule-item">The participants are expected to stick with the word
                                            limits.
                                        </li>
                                        <li class="rule-item"> Project done should not be an imitation of someone else’s
                                            work. Plagiarism
                                            of work or documentation is not encouraged
                                        </li>
                                        <li class="rule-item"> There are no restrictions in forming the teams (say
                                            participants of different
                                            departments are allowed to participate as a team). Once registered cannot be
                                            altered. A team member can only partake in one project presentation.
                                        </li>
                                        <li class="rule-item">All teams are expected to submit a working model.
                                        </li>
                                    </ol>
                                </div>
                            </article>

                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>TEAM SIZE</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="teammembers">2 - 3 MEMBERS</p>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>DATE AND TIME </h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <ol class="datetimelist">
                                        <li class="dt-item"><span>DATE:</span> 14<sup>th</sup>and 15<sup>th</sup>OCT
                                            2023
                                        </li>
                                         
                                        <li class="dt-item"><span>TIME:</span> 10:00 AM TO 4:00 PM</li>
                                    </ol>
                                </div>
                            </article>
                            <article>
                                <h1 class="accordion-text" data-accordion-element-trigger>CONTACT</h1>
                                <div data-accordion-element-content class="accordion-content">
                                    <p class="contact-details">
                                    <ul class="contactlist">
                                        <li class="contact-item">
                                            <a class="phn" href="tel:9361326169">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+919361326169">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SHIRIN SHIFFRA J -
                                            <a href="tel:9361326169">9361326169</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8667644541">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918667644541">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            RAGHUL T -
                                            <a href="tel:8667644541">8667644541</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8778271185">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+918778271185">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            HARI PRATHOSH M -
                                            <a href="tel:8778271185">8778271185</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel:8056595086">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>
                                            <a class="wp" href="https://wa.me/+918056595086">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SANTHYA S -
                                            <a href="tel:8056595086">8056595086</a>
                                        </li>
                                        <li class="contact-item">
                                            <a class="phn" href="tel: 8838945588">
                                                <ion-icon name="call-outline"></ion-icon>
                                            </a>

                                            <a class="wp" href="https://wa.me/+91 8838945588">
                                                <ion-icon name="logo-whatsapp"></ion-icon>
                                            </a>
                                            SWASTIKA R -
                                            <a href="tel: 8838945588"> 8838945588</a>
                                        </li>

                                    </ul>

                                    </p>

                                </div>
                            </article>
                        </section>
                        <center class="reg-btn"><button type="button" class="submitBtn"
                                id="btn_16"><b>Register</b></button></center>
                    </div>
                </div>-->

            </section>
        </section>
    </main>
    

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
            color: 0x032C30,
            backgroundColor: 0x00171A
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
    <script src="js/workshop1.js"></script>

    <script>
        $(document).ready(function ($) {
            $(".loading").fadeOut("slow");
        });
    </script>


</body>

</html>
