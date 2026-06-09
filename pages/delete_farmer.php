<?php
include("../config.php");

$id = $_GET['id'];

$sql = "DELETE FROM farmers WHERE farmer_id=$id";

mysqli_query($conn, $sql);

header("Location: view_farmers.php");
exit();
?>