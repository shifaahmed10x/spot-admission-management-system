<!DOCTYPE html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="UTF-8" />
    <title>Admin Login</title>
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
            <form action="admin_homepage.php" class="form" method="post">
              <div class="input-boxes">
                <div class="input-box">
                  <i class="fas fa-user"></i>
                  <input type="text" placeholder="username" 
                  name="adm_login_username" required />
                </div>
                <div class="input-box">
                  <i class="fas fa-lock"></i>
                  <input
                    type="password"
                    placeholder="password"
                    name="adm_login_password"
                    required
                  />
                </div>
                <div class="button input-box">
                  <a href="admin_homepage.php"><input name="sut_adm" type="submit" value="Sumbit"/>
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

$admin_per_username="Admin";
$admin_per_password="adm_pass";

if(isset($_POST['sut_adm']))
{
  $admin_username=$_POST["adm_login_username"];
  $admin_password=$_POST["adm_login_password"];


  if($admin_username==$adm_per_username && $admin_per_password==$adm_username)
  {
    echo("LOGIN SUCCFULLY");
  }
  else
  {
    echo("INVALID DATA");
  }

}
?>