<?php
include '../config.php';

$message = "";

if(isset($_POST['login'])){

$email = strtolower(trim($_POST['email']));
$password = $_POST['password'];


// CHECK EMAIL FORMAT (must end with @gmail.com)
if(!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/",$email)){
$message="Email must end with @gmail.com";
}else{

$query="SELECT * FROM users WHERE email='$email'";
$result=mysqli_query($conn,$query);

if(mysqli_num_rows($result)==1){

$user=mysqli_fetch_assoc($result);

if(password_verify($password,$user['password'])){

$_SESSION['user_id']=$user['id'];
$_SESSION['name']=$user['name'];
$_SESSION['role']=$user['role'];

if($user['role']=="student"){
header("Location: ../student/dashboard.php");
exit();
}

if($user['role']=="owner"){
header("Location: ../owner/dashboard.php");
exit();
}

if($user['role']=="admin"){
header("Location: ../admin/dashboard.php");
exit();
}

}else{
$message="Incorrect password!";
}

}else{
$message="No account found with this email!";
}

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>UniStay Login</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>

body{
margin:0;
height:100vh;
font-family:'Poppins',sans-serif;
display:flex;
justify-content:center;
align-items:center;
background-image:url('https://images.unsplash.com/photo-1505693416388-ac5ce068fe85');
background-size:cover;
background-position:center;
}

.overlay{
position:absolute;
width:100%;
height:100%;
background:rgba(0,0,0,0.55);
}

.login-box{
position:relative;
backdrop-filter:blur(12px);
background:rgba(255,255,255,0.1);
padding:45px;
width:360px;
border-radius:18px;
color:white;
box-shadow:0 10px 40px rgba(0,0,0,0.6);
text-align:center;
}

.login-box h2{
margin-bottom:25px;
font-weight:600;
}

label{
display:block;
text-align:left;
margin-top:10px;
font-size:14px;
}

input{
width:100%;
padding:13px;
margin-top:5px;
border:none;
border-radius:8px;
outline:none;
font-size:14px;
}

button{
width:100%;
padding:13px;
margin-top:15px;
border:none;
border-radius:8px;
background:linear-gradient(135deg,#007bff,#00d4ff);
color:white;
font-size:16px;
cursor:pointer;
transition:0.3s;
}

button:hover{
transform:scale(1.05);
}

.show-pass{
margin-top:10px;
font-size:14px;
}

.error{
color:#ff8080;
margin-top:15px;
}

</style>

</head>

<body>

<div class="overlay"></div>

<div class="login-box">

<h2>UniStay Login</h2>

<form method="POST">

<label>Email</label>
<input 
type="email" 
name="email" 
placeholder="Enter your Gmail address" 
pattern="[a-zA-Z0-9._%+-]+@gmail\.com"
title="Email must end with @gmail.com"
required
>

<label>Password</label>
<input type="password" id="pass" name="password" placeholder="Enter your password" required>

<div class="show-pass">
<input type="checkbox" onclick="showPass()"> Show Password
</div>

<button name="login">Login</button>

</form>

<div class="error">
<?php echo $message; ?>
</div>

</div>

<script>

function showPass(){

var x=document.getElementById("pass");

if(x.type==="password"){
x.type="text";
}else{
x.type="password";
}

}

</script>

</body>
</html>