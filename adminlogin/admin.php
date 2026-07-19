<?php
session_start();
if (!isset($_SESSION['adminuser'])) {
    header('Location: ad-login.php');
    exit;
}
if (!($_SESSION['admindesignation'] === 'admin')) {
    echo "<div style='color:red;border: 5px red'>No Permission To entry </div>";
    // sleep(10);
    header('Location:redirect.php');
}
include("../includes/dbh.inc.php");
$display1 = "SELECT * FROM admins ";
$result1 = mysqli_query($conn, $display1);
$display2 = "SELECT * FROM members ";
$result2 = mysqli_query($conn, $display2);
$display3 = "SELECT * FROM events ";
$result3 = mysqli_query($conn, $display3);
$display4 = "SELECT * FROM payment";
$result4 = mysqli_query($conn, $display4);
$display5 = "SELECT * FROM eusers";
$result5 = mysqli_query($conn, $display5);
$display6 = "SELECT * FROM workshops";
$result6 = mysqli_query($conn, $display6);
$display7 = "SELECT * FROM pwdrequest";
$result7 = mysqli_query($conn, $display7);
$display8 = "SELECT * FROM pwdreset";
$result8 = mysqli_query($conn, $display8);
$display9 = "SELECT * FROM paperpres";
$result9 = mysqli_query($conn, $display9);
$display10 = "SELECT * FROM flagship";
$result10 = mysqli_query($conn, $display10);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRiSHTi 2k23 | ADMIN</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Arimo:wght@600&family=Comic+Neue&family=Imprima&family=Nova+Round&family=Poppins&family=Roboto&family=Rubik:wght@300&family=Sora:wght@800&family=Yatra+One&display=swap" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            // Submit form data via Ajax
            $("#supForm").on('submit', function(e) {

                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: './add_admin.php',
                    data: new FormData(this),
                    contentType: false,
                    cache: false,
                    processData: false,

                    beforeSend: function() {
                        $('.submitBtn').attr("disabled", "disabled");
                    },

                    success: function(response) {
                        if (response.success == 1) {
                            $('#supForm')[0].reset();
                            $('#msg').html('<div class="alert alert-success"> \
                                                        <strong>' + response + '</strong> \ \ </div>');
                        } else {
                            $('#msg').html('<div class="alert alert-info"> \
                                                        <strong>' + response + '</strong> \ \ </div>');
                            alert(response);
                        }
                        $('#supForm').css("opacity", "");
                        $(".submitBtn").removeAttr("disabled");
                    }
                });
            });
        });
    </script>
     <script type="text/javascript">
        $(document).ready(function() {
            $("#live_search").keyup(function() {
                var input = $(this).val();
                if (input != "") {
                    $.ajax({
                        url: "./search.php",
                        method: "POST",
                        data: {
                            input: input
                        },

                        success: function(data) {
                            $("#searchresult").css("display", "block");
                            $("#memtable").css("display", "none");
                            $("#searchresult").html(data);
                        }
                    });
                } else {
                    $("#searchresult").css("display", "none");
                    $("#memtable").css("display", "block");
                }
            });
        });
    </script>
    <style>
        #supForm {
            width: 100%;
        }

        .tab-btn>div {
            margin: 2rem 10rem;
            cursor: pointer;
        }

        #view {
            display: none;
        }

        .admin {
            display: none;
        }

        .admin:target {
            display: block;
        }
       a:active a{
            background-color: #000000;
            color: red;
        }
        .nav-bar {
            border: 1px solid #000000;
            margin: 5px;
            border-radius: 1rem;
        }

        .nav-bar>a {
            margin: 10px 2rem;
            cursor: pointer;
            text-decoration: none;
            position: sticky;
        }
        #form{
            font-size:20px;
            font-family:Nova Round;
        }
        #table{
            font-size:20px;
            font-family:Nova Round;
        }
        .form-label{
            font-family:Sora;
        }
    </style>

</head>

<body class="d-flex flex-column justify-content-center m-4 my-5">
    <div class="nav-bar d-flex flex-wrap flex-row justify-content-center">
        <a href="#add"> Admin</a>
        <a href="#member">Registration</a>
        <a href="#event">Event</a>
        <a href="#payment">Payment</a>
        <a href="#euser">E-User</a>
        <a href="#workshop">Workshop</a>
        <a href="#pwdreq">PwdRequest</a>
        <a href="#pwdres">PwdReset</a>
        <a href="#paper">Paperpresentation</a>
        <a href="#flagship">Flagship</a>
    </div>
    <section class="admin" id="add">
        <div class="tab-btn d-flex justify-content-center  align-items-center mt-5 mb-2">
            <div id="form"> <span>Insert</span></div>
            <div id="table"><span>View</span></div>
        </div>
        <div id="insert">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-6 col-md-8 d-flex justify-content-center">
                    <form id="supForm">
                        <div id="msg"></div>
                        <div class="form-group mb-3">
                            <label for="user" class="form-label">Name</label>
                            <input type="text" name="user" id="user" class="form-control form-control-lg bg-light rounded-3 w-100 fs-6" placeholder="Your Name">
                        </div>
                        <div class="form-group mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="text" id="password" name="password" class="form-control form-control-lg bg-light rounded-3 w-100 fs-6">

                        </div>

                        <div class="form-group mb-3">
                            <label for="designation" class="form-label">Designation</label>
                            <input type="text" id="designation" name="designation" class="form-control form-control-lg bg-light rounded-3 w-100 fs-6">


                        </div>
                        <div class="form-group mb-3">
                            <button type="submit" class="submitBtn btn btn-lg btn-primary w-100 fs-6">ADD</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>

        <div id="view">
            <div class="row d-flex justify-content-center">
                <div class="col-lg-10 col-md-8 d-flex justify-content-center">
                    <table class="table table-bordered table-striped mt-4">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Password</th>
                                <th>Designation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($row = mysqli_fetch_assoc($result1)) {
                                $id = $row['user'];
                                $name = $row['password'];
                                $email = $row['designation'];

                            ?>
                                <tr>
                                    <td><?php echo $id; ?></td>
                                    <td><?php echo $name; ?></td>
                                    <td><?php echo $email; ?></td>

                                </tr>
                            <?php
                            }
                            ?>
                    </table>
                </div>
            </div>
        </div>

    </section>
    <section class="admin" id="member">
        <div class="container" style="max-width: 50%;">
            <div class="text-center mt-5 mb-4">
                <h2>Registration Live Search</h2>
            </div>
            <input type="text" class="form-control" id="live_search" autocomplete="off" placeholder="Search... ">
            <div id="dow-btn" class="d-flex justify-content-center mx-auto align-items-center my-4"><button class="btn btn-success" onclick="ExportToExcel('xlsx')">Download</button></div>
        </div>
        <div id="searchresult"></div>

        <table class="table table-bordered table-striped mt-4" id="show">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>email</th>
                    <th>college</th>
                    <th>Mobile</th>
                    <th>Events</th>
                    <th>Workshop</th>
                    <th>PaperPresentation</th>
                    <th>Flagship</th>
                    <th>General fee</th>
                    <th>Accomodation</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row1 = mysqli_fetch_assoc($result2)) {
                    $id = $row1['id'];
                    $name = $row1['name'];
                    $email = $row1['email'];
                    $college = $row1['cgname'];
                    $Mobile = $row1['mobile'];
                    $events = $row1['events'];
                    $workshop = $row1['workshops'];
                    $paper = $row1['paperpres'];
                    $flagship = $row1['flagship'];
                    $genfee = $row1['genfee'];
                    $accomodation = $row1['accomodation'];

                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo $email; ?></td>
                        <td><?php echo $college; ?></td>
                        <td><?php echo $Mobile; ?></td>
                        <td><?php echo $events; ?></td>
                        <td><?php echo $workshop; ?></td>
                        <td><?php echo $paper; ?></td>
                        <td><?php echo $flagship; ?></td>
                        <td><?php echo $genfee; ?></td>
                        <td><?php echo $accomodation; ?></td>

                    </tr>
                <?php
                }
                ?>
        </table>
    </section>
    <section class="admin" id="event">
    <div id="dow-btn" class="d-flex justify-content-center mx-auto align-items-center my-4"><button class="btn btn-success" onclick="ExportToExcele('xlsx')">Download</button></div>
        <table id="events" class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>email</th>
                    <th>Events</th>

                </tr>
            </thead>
            <tbody>
                <?php
                while ($row3 = mysqli_fetch_assoc($result3)) {
                    $id = $row3['id'];
                    $email = $row3['email'];
                    $events = $row3['event_name'];

                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $email; ?></td>
                        <td><?php echo $events; ?></td>

                    </tr>
                <?php
                }
                ?>
        </table>


    </section>
    <section class="admin" id="payment">
    <div id="dow-btn" class="d-flex justify-content-center mx-auto align-items-center my-4"><button class="btn btn-success" onclick="ExportToExcelpay('xlsx')">Download</button></div>
        <table id="pay" class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Amount</th>
                    <th>Transaction_ID</th>
                    <th>Payment_status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row4 = mysqli_fetch_assoc($result4)) {
                    $id = $row4['id'];
                    $name = $row4['name'];
                    $amount = $row4['amount'];
                    $transac = $row4['transaction_id'];
                    $status = $row4['payment_status'];
                    $date = $row4['added_on'];

                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo $amount; ?></td>
                        <td><?php echo $transac; ?></td>
                        <td><?php echo $status; ?></td>
                        <td><?php echo $date; ?></td>

                    </tr>
                <?php
                }
                ?>
        </table>

    </section>
    <section class="admin" id="euser">
    <div id="dow-btn" class="d-flex justify-content-center mx-auto align-items-center my-4"><button class="btn btn-success" onclick="ExportToExcel('xlsx')">Download</button></div>
        <table class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Department</th>
                    <th>College</th>
                    <th>Accomodation</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row5 = mysqli_fetch_assoc($result5)) {
                    $id = $row5['id'];
                    $name = $row5['name'];
                    $email = $row5['email'];
                    $mobile = $row5['mobile'];
                    $department = $row5['depart'];
                    $college = $row5['cgname'];
                    $accomodation = $row5['accomodation'];

                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo $email; ?></td>
                        <td><?php echo $mobile; ?></td>
                        <td><?php echo $department; ?></td>
                        <td><?php echo $college; ?></td>
                        <td><?php echo $accomodation; ?></td>

                    </tr>
                <?php
                }
                ?>
        </table>

    </section>
    <section class="admin" id="workshop">
    <div id="dow-btn" class="d-flex justify-content-center mx-auto align-items-center my-4"><button class="btn btn-success" onclick="ExportToExcelwork('xlsx')">Download</button></div>
        <table id="work" class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Email</th>
                    <th>Workshop</th>
                    <th>Fees</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row6 = mysqli_fetch_assoc($result6)) {
                    $id = $row6['id'];
                    $email = $row6['email'];
                    $workshop = $row6['workshop'];
                    $fees = $row6['fees'];

                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $email; ?></td>
                        <td><?php echo $workshop; ?></td>
                        <td><?php echo $fees; ?></td>

                    </tr>
                <?php
                }
                ?>
        </table>
    </section>
    <section class="admin" id="pwdreq">
        <table class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Email</th>
                    <th>Request</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row7 = mysqli_fetch_assoc($result7)) {
                    $id = $row7['id'];
                    $email = $row7['email'];
                    $request = $row7['submitted_on'];

                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $email; ?></td>
                        <td><?php echo $request; ?></td>

                    </tr>
                <?php
                }
                ?>
        </table>
    </section>
    <section class="admin" id="pwdres">
    <table class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Password Reset Email</th>
                    <th>Password Reset Selector</th>
                    <th>Password Reset Token</th>
                    <th>Password Reset Expeires</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row8 = mysqli_fetch_assoc($result8)) {
                    $id = $row8['id'];
                    $email = $row8['pwdResetEmail'];
                    $selector = $row8['pwdResetSelector'];
                    $token = $row8['pwdResetToken'];
                    $expires = $row8['pwdResetExpires'];

                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $email; ?></td>
                        <td><?php echo $selector; ?></td>
                        <td><?php echo $token; ?></td>
                        <td><?php echo $expires; ?></td>

                    </tr>
                <?php
                }
                ?>
        </table>
    </section>
    <section class="admin" id="paper">
    <div id="dow-btn" class="d-flex justify-content-center mx-auto align-items-center my-4"><button class="btn btn-success" onclick="ExportToExcelpp('xlsx')">Download</button></div>
    <table id="pp" class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Email</th>
                    <th>Paper Presentation</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row9 = mysqli_fetch_assoc($result9)) {
                    $id = $row9['id'];
                    $email = $row9['email'];
                    $paper = $row9['papers'];

                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $email; ?></td>
                        <td><?php echo $paper; ?></td>

                    </tr>
                <?php
                }
                ?>
        </table>
    </section>
   <section class="admin" id="flagship">
   <div id="dow-btn" class="d-flex justify-content-center mx-auto align-items-center my-4"><button class="btn btn-success" onclick="ExportToExcelflag('xlsx')">Download</button></div>
   <table id="flag" class="table table-bordered table-striped mt-4">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Email</th>
                    <th>Flagship </th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row10 = mysqli_fetch_assoc($result10)) {
                    $id = $row10['id'];
                    $email = $row10['email'];
                    $flag = $row10['flagname'];

                ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $email; ?></td>
                        <td><?php echo $flag; ?></td>

                    </tr>
                <?php
                }
                ?>
        </table>
   </section>

    <script>
        var div1 = document.getElementById("insert");
        var div2 = document.getElementById("view");
        var btn1 = document.getElementById("form");
        var btn2 = document.getElementById("table");
        btn1.onclick = function() {
            div1.style.display = "block";
            div2.style.display = "none";

        }
        btn2.onclick = function() {
            div1.style.display = "none";
            div2.style.display = "block";
        }
    </script>

    
<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>
    <script>
        function ExportToExcel(type, fn, dl) {
            var newDate = new Date();
            var elt = document.getElementById('show');
            var wb = XLSX.utils.table_to_book(elt, {
                sheet: "sheet1"
            });
            return dl ?
                XLSX.write(wb, {
                    bookType: type,
                    bookSST: true,
                    type: 'base64'
                }) :
                XLSX.writeFile(wb, fn || ('SRiSHTi_' + new Date().toLocaleDateString() + '_' + new Date().toLocaleTimeString() + '.' + (type || 'xlsx')));
        }

        function ExportToExcele(type, fn, dl) {
            var newDate = new Date();
            var elt = document.getElementById('events');
            var wb = XLSX.utils.table_to_book(elt, {
                sheet: "sheet1"
            });
            return dl ?
                XLSX.write(wb, {
                    bookType: type,
                    bookSST: true,
                    type: 'base64'
                }) :
                XLSX.writeFile(wb, fn || ('SRiSHTi_' + new Date().toLocaleDateString() + '_' + new Date().toLocaleTimeString() + '.' + (type || 'xlsx')));
        }

        function ExportToExcelpay(type, fn, dl) {
            var newDate = new Date();
            var elt = document.getElementById('pay');
            var wb = XLSX.utils.table_to_book(elt, {
                sheet: "sheet1"
            });
            return dl ?
                XLSX.write(wb, {
                    bookType: type,
                    bookSST: true,
                    type: 'base64'
                }) :
                XLSX.writeFile(wb, fn || ('SRiSHTi_' + new Date().toLocaleDateString() + '_' + new Date().toLocaleTimeString() + '.' + (type || 'xlsx')));
        }

        function ExportToExcelwork(type, fn, dl) {
            var newDate = new Date();
            var elt = document.getElementById('work');
            var wb = XLSX.utils.table_to_book(elt, {
                sheet: "sheet1"
            });
            return dl ?
                XLSX.write(wb, {
                    bookType: type,
                    bookSST: true,
                    type: 'base64'
                }) :
                XLSX.writeFile(wb, fn || ('SRiSHTi_' + new Date().toLocaleDateString() + '_' + new Date().toLocaleTimeString() + '.' + (type || 'xlsx')));
        }

        function ExportToExcelpp(type, fn, dl) {
            var newDate = new Date();
            var elt = document.getElementById('pp');
            var wb = XLSX.utils.table_to_book(elt, {
                sheet: "sheet1"
            });
            return dl ?
                XLSX.write(wb, {
                    bookType: type,
                    bookSST: true,
                    type: 'base64'
                }) :
                XLSX.writeFile(wb, fn || ('SRiSHTi_' + new Date().toLocaleDateString() + '_' + new Date().toLocaleTimeString() + '.' + (type || 'xlsx')));
        }

        function ExportToExcelflag(type, fn, dl) {
            var newDate = new Date();
            var elt = document.getElementById('flag');
            var wb = XLSX.utils.table_to_book(elt, {
                sheet: "sheet1"
            });
            return dl ?
                XLSX.write(wb, {
                    bookType: type,
                    bookSST: true,
                    type: 'base64'
                }) :
                XLSX.writeFile(wb, fn || ('SRiSHTi_' + new Date().toLocaleDateString() + '_' + new Date().toLocaleTimeString() + '.' + (type || 'xlsx')));
        }
    </script>
</body>

</html>