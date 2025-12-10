<?php
// Include necessary files
require('../includes/functions.inc.php');
require('../includes/database.inc.php');

session_start();

// Check if the admin is already logged in
if (isset($_SESSION['ADMIN_LOGGED_IN']) && $_SESSION['ADMIN_LOGGED_IN'] == "YES") {
    redirect('./index.php');
}

// When the login button is pressed
if (isset($_POST['login-submit'])) {
    $loginEmail = get_safe_value($_POST['login-email']);
    $loginPassword = get_safe_value($_POST['login-password']);

    // Query to check if the email is registered
    $loginQuery = "SELECT * FROM admin WHERE admin_email = '{$loginEmail}'";
    $result = mysqli_query($con, $loginQuery);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result); 
        if (password_verify($loginPassword, $data['admin_password'])) {
            $_SESSION['ADMIN_LOGGED_IN'] = "YES";
            $_SESSION['ADMIN_ID'] = $data['admin_id'];
            redirect('./index.php');
        } else {
            alert("Wrong Password");
            redirect('./login.php');
        }
    } else {
        alert("This Email is not registered for Admin");
        redirect('./login.php');
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
</head>

<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background: #f4f4f9; color: #333; font-size: 16px; line-height: 1.6;">

  <header id="header" style="background: #34495e; color: #fff; padding: 20px 0; margin-bottom: 20px; text-align: center;">
    <div class="container">
      <h1 style="font-size: 2rem; text-transform: uppercase; letter-spacing: 2px; margin: 0;">Newssphere <small style="display: block; font-size: 0.9rem; font-weight: normal; margin-top: 5px;">Admin Login</small></h1>
    </div>
  </header>

  <section id="main" class="login-main" style="display: flex; justify-content: center; align-items: center; height: 70vh;">
    <div class="container" style="background: #ffffff; padding: 30px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); border-radius: 8px; max-width: 400px;">
      <form id="login" method="POST" style="background: #ffffff; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
        <div class="form-group" style="margin-bottom: 15px;">
          <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Email Address</label>
          <input type="email" class="form-control" placeholder="Enter Email" name="login-email" required 
                 style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
        </div>
        <div class="form-group" style="margin-bottom: 15px;">
          <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #555;">Password</label>
          <input type="password" class="form-control" placeholder="Enter Password" name="login-password" required 
                 style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 1rem;">
        </div>
        <button type="submit" name="login-submit" style="background: #e74c3c; color: #fff; font-size: 1rem; padding: 10px; border: none; border-radius: 5px; text-transform: uppercase; cursor: pointer; width: 100%; transition: background 0.3s ease;">Login</button>
      </form>
    </div>
  </section>

  <footer style="text-align: center; padding: 20px 0; background: #f4f4f9; color: #666; font-size: 0.9rem; margin-top: 20px;">
    © 2024 Newssphere Admin Panel
  </footer>

</body>

</html>
