<?php include 'include/header.php';
if(!isset($_SESSION['type'])){
    echo "<script>
            window.loaction.href='login.php';
        </script>";
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $sql = "Update users set name='$name',email='$email',phone='$phone' where id=$id";
    $_SESSION['name'] = $name;
    $_SESSION['email'] = $email;
    $_SESSION['phone'] = $phone;
    if(mysqli_query($con,$sql)){
      echo "<script>
          alert('Your account updated successfully.');
          window.location.href='account.php';
      </script>";
    }
}
?>
<main>
    <section>
    <div class="container-fluid">
        <div class="row">
            <?php include 'include/sidebar.php'?>
            <div class="col-lg-10 p-5">
                <form action="" method="post">
                    <input type="hidden" value="<?= $_SESSION['id']?>" name="id">
                    Name: <input type="text" value="<?= $_SESSION['name']?>" name="name">
                    Email: <input type="text" value="<?= $_SESSION['email']?>" name="email">
                    Phone: <input type="text" value="<?= $_SESSION['phone']?>" name="phone">
                    <input type="submit">
                </form>
            </div>
        </div>
    </div>
</section>
</main>
<?php include 'include/footer.php'?> 