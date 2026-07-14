<?php
include("adminheader.php");
include("adminconfig.php");

$query = "SELECT 
    enrollment.*,
    users.name AS user_name,
    cooking_class.classname
FROM enrollment

JOIN users 

ON enrollment.userid = users.id

JOIN cooking_class
ON enrollment.classid = cooking_class.id";
$result = mysqli_query($db, $query);


?>




<div class="container-xxl py-5">
  <div class="container d-flex justify-content-center">
    <div class="row g-5 d-flex justify-content-center">
      <div class="col-lg- 12 text-center">
        <p class="fs-5 fw-bold text-primary"></p>
        <h1 class="display-5">All Enrollment</h1>
</div>
</div>
</div>

<div class="container">
  <div class="row">
    <table class="table">
  <thead>
    <tr>
      
      <th scope="col">username</th>
      <th scope="col">classid</th>
      <th scope="col">payment</th>
    
      
    </tr>
  </thead>
  <tbody>
    <?php
    $no=1;
    while($row=mysqli_fetch_assoc($result))
      {?>
      <tr>
        <th scope="row">
          
          <?php echo $row["user_name"] ?></th>

          <td> <?php echo$row["classid"]?></td>

        
           <td><?php echo$row["payment"]?></td>
     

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