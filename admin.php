<?php

 include 'include/nav.php' ;

if(!isset($_SESSION['user_auth2']))
{
    header('location: login.php');
}

?>




<div class="navbar-collapse mt-5" id="navbarNav">
    <div class="row">

    <div class="col-2 mt-5 border p-5 ms-5" style="height:500px ;">
        <form action="" method="post">
            <ul class="navbar-nav">
                <button class="btn btn-light mb-4 border ps-3" id="dash" name="dash" style="height:80px ;"><strong>Dashboard</strong></button>
                <button class="btn btn-light mb-4 border ps-3" id="boats" name="boats" style="height:80px ;"><strong>Boats</strong></button>
                <button class="btn btn-light mb-4 border ps-3" id="records" name="records" style="height:80px ;"><strong>User Record</strong></button>
                <button class="btn btn-light mb-4 border ps-3" id="bookrecords" name="bookrecords" style="height:80px ;"><strong>Booking Record</strong></button>
            </ul>
        </form>
    </div>

    <div class="col-8">

    <?php

if (isset($_SESSION['message1'])) {
    echo "<div class='alert alert-success mt-5'>" . $_SESSION['message1'] . "</div>";
    unset($_SESSION['message1']);
}

    if(isset($_POST['dash']))
    {
    ?>

            <div class="container mt-5 p-5">
                    <div class="text-center mt-5 p-5">
                         <h1 class="text-dark"><strong>Welcome Back,<small class="text-body-secondary fs-1"> Admin.</small><br><small class="text-body-secondary fs-1">Let’s Make </small> Today Productive! </strong></h1>
                    </div>
            </div>
    
    <?php
    }

    ?>

<?php include 'include/admin/boatadd.php'?>

<?php include 'include/admin/boatupdate.php'?>


<?php include 'include/admin/boatdetail.php'?>



<?php include 'include/admin/record.php'?>

<?php include 'include/admin/adbook.php'?>

    </div>
   
    </div>      
</div>  

<?php include 'include/footer.php' ?>