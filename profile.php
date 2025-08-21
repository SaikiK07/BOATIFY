<?php

include 'include/nav.php' ;

if(!isset($_SESSION['user_auth']))
{
    header('location: login.php');
}

?>
<div class="navbar-collapse mt-5" id="navbarNav">
    <div class="row">

    <div class="col-md-2 col-sm-6 mt-5 border p-5 ms-5" style="height:400px ;">
        <form action="" method="post">
        <nav class="navbar navbar-md">
            <ul class="navbar-nav">
                <button class="btn btn-light mb-4 border ps-3" id="dash" name="dash" style="height:80px ; width:220px;"><strong>Dashboard</strong></button>
                <button class="btn btn-light mb-4 border ps-3" id="booked" name="booked" style="height:80px ; width:220px;"><strong>Booked</strong></button>
                <button class="btn btn-light mb-4 border ps-3" id="update" name="update" style="height:80px ; width:220px;"><strong>Update Profile</strong></button>
            </ul>
            </nav>
        </form>
    </div>


        <div class="col-md-8 col-sm-8">
            

<?php

if (isset($_SESSION['message'])) {
    echo "<div class='alert alert-success mt-5'>" . $_SESSION['message'] . "</div>";
    unset($_SESSION['message']);
}


    if(isset($_POST['dash']))
    {
    ?>

            <div class="container mt-5 p-5">
                    <div class="text-center mt-5 p-5">
                         <h1 class="text-dark"><strong>Welcome Back,<small class="text-body-secondary fs-1"> <?php echo $_SESSION['user_data']['username']?>.</small><br><small class="text-body-secondary fs-1">We’re glad </small> to see you again! <br><small class="text-body-secondary fs-1">Let’s make </small>the most of today!</strong></h1>
                    </div>
            </div>
    
    <?php
    }

    ?>


<?php include 'profile/booked.php'?>

<?php include 'profile/profileupdate.php'?>

    </div>
</div>



<?php include 'include/footer.php' ?>