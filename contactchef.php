<?php
include("header.php");
include("config.php");

if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $query = "INSERT INTO contact_us(name,email,subject,message)
    VALUES('$name','$email','$subject','$message')";

    $result = mysqli_query($db, $query);

    if ($result) {
        echo "<script>alert('Your message has been sent successfully');</script>";
    } else {
        echo "<script>alert('Message not sent');</script>";
    }
}
?>




<!-- Contact Section -->
<section id="contact" class="contact section">
    <div class="col-lg-12">
        <div class="contact-form-card" data-aos="fade-up" data-aos-delay="200">


            <div class="container mt-4">
                <div class="contact-box">
                    <h2 class="text-center mb-5" style="font-size:60px;font-weight:bold;">
                        Contact Chef
                    </h2>
                    <div class="row justify-content-center">
                        <div class="col-md-8">


                            <form method="post">


                                <div class="mb-3">
                                    <label>Name</label>
                                    <input type="text"
                                        name="name"
                                        class="form-control"
                                        placeholder="Enter your name" required>
                                </div>


                                <div class="mb-1">
                                    <label>Email</label>
                                    <input type="email"
                                        name="email"
                                        class="form-control"
                                        placeholder="Enter your email"
                                        required>
                                </div>


                                <div class="mb-3">
                                    <label>Subject</label>
                                    <input type="text"
                                        name="subject"
                                        class="form-control"
                                        placeholder="Cooking Class Enquiry" required>
                                </div>



                                <div class="mb-3">
                                    <label>Message</label>
                                    <textarea
                                        name="message"
                                        class="form-control"
                                        rows="5"
                                        placeholder="Write your message to chef..."
                                        required></textarea>
                                </div>



                                <button type="submit" name="submit" class="btn btn-warning w-100">
                                    Send Message
                                </button>


                            </form>


                        </div>

                    </div>
</section><!-- /Contact Section -->

</main>
<?php

include("footer.php");
?>