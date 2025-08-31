<?php

session_start();
$connection = mysqli_connect("localhost", "root", "", "alhikmawelfare", 3307);

if (isset($_POST['registerbtn'])) {
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['passwords'];
  $cpassword = $_POST['confirmpassword'];

  if ($password === $cpassword) {

    $query = "INSERT INTO register (username, email, passwords) VALUES ('$username','$email', '$password')";
    $query_run = mysqli_query($connection, $query);

    if ($query_run) {
      //echo "Saved";
      $_SESSION['success'] = "Admin Profile Added";
      header('Location: register.php');
    } else {
      $_SESSION['status'] = "Admin Profile Not Added";
      header('Location: register.php');
    }
  }
  else
  {
    $_SESSION['status'] = "Password and confirm password doesn't match";
      header('Location: register.php');
  }
}
