<?php
include("adminheader.php");
include("adminconfig.php");

if(isset($_GET["delete_id"])){
    $id=$_GET["delete_id"];
    $delete_query="DELETE FROM `users` WHERE id=$id";
    mysqli_query($db,$delete_query);
}


$query="SELECT * FROM `users`";
$result=mysqli_query($db, $query);
?>

<div class="container-xxl py-2">

  <div class="container mt-5">
                        <div class="contact-box">
                            <h2 class="text-center mb-5" style="font-size:60px;font-weight:bold;">
                                Student Details
                            </h2>

</div>
</div>
</div>

<div class="container">
  <div class="row">
    <table class="table">
  <thead>
    <tr>
      <th scope="col">Id</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Password</th>
      <th scope="col">Contact</th>
      <th scope="col">Address</th>
      
    </tr>
  </thead>
  <tbody>
    <?php
    $no=1;
    while($row=mysqli_fetch_assoc($result))    
      {?>
      <tr>
        <th scope="row">
          <?php echo$row["id"] ?></th>
          <td><?php echo$row["name"]?></td>
          <td><?php echo$row["email"]?></td>
          <td><?php echo$row["password"]?></td>
          <td><?php echo$row["contact"]?></td>
          <td><?php echo$row["address"]?></td>
           <!--<td><a href="../editcategory.php?id=<?php echo $row["id"]?>" class="btn btn-primary">Edit</a></td>
          <td><a href="?delete_id=<?php echo $row["id"] ;?>">Delete</a></td><-->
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