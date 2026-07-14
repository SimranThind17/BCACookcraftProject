<?php
session_start();
session_destroy();
echo"<script>window.location.assign('index.php?msg=login successfully')</script>";
?>