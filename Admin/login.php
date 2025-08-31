<?php
include('includes/header.php');
include('includes/navbar.php');
require "code.php";
if(isset($_SESSION['user'])){
    header("Location: index.php");
}
//$_SESSION["user"] = "yes";
if(isset($_POST['loggedin'])){
  $admin_username = $_POST["admin_username"];
  $password = $_POST["password"];

  $sql = "SELECT * FROM admin WHERE admin_username = '$admin_username' ";
  $result = mysqli_query($connection, $sql);
  $user = mysqli_fetch_array($result, MYSQLI_ASSOC);
  $cpassword = $user["admin_password"];
  if($user){
    if ($password == $cpassword ){
      echo "<div class='alert alert-success'>Successfully logged in!!</div>";
      $_SESSION["user"] = "yes";
      header("Location: index.php");
      die();
    } else{
      echo "<div class='alert alert-danger'>Password does not match</div>";
    }
  } 
  
}else {
echo 1234;
}

?>


      <div class="container">
          <div class="row justify-content-center">
              <div class="col-lg-5">
                  <div class="card shadow-lg border-0 rounded-lg mt-5">
                      <div class="card-header"><h3 class="text-center font-weight-light my-4">Login</h3></div>
                      <div class="card-body">
                          <form action="login.php" method="post">
                              <div class="form-floating mb-3">
                                  <input class="form-control" id="inputEmail" type="email" placeholder="name@example.com" name="admin_username"  />
                                  <label for="inputEmail">Email address</label>
                              </div>
                              <div class="form-floating mb-3">
                                  <input class="form-control" id="inputPassword" type="password" placeholder="Password" name="password" />
                                  <label for="inputPassword">Password</label>
                              </div>
                              <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                  <input type="submit" name="loggedin" />
                              </div>
                          </form>
                      </div>
                      </div>
                  </div>
              </div>
          </div>



<?php
include('includes/scripts.php');
include('includes/footer.php');
?>