<?php
include("header.php");
include("config.php");

$query = "SELECT * FROM recipe";
$result = mysqli_query($db, $query);
?>

<div class="container-xxl py-5">
    <div class="container">
        <h1 class="text-center mb-5" style="color:#000000;font-family:cursive;">
            All Recipes
        </h1>

        <div class="row g-4 justify-content-center">

            <?php while ($row = mysqli_fetch_assoc($result)) {
                 ?>

                   <div class="col-lg-3 col-md-6 col- d-flex">
                    <div class="card shadow-sm rounded-4 w-100" style="height:600px;">
                        
                        <img src="./Admin/recipeimage/<?php echo $row["image"]; ?>" class="card-img-top rounded-top-5"style="height:200px;object-fit:cover;">
                        <!--<h5 class="card-title"><?php echo $row["categoryid"]?></h5><--> 
                        <div class="card-body d-flex flex-column"><h5 class="fw-bold text-dark">
                                🍽️ <?php echo $row["recipename"]; ?> </h5>

                            <p> <strong style="color:#5C4033;"> Ingredients:</strong><br>
                                <?php echo $row["ingredients"]; ?> </p>

                            <p class="flex-grow-1">
                                <strong style="color:#5C4033;"> Instructions:</strong><br>
                                <?php echo $row["instructions"]; ?>
                            </p>
                        </div>
                    </div>
                </div>
            <?php
             } 
             ?>

        </div>
    </div>
</div>

<?php
include("footer.php");
?>