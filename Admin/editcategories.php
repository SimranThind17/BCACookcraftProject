<?php

include("adminheader.php");
include("adminconfig.php");

$id = $_GET["id"];

$query = "SELECT * FROM `category` WHERE id=$id";
$result = mysqli_query($db, $query);
$row = mysqli_fetch_assoc($result);


if (isset($_POST["submit_btn"])) {



  $category_name = $_POST["category_name"];
  $category_description = $_POST["category_description"];
  $imageName = $_FILES["category_image"]["name"];
  $tmp_name = $_FILES["category_image"]["tmp_name"];
  $new_name = rand() . $imageName;

  if ($imageName != "") {

    $new_name = rand() . $imageName;




    $query = "UPDATE `category` SET `category_name`='$category_name',`category_image`='$new_name',`category_description`='$category_description'  WHERE id=$id";

    move_uploaded_file($tmp_name, "categoryimage/" . $new_name);
  } else {
    $query = "UPDATE `category` SET `category_name`='$category_name',`category_description`='$category_description'  WHERE id=$id";
  }




  $result1 = mysqli_query($db, $query);


  echo "<script>window.location.assign('allcategories.php?msg=editsuccessfully')</script>";
}
?>


<!-- Page Title -->

<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">Edit Categories</h1>

        </div>
      </div>
    </div>
  </div>
</div>
<!-- end page title-->


<!-- Contact Section -->
<section id="contact" class="contact section">

  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row g-5 d-flex justify-content-center">


      <div class="col-lg-7">
        <div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">


          <form method="post" enctype="multipart/form-data">
            <div class="row g-4">
              <div class="col-md-6">
                <input type="text" class="form-control" name="category_name" id="category_name" required="" value="<?php echo $row["category_name"] ?>">
              </div>




              <div class="col-md-6">
                <input type="text" class="form-control" name="category_description" id="category_description" required="" value="<?php echo $row["category_description"] ?>">
              </div>
              <div class="col-md-6">
                <input type="file" class="form-control" name="category_image" id="category_image" placeholder="Your image"
                  required="">
                <img src="categoryimage/<?php echo $row["category_image"] ?>" width="300px" height="300px" alt="">
              </div>



              <div class="col-12">
                <button type="submit" name="submit_btn" class="btn btn-submit">Submit </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>



</section><!-- /Contact Section -->


<?php

include("adminfooter.php");
?>