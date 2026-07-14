<?php
include("adminheader.php");
include("adminconfig.php");


if(isset($_GET["delete_id"])){
    $id=$_GET["delete_id"];
    $delete_query="DELETE FROM `users` WHERE id=$id";
    mysqli_query($db,$delete_query);
}



$query= "SELECT * FROM `category`";
$result=mysqli_query( $db, $query);
?>

<div class="container-xxl py-2">
  <div class="container d-flex justify-content-center">
    <div class="row g-5 d-flex justify-content-center">
      <div class="col-lg- 12 text-center">
        <p class="fs-5 fw-bold text-primary"></p>
        <h1 class="display-5">All Categories</h1>
</div>
</div>
</div>

<div class="container">
  <div class="row">
    <table class="table">
  <thead>
    <tr>
      <th scope="col">ID</th>
      <th scope="col">Category_Name</th>
      <th scope="col">Category_Image</th>
      <th scope="col">Category_Description</th>
       <th>Action</th>
      
    </tr>
  </thead>
  <tbody>
    <?php
    $no=1;
    while($row=mysqli_fetch_assoc($result))
      {?>
      <tr>
        <th scope="row">
          <?php echo $no ?></th>
          <td><?php echo$row["category_name"]?></td>
          <td><img src="categoryimage/<?php echo $row["category_image"]?>" alt="category_image" width="100px"height="100px"></td>
           <td><?php echo$row["category_description"]?></td>
          <td><a href="editcategories.php?id=<?php echo $row["id"]?>" class="btn btn-primary">Edit</a></td>
          <td><a href="?delete_id=<?php echo $row["id"]?>" class="btn btn-primary">Delete</a></td>
          
          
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
include("adminfooter.php");
?>