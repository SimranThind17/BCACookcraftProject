<?php
include("adminheader.php");
include("adminconfig.php");

$id = $_GET["id"];
$query = "SELECT * FROM `cooking_class` WHERE id=$id";
$result = mysqli_query($db, $query);
$row = mysqli_fetch_assoc($result);

if (isset($_POST["submit_btn"])) {



  $categoryid = $_POST["categoryid"];
  $classname = $_POST["classname"];
  $chefname = $_POST["chefname"];
  $duration = $_POST["duration"];
  $fees = $_POST["fees"];
  $description = $_POST["description"];
  $imageName = $_FILES["image"]["name"];
  $tmp_name = $_FILES["image"]["tmp_name"];
  $new_name = rand() . $imageName;

  if ($imageName != "") {
    $new_name = rand() . $imageName;
  

    $query = "UPDATE `cooking_class` SET `categoryid`='$categoryid',`classname`='$classname',`chefname`='$chefname',`duration`='$duration',`fees`='$fees',`image`='$new_name',`description`='$description' WHERE id=$id";
    move_uploaded_file($tmp_name, "cookingimage/" . $new_name);
}
   else {
    $query = "UPDATE `cooking_class` SET `categoryid`= '$categoryid',`classname`='$classname',`chefname`='$chefname',`duration`='$duration',`fees`='$fees',`description`='$description' WHERE id=$id";
 }

  $result1 = mysqli_query($db, $query);


  echo "<script>window.location.assign('allcookingclasses.php?msg=editsuccessfully')</script>";
}
?>

<!-- Contact Start -->
<section id="contact" class="contact section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row g-5 d-flex justify-content-center">


      <div class="col-lg-7">
        <div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">


          <form method="post" enctype="multipart/form-data">
            <div class="row g-4">
              <div class="col-md-6">
                <input type="number" class="form-control" name="categoryid" id="categoryid" placeholder="categoryid" required=""value="<?php echo $row["categoryid"] ?>">
              </div>

              <div class="col-md-6">
                <input type="text" class="form-control" name="classname" id="classname" placeholder="classname" required="" value="<?php echo $row["classname"] ?>">

              </div>

              <div class="col-md-6">
                <input type="text" class="form-control" name="chefname" id="chefname" placeholder="chefname" required="" value="<?php echo $row["classname"] ?>">

              </div>

              <div class="col-md-6">
                <input type="number" class="form-control" name="duration" id="duration" placeholder="duration" required="" value="<?php echo $row["duration"] ?>">

              </div>

              <div class="col-md-6">
                <input type="number" class="form-control" name="fees" id="fees" placeholder="fees" required="" value="<?php echo $row["fees"] ?>">

              </div>
              <div class="col-md-6">
                <input type="file" class="form-control" name="image" id="image" placeholder="Your image"
                    required="">
                     <img  src="cookingimage/<?php echo $row["image"]?>" width="300px" height="300px" alt="image"></div>
                </div>
              

              <div class="col-md-6">
                <input type="description" class="form-control " name="description" id="description" placeholder="description" required="" value="<?php echo $row["description"] ?>">
              </div>
              <div class="col-md-6">
                <button type="Submit" name="submit_btn" class="btn btn-submit">Register</button>
              </div>

            </div>
          </form>
        </div>
      </div>
      <!-- Contact End -->

      <?php
      include("adminfooter.php");
      ?>
