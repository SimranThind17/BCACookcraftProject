<?php
include("header.php");
include("config.php");
if (isset($_POST["submit_btn"])) {


  $userid = $_SESSION["user_id"];
  $categoryid = $_POST["categoryid"];
  $recipename = $_POST["recipename"];
  $ingredients = $_POST["ingredients"];
  $instructions = $_POST["instructions"];
  $imageName = $_FILES["image"]["name"];
  $tmp_name = $_FILES["image"]["tmp_name"];
  $new_name = rand() . $imageName;


  $query = "INSERT INTO `recipe`( `userid`,`categoryid`,`recipename`, `ingredients`, `instructions`, `image`) VALUES ('$userid','$categoryid','$recipename','$ingredients','$instructions','$new_name')";

  $result = mysqli_query($db, $query);

  if ($result) {
    move_uploaded_file($tmp_name, "recipeimage/" . $new_name);
    echo ("<br>
    added succesfully");
  } else {
    echo ("not added");
  }
}
?>




<!-- Contact Start -->
 <section class="py-5" style="background:#F8F4EC;">


  <div class="container-xxl py-2">
    <div class="container">
      <div class="row g-2 d-flex justify-content-center">
        <div class="col-lg-10 text-center">
          <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header text-center py-2" style="background:linear-gradient(135deg,#d4a24c,#b8860b);">
              <i class="fas fa-utensils fa-3x text-black mb-3"></i>
              <!--<i class="fas fa-utensils fa-lg mb-1 recipe-icon"></i><-->
              <h2 class="text-black fw-bold">Add New Recipe</h2>
              <p class="text-white mb-0">Create a delicious recipe for CookCraft</p>
            </div>
             <div class="card-body p-5">
             </div>

            <form method="post" enctype="multipart/form-data">
              <div class="row g-4">
                <!-- <div class="col-md-6">
                  <input type="number" class="form-control" name="userid" id="userid" placeholder="UserID" required="">
                </div> -->

                <div class="col-md-6">
                   <select name="category_id" id="" class="form-control">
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
                  <input type="text" class="form-control" name="recipename" id="recipename" placeholder="RecipeName" required="">
                </div>

                <div class="col-md-6">
                  <textarea type="ingredients" class="form-control" name="ingredients" id="ingredients" placeholder="Ingredients" required=""></textarea>
                </div>

                <div class="col-md-6">
                  <textarea type="instructions" class="form-control" name="instructions" id="instructions" placeholder="Instructions" required=""></textarea>
                </div>

                <div class="col-md-6">
                  <input type="file" class="form-control" name="image" id="image" placeholder="Image" required="">
                </div>

                <div class="text-center md-6">

                    <button type="submit" name="submit_btn" class="btn-float">
                      🍳Add Recipe
                    </button>
</div>



                </div>
            </form>
          </div>
        </div>
        <!-- Contact End -->

        <?php
        include("footer.php");
        ?>