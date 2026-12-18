<?php
include 'includeAdmin/header.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "Delete from tbl_product where id=$id";
    if(mysqli_query($con,$query)){
        echo "<script>
            alert('Product deleted successfully');
            window.location.href='product.php';        
        </script>";
    }
}
?>