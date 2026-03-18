<?php
include "db.php";

if(isset($_POST['submit'])){

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contact_messages(name,email,message) VALUES('$name','$email','$message')";

if(mysqli_query($conn,$sql)){
echo "<script>alert('Message Sent Successfully');</script>";
}else{
echo "Error: " . mysqli_error($conn);
}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Contact Us</title>

<style>

body{
font-family:Arial;
background:#f3dede;
margin:0;
}

.container{
width:500px;
margin:80px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

h2{
text-align:center;
color:#b11226;
}

input, textarea{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:5px;
}

button{
width:100%;
padding:12px;
background:#b11226;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

button:hover{
opacity:0.9;
}

</style>

</head>

<body>

<div class="container">

<h2>Contact Us</h2>

<form method="POST">

<input type="text" name="name" placeholder="Enter your name" required>

<input type="email" name="email" placeholder="Enter your email" required>

<textarea name="message" placeholder="Enter your message" rows="5" required></textarea>

<button type="submit" name="submit">Send Message</button>

</form>

</div>

</body>
</html>