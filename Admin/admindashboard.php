<?php


include("adminconfig.php");
include("adminheader.php");

if(!isset($_SESSION["email"]))
{
    echo "<script>window.location.assign('../adminLogin.php?msg=Please Login')</script>";
    exit();
}

// Total Admins
$admin = mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) AS total FROM admin"));

// Total Users
$users = mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) AS total FROM users"));

// Total Categories
$category = mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) AS total FROM category"));

// Total Cooking Classes
$classes = mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) AS total FROM cooking_class"));

// Total Enrollments
$enrollment = mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) AS total FROM enrollment"));

// Total Recipes
$recipe = mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) AS total FROM recipe"));

// Total Reviews
$review = mysqli_fetch_assoc(mysqli_query($db,"SELECT COUNT(*) AS total FROM review"));

// Total Contact Us
$contact = mysqli_fetch_assoc(mysqli_query($db ,"SELECT COUNT(*) AS total FROM contact_us"));
?>

<div class="container mt-5 mb-5">
    <h2 class="text-center mb-5" style="font-size:60px; font-weight:bold; color:black;">
    🍽️ CookCraft Admin Dashboard
</h2>
  

    <div class="row">

        <div class="col-md-3 mb-4">
            <div class="card shadow text-center p-4">
                <i class="fa fa-user-shield fa-3x text-warning"></i>
                <h5 class="mt-3">Total Admins</h5>
                <h2><?php echo $admin['total']; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow text-center p-4">
                <i class="fa fa-users fa-3x text-primary"></i>
                <h5 class="mt-3">Total Users</h5>
                <h2><?php echo $users['total']; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow text-center p-4">
                <i class="fa fa-list fa-3x text-success"></i>
                <h5 class="mt-3">Categories</h5>
                <h2><?php echo $category['total']; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow text-center p-4">
                <i class="fa fa-utensils fa-3x text-danger"></i>
                <h5 class="mt-3">Cooking Classes</h5>
                <h2><?php echo $classes['total']; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow text-center p-4">
                <i class="fa fa-user-check fa-3x text-info"></i>
                <h5 class="mt-3">Enrollments</h5>
                <h2><?php echo $enrollment['total']; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow text-center p-4">
                <i class="fa fa-book fa-3x text-secondary"></i>
                <h5 class="mt-3">Recipes</h5>
                <h2><?php echo $recipe['total']; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow text-center p-4">
                <i class="fa fa-star fa-3x text-warning"></i>
                <h5 class="mt-3">Reviews</h5>
                <h2><?php echo $review['total']; ?></h2>
            </div>
        </div>

        <div class="col-md-3 mb-4">
            <div class="card shadow text-center p-4">
                <i class="fa fa-envelope fa-3x text-primary"></i>
                <h5 class="mt-3">Contact Us</h5>
                <h2><?php echo $contact['total']; ?></h2>
            </div>
        </div>

    </div>
</div>

<?php
include("adminfooter.php");
?>