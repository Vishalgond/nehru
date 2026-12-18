<?php
    include('include/header.php');
?>
   <main class="bg-body-tertiary">
        <!-- slider section start -->
        <div class="">
            <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="images/nav1.jpg" class="d-inline w-100" height="450px" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="images/nav2.jpg" class="d-inline w-100" height="450px" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="images/nav3.jpg" class="d-inline w-100" height="450px" alt="...">
                    </div>
                </div>
            </div>
        </div>
        <!-- slider section end -->

        <!-- Categories section start -->
        <section class="category bg-body-tertiary">
            <div class="container section1 ">
                <h2 class="text py-4 text-center">Our Categories</h2>
                <p class="text text-center">Lots of new products and product collections</p>

                <div class="row ">
                    <?php
                        $catquery = "Select * from tbl_category Limit 4";
                        $cat = mysqli_query($con,$catquery);
                        if(mysqli_num_rows($cat)){
                            while($category = mysqli_fetch_assoc($cat)){
                    ?>
                    <div class="col-lg-3 text-center cir" style="position: relative;">
                        <img src="Admin/categoryimg/<?= $category['image']?>" alt="image-fluid" height="250px" width="250px"
                            class="rounded-circle cie-image">
                        <a href="category.php?id=<?= $category['id']?>" type="button" class="btn btn-primary cat-btn1">
                            <?= $category['category']?>
                        </a>

                    </div>
                    <?php
                            }
                        }
                    ?>
                </div>
            </div>
        </section>
        <!-- Categories section end -->

        <!-- main content area start -->
        <section class="area">
            <div class="container">
                <h3 class="mt-5 text-center">Weekly bestsellers</h3>
                <div class="row">
                    <?php
                        $productquery = "Select * from tbl_product Limit 8";
                        $product = mysqli_query($con,$productquery);
                        if(mysqli_num_rows($product)){
                            while($prod = mysqli_fetch_assoc($product)){
                                $id = $prod['seller_id'];
                                $sellerquery = "Select phone from users where id=$id";  
                                $sellerdata = mysqli_query($con,$sellerquery);
                                $sellerid = mysqli_fetch_assoc($sellerdata);
                    ?>
                    <div class="col-lg-3 mt-5">
                        <div class="card" style="width: 17rem;">
                            <img src="Admin/productimg/<?php echo $prod['image']?>" class="card-img-top" alt="...">
                            <div class="card-body">
                                <a href="#" class="card-title fs-5"><?php echo $prod['product_name']?></a>
                                <p class="text-danger">INR<?php echo $prod['price']?></p>
                            
                                <a href='<?= isset($_SESSION['type']) ? "tel:".$sellerid['phone'] : "login.php"?>' class="btn bg-warning">Call to Seller</a>
                            </div>
                        </div>
                    </div>
                    <?php       
                        }
                    }
                    ?>
                </div>
            </div>
        </section>


        <!-- main content area end -->



    </main>

    <!-- product section start -->

    <section class="bg-body-tertiary">
        <div class="container">
            <h3 class="text-center py-4">Product collections</h3>
            <p class="text-center py-3">Explore product collections from our vendors</p>
            <div class="row">
                <div class="col-lg-3">
                    <img src="images/product1.webp" class="img1" alt="" height="270px" width="300px">
                </div>
                <div class="col-lg-3">
                    <img src="images/product2.webp" class="img1" alt="" height="420px" width="300px">
                </div>
                <div class="col-lg-3">
                    <video src="images/product3.mp4" class="img1" height="335px" width="300px" controls autoplay
                        muted></video>
                </div>
                <div class="col-lg-3">
                    <div class="box">
                        <h4 class="text-center p-3">HÄLLAN</h4>
                        <p class="text-center">The new common language will be more simple and regular than
                            the
                            existing languages</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="bg-body-tertiary">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <img src="images/product4.webp" class="img2" alt="" height="350px" width="300px">
                </div>
                <div class="col-lg-3">
                    <div class="box1 my-3">
                        <h4 class="text-center p-3">GLADØM</h4>
                        <p class="text-center">The new common language will be more simple and regular than the
                            existing languages</p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <img src="images/product5.webp" class="img3" alt="" height="270px" width="300px">
                </div>
                <div class="col-lg-3">
                    <img src="images/product6.webp" class="img4" alt="" height="420px" width="300px">
                </div>
            </div>
        </div>
    </section>
    <!-- product section end -->

    <!-- furniture-collection section start -->

    <section class="bg-body-tertiary">
        <div class="container">
            <h3 class="paragraph1">Furniture collection of the week</h3>
            <p>The most popular products from the collection</p>
            <div class="row">
                <div class="col-lg-7">
                    <div class="row">
                        <div class="col-lg-4">
                            <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="images/product1.webp" class="d-inline" height="300px" width="240px"
                                            alt="...">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/product5.webp" class="d-inline" height="300px" width="240px"
                                            alt="...">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/product4.webp" class="d-inline" height="300px" width="240px"
                                            alt="...">
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="images/product2.webp" class="d-inline" height="300px" width="240px"
                                            alt="...">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/product5.webp" class="d-inline" height="300px" width="240px"
                                            alt="...">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/product4.webp" class="d-inline" height="300px" width="240px"
                                            alt="...">
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="images/product1.webp" class="d-inline" height="300px" width="240px"
                                            alt="...">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/product5.webp" class="d-inline" height="300px" width="240px"
                                            alt="...">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="images/product4.webp" class="d-inline" height="300px" width="240px"
                                            alt="...">
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <img src="images/furniture-collection.webp" class="collection" alt="" width="100%">
                </div>
            </div>
        </div>
    </section>
    <!-- furniture-collection section end -->

    <!-- choose-furniture start-->
    <section class="bg-body-tertiary">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <h2 class="chair">Rules for choosing furniture</h2>
                    <img src="images/furniture-choosing.webp" class=" card-img-top1 bg-body-tertiary" alt=""
                        height="400px" width="400px">
                </div>
                <div class="col-lg-7">
                    <h4 class=" paragraph2 mt-5">Whether living on your own or with a family, your living room is an
                        important space</h4>
                    <p>This room is where your family spends time together, and it is the room most
                        of
                        your guests will spend the majority
                        of their time in. Choosing furniture that creates a pleasant, welcoming appearance while
                        holding up against the wear
                        and tear of everyday life is the key in getting this space to work for your needs.</p>
                    <p class="fs-5">.Choose items in a single color scheme and style</p>
                    <p class="fs-5">.Consider the area of the room</p>
                    <p class="fs-5">.Do not buy unnecessary pieces of furniture</p>
                </div>
            </div>
        </div>
    </section>
    <!-- choose-furniture end-->

    <!--artical section start-->

    <section class="bg-body-tertiary">
        <div class="container">
            <div class="row">
                <h2 class="py-5 text-center">Our Articles</h2>
                <div class="col-lg-3">
                    <div class="card">
                        <img src="images/product2.webp" class="card-img-top" alt="...">
                        <div class="card-body">
                            <p class="text-center">Gaming Laptop / 14 nov 2022</p>
                            <h5 class="card-title">Best Gaming Laptop Models</h5>
                            <p class="card-text">At solmen va esser necessi far uniform grammatica,
                                pronunciation e plu sommun paroles. Ma quande</p>
                            <a href="#" class="text-decoration-none">Countinue Reading....</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card">
                        <img src="images/product5.webp" class="card-img-top" alt="...">
                        <div class="card-body">
                            <p class="text-center">Hi-Fi,Sound / 14 nov 2022</p>
                            <h5 class="card-title">How to choose a Hi-Fi stereo system</h5>
                            <p class="card-text">Nullam dictum felis eu pede mollis pretium. Integer
                                tincidunt.
                                Cras dapibus. Vivamus elementum semper</p>
                            <a href="#" class="text-decoration-none">Countinue Reading....</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card">
                        <img src="images/product6.webp" class="card-img-top" alt="...">
                        <div class="card-body">
                            <p class="text-center">Keyboards / 11 nov 2020</p>
                            <h5 class="card-title">Logitech POP keys</h5>
                            <p class="card-text">Maecenas nec odio et ante tincidunt tempus. Donec vitae
                                sapien
                                ut libero venenatis faucibus. Nullam quis ante. Etiam sit amet orci eget
                                eros</p>
                            <a href="#" class="text-decoration-none">Countinue Reading....</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="card">
                        <img src="images/product4.webp" class="card-img-top" alt="...">
                        <div class="card-body">
                            <p class="text-center">cameras / 11 nov 2020</p>
                            <h5 class="card-title">Cameras for Street Photography</h5>
                            <p class="card-text">At solmen va esser necessi far uniform grammatica,
                                pronunciation e plu sommun paroles. Ma quande</p>
                            <a href="#" class="text-decoration-none">Countinue Reading....</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--artical section end-->

    <!-- video section start -->
    <section class="bg-body-tertiary">
        <div class="container p-4">
            <div class="row">
                <div class="col-lg-1"></div>
                <div class="col-lg-10">
                    <video src="images/Video.mp4" autoplay controls muted class="video rounded-circle mx-5"
                        height="600px" width="900px"></video>
                </div>
                <div class="col-lg-1"></div>
            </div>
        </div>
    </section>

    <!-- video section end -->

    <section class="bg-body-tertiary">
        <div class="container py-3">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="my-4">Online store with a wide selection of furniture and decor</h3>
                    <p class="my-3 fs-6">Furniture is an invariable attribute of any room. It is they who
                        give
                        it the right atmosphere, making the space cozy and comfortable,
                        creating favorable conditions for productive work or helping to relax after a hard
                        day.
                        More and more often, customers want to place
                        an order in an online store, when you can sit down at the computer in your free
                        time,
                        arrange the furniture in the photo and calmly buy the furniture you like. The online
                        store has a large catalog of furniture: both home and office furniture are
                        available.
                    </p>
                    <input type="submit" value="Read More" class="btn">
                </div>
            </div>
        </div>
    </section>
</main>
<?php
    include('include/footer.php');
?>
