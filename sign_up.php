<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <title>Signup Form</title>
        <!---Custom CSS File--->
        <link rel="stylesheet" href="signup_css.css" />
    </head>
    <body>
      <section class="container">
        <header>Signup Form</header>
        <form action="#" class="form" method="post">
              <div class="column">
                    <div class="input-box">
                      <label>First Name</label>
                      <input type="text" name="signup_f_name" placeholder="Enter first name" required />
                    </div>
                    <div class="input-box">
                      <label>Last Name</label>
                      <input type="text" name="signup_l_name" placeholder="Enter last name" required />
                    </div>
              </div>
              <div class="column">
                    <div class="input-box">
                      <label>Email Address</label>
                      <input type="text" name="signup_email_id" placeholder="Enter email address" required />
                    </div>

                    <div class="input-box">
                      <label>Mobile Number</label>
                      <input type="number" name="signup_mobile_no" placeholder="Enter mobile number" required />
                    </div>
              </div>

              <div class="column">
                  <div class="input-box">
                    <label>Password</label>
                    <input type="text" name="signup_password"placeholder="Enter Password" required />
                  </div>
                
                  <div class="input-box">
                    <label>Confirm Password</label>
                    <input type="text" name="signup_confirm_pass" placeholder="Confirm Password" required />
                  </div>
              </div>
              <button name="signup">SUBMIT</button>
        </form>
      </section>
    </body>
</html>

<?php
include('connection.php');
if(isset($_POST['signup']))
{
$first_name=$_POST["signup_f_name"];
$last_name=$_POST["signup_l_name"];
$email_id=$_POST["signup_email_id"];
$mobile_no=$_POST["signup_mobile_no"];
$password=$_POST["signup_password"];
$confirm_pass=$_POST["signup_confirm_pass"];

if($password==$confirm_pass)
{

  $sql="INSERT INTO stud_signup(`f_name`, `l_name`, `email_id`, `mobile_no`, `password`) VALUES ('$first_name','$last_name','$email_id','$mobile_no','$password')";

}
else{
  echo("Both the password does not match<br>");
}
if ($conn->query($sql) === TRUE) {
  header('location:stud_login.php');
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}
}
?>