<?php
include("header.php");
include("config.php");

if (isset($_GET["delete_id"])) {
  $id = $_GET["delete_id"];
  $delete_query = "DELETE FROM `users` WHEREid=$id";
  mysqli_query($db, $delete_query);
}

$query = "SELECT * FROM `category`";
$result = mysqli_query($db, $query);
?>

<div class="container-xxl py-2">
  <div class="container d-flex justify-content-center">
    <div class="row g-5 d-flex justify-content-around">
      <div class="col-lg-12 text-center">
        <p class="fs-5 fw-bold text-primary"></p>
        <h1 class="display-5">All Categories</h1>
</div>
    </div>
  </div>

  <div class="container">
    <div class="row d-flex justify-content-around">
      <?php
      while ($row = mysqli_fetch_assoc($result)) {
      ?>
        <div class="col-md-3 mb-5">
            <div class="card" style="width:250px; height:450px;">
            <img src="./Admin/categoryimage/<?php echo $row["category_image"] ?>" class="card-img-top" alt="..."style="height:200px";>
            <div class="card-body">
              <h5 class="card-title"><?php echo $row["category_name"] ?></h5>
              <p class="card-text"><?php echo $row["category_description"] ?></p>
               <a href="./viewclasses.php?id=<?php echo $row['id']?>" class="btn btn-primary">View classes</a>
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