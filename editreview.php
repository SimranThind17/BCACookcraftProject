<?php
include("header.php");
include("config.php");

$id = $_GET["id"];

$query = "SELECT * FROM `review`";
$result = mysqli_query($db, $query);
$row = mysqli_fetch_assoc($result);

if (isset($_POST["submit_btn"])) {

$userid=$_POST["userid"];
$classid=$_POST["classid"];
$rating=$_POST["rating"];
$review=$_POST["review"];

$query="UPDATE `review` SET `userid`='$userid',`classid`='$classid',`rating`='$rating',`review`='$review' WHERE id='$id'";
{
else{
    $query="UPDATE `review` SET `userid`='$userid',`classid`='$classid',`review`='$review' WHERE id=$id";
}

$result1=mysqli_query($db,$query);

echo "<script>window.location.assign('allreview.php?msg=editsuccessfully')</script>";
}

?>
        <!-- Contact Start -->
         <section id="contact" class="contact section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-5 d-flex justify-content-center">
          

          <div class="col-lg-7">
            <div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">
             

              <form  method="post" >
                <div class="row g-4">
                  <div class="col-md-6">
                        <input type="number" class="form-control"name="userid" id="userid" placeholder="userid" required=""value="<?php echo $row["userid"] ?>">
                      </div>

                        <div class="col-md-6">
                        <input type="number" class="form-control"name="classid" id="classid" placeholder="classid"required=""value="<?php echo $row["classid"] ?>">
                        </div>

                        <div class="col-md-6">
                         <input type="number" class="form-control"name="rating" id="rating" placeholder="rating" required=""value="<?php echo $row["rating"] ?>">
                        </div>
                        
                        <div class="col-md-6">
                        <textarea type="review" class="form-control"name="review" id="review" placeholder="review" required=""value="<?php echo $row["review"] ?>"></textarea>
                         </div>
                         
                            <div class="col-md-6">
                        <button type="Submit" name="submit_btn"class="btn btn-submit">Submit Review</button>
                       </div>
                     
</div>
</form>
</div>
</div>
        <!-- Contact End -->
           <?php
include("footer.php");
?>