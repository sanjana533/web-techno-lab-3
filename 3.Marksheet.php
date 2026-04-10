<?php
$result = "";

if(isset($_POST['show'])) {

    $name = htmlspecialchars($_POST['name']);

    $m1 = (int)$_POST['m1'];
    $m2 = (int)$_POST['m2'];
    $m3 = (int)$_POST['m3'];
    $m4 = (int)$_POST['m4'];
    $m5 = (int)$_POST['m5'];

    if($m1>100 || $m2>100 || $m3>100 || $m4>100 || $m5>100 ||
       $m1<0 || $m2<0 || $m3<0 || $m4<0 || $m5<0) {
        $result = "<p class='error'>Invalid marks! Enter between 0–100.</p>";
    } else {

        $total = $m1 + $m2 + $m3 + $m4 + $m5;
        $per = number_format($total / 5, 2);

        if($per >= 80) $div = "Distinction";
        elseif($per >= 60) $div = "First";
        elseif($per >= 50) $div = "Second";
        elseif($per >= 40) $div = "Third";
        else $div = "Fail";

        $result = "
        <table>
        <tr><th>Name</th><td>$name</td></tr>
        <tr><th>Total</th><td>$total</td></tr>
        <tr><th>Percentage</th><td>$per%</td></tr>
        <tr><th>Division</th><td>$div</td></tr>
        </table>
        ";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Student Marksheet</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.container{
    width:400px;
}

form{
    backdrop-filter: blur(15px);
    background: rgba(255,255,255,0.1);
    padding:30px;
    border-radius:20px;
    box-shadow:0 8px 32px rgba(0,0,0,0.3);
    border:1px solid rgba(255,255,255,0.2);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#fff;
    letter-spacing:1px;
}

label{
    display:block;
    margin-top:10px;
    color:#f1f1f1;
    font-size:14px;
}

input{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:none;
    border-radius:10px;
    outline:none;
    background:rgba(255,255,255,0.2);
    color:#fff;
}

input::placeholder{
    color:#ddd;
}

button{
    width:100%;
    padding:12px;
    margin-top:20px;
    border:none;
    border-radius:12px;
    background: linear-gradient(to right, #ff9966, #ff5e62);
    color:#fff;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.05);
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
    backdrop-filter: blur(15px);
    background: rgba(255,255,255,0.1);
    border-radius:15px;
    overflow:hidden;
    color:#fff;
}

th, td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.2);
}

th{
    color:#ffd369;
}

.error{
    margin-top:15px;
    text-align:center;
    color:#ff6b6b;
    font-weight:bold;
}
</style>

</head>

<body>

<div class="container">
<h2>Student Marksheet</h2>

<form method="post">
    <label>Name</label>
    <input type="text" name="name" required>

    <label>Math</label>
    <input type="number" name="m1" required>

    <label>Science</label>
    <input type="number" name="m2" required>

    <label>English</label>
    <input type="number" name="m3" required>

    <label>Nepali</label>
    <input type="number" name="m4" required>

    <label>Computer</label>
    <input type="number" name="m5" required>

    <button name="show">Show Marksheet</button>
</form>

<?php echo $result; ?>

</div>

</body>
</html>