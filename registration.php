<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <title>Registration</title>
<!--    <link rel="stylesheet" href="style.css"/>-->
</head>
<body>
<?php
$con = mysqli_connect('localhost','root','','game');
if(mysqli_connect_errno())
{
    echo "Failed to connect to MySQL: " .mysqli_connect_error();
}
?>
<?php
require('db.php');

if(isset($_REQUEST['username']))
{
    $username = stripslashes($_REQUEST['username']);
    $username = mysqli_real_escape_string($con,$username);
    $password = stripslashes($_REQUEST['password']);
    $password = mysqli_real_escape_string($con,$password);
    $confirm_password = stripslashes($_REQUEST['confirm_password']);
    $confirm_password = mysqli_real_escape_string($con,$confirm_password);
    $color = stripslashes($_REQUEST['color']);
    $color = mysqli_real_escape_string($con, $color);
    $query    = "INSERT into `users` (username, password, confirm_password, color)
                     VALUES ('$username', '" . md5($password) . "', '". md5($confirm_password) ."', '$color')";
    $result = mysqli_query($con,$query);
    if($result)
    {
        echo "<div class = 'form'>
              <h3>You are registered successfully.</h3><br/>
              <p class ='link'>Click here to <a href='login.php'>Login</a></p>
              </div>";
    }
    else {
        echo "<div class = 'form'>
              <h3>Required fields are missing.</h3><br/>
              <p class = 'link'>Click here to <a href='registration.php'>registration</a> again.</p>
              </div>";
    }
}
else
{
    ?>
<form class = 'form' action="" method="post">
    <h1 class="login-title">Registration</h1>
    <input type="text" class="login-input" name="username" placeholder="Username" required/><br><br>
    <input type="password" class="login-input" name="password" placeholder="Password" required/><br><br>
    <input type="password" class="login-input" name="confirm_password" placeholder="Confirm Password" required/><br><br>
    <div class="form">
        <label for="">Color</label>
        <select name="color" class="form">
            <option value="">--Select Color--</option>
            <option value="Red">Red</option>
            <option value="Green">Green</option>
            <option value="Blue">Blue</option>
        </select>
    </div>
    <br><br>
    <input type="submit" name="submit" value="Register" class="login-button">
    <p class="link"><a href="login.php">Click to Login</a></p>
</form>
    <?php
}
?>
</body>
</html>