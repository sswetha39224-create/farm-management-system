<?php
include("../config.php");

$id = $_GET['id'];

if(isset($_POST['update']))
{
    $crop_name = $_POST['crop_name'];
    $season = $_POST['season'];
    $quantity = $_POST['quantity'];

    mysqli_query($conn,
    "UPDATE crops
    SET crop_name='$crop_name',
        season='$season',
        quantity='$quantity'
    WHERE crop_id=$id");

    header("Location: view_crops.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM crops WHERE crop_id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>

<html>
<head>
    <title>Edit Crop</title>

```
<style>
    body{
        margin:0;
        font-family:Arial,sans-serif;
        background:#f4f7f6;
    }

    .header{
        background:linear-gradient(135deg,#2e7d32,#4caf50);
        color:white;
        text-align:center;
        padding:25px;
    }

    .container{
        width:500px;
        margin:50px auto;
    }

    .card{
        background:white;
        padding:30px;
        border-radius:15px;
        box-shadow:0 5px 20px rgba(0,0,0,0.15);
    }

    h2{
        text-align:center;
        color:#2e7d32;
        margin-bottom:25px;
    }

    label{
        font-weight:bold;
        display:block;
        margin-top:15px;
    }

    input{
        width:100%;
        padding:12px;
        margin-top:5px;
        border:1px solid #ccc;
        border-radius:8px;
        box-sizing:border-box;
    }

    .btn{
        width:100%;
        background:#2e7d32;
        color:white;
        border:none;
        padding:12px;
        margin-top:20px;
        border-radius:8px;
        cursor:pointer;
        font-size:16px;
    }

    .btn:hover{
        background:#1b5e20;
    }
</style>
```

</head>

<body>

<div class="header">
    <h1>🌾 Farm Management System</h1>
</div>

<div class="container">
<div class="card">

<h2>Edit Crop</h2>

<form method="POST">

<label>Crop Name</label> <input type="text" name="crop_name"
value="<?php echo $row['crop_name']; ?>" required>

<label>Season</label> <input type="text" name="season"
value="<?php echo $row['season']; ?>" required>

<label>Quantity</label> <input type="number" name="quantity"
value="<?php echo $row['quantity']; ?>" required>

<input type="submit" name="update"
value="Update Crop" class="btn">

</form>

</div>
</div>

</body>
</html>
