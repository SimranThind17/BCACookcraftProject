<?php
session_start();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Cookcraft - Catering Services Website Template</title>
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
    <link href="/lib/animate/animate.min.css" rel="stylesheet">
    <link href="/lib/lightbox/css/lightbox.min.css" rel="stylesheet">
    <link href="/lib/owlcarousel/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>



    <!-- Navbar start -->
    <div class="container-fluid">
        <div class="container-fluid px-4">
            <nav class="navbar navbar-light navbar-expand-lg py-2">
                <a href="index.html" class="navbar-brand">
                    <h1 class="text-primary fw-bold mb-2">Cook<span class="text-dark">Craft</span> </h1>
                </a>
                <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto align-items-center">
                        <a href="index.php" class="nav-item nav-link">Home</a>
                       <!--<a href="service.php" class="nav-item nav-link">Service</a><-->
                        <a href="viewcategories1.php" class="nav-item nav-link">ViewCategories</a>
                        <a href="viewclasses.php" class="nav-item nav-link">ViewClasses</a>
                         <a href="recipe.php" class="nav-item nav-link">AddRecipe</a>
                        
                        <!-- <a href="myenrollment.php" class="nav-item nav-link">View My Enrollments</a>
                          <a href="review.php" class='nav-item nav-link'>Give Review</a><-->
                        <a href="contactchef.php" class="nav-item nav-link">Contact</a>
                       
                       <a href="userprofile.php" class='nav-item nav-link'>Profile</a>
                          <!--<div class="nav-item dropdown">
                             <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Login</a>
                             <div class="dropdown-menu bg-light">
                                <a href="login.php" class="dropdown-item">Login</a>
                                <a href="adminlogin.php" class="dropdown-item">Admin Login</a> <-->

                         
                        <?php
                        if (isset($_SESSION["Email"])) {
                          
                       //echo "<a href='Manageenrollment.php' class='nav-item nav-link'>Enrollment</a>";
                       echo "<a href='logout.php' class='nav-item nav-link'>Logout</a>";
                       
                        echo"<a href='viewrecipe.php' class='nav-item nav-link'> View Recipe</a>";
                       echo "<a href='myenrollment.php' class='nav-item nav-link'>View My Enrollments</a>";
                        
                         

                      }
                      else {
                          echo "<a href='login.php' class='nav-item nav-link'>Login</a>";
                        

                            echo "<a href='adminLogin.php' class='nav-item nav-link'>Admin Login</a>";
                       }
                        ?>
                         <!--<div class="nav-item dropdown">
                            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
                            <div class="dropdown-menu bg-light">
                                <a href="book.php" class="dropdown-item">Booking</a>
                                <a href="blog.php" class="dropdown-item">Our Blog</a>
                                <a href="team.php" class="dropdown-item">Our Team</a>
                                <a href="testimonial.php" class="dropdown-item">testimonial</a>
                                <a href="404.php" class="dropdown-item">404 Page</a><-->
                            
                        </div> 
                       <!-- <a href="contact.php" class="nav-item nav-link">Contact</a><-->

                    
                    </div>
                   <!-- <button class="btn-search btn btn-primary btn-md-square me-4 rounded-circle d-none d-lg-inline-flex" data-bs-toggle="modal" data-bs-target="#searchModal"><i class="fas fa-search"></i></button><-->
                    <a href="register.php" class="btn btn-primary py-2 px-3 d-none d-xl-inline-block rounded-pill">Register Now</a>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->