<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body bg-light>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-light text-center"><h3>Order form</h3>

                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <label for="" class="form-label">full name</label>
                        <input type="text" class="form-control mb-3" name="n1">
                        <label for="" class="form-label">email</label>
                        <input type="email" class="form-control mb-3" name="n2">
                        <label for="" class="form-label">product</label>
                        <input type="text" class="form-control mb-3" name="n3">
                        <label for="" class="form-label">quantity</label>
                        <input type="text" class="form-control mb-3" name="n4">
                        <label for="" class="form-label">address</label>
                        <textarea class="form-control" name="n5"></textarea>
                        <button type="submit" class="btn btn-primary" name="submit">Place order</button>
                    </form>
                </div>
                </div>
            </div>
        </div>
    </div>
    <?php

    if(isset($_POST['submit'])){
        $a=$_POST['n1'];
        $b=$_POST['n2'];
        $c=$_POST['n3'];
        $d=$_POST['n4'];
        $e=$_POST['n5']; 

        $servername="localhost";
        $username="root";
        $password="";
        $dbname="mycommerce";

        $conn=new mysqli($servername,$username,$password,$dbname);

        if($conn->connect_error){
            die("connection failed:".$conn->connect_error);
        }

        $sql="INSERT INTO orders(fullname,email,product,quantity,address)VALUES('".$a."','".$b."','".$c."','".$d."','".$e."')";
        if($conn->query($sql)===true){
        echo "order placed successfully";

        }
        else{
            echo "Error:".$sql."<br>".$conn->error;
        }
        $conn->close();
    }
        ?>
</body>
</html>