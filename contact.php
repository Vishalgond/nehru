    <?php include 'include/header.php';
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $message = $_POST['message'];
        $sql = "Insert into contact(name,email,comment) values('$name','$email','$message')";
        if(mysqli_query($con,$sql)){
            echo "<script>
                    alert('Your message sended succssfully');
                    window.location.href='contact.php';
                </script>";
        }
    }
    ?>
    <!-- main section stert -->
    <main class="">
        <!-- hero section start -->
        <section class="contact-bg-img">
            <div class="container">
                <div class="row ">
                    <div class="col-lg-12 bgimg">

                        <nav aria-label="breadcrumb ">
                            <ol class="breadcrumb mt-5">
                                <li class="breadcrumb-item active fs-1 mt-5" aria-current="page">Contact us</li>
                            </ol>
                            <ol class="breadcrumb ">
                                <li class="breadcrumb-item text-light lb-text"><a href="/">Home</a></li>
                                <li class="breadcrumb-item text-light lb-text"><a href="#">Library</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </section>
        <!-- hero section end -->

        <section class="section2 ">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 mt-5">
                        <img src="images/sc2.png" class="rounded" alt="..." height="300" width="300">
                    </div>
                    <div class="col-lg-3 mt-5">
                        <h2 class="m-4">Milano</h2>
                        <p class="px-4">Piazzale Ferrara
                            <br> Via Mincio, 4, 20139
                        </p>
                        <h6 class="px-4">Monday – Friday 09:00 – 17:00</h6>
                        <h6 class="px-3">xtemos@gmail.com
                            <br> (686) 492-1044
                        </h6>
                    </div>
                    <div class="col-lg-3 mt-5">
                        <img src="images/sc1.png" class="rounded" alt="..." height="300" width="300">
                    </div>
                    <div class="col-lg-3 mt-5">
                        <h2 class="m-4">Torino</h2>
                        <p class="px-4">Shopville Le Gru
                            <br>Via Chisola, 5, 10126
                        </p>
                        <h6 class="px-4">Monday – Friday 09:00 – 17:00</h6>
                        <h6 class="px-3">xtemos@gmail.com
                            <br>(686) 492-1044
                        </h6>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- main section end -->

    <!-- form and acordin section start -->
    <section class="section3">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 contact-text my-5">
                    <h3 class="h4 mt-4">Send a message</h3>
                    <div class="row">
                        <div class="col">
                            <form action="" method="post">
                                <div class="mb-3  mt-4">
                                    <input type="text" class="form-control" id="formGroupExampleInput"
                                        placeholder="Name" required name="name">
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" id="formGroupExampleInput2"
                                        placeholder="Email id" name="email">
                                </div>
                                <div class="form-floating">
                                    <h6 class="h6">Write your message here....</h6>
                                    <textarea class="form-control1 mb-3" name="message" id="floatingTextarea2"
                                        style="height: 100px"></textarea>
                                </div>
                                <div class="d-grid gap-2">

                                    <button class="b1" type="submit">Submit</button>
                                </div>
                            </form>

                        </div>




                    </div>
                </div>
                <div class="col-lg-6 mt-4">
                    <h3 class="h4 mt-4 px-4">Frequently asked questions</h3>
                    <div class="container">
                        <div class="row">
                            <div class="accordion mt-4" id="accordionExample">
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button fs-6" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne" aria-expanded="true"
                                            aria-controls="collapseOne">
                                            My order hasn't arrived yet. Where is it?
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            A seemingly elegant design can quickly begin to bloat with unexpected content
                                             or break under the weight of actual activity. Fake data can ensure a nice looking 
                                             layout but it doesn’t reflect what a living, breathing application must endure. Real data does.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed fs-6" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                            aria-expanded="false" aria-controls="collapseTwo">
                                            Do you delivern on public holidays?
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            Websites in professional use templating systems. Commercial publishing platforms
                                             and content management systems ensure that you can show different text, different
                                              data using the same template. When it’s about controlling hundreds of articles,
                                               product pages for web shops.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed fs-6" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            Do you deliver to my postcode?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            If the copy becomes distracting in the design then you are doing something wrong or 
                                            they are discussing copy changes. It might be a bit annoying but you could tell them that
                                             that discussion would be best suited for another time. At worst the discussion is at least 
                                             working towards the final goal of your site where questions about lorem ipsum don’t.
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed fs-6" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            Is next-day deliver available on all orders?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            A seemingly elegant design can quickly begin to bloat with unexpected content 
                                            or break under the weight of actual activity. Fake data can ensure a nice looking 
                                            layout but it doesn’t reflect what a living, breathing application must endure. Real data does
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header">
                                        <button class="accordion-button collapsed fs-6" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseThree"
                                            aria-expanded="false" aria-controls="collapseThree">
                                            Do I need to be there to sign for delivery?
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            Websites in professional use templating systems. Commercial publishing 
                                            platforms and content management systems ensure that you can show different 
                                            text, different data using the same template. When it’s about controlling hundreds 
                                            of articles, product pages for web shops.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    </section>
    <!-- form and acordin section end -->

    <!-- map section start -->

    <section class="map">
        <div class="container-fluid p-5">
            <div class="row">
                <div class="col-lg-12">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3562.554938338835!2d82.19993867449911!3d26.
                    758575166699288!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x399a07d8eb5fd27f%3A0xcfbbc5e4bb9f9b2d!2s
                    Techsima%20Solution%20Private%20Limited!5e0!3m2!1sen!2sin!4v1726486006049!5m2!1sen!2sin"
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>

            </div>
        </div>
    </section>

    <!-- map section end -->
    <!-- text section start -->
    <section class="section4 ">
        <div class="container">
            <div class="row ">
                <div class="col-lg-12 mt-5">
                    <h3>Online store with a wide selection of furniture and decor</h3>
                    <p>Furniture is an invariable attribute of any room. It is they who give it the right atmosphere,
                        making the space cozy and comfortable, creating favorable conditions for productive work or
                        helping to relax after a hard day. More and more often, customers want to place an order in an
                        online store, when you can sit down at the computer in your free time, arrange the furniture in
                        the photo and calmly buy the furniture you like. The online store has a large catalog of
                        furniture: both home and office furniture are available.</p>
                    <h3>Furniture production is a modern form of art</h3>
                    <p>Furniture manufacturers, as well as manufacturers of other home goods, are full of amazing
                        offers: we
                        often come across both standard mass-produced products and unique creations – furniture from
                        professional
                        craftsmen, which will be appreciated by true connoisseurs of beauty. We have selected for you
                        the best models
                        from modern craftsmen who managed to ingeniously combine elegance, quality and practicality in
                        each product unit.
                        Our assortment includes products from proven companies. Who for many years of continuous joint
                        work did not give
                        reason to doubt their reliability and honesty. All of them guarantee the high quality of their
                        products, excellent operational characteristics, attracti</p>
                    <input type="submit" value="Read More" class="btn m-3">
                </div>

            </div>
    </section>
    <!-- text section end -->
<?php include 'include/footer.php'?>