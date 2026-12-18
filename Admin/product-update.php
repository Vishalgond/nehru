<?php
include 'includeAdmin/header.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "Updated from tbl_product where id=$id";
    if(mysqli_query($con,$query)){
        echo "<script>
            alert('Product Updated successfully');
            window.location.href='product.php';        
        </script>";
    }
}
?>