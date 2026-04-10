<?php
$message = "";

// Set Cookie
if(isset($_POST['set'])){
    $username = $_POST['username'];
    setcookie("user", $username, time() + 3600);
    $message = " Cookie has been set successfully!";
}

// Get Cookie
if(isset($_POST['get'])){
    if(isset($_COOKIE['user'])){
        $message = "Welcome back, " . $_COOKIE['user'];
    } else {
        $message = "No cookie found!";
    }
}

// Delete Cookie
if(isset($_POST['delete'])){
    setcookie("user", "", time() - 3600);
    $message = "Cookie deleted successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cookie Management System</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #0f172a;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #fff;
        }

        .container {
            width: 400px;
            padding: 30px;
            background: #111827;
            border-radius: 15px;
            box-shadow: 0 0 20px #00f7ff;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #00f7ff;
        }

        input[type="text"] {
            width: 100%;
            padding: 12px;
            margin: 15px 0;
            border-radius: 8px;
            border: none;
            outline: none;
            background: #1f2937;
            color: #fff;
            box-shadow: inset 0 0 5px #00f7ff;
        }

        input::placeholder {
            color: #94a3b8;
        }

        button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 8px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .set-btn {
            background: #00f7ff;
            color: #000;
        }

        .get-btn {
            background: #22c55e;
            color: #000;
        }

        .delete-btn {
            background: #ef4444;
            color: #000;
        }

        button:hover {
            transform: scale(1.05);
            box-shadow: 0 0 10px #00f7ff;
        }

        .message {
            margin-top: 15px;
            padding: 12px;
            border-radius: 8px;
            background: #1f2937;
            box-shadow: 0 0 10px #00f7ff;
            color: #00f7ff;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Cookie Manager</h2>

    <form method="post">
        <input type="text" name="username" placeholder="Enter your name">

        <button class="set-btn" name="set">Set Cookie</button>
        <button class="get-btn" name="get">Get Cookie</button>
        <button class="delete-btn" name="delete">Delete Cookie</button>
    </form>

    <?php if($message != "") { ?>
        <div class="message"><?php echo $message; ?></div>
    <?php } ?>

</div>

</body>
</html>