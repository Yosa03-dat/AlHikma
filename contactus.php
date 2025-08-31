<?php 
session_start();
include('include/header.php');
require 'include/config.php';
?> <br><br>
<br><br>
<div class="d-flex justify-content-center align-items-center vh-100">
    <div class="shadow w-350 p-3 text-center" style="width:50%">
        <?php  
        if(isset($_SESSION['message_sent'])){ ?>
        <div class="alert alert-success alert-dismissible fade show align-items-center" role="alert" style="margin: auto;">
        
        <?php
            echo $_SESSION['message_sent'];
            unset($_SESSION['message_sent']);
            ?>
            
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <script>
                    setTimeout(function() {
                    document.querySelectorAll('.alert').style.display = 'none';
                    }, 5000); // Will execute this function after 5 seconds
                </script>
            <?php    
        }
        ?>
<?php
    if (isset($_POST['send_button'])) {
        $Email = mysqli_real_escape_string($conn, $_POST['email']) ;
        $C_Topic = mysqli_real_escape_string($conn, $_POST['c_topic']) ;
        $Description = mysqli_real_escape_string($conn, $_POST['description']);


            $query = "INSERT INTO comments (email, comment_title, comment_description) VALUES ('$Email', '$C_Topic', '$Description')";
            $query_run = mysqli_query($conn, $query);
            if($query_run){
                echo "<div class='alert alert-success'>Message Sent Successfully</div>";
                $_SESSION['message_sent'] = 'Message Sent Successfully';
                header('Location: contactus.php');
            } else {
                echo "<div class='alert alert-danger'>Error Occured when sending message! Please try again later!!</div>";
            }
          }
?>


<h2>Send messages to us </h2><br>
    <form action= "contactus.php" method="POST" >
        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label" >Email address</label>
            <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com" name="email" required>
        </div>
        <div class="mb-3">
            <label for="xampleFormControlInput1" class="form-label" >Subject</label>
            <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Subject" name="c_topic" required>
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label" >Description</label>
            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="description" required></textarea>
        </div>
        <button type="submit" class="btn btn-outline-danger" name="send_button" >Send</button>
    </form>
    
  </div>
</div>

<br><br>
<?php 
include('include/footer.php');
include('include/script.php');
?>