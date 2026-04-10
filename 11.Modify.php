<?php
$conn = mysqli_connect("localhost","root","","college_db");

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $price = $_POST['price'];

    $sql = "UPDATE booksdata SET price='$price' WHERE id='$id'";
    if(mysqli_query($conn,$sql)){
        echo "<p style='color:#0f5132; text-align:center; font-weight:bold;'>Book updated successfully!</p>";
    } else {
        echo "<p style='color:#842029; text-align:center;'>Error: ".mysqli_error($conn)."</p>";
    }
}
?>

<div style="
max-width:380px; 
margin:80px auto; 
padding:30px; 
background:linear-gradient(to bottom right, #e0f2fe, #bae6fd, #7dd3fc); 
border-radius:20px; 
box-shadow: 0 8px 25px rgba(0,0,0,0.2); 
font-family:'Segoe UI', sans-serif;
text-align:center;
">

    <h2 style="color:#075985;">Update Book Price</h2>

    <form method="post">

        <label style="display:block; text-align:left; color:#0369a1; font-weight:bold;">
            Book ID
        </label>
        <input type="text" name="id" placeholder="Enter Book ID"
        style="width:100%; padding:10px; margin:8px 0; border-radius:10px; border:none; outline:none;">

        <label style="display:block; text-align:left; color:#0369a1; font-weight:bold;">
            New Price
        </label>
        <input type="number" name="price" step="0.01" placeholder="Enter New Price"
        style="width:100%; padding:10px; margin:8px 0; border-radius:10px; border:none; outline:none;">

        <input type="submit" name="update" value="Update Book"
        style="
        width:100%; 
        padding:12px; 
        margin-top:15px;
        background:linear-gradient(to right, #38bdf8, #0ea5e9); 
        color:white; 
        border:none; 
        border-radius:12px; 
        cursor:pointer; 
        font-weight:bold;
        transition:0.3s;
        ">

    </form>
</div>