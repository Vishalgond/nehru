<?php include('includeAdmin/header.php')  ?>
    <section class="py-5">
        <div class="container">
            <div class="row">
                <h1 class="text-center py-4 text-primary">Contact Table </h1>
                <table class="table">
                  <thead>
                    <tr>
                      <th scope="col">#Id</th>
                      <th scope="col">Name</th>
                      <th scope="col">Email</th>
                      <th scope="col">Comment</th>
                      <th scope="col">Response</th>
                      <th scope="col">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $sql = "Select * from contact";
                      $result = mysqli_query($con,$sql);
                      if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                      <th scope="row"><?= $row['id']?></th>
                      <td><?= $row['name']?></td>
                      <td><?= $row['email']?></td>
                      <td><?= $row['comment']?></td>
                      <td><?= $row['response']?></td>
                      <td scope="row">
                        <a href="contact-update.php?id=<?= $row['id']?>"><i class="fa-solid text-success fa-pen"></i></a>
                        <a href="contact-delete.php?id=<?= $row['id']?>"><i class="fa-solid text-danger fa-trash"></i></a>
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