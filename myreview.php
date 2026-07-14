
<?php
include("header.php");
include("config.php");

$user_id = $_SESSION['user_id'];

$query =  "SELECT review.*, cooking_class.classname
          FROM review
          INNER JOIN cooking_class
          ON review.classid = cooking_class.id
          WHERE review.userid= userid";


$result = mysqli_query($db, $query);
?>

<!DOCTYPE html>
<html>

<head>
    <title class="text-center">My Review</title>
</head>

<body>

    <div class="container mt-5">
        <h2 class="text-center">My Review</h2>

        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Class Name</th>
                <th>Rating</th>
                <th>Review</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <!--<td>
                        <img src="./admin/product_image/<?php echo $row['product_image']; ?>" style="width=200px; height:200px;">
                    </td><-->
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['classname']; ?></td>
                    <td><?php echo $row['rating']; ?> ⭐</td>
                    
                     
                    <td><?php echo $row['review']; ?></td>
                    <div class="col mb-3">

                       
                    </div>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>

</html>
<?
include("footer.php");
?>
