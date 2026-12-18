    <!-- footer section start -->
    <footer class="footer container-fluid bg-success text-dark bg-opacity-50">
        <div class="container ">
            <img src="images/sale-bazarlogo.png" alt="" class="logo p-3" height="100px" width="150px">
            <div class="row">
                <div class="col-lg-3">
                    <ul type="none">
                        <h5>Useful links</h5>
                        <li><a class="footer-text1 text-white text-decoration-none" href="index.php">Home</a></li>
                        <li><a class="footer-text1 text-white text-decoration-none" href="about-us.php">About us</a></li>
                        <li ><a class="footer-text1 text-white text-decoration-none" href="contact.php">Contact us</a></li>
                        <li ><a class="footer-text1 text-white text-decoration-none" href="signup.php">Sign Up</a></li>
                        <li ><a class="footer-text1 text-white text-decoration-none" href="login.php">Login</a></li>
                        
                    </ul>


                </div>
                <div class="col-lg-3">
                    <ul type="none">
                        <h5>Categories</h5>
                        <?php
                        $catquery = "Select * from tbl_category";
                        $cat = mysqli_query($con,$catquery);
                        if(mysqli_num_rows($cat)){
                            while($category = mysqli_fetch_assoc($cat)){
                    ?>
                        <li ><a class="footer-text1 text-white text-decoration-none" href="category.php?id=<?= $category['id']?>"><?= $category['category']?></a></li>
                        <?php }
                        }?>
                    </ul>

                </div>
                <div class="col-lg-3">
                    <h6 class="heading4 fs-6 pb-2">Subscribe us:<img src="images/facebook.jpeg"
                            class="rounded-circle px-1" height="30px" width="40px" alt=""><img
                            src="images/pinterest.jpeg" class="rounded-circle px-1" height="30px" width="40px" alt=""><img
                            src="images/x.jpeg" class="rounded-circle px-1" height="30px" width="40px" alt="">
                    </h6>
                    <h6 class="heading2">Download App on Mobile:</h6>
                    <p class="paragraph">15% discount on your first purchase</p>
                    <img src="images/google-play.svg" alt="" height="30px">
                    <img src="images/app-store.svg" alt="" height="30px">
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-2"></div>
                <div class="col-lg-8">
                    <p class="bottom-footer text-center">SALE BAZAR © 2024 CREATED BY SALE BAZAR.COM</p>
                </div>
                <div class="col-lg-2"></div>
            </div>
        </div>
    </footer>
    <!-- footer section end -->

    <!-- js links -->
    <script src="js/jquery.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/all.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/custom.js"></script>

</body>

</html>