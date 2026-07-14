<?php
include("adminheader.php");
include("adminconfig.php");

if(isset($_GET["delete_id"])){
    $id=$_GET["delete_id"];
    $delete_query="DELETE FROM `users` WHERE id=$id";
    mysqli_query($db, $delete_query);
}
if(isset($_GET["recipe_id"])){
    $id=$_GET["recipe_id"];
   $query1="UPDATE `recipe` SET `status`='approve' WHERE id=$id";
    mysqli_query($db, $query1);
}

$query="SELECT * FROM `recipe`";

$result=mysqli_query($db, $query);
?>

<div class="container-xxl py-5">
  <div class="container d-flex justify-content-center">
    <div class="row g-5 d-flex justify-content-center">
      <div class="col-lg- 12 text-center">
        <p class="fs-5 fw-bold text-primary"></p>
        <h1 class="display-5">All Recipe</h1>
</div>
</div>
</div>

<div class="container">
  <div class="row">
    <table class="table">
  <thead>
    <tr>
      <th scope="col">userid</th>
      <th scope="col">categoryid</th>
      <th scope="col">recipename</th>
      <th scope="col">ingredients</th>
      <th scope="col">instructions</th>
      <th scope="col">image</th>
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
          <?php echo$row["userid"] ?></th>
          <td><?php echo$row["categoryid"]?></td>
          <td><?php echo$row["recipename"]?></td>
          <td><?php echo$row["ingredients"]?></td>
          <td><?php echo$row["instructions"]?></td>
           <td><img src="recipeimage/<?php echo $row["image"];?>" width="100" height="100" alt="" ></td>
           <td><?php
           $id=$row["id"];
           $status=$row["status"];
           if($status=="approve"){
            echo("approved");

           }
           else{
            echo"           <a href='?recipe_id=$id' class='btn btn-primary'>Approve Recipe</a>";
           }
            ?>
            </td>
            
          <td><?php
           $id=$row["id"];
           $status=$row["status"];
           if($status=="rejected"){
            echo("rejected");

           }
           else{
            echo"           <a href='?recipe_id=$id' class='btn btn-primary'>reject Recipe</a>";
           }
            ?>
            </td>
         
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