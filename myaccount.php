<?php

include("header.php");
include("config.php");

// Login Check
if(!isset($_SESSION['user_id']))
{
    echo "<script>
    alert('Please Login First');
    window.location='login.php';
    </script>";
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch User Details
$userQuery = mysqli_query($db,"
SELECT *
FROM users
WHERE id='$user_id'
");

$user = mysqli_fetch_assoc($userQuery);

// Fetch My Enrollments
$enrollmentQuery = mysqli_query($db,"
SELECT 
enrollment.*,
 cooking_class.classname,
cooking_class.chefname,
cooking_class.duration
FROM enrollment
INNER JOIN cooking_class
ON enrollment.classid = cooking_class.id
WHERE enrollment.userid='$user_id'
ORDER BY enrollment.id DESC
");

// Fetch My Reviews
$reviewQuery = mysqli_query($db,"
SELECT review.*, 
cooking_class.classname
FROM review
INNER JOIN cooking_class
ON review.classid = cooking_class.id
WHERE review.userid='5'
ORDER BY review.id DESC
");



// Fetch Contact Messages
$contactQuery = mysqli_query($db,"
SELECT *
FROM contact_us
WHERE email='".$user['email']."'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>User Profile</title>

<style>

body{
    margin:0;
    padding:0;
    background:#f5f5f5;
    font-family:Arial, Helvetica, sans-serif;
}

.container{
    width:90%;
    margin:30px auto;
}

h1{
    text-align:center;
    color:#333;
    margin-bottom:30px;
}

.card{
    background:#fff;
    padding:20px;
    border-radius:8px;
    box-shadow:0px 2px 8px rgba(0,0,0,0.2);
    margin-bottom:30px;
}

.card h2{
    color:#ff6600;
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table tr td{
    border:1px solid #ddd;
    padding:12px;
}

.label{
    width:180px;
    font-weight:bold;
    background:#fafafa;
}

</style>

</head>

<body>

<div class="container">

<h1>My Profile</h1>

<div class="card">

<h2>User Information</h2>

<table>

<tr>
<td class="label">Name</td>
<td><?php echo $user['name']; ?></td>
</tr>

<tr>
<td class="label">Email</td>
<td><?php echo $user['email']; ?></td>
</tr>

<tr>
<td class="label">Contact</td>
<td><?php echo $user['contact']; ?></td>
</tr>

<tr>
<td class="label">Address</td>
<td><?php echo $user['address']; ?></td>
</tr>

<tr>
<td class="label">Status</td>
<td><?php echo $user['status']; ?></td>
</tr>

<tr>
<td class="label">Account Created</td>
<td><?php echo $user['created_at']; ?></td>
</tr>

</table>

</div>
<div class="card">

<h2>My Enrollments</h2>

<?php
if(mysqli_num_rows($enrollmentQuery) > 0)
{
?>

<table>

<tr>
    <th>Classname</th>
    <th>Chef Name</th>
    <th>Duration</th>
    <th>Enrollment Date</th>
    <th>Payment Status</th>
    <th>Status</th>
</tr>

<?php
while($row = mysqli_fetch_assoc($enrollmentQuery))
{
?>

<tr>

<td><?php echo $row['classname']; ?></td>

<td><?php echo $row['chefname']; ?></td>

<td><?php echo $row['duration']; ?></td>

<td><?php echo $row['enrollmentdate']; ?></td>

<td><?php echo $row['payment']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php
}
?>

</table>

<?php
}
else
{
    echo "<p> No Enrollments Found.</p>";
}
?>

</div>
<div class="card">

<h2>My Reviews</h2>

<?php
if(mysqli_num_rows($reviewQuery) > 0)
{
?>

<table>

<tr>
    <th>Class Name</th>
    <th>Rating</th>
    <th>Review</th>
    <th>Status</th>
    
</tr>

<?php
while($row = mysqli_fetch_assoc($reviewQuery))
{
?>

<tr>

<td><?php echo $row['classname']; ?></td>

<td><?php echo $row['rating']; ?>/5</td>

<td><?php echo $row['review']; ?></td>

<td><?php echo $row['status']; ?></td>

<!--<td><?php echo $row['created_at']; ?></td><-->

</tr>

<?php
}
?>

</table>

<?php
}
else
{
    echo "<p> No Reviews Found.</p>";
}
?>

</div>
<div class="card">

<h2>My Contact Messages</h2>

<?php
if(mysqli_num_rows($contactQuery)>0)
{
?>

<table border="1" cellpadding="10" cellspacing="0" width="100%">

<tr>
    <th>Subject</th>
    <th>Message</th>
    <th>Status</th>
    <th>Date</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($contactQuery))
{
?>

<tr>
    <td><?php echo $row['subject']; ?></td>
    <td><?php echo $row['message']; ?></td>
    <td><?php echo $row['status']; ?></td>
    <td><?php echo $row['created_at']; ?></td>
</tr>

<?php
}
?>

</table>

<?php
}
else
{
    echo "<h3>No Contact Messages Found.</h3>";
}
?>

</div>

<?php
include("footer.php");
?>