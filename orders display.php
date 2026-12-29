<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    

    <div class="container mt-5">
        <h2 class="text-center mb-4">Customer Orders</h2>

        <table class="table table-bordered">
            <tr>
                <th>Full name</th>
                <th>email</th>
                <th>product</th>
                <th>quantity</th>
                <th>address</th>
            </tr>
            <?php
            $username="root";
            $password="";
            $dbname="mycommerce";

            $mysqli=new mysqli("localhost",$username,$password,$dbname);

            $query="SELECT*FROM orders";
            if($result=$mysqli->query($query)){
                while($row=$result->fetch_assoc()){
                    $a=$row['fullname'];
                    $b=$row['email'];
                    $c=$row['product'];
                    $d=$row['quantity'];
                    $e=$row['address'];

                
            
            ?>
            
            <tr>
              <td><?php echo $a?></td>
              <td><?php echo $b?></td>
              <td><?php echo $c?></td>
              <td><?php echo $d?></td>
              <td><?php echo $e?></td>
              <td><button class="btn btn-warning">edit</button></td>
              <td><a href="delete.php?id=<?php echo $row['id']?>" class="btn btn-danger">delete</a></td>
              
            </tr>
            <?php
            }

            $result->free();
            }
            ?>
            
            
        </table>
    </div>
</body>
</html>