<?php
//Initialize error array
$errors = [];

//Check if form is submitted using POST
if ($_SERVER["REQUEST_METHOD"] === "POST"){

//Full Name
if (empty(trim($_POST["fullname"] ?? ""))) {
    $errors["fullname"] = "Full name is required";
}

//Date of Birth
if(empty($_POST["dob"])){
    $errors["dob"] = "Date of birth is required";
}

//Gender
if (empty($_POST["gender"])){
    $error["gender"] = "Please select gender";
}

//Citizenship
if(empty($_POST["citizenship"])){
    $error["citizenship"] = "Citizenship number is required";
}

//Email
if(empty($_POST["email"])){
    $error["email"] = "Email is required";
} elseif (!filter_var($_POST["email"],FILTER_VALIDATE_EMAIL)) {
    $error["email"] = "Invalid email format";
}

//Mobile
if(empty($_POST["mobile"])) {
    $error["mobile"] = "Mobile number is required";
}
if($_SERVER["REQUEST_METHOD"] === "POST") {

 //Password
 if(empty($_POST["password"])) {
    $error["password"] = "Password is required";
 }
 
 //Confirm password
 if(empty($_POST["password"] ?? "") !== ($_POST["cpassword"] ?? "")){
    $error["cpassword"] = "Passwords do not match";
 }

//IF no errors
if (empty($errors)) {
    echo "<h3 style = 'text-align:center;color:green;'>Form submitted succesfully </h3>";
}
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loksewa Aayog Registration</title>
 <style>
    body{
        font-family: Arial,sans-serif;
        background: #3d7c93;
    }
    .container{
        width: 420px;
        margin: 40px auto;
        background : lightblue;
        padding:20px;
        border-radius: 8px;
    }
    label{
        display:block;
        margin-top: 10px;
        font-weight:bold;
    }

    input,slect{
        width: 100%;
        padding:7px;
        margin-top:5px;
    }

    .gender input{
        width:auto;
        margin-right:5px;
    }

    input[type="submit"], input[type="reset"]{
        width:48%;
        margin-top:15px;
        padding :8px;
        cursor: pointer;
        background:lightgreen;
    }
    
    .error{
        color:red;
        font-size:13px;
    }
 </style>
 </head>
 <body>
    
 <div class="container">
    <h2>Loksewa Aayog</h2>
    <h3>User Registration Form</h3>

    <form method ="POST" action="" >

        <label>Full Name</label>
    <input type="text" name="fullname" vaule="<?=$_POST['fullname']??''?>">
    <span class ="error"><?= $errors['fullname']??''?></span>

    <label>Date of Birth</label>
    <input type="date" name ="dob">
    <span class="error"><?= $error['dob']?? ''?>></span>

     <label>Gender</label>
     <div class ="gender">
    <input type="radio" name ="gender" value="Male">Male
    <input type="radio" name ="gender" value="female">female
     <input type="radio" name ="gender" value="other">other
</div>
    <span class="error"><?= $error['gender']?? ''?>></span>

    <label>Citizenship</label>
    <input type="text" name="citizenship">
    <span class="error"><?= $error['citizenship']?? ''?></span>

 <label>Email Address</label>
    <input type="text" name="email">
    <span class="error"><?= $error['email']?? ''?></span>
    
 <label>Moblie Number</label>
    <input type="text" name="mobile">
    <span class="error"><?= $error['mobile']?? ''?></span>
    
    <label> Password</label>
    <input type="text" name="password">
    <span class="error"><?= $error['password']?? ''?></span>

    <label>Confirm Password</label>
    <input type="password" name="cpassword">
    <span class="error"><?= $error['cpassword']?? ''?></span>
    <br>
    <input type="submit" value="Register">
    <input type="reset" value="Clear">
    
    


    

    </form>
 </div>
 </body>
 </html>