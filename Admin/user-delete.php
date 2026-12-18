<?php
include 'includeAdmin/header.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "Delete from users where id=$id";
    if(mysqli_query($con,$query)){
        echo "<script>
            alert('Users deleted successfully');
            window.location.href='user.php';        
        </script>";
    }
}
?>