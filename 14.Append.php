<?php
$filename = "sample.txt";
$message = "";
$content = "";
$textInput = "";

// Write
if(isset($_POST['write'])){
    $textInput = $_POST['text'];
    file_put_contents($filename, $textInput);
    $message = "File written successfully!";
}

// Append
if(isset($_POST['append'])){
    $textInput = $_POST['text'];
    file_put_contents($filename, $textInput . PHP_EOL, FILE_APPEND);
    $message = "Text appended successfully!";
}

// Read
if(file_exists($filename)){
    $content = file_get_contents($filename);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>File Manager</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono&display=swap');

body{
    margin:0;
    font-family: 'JetBrains Mono', monospace;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    color:#fff;
}

.container{
    background: #1c1c1c;
    padding:30px;
    border-radius:15px;
    width:400px;
    box-shadow: 0 0 30px rgba(0,255,255,0.3);
    text-align:center;
    border: 1px solid #00ffff;
}

h2{
    margin-bottom:20px;
    color:#00ffff;
    text-shadow: 0 0 10px #00ffff;
}

textarea{
    width:100%;
    height:100px;
    padding:10px;
    border-radius:10px;
    border:1px solid #00ffff;
    background:#111;
    color:#00ffff;
    font-size:14px;
    resize:none;
}

.buttons{
    margin-top:15px;
}

button{
    padding:10px 20px;
    margin:5px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-weight:bold;
    color:#111;
    transition:0.3s;
    font-family: 'JetBrains Mono', monospace;
}

/* Neon buttons */
.write{
    background:#00ffff;
}
.append{
    background:#ff00ff;
}

button:hover{
    opacity:0.8;
    box-shadow: 0 0 15px currentColor;
}

.message{
    margin-top:10px;
    color:#00ff99;
    font-weight:bold;
    text-shadow: 0 0 5px #00ff99;
}

.output{
    margin-top:20px;
    background:#111;
    padding:15px;
    border-radius:10px;
    text-align:left;
    max-height:150px;
    overflow:auto;
    font-size:14px;
    border:1px solid #00ffff;
    white-space:pre-wrap;
    color:#00ffff;
}
</style>
</head>
<body>

<div class="container">

<h2>File Manager</h2>

<form method="post">
    <textarea name="text" placeholder="Enter your text here..." required><?php echo htmlspecialchars($textInput); ?></textarea>

    <div class="buttons">
        <button name="write" class="write">Write</button>
        <button name="append" class="append">Append</button>
    </div>
</form>

<div class="message"><?php echo $message; ?></div>

<?php if($content != "") { ?>
<div class="output">
    <strong>File Content:</strong><br><br>
    <?php echo htmlspecialchars($content); ?>
</div>
<?php } ?>

</div>
</body>