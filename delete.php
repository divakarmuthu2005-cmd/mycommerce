<?php
    $servername="localhost";
    $username="root";
    $password="";
    $dbname="mycommerce";

    $conn=new mysqli($servername,$username,$password,$dbname);

    if(isset($_GET['id'])){
        $id=$_GET['id'];
        try{
        if($conn->connect_error){
            die("connection failed:".$conn->connect_error);
        }else{
            $sql="DELETE FROM orders WHERE id='".$id."'";

            if($conn->query($sql)==TRUE){
                echo "record deleted successfully";
            }else{
                echo "Error:".$sql."<br>".$conn->error;
            }
            $conn->close();
            header("location:orders display.php");
        }
        }catch(PDOException $e){
            echo "an error occured:".$e->getMessage();
        }
        }else{
            echo "<h1>wrong request</h1>";
        }
        $conn=null;
        
    
    ?>