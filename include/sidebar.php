<div class="col-lg-2 bg-success p-5">
    <div class="d-grid gap-2">
        <a href='account.php'><button class="btn btn-primary" type="button">Profile</button></a>
        <?php
        if($_SESSION['type']=='seller'){
        ?>
        <a href='product.php'><button class="btn btn-primary" type="button">Product</button></a>
        <a href='address-list.php'><button class="btn btn-primary" type="button">Address</button></a>
        <?php 
        }?>
        <a href='logout.php'><button class="btn btn-primary" type="button">Logout</button></a>
    </div>
</div>