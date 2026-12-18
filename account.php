<?php include 'include/header.php';
if(!isset($_SESSION['type'])){
    echo "<script>
            window.location.href='login.php';
        </script>";
}
?>
<main>
    <section>
    <div class="container-fluid">
        <div class="row">
            <?php include 'include/sidebar.php'?>
            <div class="col-lg-10 p-5">
                <p>Name :- <?= $_SESSION['name']?></p>
                <p>Email :- <?= $_SESSION['email']?></p>
                <p>Type :- <?= $_SESSION['type']?></p>
                <p>Phone :- <?= $_SESSION['phone']?></p>
                <a href="update-account.php" class="btn btn-primary"> Update</a>
            </div>
        </div>
    </div>
</section>
</main>
<?php include 'include/footer.php'?> 