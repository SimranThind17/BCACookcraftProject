<?php
include("adminHeader.php");
include("adminconfig.php");
if (isset($_POST["submit_btn"])) {



    $cookingclassid = $_GET['id'];
    $recipename = $_POST["recipename"];
    $ingredients = $_POST["ingredients"];
    $instructions = $_POST["instructions"];
    $image = $_FILES["image"]["name"];
    $tmp_name = $_FILES["image"]["tmp_name"];
    $new_name = rand() . $image;



    $query = "INSERT INTO `recipe`( `recipename`, `ingredients`, `instructions`, `image`) VALUES ('$recipename','$ingredients','$instructions','$new_name')";


    $result = mysqli_query($db, $query);

    if ($result > 0) {
        move_uploaded_file($tmp_name, "recipeimage/" . $new_name);
        echo ("<br<br>Added Successfully");
    } else {
        echo ("Not Added");
    }
}


?>
<!-- Contact Start -->
<section id="contact" class="contact section">

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-5 d-flex justify-content-center">

            <div class="col-lg-7">
                <div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">

                    <h1 class="display-5 mb-5">Recipe</h1>

                    <form method="post" enctype="multipart/form-data">
                        <div class="row g-3">

                            <div class="col-md-12">

                                <div class="form-floating">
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
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="recipename" id="recipename" placeholder="Recipename" required="">
                                    <label for="Recipename">Recipename</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="ingredients" id="ingredients" placeholder="Ingredients" required="">
                                    <label for="Ingredients">Ingredients</label>
                                </div>

                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control" name="instructions" id="Instructions" placeholder="Instructions" required="">
                                    <label for="productPrice">Instructions</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="file" class="form-control" name="image" id="Image" placeholder="Image" required="">
                                    <label for="Image">image</label>
                                </div>
                            </div>

                        </div>
                        <div class="col-12">
                            <button type="Submit" name="submit_btn" class="btn btn-submit">Register</button>
                        </div>
                </div>
                </form>
            </div>

        </div>
    </div>
    </div>
    <!-- Contact End -->
    <?php
    include("adminFooter.php");
    ?>