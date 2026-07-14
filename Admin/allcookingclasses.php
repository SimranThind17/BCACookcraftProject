<?php
include("adminheader.php");
include("adminconfig.php");

if(isset($_GET["delete_id"])){
    $id=$_GET["delete_id"];
    $delete_query="DELETE FROM `users` WHERE id=$id";
    mysqli_query($db,$delete_query);
}



$query="SELECT * FROM `cooking_class`";
$result=mysqli_query($db, $query);
?>

<div class="container-xxl py-2">
  <div class="container d-flex justify-content-center">
    <div class="row g-5 d-flex justify-content-center">
      <div class="col-lg- 12 text-center">
        <p class="fs-5 fw-bold text-primary"></p>
        <h1 class="display-5">All cooking classes</h1>
</div>
</div>
</div>

<div class="container">
  <div class="row">
    <table class="table">
  <thead>
    <tr>
      <th scope="col">categoryid</th>
      <th scope="col">classname</th>
      <th scope="col">chefname</th>
      <th scope="col">duration</th>
      <th scope="col">fees</th>
      <th scope="col">image</th>
      <th scope="col">description</th>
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
          <?php echo$row["categoryid"] ?></th>
          <td><?php echo$row["classname"]?></td>
          <td><?php echo$row["chefname"]?></td>
          <td><?php echo$row["duration"]?></td>
          <td><?php echo$row["fees"]?></td>
          <td><img src="cookingimage/<?php echo $row["image"]?>" width="100px" height="100px" alt="image" ></td>
          <td><?php echo$row["description"]?></td>
          <td><a href="editcookingclasses.php?id=<?php echo $row["id"]?>" class="btn btn-primary">Edit</a></td>
          <td><a href="?delete_id=<?php echo $row["id"]?>"class="btn btn-primary">Delete</a></td>
          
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