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
$pnameerr = $priceerr=$modelerr=$yearerr=$branderr='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(empty($_POST['village'])){
        $pnameerr = "Please enter your village";
    }elseif(empty($_POST['city'])){
        $priceerr = "Please enter your city";
    }elseif(empty($_POST['district'])){
        $modelerr = "Please enter your district";
    }elseif(empty($_POST['state'])){
        $yearerr = "Please enter your state";
    }elseif(empty($_POST['pin'])){
        $branderr = "Please enter your pin code";
    }else{
        $pname = $_POST['village'];
        $price = $_POST['city'];
        $model = $_POST['district'];
        $year = $_POST['state'];
        $brand = $_POST['pin'];
        $query = "insert into 
        address(village,city,district,state,pin,userid) 
        values('$pname','$price','$model','$year','$brand',$sellerid)";
        if(mysqli_query($con,$query)){
            echo "<script>
                alert('Address Added successfully');
                window.location.href='address.php';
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
            <h1 class="text-center py-4 text-primary">Add Address</h1>
            <form action="" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label">Village/Town</label>
                    <input type="text" class="form-control" name="village">
                    <small class="text-danger"><?php echo $pnameerr;?></small>
                </div>
                <div class="mb-3">
                    <label class="form-label">City</label>
                    <input type="text" class="form-control" name="city">
                    <small class="text-danger"><?php echo $priceerr;?></small>

                </div>
                <div class="mb-3">
                    <label  class="form-label">District</label>
                    <input type="text" class="form-control" name="district">
                    <small class="text-danger"><?php echo $modelerr;?></small>

                </div>
                <div class="mb-3">
                    <label class="form-label">State</label>
                    <input type="text" class="form-control" name="state">
                    <small class="text-danger"><?php echo $yearerr;?></small>

                </div>
                <div class="mb-3">
                    <label class="form-label">Pin Code</label>
                    <input type="text" class="form-control" name="pin">
                    <small class="text-danger"><?php echo $branderr;?></small>

                </div>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
            </div>
        </div>
    </div>
</section>
</main>