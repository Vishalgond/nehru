<?php include 'include/header.php';
$catid = isset($_GET['id']) ? $_GET['id'] :'';
$catname='';
$singlecatquery = "Select id,category from tbl_category where id=$catid";
$singlecatdata = mysqli_query($con,$singlecatquery);
if(mysqli_num_rows($singlecatdata)>0){
  while($singlecat = mysqli_fetch_assoc($singlecatdata)){
    $catname=$singlecat['category'];
  }
}
    
?>

<main>
  <div class="tab-content" id="pills-tabContent">
    <!-- table start -->
    <div class="tab-pane fade active show" role="tabpanel" aria-labelledby="pills-tables-tab" tabindex="0">
      <div class="col-lg-12 container-fluid">
        <section class="hero-section">
          <img src="images/product1.webp" alt="Hero Image">
          <div class="hero-text">
          <h1><?= $catname;?></h1>
          </div>
        </section>
        <div class="row py-5">
        <?php 
          $prodquery = "Select * from tbl_product where category='$catname'";
          $proddata = mysqli_query($con,$prodquery);
          if(mysqli_num_rows($proddata)>0){
              while($prod = mysqli_fetch_assoc($proddata)){
                $id = $prod['seller_id'];
                $sellerquery = "Select phone from users where id=$id";  
                $sellerdata = mysqli_query($con,$sellerquery);
                $sellerid = mysqli_fetch_assoc($sellerdata);
          ?>
          <div class="col-lg-3">
            <div class="card" style="width: 18rem;">
              <img src="Admin/productimg/<?= $prod['image']?>" class="card-img-top" alt="...">
              <div class="card-body">
                <h6 class="card-title"><?= $prod['product_name']?></h6>
                <p class="text-danger">INR <?= $prod['price']?></p>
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
    </div>
    <!-- table end --> 
  </div>
</main>
<?php include 'include/footer.php'?>