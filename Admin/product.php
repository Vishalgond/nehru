<?php include('includeAdmin/header.php')  ?>
<section class="py-5">
    <div class="container">
        <div class="row">
            <h1 class="text-center py-4 text-primary">Product Table </h1>
            <a class="btn  border-outline-primary  text-white " style="width:200px; height:40px" href="add-product.php" >Add Product</a>
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#Id</th>
                    <th scope="col">Product Name</th>
                    <th scope="col">Price</th>
                    <th scope="col">Model</th>
                    <th scope="col">Model Year</th>
                    <th scope="col">Brand</th>
                    <th scope="col">Category</th>
                    <th scope="col">Image</th>
                    <th scope="col">Description</th>
                    <th scope="col">Seller Id</th>
                    <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "Select * from tbl_product";
                        $result = mysqli_query($con,$query);
                        if(mysqli_num_rows($result)> 0){
                            while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                        <th scope="row"><?php echo $row['id']?></th>
                        <td><?php echo $row['product_name']?></td>
                        <td><?php echo $row['price']?></td>
                        <td><?php echo $row['model']?></td>
                        <td><?php echo $row['model_year']?></td>
                        <td><?php echo $row['brand']?></td>
                        <td><?php echo $row['category']?></td>
                        <td><img height="50px" width="50px" src="productimg/<?php echo $row['image']?>"></td>
                        <td><?php echo $row['description']?></td>
                        <td><?php echo $row['seller_id']?></td>
                        <td scope="row">
                            <a href="product-update.php?id=<?php echo $row['id']?>"><i class="fa-solid text-success fa-pen-to-square"></i></a>
                            <a href="product-delete.php?id=<?php echo $row['id']?>"><i class="fa-solid text-danger fa-trash"></i></a>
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
</section>
<?php include('includeAdmin/footer.php')  ?>