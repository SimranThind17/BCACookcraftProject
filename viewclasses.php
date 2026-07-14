<?php
include("header.php");
include("config.php");

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $query = "SELECT * FROM cooking_class WHERE categoryid=$id";
} else {
    $query = "SELECT * FROM cooking_class";
}

$result = mysqli_query($db, $query);
?>

<div class="container-xxl py-5">
    <div class="container">

        <h1 class="text-center mb-5" style="color:#000000;font-family:cursive;">
            All Cooking Classes
        </h1>

        <div class="row g-4 justify-content-center">

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                <div class="col-lg-3 col-md-6 col d-flex">

                    <div class="card shadow-sm rounded-4 w-100" style="height:600px;">

                        <img src="./Admin/cookingimage/<?php echo $row["image"]; ?>"
                            class="card-img-top rounded-top-4"
                            style="height:200px; object-fit:cover;">

                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold text-dark">
                             🍽️ <?php echo $row["classname"]; ?> </h5>
                            <p><strong style="color:#5C4033;"> Chef:</strong>
                                <?php echo $row["chefname"]; ?> </p>

                            <p><strong style="color:#5C4033;">Duration:</strong>
                                <?php echo $row["duration"]; ?></p>

                            <p> <strong style="color:#5C4033;"> Fees:</strong> ₹<?php echo $row["fees"]; ?></p>

                            <p class="flex-grow-1">
                                <strong style="color:#5C4033;"> Description:</strong><br>
                                <?php echo $row["description"]; ?>
                            </p>

                            <div class="text-center">
                                <a href="./enrollment.php?id=<?php echo $row["id"]; ?>" class="btn btn-primary px-4">
                                    Book Now
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            <?php } ?>

        </div>

    </div>
</div>

<?php
include("footer.php");
?>