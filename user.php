<?php
if (isset($_SESSION['login'])) {

    $name = $_SESSION['name'];
?>

<a class="nav-link active" aria-current="page" href="./profile.php"><span><?php echo $name; ?></span></a>

<?php } else {?>

    <a href="./login.php" class="nav-link"><span>Register</span></a>
<?php }?>