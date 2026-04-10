<?php
session_start();

// Set session
if (isset($_POST['set']) && !empty($_POST['username'])) {
    $_SESSION['username'] = $_POST['username'];
}

// Destroy session
if (isset($_POST['destroy'])) {
    session_unset();
    session_destroy();
    $message = "Session destroyed!";
}

// Display session
if (isset($_SESSION['username'])) {
    $message = "Session Username: " . $_SESSION['username'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Session Demo</title>

    <style>
    body {
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;

        /* dark neon gradient */
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    }

    .container {
        width: 320px;
        padding: 25px;
        border-radius: 15px;
        background: #111;
        box-shadow: 0 0 25px rgba(0,255,255,0.3);
        text-align: center;
        border: 1px solid rgba(0,255,255,0.2);
    }

    h2 {
        margin-bottom: 15px;
        color: #00ffff;
        text-shadow: 0 0 8px #00ffff;
    }

    label {
        display: block;
        text-align: left;
        font-weight: bold;
        margin-top: 10px;
        font-size: 14px;
        color: #ccc;
    }

    input[type="text"] {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 8px;
        border: none;
        outline: none;
        background: #222;
        color: white;
    }

    input[type="text"]:focus {
        box-shadow: 0 0 8px #00ffff;
    }

    /* buttons */
    .btn {
        width: 100%;
        padding: 10px;
        margin-top: 12px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }

    /* set button */
    .set-btn {
        background: #00ffff;
        color: black;
        box-shadow: 0 0 10px #00ffff;
    }

    /* destroy button */
    .destroy-btn {
        background: #ff0055;
        color: white;
        box-shadow: 0 0 10px #ff0055;
    }

    .btn:hover {
        transform: scale(1.05);
        opacity: 0.9;
    }

    .message {
        margin-bottom: 10px;
        font-weight: bold;
        color: #00ffff;
    }
    </style>
</head>

<body>

<div class="container">
    <h2>⚡ Session Demo</h2>

    <!-- Message Display -->
    <?php if(isset($message)) { ?>
        <p class="message"><?php echo $message; ?></p>
    <?php } ?>

    <form method="post">
        <label>Enter Username</label>
        <input type="text" name="username" placeholder="Type username">

        <input type="submit" name="set" value="Set Session" class="btn set-btn">
        <input type="submit" name="destroy" value="Destroy Session" class="btn destroy-btn">
    </form>
</div>

</body>
</html>