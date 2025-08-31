<?php
include('includes/header.php');
require_once 'code.php';
if(!isset($_SESSION['user'])){
   header("Location: login.php");
}




include('includes/navbar.php');
?>


<div id="layoutSidenav">
    <?php
    include('includes/side_menu.php');
    ?><div id="layoutSidenav_content">
                <main>
                <br><br>
                  <div class="d-flex justify-content-center align-items-center">
                      <div class="shadow w-350 p-3 text-center" style="width:50%">
                        <h2>Add Projects</h2><br>
                          <form method="POST" >
                            <div class="mb-3">
                                <label for="exampleFormControlInput1" class="form-label" >Project Title</label>
                                <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Ex: Clean Sri Lanka" name="title" required>
                            </div>
                            <div class="mb-3">
                                <label for="xampleFormControlInput1" class="form-label" >Location</label>
                                <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Enter location" name="location" required>
                            </div>
                            <div class="mb-3">
                                <label for="exampleFormControlTextarea1" class="form-label" >Project Description</label>
                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="description" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="xampleFormControlInput1" class="form-label" >Project Date</label>
                                <input type="date" class="form-control" id="exampleFormControlInput1" placeholder="Subject" name="project_date" required>
                            </div>
                            <div class="mb-3">
                                <label for="xampleFormControlInput1" class="form-label" >Image 1</label>
                                <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Enter drive link" name="img1" required>
                            </div>
                            <div class="mb-3">
                                <label for="xampleFormControlInput1" class="form-label" >Image 2</label>
                                <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Enter drive link" name="img2" required>
                            </div>
                            <div class="mb-3">
                                <label for="xampleFormControlInput1" class="form-label" >Image 3</label>
                                <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Enter drive link" name="img3" required>
                            </div>
                            <div class="mb-3">
                                <label for="xampleFormControlInput1" class="form-label" >Image 4</label>
                                <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Enter drive link" name="img4" required>
                            </div>
                            <div class="mb-3">
                                <label for="xampleFormControlInput1" class="form-label" >Image 5</label>
                                <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Enter drive link" name="img5" required>
                            </div>
                            <div class="mb-3">
                                <button type="submit" class="btn btn-outline-danger" name="opportunity_created" >Add</button>
                            </div>
                          </form>
                      </div>        
                  </div>
                </main>
              </div></div>

<?php
include('includes/scripts.php');
include('includes/footer.php');
?>