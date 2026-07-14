<?php
include("header.php");
include("config.php");
if (isset($_POST["submit_btn"])) {

  $email = $_POST["email"];
  $password = ($_POST["password"]);

  $query = "SELECT * FROM `admin` WHERE `email`='$email'and `password`='$password'";
  $result = mysqli_query($db, $query);

  if (mysqli_num_rows($result) > 0) {

    // session_start();
    $row = mysqli_fetch_assoc($result);
    $_SESSION["user_id"] = $row["id"];
    $_SESSION["email"] = $row["email"];
    echo "<script>window.location.assign('admin/admindashboard.php?msg=login successfully')</script>";
  } else {

    echo "<script>window.location.assign('login.php?msg=login unsuccessfully')</script>";
  }
}
?>

<style>
  body {

    background: url("assets/img/login-bg.jpg") no-repeat center center fixed;
    background-size: cover;

  }

  .login-section {

    min-height: 80vh;
    display: flex;
    justify-content: center;
    align-items: center;

  }

  .login-card {

    width: 600px;
    background: rgba(255, 255, 255, 0.18);
    backdrop-filter: blur(12px);
    padding: 40px;
    max-width:90%;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, .3);

  }

  .logo {


    position:relative;
    top:10px;
    text-align: center;
    font-size: 45px;
    font-weight: bold;
    margin-bottom: 10px;

  }

  .logo .cook {

    color: #D4A017;

  }

  .logo .hub {

    color: #222;

  }

  .login-card h3 {

    text-align: center;
    margin-top:0px;
    margin-bottom: 50px;

  }

  .form-control {
    width: 100%;
    height: 80px;
    font-size:18px;
    padding:20px 20px;
    border-radius: 12px;
    margin-bottom: 20px;

  }

  .form-control:focus {

    border-color: #D4A017;
    box-shadow: 0 0 8px rgba(212, 160, 23, .5);

  }

  .btn-submit {

    width: 100%;
    height: 50px;
    background: #D4A017;
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 18px;
    font-weight: bold;

  }

  .btn-submit:hover {

    background: #b8860b;
    color: white;

  }
</style>

<section class="login-section">

  <div class="login-card">

    <div class="logo">

      <span class="cook">Cook</span><span class="Craft">Craft</span>

      <!--page title-->
      <div class="page-title" data-aos="fade">
        <div class="heading">
          <div class="container">
            <div class="row d-flex justify-content-center text-center">
              <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="col-lg-12">
                  <h1 class="heading-title"> Admin Login Form</h1>
                </div>
              </div>
            </div>
          </div>


          <!-- Contact Section -->
          <section id="contact" class="contact section">
            <div class="col-lg-12">
              <div class="contact-form-card" data-aos= "fade-up" data-aos-delay="200">


                <form method="post">

                  <div class="col-md-12">
                    <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" required="">
                  </div>

                  <div class="col- mb-12">
                    <input type="password" class="form-control" name="password" id="password" placeholder="Your Password" required="">
                  </div>


                  <div class="col-12">
                    <button type="submit" name="submit_btn" class="btn btn-submit">LOGIN </button>
                  </div>
              </div>
              </form>
            </div>
        </div>
      </div>
    </div>



</section><!-- /Contact Section -->


<?php

include("footer.php");
?>