<?php
include("../config.php");

$result = mysqli_query($conn, "SELECT * FROM crops");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Crops</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6f9;
            margin:0;
            padding:30px;
        }

        .container{
            max-width:1000px;
            margin:auto;
        }

        .header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
        }

        h1{
            color:#2e7d32;
        }

        .btn{
            background:#2e7d32;
            color:white;
            padding:10px 15px;
            text-decoration:none;
            border-radius:6px;
        }

        .btn:hover{
            background:#1b5e20;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        th{
            background:#2e7d32;
            color:white;
            padding:12px;
        }

        td{
            padding:12px;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f1f1f1;
        }

        .edit{
            background:#2196f3;
            color:white;
            padding:6px 10px;
            text-decoration:none;
            border-radius:4px;
        }

        .delete{
            background:#e53935;
            color:white;
            padding:6px 10px;
            text-decoration:none;
            border-radius:4px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Crops List</h1>
        <a href="add_crop.php" class="btn">+ Add Crop</a>
    </div>

    <table>
        <tr>
            <th>ID</th>
            <th>Crop Name</th>
            <th>Season</th>
            <th>Quantity</th>
            <th>Actions</th>
        </tr>

        <?php
        while($row = mysqli_fetch_assoc($result))
        {
            echo "<tr>
                    <td>".$row['crop_id']."</td>
                    <td>".$row['crop_name']."</td>
                    <td>".$row['season']."</td>
                    <td>".$row['quantity']."</td>
                    <td>
                        <a class='edit' href='edit_crop.php?id=".$row['crop_id']."'>Edit</a>
                        <a class='delete' href='delete_crop.php?id=".$row['crop_id']."'>Delete</a>
                    </td>
                  </tr>";
        }
        ?>
    </table>

</div>

</body>
</html>