<?php
include("header.php");
include("config.php");




$query="SELECT * FROM `enrollment`";
$result=mysqli_query($db, $query);
?>

<div class="container-xxl py-2">
  <div class="container d-flex justify-content-center">
    <div class="row g-5 d-flex justify-content-center">
      <div class="col-lg- 12 text-center">
        <p class="fs-5 fw-bold text-primary"></p>
        <h1 class="display-5">All Enrollment</h1>
</div>
</div>
</div>

<div class="container">
  <div class="row  d-flex justify-content-around">
    <?php
    $no=1;
    while($row=mysqli_fetch_assoc($result)) {
      ?>
      <div class="col my-3">
  <div class="card" style="width: 18rem;">
  <div class="card-body">
    <h5 class="card-title"><?php echo$row["userid"]?></h5>
    <p class="card-text"><?php echo$row["classid"]?></p>
    <p class="card-text"><?php echo$row["enrollmentdate"]?><p>
      <p class="card-text"><?php echo$row["payment"]?><p>
   <!-- <a href="#" class="btn btn-primary">Go somewhere</a>-->
  </div>
</div>
      </div>
    
          <?php
          }
      ?>

</div>
     
  

<?php
include("footer.php");
?>
   
   