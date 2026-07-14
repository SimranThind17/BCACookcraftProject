<?php
include("adminheader.php");
include("adminconfig.php");
if (isset($_POST["submit_btn"])) {



  $category_name = $_POST["category_name"];
  $category_description = $_POST["category_description"];

  $imageName = $_FILES["category_image"]["name"];
  $tmp_name = $_FILES["category_image"]["tmp_name"];
  $new_name = rand() . $imageName;




  $query = "INSERT INTO `category`( `category_name`, `category_image`, `category_description`) VALUES ('$category_name','$new_name','$category_description')";
  $result = mysqli_query($db, $query);

  if ($result) {

    move_uploaded_file($tmp_name, "categoryimage/" . $new_name);
    echo ("<br>
     added succesfully");
  } else {
    echo ("not added");
  }
}
?>

<!-- Contact Start -->
<section class="py-5">

  <div class="container">
    <div class="row g-5 d-flex justify-content-center">

      <div class="col-lg-10">
        <div class="card border-0 shadow-lg rounded-4">

          <div class="card-header text-center text-white py-4"
            style="background: linear-gradient(135deg,#d4a24c,#b8860b);">

            <h2 class="mb-2">

              <i class="fas fa-utensils"></i> Category Management

            </h2>

            <p class="mb-0">

              Create a new recipe categor in CookCraft

            </p>

          </div>

          <div class="card-body p-5">
            <!--<div class="contact-form-card" data-aos="fade-up" data-aos-delay="200"><-->


            <form method="post" enctype="multipart/form-data">
              <div class="row g-4">
                <div class="col-md-6">
                  <input type="text" class="form-control" name="category_name" id="categoryname" placeholder="CategoryName" required="">
                </div>

                <div class="col-md-6">
                  <input type="text" class="form-control" name="category_description" id="categorydescription" placeholder="CategoryDescription" required="">
                </div>

                <div class="col-md-6">
                  <input type="file" class="form-control" name="category_image" id="category_image" placeholder="CategoryImage" required="">
                </div>

                <div class="text-center mt-4">
                  <button type="submit" name="submit_btn" class="register-btn">
                    <i class="fas fa-utensils me-2"></i>
                    Register Category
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