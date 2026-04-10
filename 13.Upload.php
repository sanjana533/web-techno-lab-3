<?php
if(isset($_POST['upload'])){
    $fileName = $_FILES['file']['name'];
    $tempName = $_FILES['file']['tmp_name'];

    // create unique name
    $newName = time() . "_" . $fileName;
    $target = "uploads/" . $newName;

    // allowed types
    $allowed = ['jpg','png','pdf','txt'];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if(in_array($ext, $allowed)){
        if(move_uploaded_file($tempName, $target)){
            echo "<p style='text-align:center; color:#0f5132; font-weight:bold;'>File uploaded successfully!</p>";
        } else {
            echo "<p style='text-align:center; color:#842029; font-weight:bold;'>Upload failed.</p>";
        }
    } else {
        echo "<p style='text-align:center; color:#842029; font-weight:bold;'> Invalid file type!</p>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;

    /* cool gradient */
    background: linear-gradient(135deg, #89f7fe, #66a6ff, #a1c4fd);
    background-size: 400% 400%;
    animation: bg 10s ease infinite;
}

@keyframes bg {
    0% {background-position: 0%;}
    50% {background-position: 100%;}
    100% {background-position: 0%;}
}

form {
    width: 340px;
    padding: 30px;
    border-radius: 20px;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(15px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    gap: 15px;
    text-align: center;
}

h2 {
    color: #075985;
    margin-bottom: 10px;
}

input[type="file"] {
    padding: 10px;
    border-radius: 10px;
    border: none;
    background: white;
}

input[type="submit"] {
    padding: 12px;
    border-radius: 12px;
    border: none;
    cursor: pointer;
    font-weight: bold;
    background: linear-gradient(to right, #38bdf8, #0ea5e9);
    color: white;
    transition: 0.3s;
}

input[type="submit"]:hover {
    transform: scale(1.05);
    background: linear-gradient(to right, #0ea5e9, #0284c7);
}
</style>
</head>

<body>

<form method="post" enctype="multipart/form-data">
    <h2>Upload File</h2>
    <input type="file" name="file" required>
    <input type="submit" name="upload" value="Upload">
</form>

</body>
</html>