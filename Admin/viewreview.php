<?php
include("adminheader.php");
include("adminconfig.php");

$query = "SELECT * FROM review ORDER BY userid DESC";
$result = mysqli_query($db, $query);
?>

<section class="py-2" style="background:#fffaf4;">



    <div class="container mt-2">
        <div class="contact-box">
            <h2 class="text-center mb-5" style="font-size:60px;font-weight:bold;">
                All Reviews
            </h2>



            <div class="row">

                <?php
                while ($row = mysqli_fetch_assoc($result)) {
                ?>

                    <div class="col-md-4 mb-4">

                        <div class="card border-0 shadow-lg h-100">

                            <div class="card-body">

                                <h5 class="fw-bold text-dark">
                                    User ID : <?php echo $row['userid']; ?>
                                </h5>

                                <p class="text-secondary mb-2">
                                    Class ID : <?php echo $row['classid']; ?>
                                </p>

                                <div style="font-size:22px;color:#f4b400;">

                                    <?php
                                    for ($i = 1; $i <= $row['rating']; $i++) {
                                        echo "★";
                                    }

                                    for ($i = $row['rating']; $i < 5; $i++) {
                                        echo "☆";
                                    }
                                    ?>

                                </div>

                                <p class="mt-3 text-muted">
                                    <?php echo $row['review']; ?>
                                </p>

                            </div>

                        </div>

                    </div>

                <?php
                }
                ?>

            </div>

        </div>

</section>

<?php
include("adminfooter.php");
?>