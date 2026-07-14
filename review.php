<?php
include("header.php");
include("config.php");

// if (!isset($_SESSION['userid'])) {
//   echo "<script>alert('Please login First');Window.location='login.php';</script>";
//   exit();
// }

if (isset($_POST["submit"])) {
  $userid = $_SESSION["user_id"];
  $classid = $_SESSION["user_id"];
  $rating = $_POST["rating"];
  $review = $_POST["review"];
  $query="INSERT INTO `review`(`userid`, `classid`, `rating`, `review`) VALUES ('$userid','$classid','$rating','$review')";

  

  $result = mysqli_query($db, $query);

  if ($result) {
    echo "<script>alert('Review Submitted Successfully');</script>";
  } else {
    echo ("not added");
  }
}


?>


<div class="container">
  <div class="row justify-content-center">

    <div class="col-md-5">
      <div class="card shadow-lg border-0 rounded-4 p-4">

        <div class="text-center mb-3">

          <h2 class="fw-bold" style="color:#d4a017;">

            ⭐ Give Review & Rating

          </h2>

          <p class="text-muted">Share your cooking class experience</p>

        </div>




        <form method="POST">
          <!-- <div class="mb-3">

            <label>User Id</label>

            <input type="number" name="userid" class="form-control" required>

          </div>


          <div class="mb-3">

            <label>Class ID</label>

            <input type="number" name="classid" class="form-control" required>

          </div> -->

          <div class="col mb-3">

            <label>Rating</label>

            <select name="rating" class="form-control" required>

              <option value="">Select Rating</option>

              <option value="5">⭐⭐⭐⭐⭐ (5)</option>

              <option value="4">⭐⭐⭐⭐ (4)</option>

              <option value="3">⭐⭐⭐ (3)</option>

              <option value="2">⭐⭐ (2)</option>

              <option value="1">⭐ (1)</option>

            </select>

          </div>

          <div class="mb-3">

            <label>Your Review</label>

            <textarea name="review" class="form-control" rows="4" placeholder="Write your experience..." required></textarea>

          </div>
          <button type="submit" name="submit" class="btn btn-submit">

            <div class="btn w-100 rounded-pill text-white"

              style="background:#d4a017;">

              Submit Review


          </button>

        </form>

      </div>
    </div>
    </body>




    <?php
    include("footer.php");
    ?>