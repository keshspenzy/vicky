<?php
session_start();
$user_id = $_SESSION['user_id'];
require "../conn.php";

if(isset($_POST['paid'])){
    $amount = $_POST['amount'];
     $ref = $_POST['ref'];

     $sql = "UPDATE users SET balance = balance + $amount WHERE id = '$user_id'";
     $exec = mysqli_query($conn,$sql);
     if($exec){

        $tans_sql = "INSERT INTO transactions(user_id, amount,type,status,ref)
        VALUES('$user_id','$amount','wallet_fund','success','$ref')";
        mysqli_query($conn,$tans_sql);

        echo "success";
     }else{
        echo "error ".mysqli_error($conn);
     }

     

}