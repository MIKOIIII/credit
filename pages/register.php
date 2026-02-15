<?php
include "db.php";





if (isset($_POST["ajouter"] ) && isset($_POST["username"] )&& $_POST["username"]!="" && isset($_POST["email"] )&& $_POST["email"]!="" && isset($_POST["password"] )&& $_POST["password"]!="" && isset($_POST["store_name"] )&& $_POST["store_name"]!=""){
$username=$_POST['username'];
$email=$_POST['email'];
$password=$_POST['password'];
$store_name=$_POST['store_name'];
$sql="INSERT INTO `users`(`id_user`, `username`, `email`, `password`, `store_name`) VALUES (null,'$username','$email','$password','$store_name')";
if(mysqli_query($conn,$sql)){
 header("location: dashboard.php ");
}else{
    echo "<div class='alert alert-danger' role='alert'>
  A simple danger aler check it out!
</div>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <title>register</title>
</head>
<body>
        <header class="flex">
        <a href="../index.php" class="logo">
          <i class="fa-solid fa-book-skull"></i>
          <span>EL</span>
          <p>shopping</p>
        </div>
        <div class="links">
          <a href="contact.php" class="cart">
            <i class="fa-solid fa-cart-shopping"></i>
            contact uns
            <span class="produit-numbre">2</span>
  
          </a>
          <a href="login.php" class="sing2">
            <i class="fa-solid fa-arrow-right-to-bracket"></i>
            sing in
          </a>
          <a href="register.php" class="sing2">
            <i class="fa-solid fa-user-plus"></i>
            Register
          </a>
        </div>
    </header>
    <main class="d-flex justify-content-center align-items-center vh-100">
      <div class="card p-4 shadow-lg" style="width: 350px;">
          <h3 class="text-center mb-3"> Register</h3>
              <form method="post">
              <div class="mb-3">
                  <label for="username" class="form-label">username</label>
                  <input type="text" class="form-control" id="username" placeholder="Enter your name" name="username" require>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input type="email" class="form-control" id="email" placeholder="Enter your email" name="email" require>
            </div>
              <div class="mb-3">
                  <label for="password" class="form-label">Password</label>
                  <input type="password" class="form-control" id="password" placeholder="Enter your password" name="password" require>
              </div>
             <div class="mb-3">
                  <label for="store_name" class="form-label">store name</label>
                  <input type="text" class="form-control" id="store_name" placeholder="Enter your password" name="store_name" require>
              </div>
              <div class="mb-3">
                <input type="checkbox" name="chek" id="chek">
                <label for="chek">Chek me out</label>
              </div>

              <button type="submit" class="btn btn-primary w-100" name="ajouter">Create Account</button>
          </form>
          <div class="text-center mt-3">
              <a href="login.php">I have an account</a>
          </div>
      </div>
</body>
</html>