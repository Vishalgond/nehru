<?php
include 'includeAdmin/header.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "Delete from address where id=$id";
    if(mysqli_query($con,$query)){
        echo "<script>
            alert('Address deleted successfully');
            window.location.href='address-list.php';        
        </script>";
    }
}
?>