<?php
session_start();
if(!isset($_SESSION['type'])){
    echo "<script>
            window.loaction.href='../login.php';
        </script>";
}
session_destroy();
header('Location:../login.php');
?>