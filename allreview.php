<?php
include("header.php");
include("config.php");


if(isset($_GET["delete_id"])){
    $id=$_GET["delete_id"];
    $delete_query="DELETE FROM `users` WHERE id=$id";
    mysqli_query($db,$delete_query);
}


$query="SELECT * FROM `review`";
$result=mysqli_query($db, $query);
?>

<div class="container-xxl py-2">
  <div class="container d-flex justify-content-center">
    <div class="row g-5 d-flex justify-content-center">
      <div class="col-lg- 12 text-center">
        <p class="fs-5 fw-bold text-primary"></p>
        <h1 class="display-5">All Review</h1>
</div>
</div>
</div>

<div class="container">
  <div class="row">
    <table class="table">
  <thead>
    <tr>
      <th scope="col">userid</th>
      <th scope="col">classid</th>
      <th scope="col">rating</th>
      <th scope="col">review</th>
      <th>Action</th>
      
    </tr>
  </thead>
  <tbody>
    <?php
    $no=1;
    while($row=mysqli_fetch_assoc($result))
      {
        ?>
      <tr>
        <th scope="row">
          <?php echo$row["userid"] ?></th>
          <td><?php echo$row["classid"]?></td>
          <td><?php echo$row["rating"]?></td>
          <td><?php echo$row["review"]?></td>
           <td><a href="editreview.php?id=<?php echo $row["id"]?>" class="btn btn-primary">Edit</a></td>
          <td><a href="?delete_id=<?php echo $row["id"] ;?>">Delete</a></td>
         
          </tr>
          <?php
           $no++;
      }
      ?>
     
  </tbody>
</table>
</div>
</div>

<?php
include("footer.php");
?>