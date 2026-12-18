<?php
include 'includeAdmin/header.php';
    if(isset($_GET['id'])){
        $id=$_GET['id'];
        $query="Delete from tbl_category where id=$id";
        if(mysqli_query($con,$query)){
            echo "<script>
                alert('Category deleted successfully');
                window.location.href='category.php';
            </script>";
        }
    }
?>