<?php

session_start();
if (!isset($_SESSION["email"])) {
    echo "<script>window.location.assign('../adminLogin.php?msg=Login First')</script>";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Cook Craft Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Playball&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="../lib/animate/animate.min.css" rel="stylesheet">
    <link href="../lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="../lib/owlcarousel/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="../css/style.css" rel="stylesheet">
</head>

<body>



    <!-- Navbar start -->
    <div class="container-fluid nav-bar">
        <div class="container px-4">
            <nav class="navbar navbar-light navbar-expand-lg py-2">
                <a href="index.html" class="navbar-brand">
                    <h1 class="text-primary fw-bold mb-2">Cook<span class="text-dark">Craft</span> </h1>
                </a>

                <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto align-items-center">
                        <!--<a href="../index.php" ? class="nav-item nav-link">Home</a><-->
                        <!-- <a href="about.php" class="nav-item nav-link">About</a><-->

                        <!--<a href="menu.php" class="nav-item nav-link">Menu</a><-->
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Category</a>
                            <div class="dropdown-menu bg-light">
                                <a href="category.php" ?lfxszaZ class="dropdown-item">Addcategory</a>
                                <a href="allcategories.php" ? class="dropdown-item">Allcategory</a>
                            </div>
                        </div>
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Cooking Classes</a>
                            <div class="dropdown-menu bg-light">
                                <a href="cooking_class.php" ?lfxszaZ class="dropdown-item">Addcookingclasses</a>
                                <a href="allcookingclasses.php" ? class="dropdown-item">Allcookingclasses</a>
                            </div>
                        </div>
                        <!--<div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Recipes</a>
                            <div class="dropdown-menu bg-light">
                                <a href="recipe.php" ?lfxszaZ class="dropdown-item">Addrecipe</a>
                                <a href="allrecipe.php" ? class="dropdown-item">Allrecipe</a>
            

                            </div>
                        </div><-->
                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Enrollments</a>
                            <div class="dropdown-menu bg-light">
                                <a href="Manageenrollment.php" ?lfxszaZ class="dropdown-item">ManageEnrollment</a>
                                <a href="managestudent.php" ? class="dropdown-item">ManageStudent</a>
                            </div>
                        </div>
                         <a href='allrecipe.php' class='nav-item nav-link'>AllRecipe</a>
                        

                        <!--<a href='Manageenrollment.php' class='nav-item nav-link'>ManageEnrollment</a>
                          <a href='managestudent.php' class='nav-item nav-link'>ManageStudents</a><-->
                        <a href='viewreview.php' class='nav-item nav-link'>ViewReview</a>


                        <a href="viewenquires.php" class="nav-item nav-link">ViewEnquires</a>
                        <a href="../logout.php" class="nav-item nav-link">logout</a>

                    </div>
                    <div>
                    </div>
                    <!--<button class="btn-search btn btn-primary btn-md-square me-4 rounded-circle d-none d-lg-inline-flex" data-bs-toggle="modal" data-bs-target="#searchModal"><i class="fas fa-search"></i></button><br><br><-->
                    <a href="../register.php" class="btn btn-primary py-2 px-3 d-none d-xl-inline-block rounded-pill">Register</a>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->