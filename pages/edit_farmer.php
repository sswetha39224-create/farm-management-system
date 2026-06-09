<?php
include("../config.php");

$id = $_GET['id'];

if(isset($_POST['update']))
{
    $name = $_POST['farmer_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    mysqli_query($conn,
    "UPDATE farmers
    SET farmer_name='$name',
        phone='$phone',
        address='$address'
    WHERE farmer_id=$id");

    header("Location: view_farmers.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM farmers WHERE farmer_id=$id");
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>

<html>
<head>
    <title>Edit Farmer</title>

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

    input, textarea{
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

<h2>Edit Farmer</h2>

<form method="POST">

<label>Farmer Name</label> <input type="text" name="farmer_name"
value="<?php echo $row['farmer_name']; ?>" required>

<label>Phone Number</label> <input type="text" name="phone"
value="<?php echo $row['phone']; ?>" required>

<label>Address</label>

<textarea name="address" rows="4" required><?php echo $row['address']; ?></textarea>

<input type="submit" name="update"
value="Update Farmer" class="btn">

</form>

</div>
</div>

</body>
</html>
