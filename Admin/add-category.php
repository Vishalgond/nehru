<?php include('includeAdmin/header.php');
$categoryerr = $imageerr='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(empty($_POST['category'])){
        $categoryerr = "Please enter your category";
    }elseif(empty($_FILES['image']['name'])){
        $imageerr = "Please enter your product image";
    }else{
        $category = $_POST['category'];
        $imagename = $_FILES['image']['name'];
        $imagetmpname = $_FILES['image']['tmp_name'];
        move_uploaded_file($imagetmpname,'categoryimg/'.$imagename);
        $query = "insert into tbl_category(category,image) 
        values('$category','$imagename')";
        if(mysqli_query($con,$query)){
            echo "<script>
                alert('Category Added successfully');
                window.location.href='category.php';
            </script>";
        }
    }
}
?>
<section class="py-5">
    <div class="container">
        <div class="row">
            <h1 class="text-center py-4 text-primary">Add Category</h1>
            <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" class="form-control" name="category">
                <small class="text-danger"><?php echo $categoryerr;?></small>
            </div>
            <div class="mb-3">
                <label class="form-label">Image</label>
                <input type="file" class="form-control" name="image">
                <small class="text-danger"><?php echo $imageerr;?></small>

            </div>
            <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
        </div>
    </div>
</section>
<?php include('includeAdmin/footer.php')  ?>