<?php
include 'includeAdmin/header.php';
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $query = "Delete from contact where id=$id";
    if(mysqli_query($con,$query)){
        echo "<script>
            alert('Contact deleted successfully');
            window.location.href='contact.php';        
        </script>";
    }
}
?>