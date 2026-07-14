<?php
include("adminheader.php");
include("adminconfig.php");
if (isset($_POST["submit_btn"])) {



  $categoryid = $_POST["categoryid"];
  $classname = $_POST["classname"];
  $chefname = $_POST["chefname"];
  $duration = $_POST["duration"];
  $fees = $_POST["fees"];
  $description = $_POST["description"];



  $image = $_FILES["image"]["name"]; {
    $tmp_name = $_FILES["image"]["tmp_name"];
    $new_name = rand() . $image;



    $query = "INSERT INTO `cooking_class`( `categoryid`,`classname`, `chefname`, `duration`, `fees`, `image`, `description`) VALUES ('$categoryid','$classname','$chefname','$duration','$fees','$new_name','$description')";
    $result = mysqli_query($db, $query);
  }


  if ($result) {


    move_uploaded_file($tmp_name, "cookingimage/" . $new_name);
    echo ("<br>added successfully");
  } else {
    echo ("not added");
  }
}

?>
<!-- Contact Start -->
<section class="py-5" style="background:#F8F4EC;">


  <div class="container-xxl py-5">
    <div class="container d-flex justify-content-center">
      <div class="row g-5 d-flex justify-content-center">
        <div class="col-lg-10 text-center">
          <div class="card shadow-lg border-0 rounded-4">


            <div class="card-header text-center py-4" style="background:linear-gradient(135deg,#d4a24c,#b8860b);">
              <i class="fas fa-utensils fa-3x text-black mb-3"></i>
              <h2 class="text-black fw-bold">Add Cooking Class</h2>
              <p class="text-white mb-0">Create a new cooking class for CookCraft</p>
            </div>

            <div class="card-body p-5">
              <form method="post" enctype="multipart/form-data">
                <div class="row g-4">
                  <div class="col-md-6">
                    <select name="categoryid" id="" class="form-control">
                      <option value="" disabled selected>Select your category</option>

                      <?php
                      include("adminconfig.php");

                      $query = "SELECT * FROM `category`";
                      $result = mysqli_query($db, $query);
                      while ($row = mysqli_fetch_assoc($result)) {
                      ?>
                        <option value="<?php echo $row["id"] ?>"> <?php echo $row["category_name"] ?></option>

                      <?php } ?>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <input type="text" class="form-control" name="classname" id="classname" placeholder="ClassName" required="">
                  </div>

                  <div class="col-md-6">
                    <input type="text" class="form-control" name="chefname" id="chefname" placeholder="ChefName" required="">
                  </div>

                  <div class="col-md-6">
                    <input type="text" class="form-control" name="duration" id="duration" placeholder="Duration" required="">
                  </div>

                  <div class="col-md-6">
                    <input type="number" class="form-control" name="fees" id="fees" placeholder="Fees" required="">
                  </div>


                  <div class="col-md-6">
                    <input type="description" class="form-control " name="description" id="description" placeholder="Description" required="">
                  </div>

                  <div class="col-md-6">
                    <input type="file" class="form-control" name="image" id="image" placeholder="Your Image"
                      required="">


                  </div>
                  <div class="text-center mt-4">

                    <button type="submit" name="submit_btn" class="btn-float">
                      🍳 Register Class
                    </button>

                  </div>

                </div>
              </form>
            </div>
          </div>
          <!-- Contact End -->

          <?php
          include("adminfooter.php");
          ?>