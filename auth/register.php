<?php
include '../config.php';

$message = "";

// detect role
$selectedRole = $_GET['role'] ?? 'student';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

$name = trim($_POST['name']);
$email = strtolower(trim($_POST['email']));
$phone = trim($_POST['phone']);
$role = $_POST['role'];
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

$course = $_POST['course'] ?? null;
$semester = $_POST['semester'] ?? null;
$roll_no = $_POST['roll_no'] ?? null;


// NAME VALIDATION (only letters + spaces)
if(!preg_match("/^[a-zA-Z ]+$/",$name)){
$message="<div class='alert alert-danger'>Name must contain only letters</div>";
}

// PHONE VALIDATION (exactly 10 digits)
elseif(!preg_match("/^[0-9]{10}$/",$phone)){
$message="<div class='alert alert-danger'>Mobile number must be exactly 10 digits</div>";
}

// EMAIL VALIDATION (valid email format)
elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
$message="<div class='alert alert-danger'>Enter a valid email address</div>";
}

// PASSWORD MATCH
elseif($password!==$confirm){
$message="<div class='alert alert-danger'>Passwords do not match</div>";
}

else{

$check=mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

if(mysqli_num_rows($check)>0){

$message="<div class='alert alert-danger'>Email already registered</div>";

}else{

$photoPath=null;

if(isset($_FILES['photo']) && $_FILES['photo']['error']==0){

$targetDir="../uploads/profile_photos/";

$filename=time()."_".basename($_FILES["photo"]["name"]);

$targetFile=$targetDir.$filename;

$allowed=['jpg','jpeg','png'];

$fileType=strtolower(pathinfo($targetFile,PATHINFO_EXTENSION));

if(in_array($fileType,$allowed)){

move_uploaded_file($_FILES["photo"]["tmp_name"],$targetFile);

$photoPath="uploads/profile_photos/".$filename;

}

}

$hashedPassword=password_hash($password,PASSWORD_BCRYPT);

$sql="INSERT INTO users
(name,email,phone,password,role,course,semester,roll_no,photo)
VALUES
('$name','$email','$phone','$hashedPassword','$role','$course','$semester','$roll_no','$photoPath')";

if(mysqli_query($conn,$sql)){

$message="<div class='alert alert-success'>
Registration successful!
<a href='login.php'>Login Now</a>
</div>";

}else{

$message="<div class='alert alert-danger'>Error: ".mysqli_error($conn)."</div>";

}

}

}

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register - UniStay</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:linear-gradient(135deg,#007bff,#6c63ff);
font-family:Poppins;
}

.register-card{

max-width:550px;
margin:60px auto;
background:white;
padding:35px;
border-radius:15px;
box-shadow:0 8px 25px rgba(0,0,0,0.2);

}

.password-wrapper{
position:relative;
}

.toggle-password{

position:absolute;
right:15px;
top:50%;
transform:translateY(-50%);
cursor:pointer;

}

</style>

</head>

<body>

<div class="register-card">

<h2 class="text-center mb-4">
Register as
<span style="color:#007bff;text-transform:capitalize;">
<?php echo htmlspecialchars($selectedRole); ?>
</span>
</h2>

<?php echo $message; ?>

<form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">

<input type="hidden" name="role" value="<?php echo htmlspecialchars($selectedRole); ?>">


<div class="mb-3">

<label>Full Name</label>

<input 
type="text"
name="name"
id="name"
class="form-control"
placeholder="Enter your full name"
required>

</div>


<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
id="email"
class="form-control"
placeholder="example@gmail.com"
required>

</div>


<div class="mb-3">

<label>Mobile Number</label>

<input
type="text"
name="phone"
id="phone"
class="form-control"
placeholder="10 digit mobile number"
maxlength="10"
required>

</div>


<?php if($selectedRole==='student'): ?>

<div class="mb-3">
<label>Course</label>
<input type="text" name="course" class="form-control">
</div>

<div class="mb-3">
<label>Semester</label>
<input type="text" name="semester" class="form-control">
</div>

<div class="mb-3">
<label>Roll No</label>
<input type="text" name="roll_no" class="form-control">
</div>

<?php endif; ?>


<div class="mb-3">

<label>Upload Photo</label>

<input type="file" name="photo" class="form-control" accept="image/*">

</div>


<div class="mb-3 password-wrapper">

<label>Password</label>

<input type="password" name="password" id="password" class="form-control" required>

<span class="toggle-password" onclick="togglePassword('password',this)">👁</span>

</div>


<div class="mb-3 password-wrapper">

<label>Confirm Password</label>

<input type="password" name="confirm_password" id="confirm_password" class="form-control" required>

<span class="toggle-password" onclick="togglePassword('confirm_password',this)">👁</span>

</div>


<button class="btn btn-primary w-100">Register</button>

</form>

</div>


<script>

function validateForm(){

let name=document.getElementById("name").value;
let phone=document.getElementById("phone").value;
let email=document.getElementById("email").value;

let namePattern=/^[A-Za-z ]+$/;
let phonePattern=/^[0-9]{10}$/;
let emailPattern=/^[^\s@]+@[^\s@]+\.[^\s@]+$/;

if(!namePattern.test(name)){
alert("Name must contain only letters");
return false;
}

if(!phonePattern.test(phone)){
alert("Mobile number must be exactly 10 digits");
return false;
}

if(!emailPattern.test(email)){
alert("Enter a valid email address");
return false;
}

return true;

}

function togglePassword(id,icon){

let input=document.getElementById(id);

if(input.type==="password"){
input.type="text";
icon.innerHTML="🙈";
}else{
input.type="password";
icon.innerHTML="👁";
}

}

</script>

</body>
</html>