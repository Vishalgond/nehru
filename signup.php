<?php include 'include/header.php';
$nameerr = $emailerr = $phoneerr=$passerr = $typeerr='';
if($_SERVER['REQUEST_METHOD']=='POST'){
  if(empty($_POST['name'])){
    $nameerr = "Please enter your name";
  }elseif(empty($_POST['phone'])){
    $phoneerr = "Please enter your phone number";
  }elseif(empty($_POST['email'])){
    $emailerr = "Please enter your email id";
  }elseif(!filter_var($_POST['email'],FILTER_VALIDATE_EMAIL)){
    $emailerr = "Please enter your email id";
  }elseif(empty($_POST['password'])){
    $passerr = "Please enter your password";
  }elseif(empty($_POST['type'])){
    $typeerr = "Please enter your account type";
  }else{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $type = $_POST['type'];
    $sql = "Insert into users(name,phone,email,password,type) 
    values('$name','$phone','$email','$password','$type')";
    if(mysqli_query($con,$sql)){
      echo "<script>
          alert('Your account created successfully.Please go to login page');
          window.location.href='login.php';
      </script>";
    }
  }
}
?>
  <main class="signup-page container">
    <section class="signup">
        <form action="" method="post">
            <h2><b>Sign Up</b></h2>
            <div class="inputbox">
                <ion-icon name="name-outline"></ion-icon>
                <input type="text" name="name">
                <small class="text-danger"><?= $nameerr?></small>
                <label for=""><i class="fa-solid fa-file-signature"></i>  Name</label>
            </div>
            <div class="inputbox">
                <ion-icon name="no-outline"></ion-icon>
                <input type="text" name="phone">
                <small class="text-danger"><?= $phoneerr?></small>
                <label for=""><i class="fa-solid fa-phone-volume"></i>  Phone No.</label>
            </div>
            <div class="inputbox">
                <ion-icon name="mail-outline"></ion-icon>
                <input type="text" name="email">
                <small class="text-danger"><?= $emailerr?></small>
                <label for=""><i class="fa-solid fa-at"></i>  Email</label>
            </div>
            <div class="inputbox">
                <ion-icon name="lock-closed-outline"></ion-icon>
                <input type="password" name="password">
                <small class="text-danger"><?= $passerr?></small>
                <label for=""><i class="fa-solid fa-lock"></i>  Password</label>
            </div>
            <div class="row py-3">
            <div class="col-lg-4">
            <div class="form-check p-2">
                <input class="form-check-input" type="radio" name="type" id="flexRadioDefault1" value="buyer">
                <label class="form-check-label" for="flexRadioDefault1">
                  Buyer
                </label>
              </div>
              </div>
              <div class="col-lg-4">
              <div class="form-check p-2">
                <input class="form-check-input" type="radio" name="type" value="seller" id="flexRadioDefault2">
                <label class="form-check-label" for="flexRadioDefault2">
                  Seller
                </label>
              </div>
              <small class="text-danger"><?= $typeerr?></small>
              </div>
              </div>
              <button type="submit" class=" rounded-4 sign">Sign Up</button>
            </form>
    </section>
</main>
<?php include 'include/footer.php';?>