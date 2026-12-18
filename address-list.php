<?php include 'include/header.php';
if(isset($_SESSION['type'])){
    if($_SESSION['type']!='seller'){
        echo "<script>
            window.location.href='account.php';
        </script>";
    }
}else{
    echo "<script>
            window.location.href='login.php';
        </script>";
}
$sellerid = $_SESSION['id'];
?>
<main>
    <section>
    <div class="container-fluid">
        <div class="row">
            <?php include 'include/sidebar.php'?>
            <div class="col-lg-10 p-5">
                <a href="add-product.php" class="btn btn-primary">Add Address</a>
                <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#Id</th>
                    <th scope="col">Village</th>
                    <th scope="col">City</th>
                    <th scope="col">District</th>
                    <th scope="col">State</th>
                    <th scope="col">Pin</th>
                    <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "Select * from address where userid=$sellerid";
                        $result = mysqli_query($con,$query);
                        if(mysqli_num_rows($result)> 0){
                            while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                        <th scope="row"><?php echo $row['id']?></th>
                        <td><?php echo $row['village']?></td>
                        <td><?php echo $row['city']?></td>
                        <td><?php echo $row['district']?></td>
                        <td><?php echo $row['state']?></td>
                        <td><?php echo $row['pin']?></td>
                        <td scope="row">
                            <a href="address-delete.php?id=<?php echo $row['id']?>"><i class="fa-solid text-danger fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
            </div>
        </div>
    </div>
</section>
</main>
<?php include 'include/footer.php'?> 