<?php include('includeAdmin/header.php')  ?>
    <section class="py-5">
        <div class="container">
            <div class="row">
                <h1 class="text-center py-4 text-primary">User Table </h1>
                <table class="table">
                  <thead>
                    <tr>
                      <th scope="col">#Id</th>
                      <th scope="col">Name</th>
                      <th scope="col">Phone</th>
                      <th scope="col">Email</th>
                      <th scope="col">Account Type</th>
                      <th scope="col">Password</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $sql = "Select * from users";
                      $result = mysqli_query($con,$sql);
                      if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                      <th scope="row"><?= $row['id']?></th>
                      <td><?= $row['name']?></td>
                      <td><?= $row['phone']?></td>
                      <td><?= $row['email']?></td>
                      <td><?= $row['type']?></td>
                      <td><?= $row['password']?></td>
                      <td scope="row">
                        <a href="user-delete.php?id=<?= $row['id']?>"><i class="fa-solid text-danger fa-trash"></i></a>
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