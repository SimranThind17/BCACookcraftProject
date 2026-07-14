<?php
include("header.php");
include("config.php");

//check if user is logged im
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login First');Window.location='login.php';</script>";
    exit();
}


$userid = $_SESSION["user_id"];
$query1 = "SELECT * FROM enrollment WHERE userid='$userid'";
$result = mysqli_query($db,$query1);



// // ✅Update Enrollment Status
// if (isset($_GET['status_id']) && isset($_GET['status'])) {

//     $id = $_GET['status_id'];
//     $status = $_GET['status'];

//     $update = "UPDATE enrollment SET status='$status' WHERE id='$id'";
//     mysqli_query($db, $update);

//     echo "<script>window.location.href='admin/Manage enrollment.php';</script>";
// }

// ✅Fetch Enrollment Data
$query2 = "SELECT enrollment.*, cooking_class.classname, cooking_class.chefname, cooking_class.fees,
                 users.name AS username,
                 cooking_class.classname
          FROM enrollment
          INNER JOIN users ON enrollment.userid=users.id
          INNER JOIN cooking_class ON enrollment.classid=cooking_class.id
          WHERE enrollment.userid='$userid'
          ORDER BY enrollment.id DESC";


$result = mysqli_query($db, $query2);


?>

<!-- Hero Section -->
<section class="hero-wrap hero-wrap-2 js-fullheight"
    style="background-image:url('../images/bg_3.jpg');"
    data-stellar-background-ratio="0.5">

    <div class="overlay">

    </div>

    <div class="container text-center mt-5">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
            <div class="col-md-9 ftco-animate pb-5">

                <h1 class="mb-6">All Enrollments</h1>

            </div>
        </div>
    </div>

</section>

<!-- Table -->

<div class="container text-center py-5">

    <div class="row">

        <div class="col-lg-12">

            <table class="table table-bordered table-striped text-center">

                <thead class="thead-dark">


                    <tr>

                        <th>Sr.no</th>
                        <th>Student Name</th>
                        <th>Class Name</th>
                        <th>Enrollment Date</th>
                        <th>Payment </th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $no = 1;

                    while ($row = mysqli_fetch_assoc($result)) {

                    ?>

                        <tr>

                            <td><?php echo $no; ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td><?php echo $row['classname']; ?></td>
                            <td><?php echo $row['enrollmentdate']; ?></td>
                            <td><?php echo $row['payment']; ?></td>

                            <td>

                                <?php

                                if ($row['status'] == "pending") {
                                    echo "<span class='text-warning'>Pending</span>";
                                } elseif ($row['status'] == "approved") {
                                    echo "<span class='text-success'>Approved</span>";
                                } else {
                                    echo "<span class='text-danger'>Rejected</span>";
                                }

                                ?>

                            </td>

                            <td><?php echo $row['created_at']; ?></td>

                            <td>

                                <?php

                                if ($row['status'] == "active") {

                                ?>

                           
                                         <a href="review.php?id=<?php echo $row['id']?>" class="btn btn-primary">Review</a>
                                       

                                <?php

                                } else {

                                    echo " <a href='review.php' class='btn btn-primary'>Review</a>";
                                }

                                ?>
                            </td>
                        </tr>
                    <?php
                        $no++;
                    }

                    ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include("footer.php");
?>