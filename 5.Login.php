<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
    <style>
        body {
            font-family: Arial;
            background: #e6f2ff;
            text-align: center;
        }
        .box {
            background: white;
            padding: 20px;
            margin: 80px auto;
            width: 300px;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }
        input, button {
            width: 90%;
            padding: 8px;
            margin: 10px;
        }
        h2 {
            color: #333;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Login</h2>

    <form method="post">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>
        <button type="submit" name="login">Login</button>
    </form>

    <?php
    if(isset($_POST['login'])) {

        $conn = new mysqli("localhost", "root", "", "project");

        if($conn->connect_error){
            die("Connection Failed: " . $conn->connect_error);
        }

        $email = $_POST['email'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM registrations WHERE email='$email' AND password='$password'";
        $result = $conn->query($sql);

        if($result->num_rows > 0){
            echo "<h3 style='color:green;'>✅ Login Successful</h3>";
        } else {
            echo "<h3 style='color:red;'>❌ Invalid Email or Password</h3>";
        }

        $conn->close();
    }
    ?>
</div>

</body>
</html>