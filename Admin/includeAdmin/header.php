<?php
include 'config.php';
session_start();
if($_SESSION['type']!='admin'){
    header('Location:../login.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Project</title>
    <!-- css links -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/all.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/owl.theme.default.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <!-- first header start -->
    <header class="container-fluid">
        <div class="row">
            <div class="col-lg-12 bg-secondary">
                <nav class="navbar bg-secondary">
                    <div class="container">
                        <a class="navbar-brand text-white fs-6">(686) 645-1044</a>
                        <div class="dropdown">
                            <nav class="navbar navbar-expand-lg">
                                <!-- <div class="container-fluid">
                                    <a class="navbar-brand text-white" href="signup.php">logout</a>
                                    
                                </div> -->
                        </div>
                </nav>
            </div>
            <!-- second header start -->
            <div class="col-lg-12  bg-success  text-dark bg-opacity-50">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light ">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="#"><img src="images/sale-bazarlogo.png"  class=" px-3" height="45px" width="90px" alt=""></a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav ms-auto ">
                                <li class="nav-item px-3">
                                    <a class="nav-link" aria-current="page" href="index.php"><i
                                            class="fa-solid pe-2 fa-house"></i>Dashbord</a>
                                </li>
                                <li class="nav-item px-3">
                                    <a class="nav-link" href="user.php"><i class="fa-solid pe-2 fa-address-card"></i>User</a>
                                </li>
                                <li class="nav-item px-3">
                                    <a class="nav-link" href="category.php"><i
                                            class="fa-solid pe-2 fa-id-badge"></i>Categories</a>
                                </li>
                                <li class="nav-item px-3">
                                    <a class="nav-link" href="address.php"><i
                                            class="fa-solid pe-2 fa-id-badge"></i>Address</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link" href="product.php" role="button">
                                        <i class="fa-solid pe-2 fa-table-list"></i>Product
                                    </a>
        
                                </li>
                                <li class="nav-item px-3">
                                    <a class="nav-link" href="contact.php"><i
                                            class="fa-solid pe-2 fa-id-badge"></i>Contact</a>
                                </li>
                                <li class="nav-item px-3">
                                    <a class="nav-link" href="logout.php"><i class="fa-solid pe-2 fa-arrow-right-from-bracket"></i>Logout</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
            <!-- second header end -->
        </div>
    </header>
    <!-- first header end -->