<?php include('includeAdmin/header.php')  ?>
    <section class="py-5">
        <div class="container">
            <div class="row">
                <h1 class="text-center py-4 text-primary">Address Table </h1>
                <table class="table">
                  <thead>
                    <tr>
                      <th scope="col">#Id</th>
                      <th scope="col">Village/Town</th>
                      <th scope="col">City</th>
                      <th scope="col">Destrict</th>
                      <th scope="col">State</th>
                      <th scope="col">Pin Code</th>
                      <th scope="col">User Id</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $sql = "Select * from address";
                      $result = mysqli_query($con,$sql);
                      if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                      <th scope="row"><?= $row['id']?></th>
                      <td><?= $row['village']?></td>
                      <td><?= $row['city']?></td>
                      <td><?= $row['district']?></td>
                      <td><?= $row['state']?></td>
                      <td><?= $row['pin']?></td>
                      <td><?= $row['userid']?></td>
                      <td scope="row">
                        <a href="address-delete.php?id=<?= $row['id']?>"><i class="fa-solid text-danger fa-trash"></i></a>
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