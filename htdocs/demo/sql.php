<?php
$servername="localhost";
$username="root";
$password="";


  //create connection
  $conn=new mysqli($servername,$username,$password);

//   check connection


if($conn->connect_error){
    die("connection failed:" . $conn->connect_error);
}

$sql="CREATE DATABASE web_db";
if($conn->query($sql)===TRUE){
    echo "database created successfully";

}else{
    echo "database creation failed!!". $conn->error;
}

//close connection
$conn->close();


?>