<?php

$servername="localhost";
$username="root";
$password="";
$dbname="WEB_DB";


  //create connection
  $conn=new mysqli($servername,$username,$password,$dbname);

//   check connection


if($conn->connect_error){
    die("connection failed:" . $conn->connect_error);
}

//create student table
$sql="CREATE TABLE student(
id INT AUTO_INCREMENT PRIMARY KEY,
firstName VARCHAR(30) NOT NULL,
lastName VARCHAR (30) NOT NULL,
email VARCHAR  (40)
)";

if($conn->query($sql)===TRUE){
    echo "Table created successfully";

}else{
    echo "database creation failed!!". $conn->error;
}

//close connection
$conn->close();


?>
