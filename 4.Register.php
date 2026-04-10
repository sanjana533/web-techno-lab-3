<?php
$conn = new mysqli("localhost", "root", "", "college_db");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'];
    $faculty = $_POST['faculty'];

    // Validation
    if (empty($name) || empty($email) || empty($password) || empty($phone)) {
        $message = " All fields are required!";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
    } 
    elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "Phone must be 10 digits!";
    } 
    else {
        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO registrations (name, email, password, phone, gender, faculty)
                VALUES ('$name', '$email', '$hashedPassword', '$phone', '$gender', '$faculty')";

        if ($conn->query($sql)) {
            $message = "Registration Successful!";
        } else {
            $message = " Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #4facfe, #00f2fe);
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
        h2 {
            text-align: center;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #4facfe;
            color: white;
            border: none;
            cursor: pointer;
        }
        .msg {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Student Registration</h2>

    <div class="msg"><?php echo $message; ?></div>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name">

        <input type="email" name="email" placeholder="Email">

        <input type="password" name="password" placeholder="Password">

        <input type="text" name="phone" placeholder="Phone Number">

        <select name="gender">
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
        </select>

        <select name="faculty">
            <option value="">Select Faculty</option>
            <option>BCA</option>
            <option>BBS</option>
            <option>CSIT</option>
            <option>Management</option>
        </select>

        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>