<?php
include '../config.php';

if(isset($_POST['submit']))
{
    $name = $_POST['farmer_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO farmers(farmer_name, phone, address)
            VALUES('$name','$phone','$address')";

    mysqli_query($conn, $sql);

    echo "<script>alert('Farmer Added Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Farmer</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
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

        input, textarea{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:8px;
            margin-bottom:15px;
        }

        textarea{
            resize:none;
            height:90px;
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

        <h2>Add Farmer</h2>

        <form method="POST">

            <label>Farmer Name</label>
            <input type="text" name="farmer_name" required>

            <label>Phone Number</label>
            <input type="text" name="phone" required>

            <label>Address</label>
            <textarea name="address" required></textarea>

            <button type="submit" name="submit" class="btn">
                Save Farmer
            </button>

        </form>

        <div class="back">
            <a href="../index.php">← Back to Dashboard</a>
        </div>

    </div>
</div>

</body>
</html>