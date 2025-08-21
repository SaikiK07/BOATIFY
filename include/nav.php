<?php

include 'include/config.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>boatify</title>
    <link href="include/css/bootstrap.css" rel="stylesheet">
    <link rel="stylesheet" href="include/css/styles.css" type="text/css">
    <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.2/angular.min.js"></script>
</head>
<body class="bg-transparent">
    <nav class="navbar navbar-expand-lg fixed-top navbar-dark bg-dark">
        <a href="index.php" class="navbar-brand ms-3">Boatify</a>
        <button class="navbar-toggler collapsed me-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="aboutus.php">About Us</a></li>
                <li class="nav-item"><a class="nav-link" href="boat.php">Boats</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>


                <?php if (isset($_SESSION['user_auth'])) :?>
                <div class="dropdown ms-5">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        Profile
                    </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                    <li><a class="dropdown-item" href="profile.php">View Profile</a></li>
                    <li><a class="dropdown-item" href="logout.php">LogOut</a></li>
                </ul>
                </div>
                <?php endif?>

                <?php if (isset($_SESSION['user_auth2'])) :?>
                <div class="dropdown ms-5">
                    <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        Profile
                    </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1" style="min-width: 70px">
                    <li><a class="dropdown-item" href="admin.php" >DashBoard</a></li>
                    <li><a class="dropdown-item" href="logout.php">LogOut</a></li>
                </ul>
                </div>
                <?php endif?>



            </ul>
            <?php if (!isset($_SESSION['user_auth']) && !isset($_SESSION['user_auth2'])) : ?>
            <a href="login.php" class="btn btn-primary ms-5 me-3">Login</a>
            <?php endif; ?>
        </div>

    </nav>
