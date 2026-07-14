<?php
include("adminheader.php");
include("adminconfig.php");

$id = $_GET["id"];
$query = "SELECT * FROM `recipe` WHERE id=$id";
$result = mysqli_query($db, $query);
$row = mysqli_fetch_assoc($result);


if (isset($_POST["submit_btn"]))
   {

  $userid = $_POST["userid"];
  $categoryid = $_POST["categoryid"];
  $recipename = $_POST["recipename"];
  $ingredients = $_POST["ingredients"];
  $instructions = $_POST["instructions"];
  $imageName = $_FILES["image"]["name"];
  $tmp_name = $_FILES["image"]["tmp_name"];
  $new_name = rand() . $imageName;


  if ($imageName != "") {
    $new_name = rand() . $imageName;



    $query = "UPDATE `recipe` SET ` `userid`='$userid',`categoryid`='$categoryid',`recipename`='$recipename',`ingredients`='$ingredients',`instructions='$instructions',`image`='$new_name' WHERE $id=id";
    move_uploaded_file($tmp_name, "./recipeimage/" . $new_name);
  } else {
    $query = "UPDATE `recipe` SET `userid`='$userid',`categoryid`='$categoryid',`recipename`='$recipename',`ingredients`='$ingredients',`instructions='$instructions', WHERE $id=id";
  }

  $result = mysqli_query($db, $query);

  echo "<script>window.location.assign('allrecipe.php?msg=editsuccessfully')</script>";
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
                <input type="number" class="form-control" name="userid" id="userid" placeholder="userid" required="" value="<?php echo $row["userid"] ?>">
              </div>

              <div class="col-md-6">
                <input type="number" class="form-control" name="categoryid" id="categoryid" placeholder="categoryid" required="" value="<?php echo $row["categoryid"] ?>">
              </div>

              <div class="col-md-6">
                <input type="text" class="form-control" name="recipename" id="recipename" placeholder="recipename" required="" value="<?php echo $row["recipename"] ?>">

            </div>

            <div class="col-md-6">
              <textarea type="text" class="form-control" name="ingredients" id="ingredients" placeholder="ingredients" required="" > <?php echo $row["ingredients"] ?>"
               </textarea></div>

              <div class="col-md-6">
                <textarea type="text" class="form-control" name="instructions" id="instructions" placeholder="instructions" required=""> <?php echo $row["instructions"] ?>"
                </textarea></div>

                <div class="col-md-6">
                  <input type="file" class="form-control" name="image" id="image" placeholder="Your image" required="">
                  <img src="./recipeimage/<?php echo $row["image"]?>" width="300" height="300" alt="image">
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