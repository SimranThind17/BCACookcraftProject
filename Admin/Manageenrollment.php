<?php

include("adminconfig.php");

//check if user is logged im
//if(!isset($_SESSION ['user_id'])){
    //echo"<script>alert('Please login First');Window.location='login.php';</script>";
    //exit();
//}

// ✅Update Enrollment Status
if (isset($_GET['status_id']) && isset($_GET['status'])) {

    $id = $_GET['status_id'];
    $status = $_GET['status'];

    $update = "UPDATE enrollment SET status='$status' WHERE id='$id'";
    mysqli_query($db, $update);

    echo "<script>window.location.href='Manageenrollment.php';</script>";
}

// ✅Fetch Enrollment Data
$query = "SELECT enrollment.*,
                 users.name AS username,
                 cooking_class.classname
          FROM enrollment
          LEFT JOIN users ON enrollment.userid=users.id
          LEFT JOIN cooking_class ON enrollment.classid=cooking_class.id";

$result = mysqli_query($db, $query);

include("adminHeader.php");
?>

<!-- Hero Section -->
<section class="hero-wrap hero-wrap-2 js-fullheight"
    style="background-image:url('../images/bg_3.jpg');"
    data-stellar-background-ratio="0.5">

    <div class="overlay">

    <div class="container text-center mt-2">
        <div class="row no-gutters slider-text js-fullheight align-items-end justify-content-start">
            <div class="col-md-9 ftco-animate pb-2">
                <h3 class=" text-center mb-5" style="font-size:60px;"> Manage Enrollment</h3>
</div>
</div>
</div>

                
</section>

<!-- Table -->

<div class="container py-1">

    <div class="row">

        <div class="col-lg-12">

            <table class="table table-bordered table-striped text-center">

                <thead class="thead-dark">

                    <tr>

                        <th>#</th>
                        <th>Student Name</th>
                        <th>Class Name</th>
                        <th>Enrollment Date</th>
                        <th>Payment </th>
                        <th>Status</th>
                        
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
                                     echo "<span class='text-success'>Accept</span>";
                                } else {
                                    echo "<span class='text-danger'>Reject</span>";
                                }

                                ?>

                            </td>

                            <!--<td><?php echo $row['created_at']; ?></td><-->

                            <td>

                                <?php

                                if ($row['status'] == "active") {

                                ?>

                                    <a href="?status_id=<?php echo $row['id']; ?>&status=approved"
                                        class="btn btn-success btn-sm">Accept</a>

                                    <a href="?status_id=<?php echo $row['id']; ?>&status=rejected"
                                        class="btn btn-danger btn-sm"> Reject </a>

                                <?php

                                } else {

                                    echo "<span class='text-muted'>No Action</span>";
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

<?php include("adminFooter.php"); ?>