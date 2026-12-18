<?php
ob_start();
$con = mysqli_connect('localhost','root','','sell_product');
session_start();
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
                                <?php if(!isset($_SESSION['type'])){
                                ?>
                                <div class="container-fluid">
                                    <a class="navbar-brand text-white" href="signup.php">Signup</a>
                                    <a class="navbar-brand text-white" href="login.php">Login</a>
                                </div>
                                <?php 
                                    }else{
                                        echo "";
                                    }?>
                            </div>
                </nav>
            </div>
            <!-- second header start -->
            <div class="col-lg-12  bg-success  text-dark bg-opacity-50">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light ">
                    <div class="container-fluid">
                        <a class="navbar-brand" href="#"><img src="images/sale-bazarlogo.png"class=" px-3" height="45px" width="90px" alt=""></a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                            aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav ms-auto ">
                                <li class="nav-item px-4">
                                    <a class="nav-link" aria-current="page" href="index.php"><i
                                            class="fa-solid pe-2 fa-house"></i>Home</a>
                                </li>
                                <li class="nav-item px-4">
                                    <a class="nav-link" href="about-us.php"><i class="fa-solid pe-2 fa-address-card"></i>About
                                        us</a>
                                </li>
                                <li class="nav-item px-4">
                                    <a class="nav-link" href="contact.php"><i
                                            class="fa-solid pe-2 fa-id-badge"></i>Contact us</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="category.php" role="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="fa-solid pe-2 fa-table-list"></i>Categories
                                    </a>
                                    <ul class="dropdown-menu">
                                        <?php
                                        $catquery = "Select id,category from tbl_category";
                                        $catdata = mysqli_query($con,$catquery);
                                        if(mysqli_num_rows($catdata)>0){
                                            while($cat = mysqli_fetch_assoc($catdata)){
                                        
                                        ?>
                                        <li><a class="dropdown-item" href="category.php?id=<?= $cat['id']?>"><?= $cat['category']?></a></li>
                                        <?php
                                            }
                                        }
                                        ?>
                                    </ul>
                                </li>
                                <?php if(isset($_SESSION['type']) && ($_SESSION['type']=='seller' || $_SESSION['type']=='buyer')){
                                ?>
                                <li class="nav-item px-4">
                                    <a class="nav-link" href="account.php"><i
                                            class="fa-solid pe-2 fa-id-badge"></i>Account</a>
                                </li>
                                <?php
                                }?>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
            <!-- second header end -->
        </div>
    </header>
    <!-- first header end -->