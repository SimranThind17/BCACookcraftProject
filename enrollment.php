<?php
include("header.php");
include("config.php");

$id=$_GET["id"];
$pricequery = "SELECT `fees` FROM `cooking_class` WHERE id=$id ";
$priceresult=mysqli_query($db,$pricequery);
$row=mysqli_fetch_assoc($priceresult);

$payment=$row["fees"];
if($_SERVER["REQUEST_METHOD"]=="POST"){

  $userid = $_SESSION["user_id"];

  $id=$_GET["id"];



// if(isset($_POST["submit_btn"])){


//$userid = $_SESSION["user_id"];

//$id=$_GET["id"];

$classid =(int) $_GET["id"];
$enrollmentdate=$_POST["enrollmentdate"];

//   $pricequery = "SELECT `fees` FROM `cooking_class` WHERE id=$id ";
// $priceresult=mysqli_query($db,$pricequery);
// $row=mysqli_fetch_assoc($priceresult);



$query="INSERT INTO `enrollment`(`userid`, `classid`, `enrollmentdate`, `payment`) VALUES ('$userid','$classid','$enrollmentdate','$payment')";
$result=mysqli_query($db,$query);

if($result){
    echo("<br><br><br>
    added succesfully");
}
else{
    echo("not added");
}

}

?>
        <!-- Contact Start -->
         <section id="contact" class="contact section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row d-flex justify-content-center">
          

          <div class="col-md-6">
            <div class="card shadow p-5 border-0 rounded-4">
                <h3 class="text-center mb-4"> Enroll Now</h3>
             

              <form  method="post" id="enrollform">
               <!-- <div class="row g-4"><-->

                        <div class="col-mb-8">
                         <input type="date" class="form-control"name="enrollmentdate" id="enrollmentdate" placeholder="enrollmentdate" required="">
                        </div>
                   
                            <div class="text-center mt-5">
                        <button type="Submit" name="submit_btn" class="btn btn-warning px-5" id="rzp-button1">Register</button>
                       </div>
                     
</div>
</form>
</div>
</div>
        <!-- Contact End -->
       
        <?php
include("footer.php");
?>

<button id="rzp-button1">Pay</button>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    "key":"rzp_test_TCqgRXGRWtG3Es", // Enter the Key ID generated from the Dashboard
    "amount":"<?php echo $payment * 100;?>", // Amount is in currency subunits. 
    "currency": "INR",
    "name": "Acme Corp", //your business name
    "description": "Test Transaction",
    "image": "https://example.com/your_logo",
    handler:function(response){
        document.getElementById("enrollform").submit();
    },
    
    "prefill": { //We recommend using the prefill parameter to auto-fill customer's contact information especially their phone number
        "name": "<name>", //your customer's name
        "email": "<email>",
        "contact": "<phone>" //Provide the customer's phone number for better conversion rates 
    },
    
    "notes": {
        "address": "Razorpay Corporate Office"
    },
    "theme": {
        "color": "#3399cc"
    }
};
var rzp1 = new Razorpay(options);
document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}
</script>


