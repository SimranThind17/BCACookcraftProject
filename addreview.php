<?php


include("header.php");
include("config.php");

if(!isset($_SESSION['user_id']))
{
    echo "<script>
    alert('Please Login First');
    window.location='login.php';
    </script>";
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['submit']))
{
    $classid = $_POST['classid'];
    $rating  = $_POST['rating'];
    $review  = mysqli_real_escape_string($db,$_POST['review']);

    $check = mysqli_query($db,"SELECT * FROM review WHERE userid='$user_id' AND classid='$classid'");

    if(mysqli_num_rows($check)>0)
    {
        echo "<script>alert('You have already reviewed this class.');</script>";
    }
    else
    {
        $insert = mysqli_query($db,"
        INSERT INTO review(userid,classid,rating,review,status,created_at)
        VALUES('$user_id','$classid','$rating','$review','active',NOW())
        ");

        if($insert)
        {
            echo "<script>
            alert('Review Added Successfully');
            window.location='myaccount.php';
            </script>";
        }
        else
        {
            echo mysqli_error($db);
        }
    }
}

$class = mysqli_query($db,"
SELECT cooking_class.id,cooking_class.classname
FROM enrollment
INNER JOIN cooking_class
ON enrollment.classid=cooking_class.id
WHERE enrollment.userid='$user_id'
");
?>

<style>
body{
    background:#f5f5f5;
    font-family:Arial,Helvetica,sans-serif;
}

.review-container{
    width:500px;
    margin:60px auto;
    background:#fff;
    padding:30px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
}

.review-container h2{
    text-align:center;
    color:#b76e2b;
    margin-bottom:25px;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    font-weight:bold;
    margin-bottom:6px;
}

.form-control{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    font-size:15px;
    box-sizing:border-box;
}

textarea.form-control{
    height:120px;
    resize:none;
}

.btn-submit{
    width:100%;
    padding:12px;
    background:#b76e2b;
    color:white;
    border:none;
    border-radius:5px;
    font-size:16px;
    cursor:pointer;
}

.btn-submit:hover{
    background:#8f541f;
}
</style>

<div class="review-container">

<h2>Add Review</h2>

<form method="post">

<div class="form-group">
<label>Select Class</label>

<select name="classid" class="form-control" required>
<option value="">Select Class</option>

<?php
while($row=mysqli_fetch_assoc($class))
{
?>
<option value="<?php echo $row['id']; ?>">
<?php echo $row['classname']; ?>
</option>
<?php
}
?>

</select>
</div>

<div class="form-group">
<label>Rating</label>

<select name="rating" class="form-control" required>
<option value="">Select Rating</option>
<option value="1">⭐ 1 Star</option>
<option value="2">⭐⭐ 2 Stars</option>
<option value="3">⭐⭐⭐ 3 Stars</option>
<option value="4">⭐⭐⭐⭐ 4 Stars</option>
<option value="5">⭐⭐⭐⭐⭐ 5 Stars</option>
</select>
</div>

<div class="form-group">
<label>Review</label>

<textarea name="review" class="form-control" placeholder="Write your review here..." required></textarea>
</div>

<input type="submit" name="submit" value="Submit Review" class="btn-submit">

</form>

</div>

<?php
include("footer.php");
?>