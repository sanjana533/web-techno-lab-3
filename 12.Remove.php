<?php
$conn = mysqli_connect("localhost","root","","college_db");

if(isset($_POST['delete'])){
    $id = $_POST['id'];
    $sql = "DELETE FROM booksdata WHERE id='$id'";
    if(mysqli_query($conn,$sql)){
        echo "<p style='color:#0f5132; text-align:center; font-weight:bold;'> Book deleted successfully!</p>";
    } else {
        echo "<p style='color:#842029; text-align:center;'>Error: ".mysqli_error($conn)."</p>";
    }
}
?>

<div style="
max-width:360px; 
margin:80px auto; 
padding:30px; 
background:linear-gradient(to bottom right, #e0f2fe, #bae6fd, #7dd3fc); 
border-radius:20px; 
box-shadow: 0 8px 25px rgba(0,0,0,0.2); 
font-family:'Segoe UI', sans-serif;
text-align:center;
">

    <h2 style="color:#075985;">Delete Book</h2>

    <form method="post">

        <label style="display:block; text-align:left; color:#0369a1; font-weight:bold;">
            Book ID
        </label>

        <input type="text" name="id" placeholder="Enter Book ID"
        style="width:100%; padding:10px; margin:10px 0; border-radius:10px; border:none; outline:none;">

        <input type="submit" name="delete" value="Delete Book"
        style="
        width:100%; 
        padding:12px; 
        margin-top:10px;
        background:linear-gradient(to right, #ef4444, #f87171); 
        color:white; 
        border:none; 
        border-radius:12px; 
        cursor:pointer; 
        font-weight:bold;
        transition:0.3s;
        ">

    </form>
</div>