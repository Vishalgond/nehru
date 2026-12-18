<?php include('includeAdmin/header.php')  ?>
<section class="py-5">
    <div class="container">
        <div class="row">
            <h1 class="text-center py-4 text-primary">Category Table </h1>
            <a class="btn  border-outline-primary  text-white " style="width:200px; height:40px" href="add-category.php" >Add Category</a>
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">#Id</th>
                    <th scope="col">Category</th>
                    <th scope="col">Image</th>
                    <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "Select * from tbl_category";
                        $result = mysqli_query($con,$query);
                        if(mysqli_num_rows($result)> 0){
                            while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                        <th scope="row"><?php echo $row['id']?></th>
                        <td><?php echo $row['category']?></td>
                        <td><img height="50px" width="50px" src="categoryimg/<?php echo $row['image']?>"></td>
                        <td scope="row">
                        <a href="category-update.php?id=<?php echo $row['id']?>">
                            <i class="fa-solid text-success fa-pen-to-square"></i>
                            </a>
                            <a href="category-delete.php?id=<?php echo $row['id']?>">
                                <i class="fa-solid text-danger fa-trash"></i>

                            </a>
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