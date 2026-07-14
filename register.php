<?php

include("header.php");
include("config.php");


if (isset($_POST["submit_btn"])) {



  $name = $_POST["name"];
  $email = $_POST["email"];
  $password = md5($_POST["password"]);
  $contact = $_POST["contact"];
  $address = $_POST["address"];

  $query = "INSERT INTO `users`( `name`, `email`, `password`, `contact`, `address`) VALUES ('$name','$email','$password','$contact','$address')";

  $result = mysqli_query($db, $query);

  if ($result) {
    echo ("<br>
    added succesfully");
  } else {
    echo ("not added");
  }
}

?>
<!--page title-->
<!--<div class="page-title" data-aos="fade">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
          <div class="col-lg-8">
            <h1 class="heading-title">Register</h1>
          </div>
        </div>
      </div>
    </div><-->


    <!-- Contact Section -->
    <section id="contact" class="contact section">
      <div class="contaniner mt-5 mb-5">
        <div class="row justify-content-center">
      <div class="col-lg-8">

      <div class="card shadow-lg border-0 rounded-4 p-5">
        <h1 class="text-center mb-5">Register</h1>
        
        <div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">


          <form method="post">
            <div class="row g-4">
              <div class="col-md-6">
                <input type="text" class="form-control" name="name" id="name" placeholder="Your name" required="">
              </div>

              <div class="col-md-6">
                <input type="email" class="form-control" name="email" id="email" placeholder="Your email" required="">
              </div>

              <div class="col-md-6">
                <input type="password" class="form-control" name="password" id="password" placeholder="Your password" required="">
              </div>
              <div class="col-md-6">
                <input type="number" class="form-control" name="contact" id="Contact" placeholder="Your contact" required="">
              </div>


              <div class="col-12">
                <textarea class="form-control" name="address" id="address" placeholder="Your address" required=""></textarea>
              </div>


              <div class="col-12">
                <button type="submit" name="submit_btn" class="btn btn-submit">Submit </button>
              </div>
            </div>
          </form>
        </div>
      </div>
  </div>
</div>



</section><!-- /Contact Section -->

</main>
<?php

include("footer.php");
?>