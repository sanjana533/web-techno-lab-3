<?php
session_start();
$conn = mysqli_connect("localhost","root","","college_db");

// Registration
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // secure hash

    $sql = "INSERT INTO registrations (name,email,password) VALUES ('$name','$email','$password')";
    if(mysqli_query($conn, $sql)){
        echo "<p style='color:green; text-align:center;'>Registration successful!</p>";
    } else {
        echo "<p style='color:red; text-align:center;'>Error: ".mysqli_error($conn)."</p>";
    }
}

// Login
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM registrations WHERE email='$email'";
    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        if(password_verify($password, $row['password'])){
            $_SESSION['user'] = $row['name'];
            echo "<p style='color:green; text-align:center;'>Login successful! Welcome ".$_SESSION['user']."</p>";
        } else {
            echo "<p style='color:red; text-align:center;'>Invalid password!</p>";
        }
    } else {
        echo "<p style='color:red; text-align:center;'>Email not found!</p>";
    }
}

// Logout
if(isset($_POST['logout'])){
    session_destroy();
    echo "<p style='color:orange; text-align:center;'>Logged out!</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #89f7fe );
    background-size: 400% 400%;
    animation: bg 12s ease infinite;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 40px;
}

@keyframes bg {
    0% {background-position: 0%;}
    50% {background-position: 100%;}
    100% {background-position: 0%;}
}

.container {
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
    justify-content: center;
}

form {
    width: 300px;
    padding: 25px;
    border-radius: 20px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

h3 {
    text-align: center;
    margin-bottom: 15px;
}

label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
    font-size: 14px;
}

input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 10px;
    border: none;
    outline: none;
}

input:focus {
    box-shadow: 0 0 5px #66a6ff;
}

input[type="submit"] {
    margin-top: 15px;
    background: linear-gradient(45deg, #ff9a9e, #fad0c4);
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

input[type="submit"]:hover {
    transform: scale(1.05);
    background: linear-gradient(45deg, #66a6ff, #89f7fe);
}

.logout-form {
    margin-top: 20px;
    width: 200px;
}
</style>

</head>
<body>

<div class="container">
    <!-- Registration Form -->
    <form method="post">
        <h3><u>Register</u></h3>
        <label>Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <input type="submit" name="register" value="Register">
    </form>

    <!-- Login Form -->
    <form method="post">1
        <h3><u>Login</u></h3>
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <input type="submit" name="login" value="Login">
    </form>
</div>

<!-- Logout Form -->
<form method="post" class="logout-form">
    <input type="submit" name="logout" value="Logout">
</form>

</body>
</html>