<?php
include("../config.php");

$id = $_GET['id'];

$sql = "DELETE FROM crops WHERE crop_id=$id";

mysqli_query($conn, $sql);

header("Location: view_crops.php");
exit();
?>