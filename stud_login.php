<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Login</title>
  <link rel="stylesheet" href="stud_login_css.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
</head>
<body>
  <div class="wrapper">
    <header>Student Login </header>
    <form action="#" class="form" method="post" >
      <div class="field email">
        <div class="input-area">
          <input type="text"  name="stud_login_emailid" placeholder="Email Address" required>
          <i class="icon fas fa-envelope"></i>
        </div>
      </div>
  
      <div class="field password">
        <div class="input-area">
          <input type="password" name="stud_login_password" placeholder="Password" required>
          <i class="icon fas fa-lock"></i>
        </div>
      </div>
      <input type="submit" name="login" value="Login"></input>
    </form>
    <div class="sign-txt">Don't have an account? <a href="sign_up.php">Signup now</a></div>
  </div>
</body>
</html>
<?php
include('connection.php');

if(isset($_POST['login']))
{
  $emailid=$_POST["stud_login_emailid"];
  $pass=$_POST["stud_login_password"];

$sql= "SELECT * FROM stud_signup WHERE email_id ='$emailid' && password ='$pass' ";

$result=$conn->query($sql);
$row_num=mysqli_num_rows($result);
if ($row_num == 1) {
  header('location:stud_registration_form.php');
}
else
{
  echo "LOGIN FAIL";
}

}
?>