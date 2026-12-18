<?php include 'include/header.php';

$usererr = $passerr ='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    if(empty($_POST['username'])){
        $usererr = "Please enter your username";
    }elseif(!filter_var($_POST['username'],FILTER_VALIDATE_EMAIL)){
        $usererr = "Invalid username";
    }elseif(empty($_POST['password'])){
        $passerr = "Please enter your password";
    }else{
       $user = $_POST['username'];
       $pass = $_POST['password'];
       $sql = "Select * from users where email = '$user' && password='$pass'";
       $result = mysqli_query($con,$sql);
       if(mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);
        $_SESSION['id']=$data['id'];
        $_SESSION['email']=$data['email'];
        $_SESSION['name']=$data['name'];
        $_SESSION['phone']=$data['phone'];
        $_SESSION['type']=$data['type'];
        if($data['type']=='buyer'|| $data['type']=='seller'){
            header('Location:account.php');
        }else{
            header('Location:admin/index.php');
        }
       }
    }
}
?>
<main class="kuch-bhi">
    <section class="login">
        <div class="container">
            <div class="row d-flex">
                <div class="col-lg-3"></div>
                <div class="col-lg-6 mt-5">
                                <div class="card1">
                                    <div class="card-body">
                                        <h3 class="card-title text-center pb-4">Login</h3>
                                        <form class="m-5" action="" method="post">
                                            <div class="m-3">
                                                <label for="email" class="form-label">Email address</label>
                                                <input type="text" class="form-control" id="email" name="username" placeholder="Enter email">
                                                <small class="text-danger"><?= $usererr?></small>
                                            </div>
                                            <div class="m-3">
                                                <label for="password" class="form-label">Password</label>
                                                <input type="password" class="form-control" name="password" id="password" placeholder="Password">
                                                <small class="text-danger"><?= $passerr?></small>
                                            </div>
                                            
                                            <div class="m-3 form-check">
                                                <a href="signup.php" style="text-decoration:none">create an account</a>
                                              </div>
                                            <div class="d-grid gap-2 p-4">
                                                <button type="submit" class="btn btn-dark">Login</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                <div class="col-lg-3"></div>
            </div>
        </div>
    </section>
</main>
 <?php include 'include/footer.php'?>   