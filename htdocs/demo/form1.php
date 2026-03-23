<?php

$username = $address = $email = $gender = $batch = $faculty = $dob = "";



    $username = $_POST['Username'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $batch = $_POST['Batch'];
    $faculty = $_POST['Faculty'];
    $dob = $_POST['DOB'];

    echo "<div class='result'>";
    echo "<h3>Form Submitted Successfully</h3>";
    echo "Name: $username <br>";
    echo "Address: $address <br>";
    echo "Email: $email <br>";
    echo "Gender: $gender <br>";
    echo "Batch: $batch <br>";
    echo "Faculty: $faculty <br>";
    echo "DOB: $dob <br>";
    echo "</div>";




?>

<!DOCTYPE html>
<html>
<head>
<title>Form</title>
</head>

<body>

<h1>Form Element</h1>

<form method="post" action="#">

<label for = "username">UserName</label>
<input type="text" name="Username" placeholder="Enter your name" id = "username"><br><br>

<label for = "address">Address</label>
<input type="text" name="address" placeholder="Enter your address" id = "address"><br><br>

<label for = "email"> Email </label>
<input type = "email" name = "email" placeholder = "Enter your email" id = "email"> <br><br>

<label>Gender</label><br><br>
<input type="radio" name="gender" value="male" id="male">
<label for="male">Male</label>

<input type="radio" name="gender" value="female" id = "female">
<label for = "female">Female</label><br><br>

<label> Batch </label>
<select name="Batch" id="Batch" style = "width: 100px;">
    <option selected disabled>Select batch</option>
    <option value="2076">2076</option>
    <option value="2077">2077</option>
    <option value="2078">2078</option>
    <option value="2079">2079</option>
    <option value="2080">2080</option>
    <option value="2081">2081</option>
    <option value="2082">2082</option>
</select>

<br><br>

<label>Faculty</label>

<input type="radio" name="Faculty" value="bca" id = "bca">
<label for = "bca">BCA</label>

<input type="radio" name="Faculty" value="csit" id = "csit">
<label for ="csit">CSIT</label>

<br><br>

<label for = "dob">DOB</label>
<input type="date" name="DOB" id = "dob"><br><br>

<input type="submit" name="Submit" value="Submit">

</form>

</body>
</html>