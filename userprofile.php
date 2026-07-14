<?php
include("header.php");
include("config.php");

// Login Check
if(!isset($_SESSION["user_id"]))
{
    echo "<script>window.location.assign('login.php?msg=Please Login');</script>";
    exit();
}

$user_id = $_SESSION["user_id"];

// User Details
$userQuery = "SELECT * FROM users WHERE id='$user_id'";
$userResult = mysqli_query($db,$userQuery);
$user = mysqli_fetch_assoc($userResult);

// Enrollment Details
$enrollmentQuery = "SELECT enrollment.*, cooking_class.*
FROM enrollment
INNER JOIN cooking_class
ON enrollment.classid = cooking_class.id
WHERE enrollment.userid='$user_id'
ORDER BY enrollment.id DESC";

$enrollmentResult = mysqli_query($db,$enrollmentQuery);

// Review Details
$reviewQuery = "SELECT review.*, cooking_class.classname
FROM review
INNER JOIN cooking_class
ON review.classid = cooking_class.id
WHERE review.userid='$user_id'
ORDER BY review.id DESC";

$reviewResult = mysqli_query($db,$reviewQuery);

// Recipe Details
$recipeQuery = "SELECT * FROM recipe
WHERE userid='$user_id'
ORDER BY id DESC";

$recipeResult = mysqli_query($db,$recipeQuery);

// Contact Details
$contactQuery = "SELECT *
FROM contact_us
WHERE email='".$user['email']."'
ORDER BY id DESC";

$contactResult = mysqli_query($db,$contactQuery);
?>

<!-- Hero Section -->
 <div class="position-relative" style="height:420px;overflow:hidden;">

    <img src="Admin/cookingimage/background chef.avif"

         style="width:100%;height:100%;object-fit:cover;">

    <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.45);"></div>

    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);color:#fff;text-align:center;">
 

<!--<div class="position-relative" style="height:420px;overflow:hidden;">

    <img src="Admin/coo
        style="width:100%;height:100%;object-fit:cover;">

    <div style="position:absolute;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.45);"></div>

    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);color:#fff;text-align:center;"><-->

        <h1 class="display-4 text-white fw-bold" style="text-shadow:2px 2px 8px rgb(0,0,0,0.8);">
            Welcome,
            <?php echo ucwords($user['name']); ?>
        </h1>

        <p class="text-white fs-5">
            Your Personal Cooking Dashboard</p>

    </div>

</div>

<div class="container py-5">

<div class="row">

<!-- Sidebar -->

<div class="col-lg-3">

<div class="card shadow border-0 rounded-4">

<div class="card-body text-center">

<img src="Admin/cookingimage/profile pic.avif"
width="120"
height="120"
class="rounded-circle mb-3"
style="border:4px solid #D4A017;object-fit:cover;">

<h4>

<?php echo $user['name']; ?>

</h4>

<p>

<?php echo $user['email']; ?>

</p>

<hr>

<div class="list-group">

<a href="#profile"
class="list-group-item list-group-item-action active"
data-bs-toggle="tab">

👤 My Profile

</a>

<a href="#enrollment"
class="list-group-item list-group-item-action"
data-bs-toggle="tab">

📚 My Enrollments

</a>

<a href="#review"
class="list-group-item list-group-item-action"
data-bs-toggle="tab">

⭐ My Reviews

</a>

<!--<a href="myreview"
class="list-group-item list-group-item-action"
data-bs-toggle="tab">

🍽 Add Review

</a><-->


<a class="list-group-item list-group-item-action"

   data-bs-toggle="tab"

   href="#contact">

    📩 My Contact

</a>

<!--<a href="#contact"
class="list-group-item list-group-item-action"
data-bs-toggle="tab">

📩 My Enquiries

</a><-->

</div>

</div>

</div>

</div>

<!-- Right Content -->

<div class="col-lg-9">

<div class="tab-content">

<!-- Profile -->

<div class="tab-pane fade show active"
id="profile">

<div class="card shadow border-0 rounded-4">

<div class="card-header bg-warning">

<h4 class="text-white">

Profile Details

</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th width="35%">Name</th>

<td>

<?php echo $user['name']; ?>

</td>

</tr>

<tr>

<th>Email</th>

<td>

<?php echo $user['email']; ?>

</td>

</tr>

<tr>

<th>Contact</th>

<td>

<?php echo $user['contact']; ?>

</td>

</tr>

<tr>

<th>Address</th>

<td>

<?php echo $user['address']; ?>

</td>

</tr>

<tr>

<th>Status</th>

<td>

<?php

if($user['status']=="active")
{
echo "<span class='badge bg-success'>Active</span>";
}
else
{
echo "<span class='badge bg-danger'>Inactive</span>";
}

?>

</td>

</tr>

</table>

</div>

</div>

</div>
<!-- My Enrollments -->

<div class="tab-pane fade" id="enrollment">

<div class="card shadow border-0 rounded-4">

<div class="card-header bg-success text-white">

<h4 class="mb-0">My Enrollments</h4>

</div>

<div class="card-body">

<?php

if(mysqli_num_rows($enrollmentResult)>0)
{

while($row=mysqli_fetch_assoc($enrollmentResult))
{

?>

<div class="card shadow mb-4 border-0">

<div class="row g-0">

<div class="col-md-4">
    <!--<p style="color:red;">
        image =<?php echo $row['image'];?>
    </p><-->
<img src="Admin/cookingimage/<?php echo $row['image'];?>"
class="img-fluid rounded shadow"
style="width:300px; height:300px; object-fit:cover;">

</div>

<div class="col-md-8">

<div class="card-body">

<h3 class="text-success">

<?php echo $row['classname']; ?>

</h3>

<p>

<b>Chef Name :</b>

<?php echo $row['chefname']; ?>

</p>

<p>

<b>Enrollment Date :</b>

<?php echo $row['enrollmentdate']; ?>

</p>

<p>

<b>Fees :</b>

₹ <?php echo $row['fees']; ?>

</p>

<p>

<b>Payment :</b>

<?php echo $row['payment']; ?>

</p>

<p>

<b>Status:<?php echo $row['status']; ?></b>

<?php



// <?php

if($row['status']=="approved")
{

?>

<button
class="btn btn-warning"
data-bs-toggle="modal"
data-bs-target="#review<?php echo $row['id'];?>">

⭐ Give Review

</button>

<?php
}
?>

</div>

</div>

</div>

</div>

<!-- Review Modal -->

<div class="modal fade"
id="review<?php echo $row['id'];?>">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header bg-warning">

<h5 class="text-white">

Give Review

</h5>

<button
class="btn-close"
data-bs-dismiss="modal">

</button>

</div>

<div class="modal-body">

<form method="POST">

<input type="hidden"
name="userid"
value="<?php echo $user_id;?>">

<input type="hidden"
name="classid"
value="<?php echo $row['classid'];?>">

<div class="mb-3">

<label>Rating</label>

<select
name="rating"
class="form-control"
required>

<option value="">Select Rating</option>

<option value="5">⭐⭐⭐⭐⭐</option>

<option value="4">⭐⭐⭐⭐</option>

<option value="3">⭐⭐⭐</option>

<option value="2">⭐⭐</option>

<option value="1">⭐</option>

</select>

</div>

<div class="mb-3">

<label>Review</label>

<textarea
name="review"
class="form-control"
rows="5"
required></textarea>

</div>

<button
type="submit"
name="submit_review"
class="btn btn-warning w-100">

Submit Review

</button>

</form>

</div>

</div>

</div>

</div>

<?php

}
}

else

{

?>

<div class="alert alert-info text-center">

<h4>No Enrollments Found</h4>

<p>You have not enrolled in any cooking class.</p>

<a href="viewclasses.php"
class="btn btn-warning">

Browse Cooking Classes

</a>

</div>

<?php

}

?>

</div>

</div>

</div>
<!-- ================= My Reviews ================= -->

<div class="tab-pane fade" id="review">

<div class="card shadow border-0 rounded-4">

<div class="card-header bg-warning text-white">

<h4 class="mb-0">My Reviews</h4>

</div>

<div class="card-body">

<?php

if(mysqli_num_rows($reviewResult)>0)
{

while($row=mysqli_fetch_assoc($reviewResult))
{

?>

<div class="card mb-3 shadow-sm border-0">

<div class="card-body">

<h4 class="text-success">

<?php echo $row['classname']; ?>

</h4>

<p>

<strong>Rating :</strong>

<?php

for($i=1;$i<=$row['rating'];$i++)
{
echo "⭐";
}

?>

</p>

<p>

<strong>Review :</strong>

<?php echo $row['review']; ?>

</p>

<small class="text-muted">

<?php echo $row['created_at']; ?>

</small>

</div>

</div>

<?php

}

}

else

{

?>

<div class="alert alert-info text-center">

No Reviews Found.

</div>

<?php

}

?>

</div>

</div>

</div>


<!-- ================= Add Review ================= -->

<!--<div class="tab-pane fade" id="review">

<div class="card shadow border-0 rounded-4">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

Add Review

</h4>

</div>

<div class="card-body">

<?php

if(mysqli_num_rows($recipeResult)>0)
{

while($recipe=mysqli_fetch_assoc($recipeResult))
{

?>

<div class="card shadow mb-4 border-0">

<div class="row">

<div class="col-md-4">

<img src="recipe_image/<?php echo $recipe['image'];?>"

class="img-fluid w-100"

style="height:220px;object-fit:cover;">

</div>

<div class="col-md-8">

<div class="card-body">

<h3 class="text-success">

<?php echo $recipe['title']; ?>

</h3>

<p>

<strong>Category :</strong>

<?php echo $recipe['category']; ?>

</p>

<p>

<strong>Ingredients :</strong>

<?php echo $recipe['ingredients']; ?>

</p>

<p>

<strong>Instructions :</strong>

<?php echo $recipe['instructions']; ?>

</p>

<p>

<strong>Status : </strong>

<?php echo $recipe['status']; ?>

</p>

</div>

</div>

</div>

</div>

<?php

}

}

else

{

?>

<div class="alert alert-info text-center">

<h4>No Recipes Shared Yet</h4>

<a href="addreview.php" class="btn btn-warning">

Share Your First Review

</a>

</div>

<?php

}

?>

</div>

</div>

</div><-->

<!-- ================= My Enquiries ================= -->

<div class="tab-pane fade" id="contact">

<div class="card shadow border-0 rounded-4">

<div class="card-header bg-dark text-white">

<h4 class="mb-0">

My Enquiries

</h4>

</div>

<div class="card-body">

<?php

if(mysqli_num_rows($contactResult)>0)
{

while($contact=mysqli_fetch_assoc($contactResult))
{

?>

<div class="card shadow-sm mb-3 border-0">

<div class="card-body">

<h5>

<?php echo $contact['subject']; ?>

</h5>

<p>

<?php echo $contact['message']; ?>

</p>

<p>

<strong>Status :</strong>

<?php

if($contact['status']=="pending")
{

echo "<span class='badge bg-warning text-dark'>Pending</span>";

}
elseif($contact['status']=="replied")
{

echo "<span class='badge bg-success'>Replied</span>";

}
else
{

echo "<span class='badge bg-secondary'>".$contact['status']."</span>";

}

?>

</p>

<p>

<strong>Admin Reply :</strong>

</p>

<?php

if(!empty($contact['reply']))
{

?>

<div class="alert alert-success">

<?php echo nl2br($contact['reply']); ?>

</div>

<?php

}
else
{

?>

<div class="alert alert-warning">

Waiting for Admin Reply...

</div>

<?php

}

?>

<small class="text-muted">

<?php echo $contact['created_at']; ?>

</small>

</div>

</div>

<?php

}

}
else
{

?>

<div class="alert alert-info text-center">

No Enquiries Found.

</div>

<?php

}

?>

</div>

</div>

</div>

</div>

</div>

</div>

</div>

<?php

include("footer.php");

?>