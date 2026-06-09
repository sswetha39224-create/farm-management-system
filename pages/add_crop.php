<?php
include '../config.php';

if(isset($_POST['submit']))
{
    $crop_name = $_POST['crop_name'];
    $season = $_POST['season'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO crops(crop_name, season, quantity)
            VALUES('$crop_name','$season','$quantity')";

    mysqli_query($conn, $sql);

    echo "<script>alert('Crop Added Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Crop</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f4f6f9;
}

.container{
    width:450px;
    margin:60px auto;
}

.card{
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
}

h2{
    text-align:center;
    color:#2e7d32;
    margin-bottom:25px;
}

label{
    font-weight:bold;
    display:block;
    margin-bottom:5px;
}

input{
    width:100%;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    margin-bottom:15px;
}

.btn{
    width:100%;
    background:#2e7d32;
    color:white;
    border:none;
    padding:12px;
    border-radius:8px;
    cursor:pointer;
    font-size:16px;
}

.btn:hover{
    background:#1b5e20;
}

.back{
    text-align:center;
    margin-top:15px;
}

.back a{
    text-decoration:none;
    color:#2e7d32;
    font-weight:bold;
}
</style>

</head>
<body>

<div class="container">
<div class="card">

<h2>Add Crop</h2>

<form method="POST">

<label>Crop Name</label>
<input type="text" name="crop_name" required>

<label>Season</label>
<input type="text" name="season" required>

<label>Quantity</label>
<input type="number" name="quantity" required>

<button type="submit" name="submit" class="btn">
Save Crop
</button>

</form>

<div class="back">
<a href="../index.php">← Back to Dashboard</a>
</div>

</div>
</div>

</body>
</html>