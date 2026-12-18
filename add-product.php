<?php include 'include/header.php';
if(isset($_SESSION['type'])){
    if($_SESSION['type']!='seller'){
        echo "<script>
            window.location.href='account.php';
        </script>";
    }
}else{
    echo "<script>
            window.location.href='login.php';
        </script>";
}
$sellerid = $_SESSION['id'];
$categoryerr = $pnameerr = $priceerr=$modelerr=$yearerr=$branderr=$imageerr='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(empty($_POST['category'])){
        $categoryerr = "Please enter your category";
    }elseif(empty($_POST['product_name'])){
        $pnameerr = "Please enter your product name";
    }elseif(empty($_POST['price'])){
        $priceerr = "Please enter your product price";
    }elseif(empty($_POST['model'])){
        $modelerr = "Please enter your product model";
    }elseif(empty($_POST['model_year'])){
        $yearerr = "Please enter your product model year";
    }elseif(empty($_POST['brand'])){
        $branderr = "Please enter your product brand";
    }elseif(empty($_FILES['image']['name'])){
        $imageerr = "Please enter your product image";
    }else{
        $category = $_POST['category'];
        $pname = $_POST['product_name'];
        $price = $_POST['price'];
        $model = $_POST['model'];
        $year = $_POST['model_year'];
        $brand = $_POST['brand'];
        $desc = $_POST['desc'];
        $imagename = $_FILES['image']['name'];
        $imagetmpname = $_FILES['image']['tmp_name'];
        move_uploaded_file($imagetmpname,'Admin/productimg/'.$imagename);
        $query = "insert into 
        tbl_product(product_name,price,model,model_year,brand,category,image,description,seller_id) 
        values('$pname','$price','$model','$year','$brand','$category','$imagename','$desc',$sellerid)";
        if(mysqli_query($con,$query)){
            echo "<script>
                alert('Product Added successfully');
                window.location.href='product.php';
            </script>";
        }
    }
}
?>
<main>
    <section>
    <div class="container-fluid">
        <div class="row">
            <?php include 'include/sidebar.php'?>
            <div class="col-lg-10 p-5">
            <h1 class="text-center py-4 text-primary">Add Product</h1>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="category" id="" class="form-control">
                    <option value="">--Select Category--</option>
                    <?php
                        $catquery = "Select id,category from tbl_category";
                        $catdata = mysqli_query($con,$catquery);
                        if(mysqli_num_rows($catdata) > 0){
                            while($cat = mysqli_fetch_assoc($catdata)){
                        
                    ?>
                    <option value="<?= $cat['category']; ?>"><?= ucfirst($cat['category']);?></option>
                    <?php
                            
                        }
                    }
                    ?>
                </select>
                <small class="text-danger"><?php echo $categoryerr;?></small>
             </div>
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" name="product_name">
                    <small class="text-danger"><?php echo $pnameerr;?></small>

                </div>
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="text" class="form-control" name="price">
                    <small class="text-danger"><?php echo $priceerr;?></small>

                </div>
                <div class="mb-3">
                    <label  class="form-label">Model</label>
                    <input type="text" class="form-control" name="model">
                    <small class="text-danger"><?php echo $modelerr;?></small>

                </div>
                <div class="mb-3">
                    <label class="form-label">Model Year</label>
                    <input type="text" class="form-control" name="model_year">
                    <small class="text-danger"><?php echo $yearerr;?></small>

                </div>
                <div class="mb-3">
                    <label class="form-label">Brand</label>
                    <input type="text" class="form-control" name="brand">
                    <small class="text-danger"><?php echo $branderr;?></small>

                </div>
                <div class="mb-3">
                    <label class="form-label">Image</label>
                    <input type="file" class="form-control" name="image">
                    <small class="text-danger"><?php echo $imageerr;?></small>

                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" rows="3" name="desc"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
            </div>
        </div>
    </div>
</section>
</main>