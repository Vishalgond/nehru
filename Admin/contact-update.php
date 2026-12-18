<?php include('includeAdmin/header.php');  
if($_SERVER['REQUEST_METHOD']=='POST'){
        $id = $_POST['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $comment = $_POST['comment'];
        $response = $_POST['response'];
        $query = "Update contact set name='$name',email='$email',comment='$comment',response='$response' where id=$id";
        
        if(mysqli_query($con,$query)){
            echo "<script>
                alert('Response sended successfully');
                window.location.href='contact.php';
            </script>";
        }
}
if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "Select * from contact where id=$id";
    $data = mysqli_query($con,$sql);
    if(mysqli_num_rows($data) > 0){
        $result = mysqli_fetch_assoc($data);
    }
}

?>
<section class="py-5">
    <div class="container">
        <div class="row">
            <h1 class="text-center py-4 text-primary">Add Product</h1>
            <form action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" value="<?= $result['name']?>" class="form-control" name="name">
                <input type="hidden" value="<?= $result['id']?>" class="form-control" name="id">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" value="<?= $result['email']?>" class="form-control" name="email">
            </div>
            <div class="mb-3">
                <label  class="form-label">Comment</label>
                <input type="text" value="<?= $result['comment']?>" class="form-control" name="comment">
            </div>
            <div class="mb-3">
                <label class="form-label">Response</label>
                <input type="text" value="<?= $result['response']?>" class="form-control" name="response">
            </div>
            <button type="submit" class="btn btn-primary">Send Response</button>
            </form>
        </div>
    </div>
</section>
<?php include('includeAdmin/footer.php')  ?>