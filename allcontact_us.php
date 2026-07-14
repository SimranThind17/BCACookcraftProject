<?php
include("header.php");
include("config.php");

if(isset($_GET["delete_id"])){
    $id=$_GET["delete_id"];
    $delete_query="DELETE FROM `users` WHERE id=$id";
    mysqli_query($db,$delete_query);
}



$query="SELECT * FROM `contact_us`";
$result=mysqli_query($db, $query);
?>

<div class="container-xxl py-2">
  <div class="container d-flex justify-content-center">
    <div class="row g-5 d-flex justify-content-center">
      <div class="col-lg-12 text-center">
        <p class="fs-5 fw-bold text-primary"></p>
        <h1 class="display-5">All Contact Us</h1>
</div>
</div>
</div>

<div class="container">
  <div class="row">
    <table class="table">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">name</th>
      <th scope="col">email</th>
      <th scope="col">subject</th>
      <th scope="col">message</th>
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
          <?php echo$row["id"] ?></th>
          <td><?php echo$row["name"]?></td>
          <td><?php echo$row["email"]?></td>
          <td><?php echo$row["subject"]?></td>
          <td><?php echo$row["message"]?></td>
          <td><a href="editcategory.php?id=<?php echo $row["id"]?>" class="btn btn-primary">Edit</a></td>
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