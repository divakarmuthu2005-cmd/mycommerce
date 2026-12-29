<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">

        <div class="row justify-content-center">
          <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-light text-center">
                    <h3 class="">login form</h3>
                </div>

                <div class="card-body">
                    <form action="login.php" method="POST">
                       
                        <label class="form-label">email</label>
                        <input type="email" class="form-control mb-3" name="email">
                        <label class="form-label">password</label>
                        <input type="password" class="form-control mb-3" name="pwd">
                        
                        <button type="submit" class="btn btn-success" name="submit">Signup</button>


                    </form>
                </div>
              

            
            </div>

          </div>
        </div>
    </div>

    <?php
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="mycommerce";

    $conn=mysqli_connect($servername,$username,$password,$dbname);

    if(!$conn){
        die("could not connect".mysqli_error($conn));
    }

    if(isset($_POST['submit'])){
        $user=$_POST['email'];
        $pass=$_POST['pwd'];

    $sql="SELECT * FROM signup where email='$user' and password='$pass' ";

    $query_run=mysqli_query($conn,$sql);

    if(mysqli_num_rows($query_run)==1){
        echo "<script>window.open('product.php','_self')</script>";
    }
    else{
        echo "invalid user name";
    }
    }
       ?>
</body>
</html>