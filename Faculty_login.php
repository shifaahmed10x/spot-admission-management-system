<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8" />
    <title>Faculty Login</title>
    <link rel="stylesheet" href="admin_faculty_login_css.css" />
    <!-- Fontawesome CDN Link -->
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
    />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  </head>
  <body>
    <div class="container">
      <div class="cover">
        <div class="front">
          <img src="background.jpg" alt="" />
          <div class="text">
            <span class="text-1">GPMZR</span
            >
          </div>
        </div>
      </div>
      <div class="forms">
        <div class="form-content">
          <div class="login-form">
            <div class="title">Login Here</div>
            <form action="faculty_stud_verfication.php" class="form" method="post">
              <div class="input-boxes">
                <div class="input-box">
                  <i class="fas fa-user"></i>
                  <input type="text" placeholder="username" 
                  name="fac_login_username" required />
                </div>
                <div class="input-box">
                  <i class="fas fa-lock"></i>
                  <input
                    type="password"
                    placeholder="password"
                    name="fac_login_password"
                    required
                  />
                </div>
                <div class="button input-box">
                  <a href="faculty_stud_verfication.php"><input name="sut_fac" type="submit" value="Sumbit"/>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>

<?php
include('connection.php');

$fac_per_username="Faculty";
$fac_per_password="pass";

if(isset($_POST['sut']))
{
  $fac_username=$_POST["fac_login_username"];
  $fac_password=$_POST["fac_login_password"];

 // $admin_uername=$_POST[""]

  if($fac_username==$fac_per_username && $fac_per_password==$fac_username)
  {
    echo("LOGIN SUCCFULLY");
  }
  else
  {
    echo("INVALID DATA");
  }

}
?>