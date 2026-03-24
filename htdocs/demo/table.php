
<?php
5
    include "stdtable.php";
6
​
7
    if (isset($_POST['submit'])) {
8
        $username = $_POST['username'];
9
        $email = $_POST['email'];
10
        $address = $_POST['address'];a
11
        $gender = $_POST['gender'];
12
        $batch = $_POST['batch'];
13
        $faculty = $_POST['faculty'];
14
        $contact = $_POST['contact'];
15
        $dob = $_POST['dob'];
16
​
17
        $valid_datas = TRUE;
18
​
19
​
20
        if(!preg_match("/^[a-zA-Z0-9@._$#*-]{5,}/m", $username) && strlen($username) > 20)
21
        {
22
            echo "<h3 style='color:red'>Invalid username</h3>";
23
            $valid_datas = FALSE;
24
        }
25
​
26
        if(!preg_match("/[a-zA-Z0-9._$#*-]{3,}@[a-zA-Z]{3,}.[a-zA-Z]{3,}/m", $email) && strlen($email) > 30)
27
        {
28
            echo "<h3 style='color:red'>Invalid Email</h3>";
29
            $valid_datas = FALSE;
30
        } 
31
​
32
        if(($address == null || $address == " ") && strlen($address) > 50 ){
33
            echo "<h3 style='color:red'>Invalid Address</h3>";
34
            $valid_datas = FALSE;
35
        }
36
​
37
        if(!in_array($gender,["male","female","others"])){
38
            echo "<h3 style='color:red'>Invalid Gender</h3>";
39
            $valid_datas = FALSE;
40
        }
41
​
42
        if(!in_array($batch,["2080","2081","2079"])){
43
            echo "<h3 style='color:red'>Invalid Batch</h3>";
44
            $valid_datas = FALSE;
45
        }
46
​
47
        if(!in_array($faculty,["bca","csit"])){
48
            echo "<h3 style='color:red'>Invalid Faculty</h3>";
49
            $valid_datas = FALSE;
50
        }
51
​
52
        if(!preg_match("/^\+977-(98|97)[0-9]{8}$/",$contact)){
53
            echo "<h3 style='color:red'>Invalid Contact</h3>";
54
            $valid_datas = FALSE;
55
​
56
        }
57
​
58
        if($valid_datas){
59
            $query = "INSERT INTO `students` 
60
                        (`username`, `email`, `address`, `gender`, `batch`, `faculty`, `contact`, `dob`) 
61
                        VALUES ('$username', '$email', '$address', '$gender', '$batch', '$faculty', '$contact', '$dob');";
62
    
63
            $result = mysqli_query($conn, $query);
64
    
65
            if($result){
66
                // code to execute after data inserted on table
67
            } else {
68
                // code to execute after failure of data insertion
69
            }
70
        }
71
    }




