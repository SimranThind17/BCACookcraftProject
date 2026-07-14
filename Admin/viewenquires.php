<?php

include("adminheader.php");
include("adminconfig.php");
?>





<div class="container mt-5">

    <div class="enquiry-box">
        <div class="contact-box">
            <h2 class="text-center mb-5" style="font-size:60px;font-weight:bold;">
                Contact Chef Enquires
            </h2>





            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                    </tr>
                </thead>


                <tbody>

                    <?php

                    $query = "SELECT * FROM contact_us ORDER BY id DESC";

                    $result = mysqli_query($db, $query);


                    while ($row = mysqli_fetch_assoc($result)) {

                    ?>

                        <tr>

                            <td><?php echo $row['id']; ?></td>

                            <td><?php echo $row['name']; ?></td>

                            <td><?php echo $row['email']; ?></td>

                            <td><?php echo $row['subject']; ?></td>

                            <td><?php echo $row['message']; ?></td>

                        </tr>


                    <?php
                    }

                    ?>

                </tbody>


            </table>


        </div>

    </div>

    <?php
    include("adminfooter.php");
    ?>